<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Database;
use Throwable;

class TokenModel extends Model
{
    protected $table         = 'exam_tokens';
    protected $primaryKey    = 'id';
    protected $allowedFields = [
        'exam_id',
        'subject_id',
        'token',
        'durasi_menit',
        'expires_at',
        'created_by',
        'is_active',
    ];
    protected $useTimestamps = true;

    public function generateToken(int $examId, ?int $subjectId = null, int $durasiMenit = 15): array
    {
        // Deactivate previous active tokens for this exam & subject
        $q = $this->where('exam_id', $examId)->where('is_active', 1);
        if ($subjectId) {
            $q->where('subject_id', $subjectId);
        }
        $q->set(['is_active' => 0])->update();

        // 6 uppercase chars — cryptographically secure, excludes confusing chars (I, O, 0, 1)
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $charLen = strlen($chars);
        $tokenStr = '';
        $bytes = random_bytes(12); // extra bytes for better distribution
        for ($i = 0; $i < 6; $i++) {
            $tokenStr .= $chars[ord($bytes[$i]) % $charLen];
        }

        $now = time();
        $expiresAt = date('Y-m-d H:i:s', $now + ($durasiMenit * 60));

        $data = [
            'exam_id'      => $examId,
            'subject_id'   => $subjectId,
            'token'        => $tokenStr,
            'durasi_menit' => $durasiMenit,
            'expires_at'   => $expiresAt,
            'created_by'   => session()->get('admin_id') ?? 1,
            'is_active'    => 1,
        ];

        $id = $this->insert($data);
        $data['id'] = $id;

        // Ensure token mode is set to 'token'
        (new SettingModel())->setVal('cbt_token_mode', 'token');
        $this->syncMoodlePluginConfig('token_mode', 'token');
        $this->syncMoodlePluginConfig('no_token_quiz_ids', '');

        // Sync token to Moodle Quiz password so students must use it to start the quiz
        $this->syncToMoodleQuiz($examId, $subjectId, $tokenStr);

        return $data;
    }

    /**
     * Get current token access mode ('token' or 'no_token')
     */
    public function getTokenMode(): string
    {
        $mode = (string)(new SettingModel())->getVal('cbt_token_mode', 'token');
        return ($mode === 'no_token') ? 'no_token' : 'token';
    }

    /**
     * Helper to upsert a setting into Moodle mdl_config_plugins for local_cbt_kiosk
     */
    public function syncMoodlePluginConfig(string $name, string $value): void
    {
        try {
            $moodleDb = Database::connect('moodle', false);
            if (!$moodleDb) {
                return;
            }
            $existing = $moodleDb->table('config_plugins')
                ->where('plugin', 'local_cbt_kiosk')
                ->where('name', $name)
                ->get()->getRowArray();
            if ($existing) {
                $moodleDb->table('config_plugins')
                    ->where('id', $existing['id'])
                    ->update(['value' => $value]);
            } else {
                $moodleDb->table('config_plugins')->insert([
                    'plugin' => 'local_cbt_kiosk',
                    'name'   => $name,
                    'value'  => $value,
                ]);
            }
        } catch (Throwable $e) {
            log_message('error', 'TokenModel::syncMoodlePluginConfig failed: ' . $e->getMessage());
        }
    }

    /**
     * Activate No-Token mode: clear quiz passwords in Moodle so students enter without token,
     * and tell local_cbt_kiosk which quiz IDs are open without token.
     */
    public function activateNoToken(int $examId, ?int $subjectId = null): void
    {
        (new SettingModel())->setVal('cbt_token_mode', 'no_token');

        // Deactivate active tokens in exam_tokens
        $q = $this->where('exam_id', $examId)->where('is_active', 1);
        if ($subjectId) {
            $q->where('subject_id', $subjectId);
        }
        $q->set(['is_active' => 0])->update();

        // Clear Moodle quiz passwords & collect quiz IDs
        $subjectModel = new ExamSubjectModel();
        if ($subjectId) {
            $sub = $subjectModel->find($subjectId);
            $subjects = $sub ? [$sub] : [];
        } else {
            $subjects = $subjectModel->where('exam_id', $examId)->findAll();
        }

        $quizIds = [];
        try {
            $moodleDb = Database::connect('moodle', false);
            foreach ($subjects as $s) {
                if (!empty($s['moodle_quiz_id'])) {
                    $qid = (int)$s['moodle_quiz_id'];
                    $quizIds[] = $qid;
                    if ($moodleDb) {
                        $moodleDb->table('quiz')
                            ->where('id', $qid)
                            ->update([
                                'password'     => '',
                                'timemodified' => time(),
                            ]);
                    }
                }
            }
        } catch (Throwable $e) {
            log_message('error', 'TokenModel::activateNoToken failed: ' . $e->getMessage());
        }

        $this->syncMoodlePluginConfig('token_mode', 'no_token');
        $this->syncMoodlePluginConfig('no_token_quiz_ids', implode(',', array_unique($quizIds)));
    }

    /**
     * Switch back to Token-Required mode
     */
    public function activateTokenMode(): void
    {
        (new SettingModel())->setVal('cbt_token_mode', 'token');
        $this->syncMoodlePluginConfig('token_mode', 'token');
        $this->syncMoodlePluginConfig('no_token_quiz_ids', '');
    }

    public function getActiveToken(int $examId, ?int $subjectId = null): ?array
    {
        $q = $this->where('exam_id', $examId)->where('is_active', 1);
        if ($subjectId) {
            $q->where('subject_id', $subjectId);
        }
        $token = $q->orderBy('id', 'DESC')->first();

        if ($token) {
            // Check if expired
            if (strtotime($token['expires_at']) < time()) {
                $this->update($token['id'], ['is_active' => 0]);
                $token['is_active'] = 0;
                $this->clearMoodleQuizPassword($examId, $subjectId);
            }
        }
        return $token;
    }

    public function deactivateToken(int $tokenId): bool
    {
        $token = $this->find($tokenId);
        if (!$token) return false;

        $this->update($tokenId, ['is_active' => 0]);
        $this->clearMoodleQuizPassword((int)$token['exam_id'], !empty($token['subject_id']) ? (int)$token['subject_id'] : null);
        return true;
    }

    public function syncToMoodleQuiz(int $examId, ?int $subjectId, string $tokenStr): void
    {
        try {
            $moodleDb = Database::connect('moodle', false);
            if (!$moodleDb) return;

            $subjectModel = new ExamSubjectModel();
            if ($subjectId) {
                $sub = $subjectModel->find($subjectId);
                $subjects = $sub ? [$sub] : [];
            } else {
                $subjects = $subjectModel->where('exam_id', $examId)->findAll();
            }

            foreach ($subjects as $s) {
                if (!empty($s['moodle_quiz_id'])) {
                    $moodleDb->table('quiz')
                        ->where('id', (int)$s['moodle_quiz_id'])
                        ->update([
                            'password'     => $tokenStr,
                            'timemodified' => time(),
                        ]);
                }
            }
        } catch (Throwable $e) {
            log_message('error', 'TokenModel::syncToMoodleQuiz error: ' . $e->getMessage());
        }
    }

    public function clearMoodleQuizPassword(int $examId, ?int $subjectId): void
    {
        try {
            $moodleDb = Database::connect('moodle', false);
            if (!$moodleDb) return;

            $subjectModel = new ExamSubjectModel();
            if ($subjectId) {
                $sub = $subjectModel->find($subjectId);
                $subjects = $sub ? [$sub] : [];
            } else {
                $subjects = $subjectModel->where('exam_id', $examId)->findAll();
            }

            foreach ($subjects as $s) {
                if (!empty($s['moodle_quiz_id'])) {
                    $moodleDb->table('quiz')
                        ->where('id', (int)$s['moodle_quiz_id'])
                        ->update(['password' => '']);
                }
            }
        } catch (Throwable $e) {
            log_message('error', 'TokenModel::clearMoodleQuizPassword error: ' . $e->getMessage());
        }
    }

    /**
     * Get audit trail of token generation with details of admin and subject
     */
    public function getTokenHistoryWithDetails(int $examId, int $limit = 25): array
    {
        return $this->select('exam_tokens.*, admin_users.nama as pembuat, admin_users.username as pembuat_username, exam_subjects.nama_mapel, exam_subjects.kelas')
            ->join('admin_users', 'admin_users.id = exam_tokens.created_by', 'left')
            ->join('exam_subjects', 'exam_subjects.id = exam_tokens.subject_id', 'left')
            ->where('exam_tokens.exam_id', $examId)
            ->orderBy('exam_tokens.id', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Get Master Proctor Unlock PIN (separate from quiz token)
     */
    public function getProctorPin(): string
    {
        return (new SettingModel())->getVal('cbt_proctor_pin', 'PROKTOR123');
    }

    /**
     * Save Master Proctor Unlock PIN and sync to Moodle config
     */
    public function setProctorPin(string $pin): bool
    {
        $cleanPin = strtoupper(trim($pin));
        if (empty($cleanPin)) {
            $cleanPin = 'PROKTOR123';
        }

        (new SettingModel())->setVal('cbt_proctor_pin', $cleanPin);

        // Sync to Moodle mdl_config_plugins for local_cbt_kiosk
        try {
            $moodleDb = Database::connect('moodle', false);
            if ($moodleDb) {
                $existing = $moodleDb->table('config_plugins')
                    ->where('plugin', 'local_cbt_kiosk')
                    ->where('name', 'proctor_pin')
                    ->get()->getRowArray();
                if ($existing) {
                    $moodleDb->table('config_plugins')
                        ->where('id', $existing['id'])
                        ->update(['value' => $cleanPin]);
                } else {
                    $moodleDb->table('config_plugins')->insert([
                        'plugin' => 'local_cbt_kiosk',
                        'name'   => 'proctor_pin',
                        'value'  => $cleanPin,
                    ]);
                }
            }
        } catch (Throwable $e) {
            log_message('error', 'TokenModel::setProctorPin sync to Moodle failed: ' . $e->getMessage());
        }

        return true;
    }

    /**
     * Get Minimum Working Time in minutes before students can submit/finish
     */
    public function getMinFinishMinutes(): int
    {
        return (int)(new SettingModel())->getVal('cbt_min_finish_minutes', 0);
    }

    /**
     * Get Minimum Working Time mode:
     * - 'elapsed'   : minimal sudah mengerjakan X menit sejak mulai
     * - 'remaining' : sisa waktu ujian tinggal kurang dari X menit
     */
    public function getMinFinishMode(): string
    {
        $mode = (string)(new SettingModel())->getVal('cbt_min_finish_mode', 'elapsed');
        return in_array($mode, ['elapsed', 'remaining'], true) ? $mode : 'elapsed';
    }

    /**
     * Save Minimum Working Time in minutes + mode and sync to Moodle config
     */
    public function setMinFinishMinutes(int $minutes, ?string $mode = null): bool
    {
        $minutes = max(0, $minutes);
        $settingModel = new SettingModel();
        $settingModel->setVal('cbt_min_finish_minutes', (string)$minutes);

        if ($mode === null) {
            $mode = $this->getMinFinishMode();
        }
        $mode = in_array($mode, ['elapsed', 'remaining'], true) ? $mode : 'elapsed';
        $settingModel->setVal('cbt_min_finish_mode', $mode);

        // Sync to Moodle mdl_config_plugins for local_cbt_kiosk
        try {
            $moodleDb = Database::connect('moodle', false);
            if ($moodleDb) {
                $syncItems = [
                    'min_finish_minutes' => (string)$minutes,
                    'min_finish_mode'    => $mode,
                ];
                foreach ($syncItems as $name => $val) {
                    $existing = $moodleDb->table('config_plugins')
                        ->where('plugin', 'local_cbt_kiosk')
                        ->where('name', $name)
                        ->get()->getRowArray();
                    if ($existing) {
                        $moodleDb->table('config_plugins')
                            ->where('id', $existing['id'])
                            ->update(['value' => $val]);
                    } else {
                        $moodleDb->table('config_plugins')->insert([
                            'plugin' => 'local_cbt_kiosk',
                            'name'   => $name,
                            'value'  => $val,
                        ]);
                    }
                }
            }
        } catch (Throwable $e) {
            log_message('error', 'TokenModel::setMinFinishMinutes sync to Moodle failed: ' . $e->getMessage());
        }

        return true;
    }

    /**
     * Save Moodle Kiosk Watermark settings and sync to Moodle mdl_config_plugins
     */
    public function setWatermarkConfig(array $config): bool
    {
        $enabled = !empty($config['enabled']) ? '1' : '0';
        $label   = trim((string)($config['label'] ?? ''));
        $opacity = max(5, min(60, (int)($config['opacity'] ?? 22)));
        $color   = trim((string)($config['color'] ?? '#dc2626'));
        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $color)) {
            $color = '#dc2626';
        }

        $settingModel = new SettingModel();
        $settingModel->setVal('cbt_watermark_enabled', $enabled);
        $settingModel->setVal('cbt_watermark_label', $label);
        $settingModel->setVal('cbt_watermark_opacity', (string)$opacity);
        $settingModel->setVal('cbt_watermark_color', $color);

        $syncMap = [
            'watermark_enabled' => $enabled,
            'watermark_label'   => $label,
            'watermark_opacity' => (string)$opacity,
            'watermark_color'   => $color,
        ];

        try {
            $moodleDb = Database::connect('moodle', false);
            if ($moodleDb) {
                foreach ($syncMap as $name => $val) {
                    $existing = $moodleDb->table('config_plugins')
                        ->where('plugin', 'local_cbt_kiosk')
                        ->where('name', $name)
                        ->get()->getRowArray();
                    if ($existing) {
                        $moodleDb->table('config_plugins')
                            ->where('id', $existing['id'])
                            ->update(['value' => $val]);
                    } else {
                        $moodleDb->table('config_plugins')->insert([
                            'plugin' => 'local_cbt_kiosk',
                            'name'   => $name,
                            'value'  => $val,
                        ]);
                    }
                }
            }
        } catch (Throwable $e) {
            log_message('error', 'TokenModel::setWatermarkConfig sync to Moodle failed: ' . $e->getMessage());
        }

        return true;
    }
}
