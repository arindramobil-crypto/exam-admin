<?php

namespace App\Libraries;

use Config\Database;
use Throwable;

class MoodleService
{
    protected $db;

    public function __construct()
    {
        try {
            $this->db = Database::connect('moodle', false);
        } catch (Throwable $e) {
            $this->db = null;
        }
    }

    /**
     * Check if connection to Moodle database is working.
     */
    public function checkConnection(): array
    {
        try {
            if (!$this->db) {
                $this->db = Database::connect('moodle', false);
            }
            
            // Test query
            $res = $this->db->query('SELECT 1 as test');
            if ($res) {
                $version = $this->db->getVersion();
                $prefix  = $this->db->getPrefix();
                $database = $this->db->getDatabase();
                
                // Count basic entities
                $userCount   = $this->db->table('user')->where('deleted', 0)->where('id >', 1)->countAllResults();
                $courseCount = $this->db->table('course')->where('id >', 1)->countAllResults();
                $quizCount   = $this->db->table('quiz')->countAllResults();

                return [
                    'success'  => true,
                    'message'  => 'Terhubung ke database Moodle',
                    'database' => $database,
                    'prefix'   => $prefix,
                    'version'  => $version,
                    'stats'    => [
                        'users'   => $userCount,
                        'courses' => $courseCount,
                        'quizzes' => $quizCount,
                    ],
                ];
            }
            return ['success' => false, 'message' => 'Query test gagal dijalankan.'];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'message' => 'Gagal terhubung ke database Moodle: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Test connection with specific parameters without saving.
     */
    public static function testConnectionParams(array $config): array
    {
        $customConfig = [
            'DSN'          => '',
            'hostname'     => $config['hostname'] ?? '127.0.0.1',
            'username'     => $config['username'] ?? 'root',
            'password'     => $config['password'] ?? '',
            'database'     => $config['database'] ?? 'moodle',
            'DBDriver'     => 'MySQLi',
            'DBPrefix'     => $config['DBPrefix'] ?? 'mdl_',
            'pConnect'     => false,
            'DBDebug'      => false,
            'charset'      => 'utf8mb4',
            'DBCollat'     => 'utf8mb4_unicode_ci',
            'swapPre'      => '',
            'encrypt'      => false,
            'compress'     => false,
            'strictOn'     => false,
            'failover'     => [],
            'port'         => (int)($config['port'] ?? 3306),
            'numberNative' => false,
            'foundRows'    => false,
            'dateFormat'   => [
                'date'     => 'Y-m-d',
                'datetime' => 'Y-m-d H:i:s',
                'time'     => 'H:i:s',
            ],
        ];

        try {
            $db = Database::connect($customConfig, false);
            $res = $db->query('SELECT 1 as test');
            if ($res) {
                $userCount   = $db->table('user')->where('deleted', 0)->where('id >', 1)->countAllResults();
                $courseCount = $db->table('course')->where('id >', 1)->countAllResults();
                $quizCount   = $db->table('quiz')->countAllResults();
                return [
                    'success' => true,
                    'message' => 'Koneksi berhasil! Ditemukan ' . $userCount . ' pengguna, ' . $courseCount . ' kursus, ' . $quizCount . ' quiz.',
                    'stats'   => [
                        'users'   => $userCount,
                        'courses' => $courseCount,
                        'quizzes' => $quizCount,
                    ],
                ];
            }
            return ['success' => false, 'message' => 'Koneksi gagal saat eksekusi query.'];
        } catch (Throwable $e) {
            return ['success' => false, 'message' => 'Koneksi gagal: ' . $e->getMessage()];
        }
    }

    /**
     * Get all courses with their quizzes.
     */
    public function getCoursesWithQuizzes(): array
    {
        if (!$this->db) return [];
        try {
            $courses = $this->db->table('course')
                ->select('id, fullname, shortname, idnumber, summary')
                ->where('id >', 1)
                ->orderBy('fullname', 'ASC')
                ->get()->getResultArray();

            foreach ($courses as &$c) {
                $quizzes = $this->db->table('quiz')
                    ->select('id, name, timeopen, timeclose, timelimit, grade, sumgrades')
                    ->where('course', $c['id'])
                    ->orderBy('name', 'ASC')
                    ->get()->getResultArray();
                $c['quizzes'] = $quizzes;

                // Student count in this course
                $c['student_count'] = $this->db->table('user_enrolments ue')
                    ->join('enrol e', 'e.id = ue.enrolid')
                    ->join('user u', 'u.id = ue.userid')
                    ->where('e.courseid', $c['id'])
                    ->where('u.deleted', 0)
                    ->where('u.suspended', 0)
                    ->countAllResults();
            }
            return $courses;
        } catch (Throwable $e) {
            return [];
        }
    }

    /**
     * Read a single config value from Moodle mdl_config table.
     */
    public function getMoodleConfigVal(string $name, ?string $default = null): ?string
    {
        if (!$this->db) return $default;
        try {
            $row = $this->db->table('config')->select('value')->where('name', $name)->get()->getRowArray();
            return $row ? (string)$row['value'] : $default;
        } catch (Throwable $e) {
            return $default;
        }
    }

    /**
     * Update or insert a config value in Moodle mdl_config table.
     */
    public function setMoodleConfigVal(string $name, string $value): bool
    {
        if (!$this->db) return false;
        try {
            $exists = $this->db->table('config')->where('name', $name)->countAllResults() > 0;
            if ($exists) {
                $this->db->table('config')->where('name', $name)->update(['value' => $value]);
            } else {
                $this->db->table('config')->insert(['name' => $name, 'value' => $value]);
            }
            return true;
        } catch (Throwable $e) {
            return false;
        }
    }

    /**
     * Get Moodle cron configuration and last run timestamp from Moodle DB.
     */
    public function getCronInfo(): array
    {
        $cronCliOnly = $this->getMoodleConfigVal('cronclionly', '1') === '1';
        $cronPass    = $this->getMoodleConfigVal('cronremotepassword', '');
        $lastRunTs   = 0;

        if ($this->db) {
            try {
                $row = $this->db->table('task_scheduled')
                    ->selectMax('lastruntime')
                    ->get()->getRowArray();
                if (!empty($row['lastruntime'])) {
                    $lastRunTs = (int)$row['lastruntime'];
                }
            } catch (Throwable $e) {}
        }

        return [
            'cron_cli_only' => $cronCliOnly,
            'has_password'  => !empty($cronPass),
            'cron_password' => $cronPass,
            'last_run_ts'   => $lastRunTs,
            'last_run_text' => $lastRunTs > 0 ? date('d M Y H:i:s', $lastRunTs) : 'Belum tercatat',
        ];
    }

    /**
     * Trigger Moodle web cron via HTTP cURL to {moodleUrl}/admin/cron.php.
     */
    public function runWebCron(string $moodleUrl, ?string $password = null): array
    {
        $moodleUrl = rtrim(trim($moodleUrl), '/');
        if (empty($moodleUrl) || !filter_var($moodleUrl, FILTER_VALIDATE_URL)) {
            return [
                'success' => false,
                'message' => 'URL Moodle tidak valid. Contoh: https://adon.smkn1kemlagi.sch.id',
                'output'  => '',
            ];
        }

        // Auto-fetch cronremotepassword from Moodle DB if not provided
        if ($password === null || $password === '') {
            $dbPass = $this->getMoodleConfigVal('cronremotepassword', '');
            if (!empty($dbPass)) {
                $password = $dbPass;
            }
        }

        $targetUrl = $moodleUrl . '/admin/cron.php';
        if (!empty($password)) {
            $targetUrl .= '?password=' . urlencode($password);
        }

        if (!function_exists('curl_init')) {
            return [
                'success' => false,
                'message' => 'Ekstensi PHP cURL tidak aktif di server ini.',
                'output'  => '',
            ];
        }

        $startTime = microtime(true);
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $targetUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT      => 'ExamAdmin-CronTrigger/1.0',
        ]);

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);
        $duration = round(microtime(true) - $startTime, 2);

        if ($response === false) {
            return [
                'success'  => false,
                'message'  => 'Gagal menghubungi Moodle Cron: ' . $curlErr,
                'output'   => '',
                'duration' => $duration,
            ];
        }

        $cleanOutput = trim(strip_tags((string)$response));

        // Check common Moodle rejection messages
        if (stripos($cleanOutput, 'Command line scripts can not be run from web') !== false
            || stripos($cleanOutput, 'cronclionly') !== false
            || stripos($cleanOutput, 'Hanya dapat dijalankan melalui baris perintah') !== false) {
            return [
                'success'  => false,
                'cli_only' => true,
                'message'  => 'Moodle memblokir eksekusi Cron lewat web (opsi "Cron execution via command line only" aktif). Aktifkan "Izinkan Web Cron" di pengaturan di bawah ini.',
                'output'   => $cleanOutput,
                'http_code'=> $httpCode,
                'duration' => $duration,
            ];
        }

        if (stripos($cleanOutput, 'Incorrect cron password') !== false || $httpCode === 403) {
            return [
                'success'   => false,
                'message'   => 'Password Cron Moodle salah atau akses ditolak (HTTP ' . $httpCode . ').',
                'output'    => $cleanOutput,
                'http_code' => $httpCode,
                'duration'  => $duration,
            ];
        }

        if ($httpCode >= 400) {
            return [
                'success'   => false,
                'message'   => 'Moodle mengembalikan HTTP Error ' . $httpCode,
                'output'    => mb_substr($cleanOutput, 0, 2000),
                'http_code' => $httpCode,
                'duration'  => $duration,
            ];
        }

        return [
            'success'   => true,
            'message'   => 'Cron Moodle berhasil dijalankan dalam ' . $duration . ' detik.',
            'output'    => mb_substr($cleanOutput, 0, 8000),
            'http_code' => $httpCode,
            'duration'  => $duration,
        ];
    }
}
