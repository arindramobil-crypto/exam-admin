<?php

namespace App\Controllers;

use App\Models\{ExamModel, ExamSubjectModel, TokenModel};

class Token extends BaseController
{
    protected $tokenModel;
    protected $examModel;

    public function __construct()
    {
        $this->tokenModel = new TokenModel();
        $this->examModel  = new ExamModel();
    }

    public function index(?int $examId = null)
    {
        if (!$examId) {
            $active = \App\Libraries\ExamContext::getActiveExam();
            if ($active) {
                return redirect()->to(base_url('token/' . $active['id']));
            }
            return redirect()->to(base_url('exam'))->with('error', 'Silakan buat paket ujian terlebih dahulu.');
        }

        \App\Libraries\ExamContext::setActiveExam($examId);

        $exam = $this->examModel->find($examId);
        if (!$exam) {
            return redirect()->to(base_url('exam'))->with('error', 'Ujian tidak ditemukan!');
        }

        $subjects = (new ExamSubjectModel())->where('exam_id', $examId)->findAll();
        $activeToken = $this->tokenModel->getActiveToken($examId);
        $recentTokens = $this->tokenModel->getTokenHistoryWithDetails($examId, 25);
        $proctorPin = $this->tokenModel->getProctorPin();
        $minFinishMinutes = $this->tokenModel->getMinFinishMinutes();
        $minFinishMode    = $this->tokenModel->getMinFinishMode();
        $tokenMode        = $this->tokenModel->getTokenMode();

        return view('token/index', [
            'title'            => 'Rilis Token CBT',
            'exam'             => $exam,
            'subjects'         => $subjects,
            'activeToken'      => $activeToken,
            'recentTokens'     => $recentTokens,
            'proctorPin'       => $proctorPin,
            'minFinishMinutes' => $minFinishMinutes,
            'minFinishMode'    => $minFinishMode,
            'tokenMode'        => $tokenMode,
        ]);
    }

    public function saveProctorPin(int $examId)
    {
        $newPin = $this->request->getPost('proctor_pin');
        if (!empty($newPin)) {
            $this->tokenModel->setProctorPin($newPin);
            return redirect()->back()->with('success', 'PIN Buka Kunci Pengawas berhasil diperbarui: ' . strtoupper(trim($newPin)));
        }
        return redirect()->back()->with('error', 'PIN tidak boleh kosong.');
    }

    public function saveMinFinishMinutes(int $examId)
    {
        $minutes = (int)$this->request->getPost('min_finish_minutes');
        if ($minutes < 0) {
            $minutes = 0;
        }
        $mode = (string)($this->request->getPost('min_finish_mode') ?: 'elapsed');

        $this->tokenModel->setMinFinishMinutes($minutes, $mode);

        if ($minutes <= 0) {
            $msg = 'Ketentuan waktu minimal pengerjaan dinonaktifkan (siswa dapat menyelesaikan ujian kapan saja).';
        } elseif ($mode === 'remaining') {
            $msg = "Ketentuan waktu selesai disimpan: Siswa baru bisa selesai jika sisa waktu ujian kurang dari {$minutes} menit.";
        } else {
            $msg = "Ketentuan waktu minimal disimpan: Siswa baru bisa selesai setelah mengerjakan minimal {$minutes} menit.";
        }

        return redirect()->back()->with('success', $msg);
    }

    public function generate(int $examId)
    {
        $accessMode  = (string)($this->request->getPost('access_mode') ?: 'token');
        $subjectId   = $this->request->getPost('subject_id') ? (int)$this->request->getPost('subject_id') : null;

        if ($accessMode === 'no_token') {
            $this->tokenModel->activateNoToken($examId, $subjectId);
            $msg = $subjectId
                ? 'Mode Tanpa Token diaktifkan untuk mapel terpilih. Siswa dapat langsung masuk mengerjakan tanpa token.'
                : 'Mode Tanpa Token diaktifkan untuk semua mapel. Siswa dapat langsung masuk mengerjakan tanpa token.';
            return redirect()->to(base_url('token/' . $examId))->with('success', $msg);
        }

        $durasiMenit = (int)($this->request->getPost('durasi_menit') ?: 15);
        $token = $this->tokenModel->generateToken($examId, $subjectId, $durasiMenit);

        return redirect()->to(base_url('token/' . $examId))->with('success', 'Token baru berhasil dirilis: ' . $token['token']);
    }

    public function saveMode(int $examId)
    {
        $mode = (string)($this->request->getPost('mode') ?: 'token');
        if ($mode === 'no_token') {
            $subjectId = $this->request->getPost('subject_id') ? (int)$this->request->getPost('subject_id') : null;
            $this->tokenModel->activateNoToken($examId, $subjectId);
            return redirect()->to(base_url('token/' . $examId))->with('success', 'Mode Tanpa Token berhasil diaktifkan.');
        }

        $this->tokenModel->activateTokenMode();
        return redirect()->to(base_url('token/' . $examId))->with('success', 'Mode Rilis Token diaktifkan. Silakan rilis token baru untuk membuka soal.');
    }

    public function deactivate(int $id)
    {
        $success = $this->tokenModel->deactivateToken($id);
        if ($success) {
            return redirect()->back()->with('success', 'Token berhasil dinonaktifkan dan password kuis Moodle dibersihkan.');
        }
        return redirect()->back()->with('error', 'Token tidak ditemukan.');
    }

    public function display(int $examId)
    {
        $exam = $this->examModel->find($examId);
        if (!$exam) {
            return redirect()->to(base_url('exam'))->with('error', 'Ujian tidak ditemukan!');
        }

        $activeToken = $this->tokenModel->getActiveToken($examId);
        $subject = null;
        if ($activeToken && $activeToken['subject_id']) {
            $subject = (new ExamSubjectModel())->find($activeToken['subject_id']);
        }

        return view('token/display', [
            'title'       => 'Layar Token - ' . $exam['nama_ujian'],
            'exam'        => $exam,
            'activeToken' => $activeToken,
            'subject'     => $subject,
        ]);
    }

    public function getActiveTokenJson(int $examId)
    {
        $activeToken = $this->tokenModel->getActiveToken($examId);
        $remainingSeconds = 0;
        if ($activeToken && $activeToken['is_active'] && !empty($activeToken['expires_at'])) {
            $remainingSeconds = max(0, strtotime($activeToken['expires_at']) - time());
        }

        return $this->response->setJSON([
            'token'     => $activeToken ? $activeToken['token'] : '-',
            'is_active' => $activeToken ? (bool)$activeToken['is_active'] : false,
            'remaining' => $remainingSeconds,
            'expires_at'=> $activeToken ? $activeToken['expires_at'] : null,
        ]);
    }
}
