<?php echo view('layout/header', ['title' => $title]); ?>

<!-- Moodle Status Banner -->
<?php if(!empty($moodle_status)): ?>
    <div style="background:<?= $moodle_status['success'] ? 'linear-gradient(135deg, rgba(99,102,241,0.12), rgba(139,92,246,0.06))' : 'rgba(239,68,68,0.1)' ?>;border:1px solid <?= $moodle_status['success'] ? 'rgba(99,102,241,0.25)' : 'rgba(239,68,68,0.25)' ?>;border-radius:12px;padding:16px 20px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div style="display:flex;align-items:center;gap:14px">
            <div style="width:40px;height:40px;border-radius:10px;background:<?= $moodle_status['success'] ? 'var(--accent)' : 'var(--danger)' ?>;display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div>
                <div style="font-weight:700;font-size:14px;color:#fff;display:flex;align-items:center;gap:8px">
                    Integrasi Database Moodle
                    <?php if($moodle_status['success']): ?>
                        <span class="badge badge-aktif"><i class="fas fa-check-circle" style="margin-right:4px"></i> Terhubung</span>
                    <?php else: ?>
                        <span class="badge badge-absen"><i class="fas fa-times-circle" style="margin-right:4px"></i> Terputus</span>
                    <?php endif; ?>
                </div>
                <div style="font-size:12px;color:var(--muted);margin-top:2px">
                    <?php if($moodle_status['success']): ?>
                        Tersambung ke database <code><?= esc($moodle_status['database']) ?></code> &bull; <?= $moodle_status['stats']['courses'] ?? 0 ?> Kursus &bull; <?= $moodle_status['stats']['quizzes'] ?? 0 ?> Quiz &bull; <?= $moodle_status['stats']['users'] ?? 0 ?> Siswa
                    <?php else: ?>
                        Koneksi ke Moodle gagal: <?= esc($moodle_status['message']) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <a href="<?= base_url('moodle') ?>" class="btn btn-sm btn-outline"><i class="fas fa-cog"></i> Pengaturan Moodle</a>
            <?php if($moodle_status['success']): ?>
                <button type="button" id="btnQuickCronMoodle" class="btn btn-sm btn-warning" style="color:#000;font-weight:700" title="Jalankan Cron / Tugas Terjadwal Moodle">
                    <i class="fas fa-sync-alt"></i> Jalankan Cron Moodle
                </button>
                <a href="<?= base_url('moodle/courses') ?>" class="btn btn-sm btn-primary"><i class="fas fa-book-open"></i> Eksplorasi Kursus</a>
            <?php endif; ?>
        </div>
    </div>
    <div id="quickCronResult" style="display:none;margin-top:-12px;margin-bottom:20px;padding:12px 16px;border-radius:10px;font-size:13px"></div>
<?php endif; ?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Ujian</div>
        <div class="stat-value"><?= $total_exam ?></div>
        <i class="stat-icon fas fa-clipboard-list"></i>
    </div>
    <div class="stat-card">
        <div class="stat-label">Ujian Aktif</div>
        <div class="stat-value" style="color:var(--success)"><?= $exam_aktif ?></div>
        <i class="stat-icon fas fa-play-circle"></i>
    </div>
    <div class="stat-card">
        <div class="stat-label">Ujian Selesai</div>
        <div class="stat-value" style="color:var(--accent)"><?= $exam_selesai ?></div>
        <i class="stat-icon fas fa-check-circle"></i>
    </div>
    <div class="stat-card">
        <div class="stat-label">Total Peserta</div>
        <div class="stat-value"><?= $total_peserta ?></div>
        <i class="stat-icon fas fa-users"></i>
    </div>
    <div class="stat-card">
        <div class="stat-label">Ruang Ujian</div>
        <div class="stat-value"><?= $total_ruang ?></div>
        <i class="stat-icon fas fa-door-open"></i>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Ujian Terbaru</span>
        <div style="display:flex;gap:8px">
            <a href="<?= base_url('exam/create') ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Buat Ujian Baru</a>
            <a href="<?= base_url('exam') ?>" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Ujian</th>
                    <th>Tahun / Semester</th>
                    <th>Periode Tanggal</th>
                    <th>Status</th>
                    <th>Token &amp; Peserta</th>
                    <th>Aksi &amp; Monitoring</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($exams_recent as $e): ?>
                <tr>
                    <td><strong><?= esc($e['nama_ujian']) ?></strong></td>
                    <td><?= esc($e['tahun']) ?> / Sem <?= esc($e['semester']) ?></td>
                    <td><?= date('d M Y', strtotime($e['tgl_mulai'])) ?> - <?= date('d M Y', strtotime($e['tgl_selesai'])) ?></td>
                    <td>
                        <?php if($e['status'] === 'aktif'): ?>
                            <span class="badge badge-aktif"><i class="fas fa-play" style="margin-right:4px"></i> Aktif</span>
                        <?php elseif($e['status'] === 'selesai'): ?>
                            <span class="badge badge-selesai"><i class="fas fa-check" style="margin-right:4px"></i> Selesai</span>
                        <?php else: ?>
                            <span class="badge badge-draft"><i class="fas fa-file" style="margin-right:4px"></i> Draft</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
                            <?php
                                $stat = $exam_stats[$e['id']] ?? [];
                                $tok  = $stat['active_token'] ?? null;
                                $jmlP = $stat['total_peserta'] ?? 0;
                            ?>
                            <!-- Badge token aktif -->
                            <?php if($tok && $tok['is_active']): ?>
                                <span class="badge" style="background:rgba(16,185,129,.15);color:var(--success);font-family:monospace;letter-spacing:2px;font-size:12px">
                                    <i class="fas fa-key" style="margin-right:4px"></i><?= esc($tok['token']) ?>
                                </span>
                            <?php else: ?>
                                <span class="badge badge-draft" style="font-size:11px"><i class="fas fa-key" style="margin-right:4px;opacity:.5"></i>No Token</span>
                            <?php endif; ?>
                            <!-- Jumlah peserta -->
                            <span class="badge badge-selesai" style="font-size:11px"><i class="fas fa-users" style="margin-right:4px"></i><?= $jmlP ?> Peserta</span>
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;flex-wrap:wrap">
                            <a href="<?= base_url('exam/subjects/'.$e['id']) ?>" class="btn btn-sm btn-outline" title="Kelola Mapel"><i class="fas fa-list"></i> Mapel</a>
                            <a href="<?= base_url('participant/'.$e['id']) ?>" class="btn btn-sm btn-primary" title="Kelola Peserta"><i class="fas fa-users"></i> Peserta</a>
                            <a href="<?= base_url('dashboard/monitoring/'.$e['id']) ?>" class="btn btn-sm btn-warning" title="Live Monitoring"><i class="fas fa-desktop"></i> Monitor</a>
                            <a href="<?= base_url('grade/'.$e['id']) ?>" class="btn btn-sm btn-success" title="Rekap Nilai"><i class="fas fa-chart-bar"></i> Nilai</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($exams_recent)): ?>
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:var(--muted)">
                        <i class="fas fa-clipboard" style="font-size:32px;opacity:0.3;margin-bottom:8px;display:block"></i>
                        Belum ada data ujian. <a href="<?= base_url('exam/create') ?>" style="color:var(--accent);font-weight:600">Buat ujian pertama</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
(function() {
    var btn = document.getElementById('btnQuickCronMoodle');
    if (!btn) return;
    btn.addEventListener('click', function() {
        var origHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menjalankan...';
        btn.disabled = true;

        var box = document.getElementById('quickCronResult');
        box.style.display = 'none';

        var fd = new FormData();
        fd.append('enable_web_cron', '1');
        fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

        fetch('<?= base_url('moodle/run-cron') ?>', {
            method: 'POST',
            body: fd
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            box.style.display = 'block';
            if (data.success) {
                box.style.background = 'rgba(16,185,129,0.12)';
                box.style.border = '1px solid rgba(16,185,129,0.35)';
                box.style.color = '#6ee7b7';
                box.innerHTML = '<i class="fas fa-check-circle"></i> <strong>' + data.message + '</strong>' +
                    (data.last_run ? ' <span style="opacity:0.8">(Terakhir: ' + data.last_run + ')</span>' : '');
            } else {
                box.style.background = 'rgba(239,68,68,0.12)';
                box.style.border = '1px solid rgba(239,68,68,0.35)';
                box.style.color = '#fca5a5';
                box.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + data.message +
                    ' <a href="<?= base_url('moodle') ?>" style="color:#fbbf24;text-decoration:underline;margin-left:6px">Cek Pengaturan Cron</a>';
            }
        })
        .catch(function() {
            box.style.display = 'block';
            box.style.background = 'rgba(239,68,68,0.12)';
            box.style.border = '1px solid rgba(239,68,68,0.35)';
            box.style.color = '#fca5a5';
            box.innerHTML = '<i class="fas fa-exclamation-circle"></i> Gagal menghubungi server saat menjalankan Cron Moodle.';
        })
        .finally(function() {
            btn.innerHTML = origHtml;
            btn.disabled = false;
        });
    });
})();
</script>

<?php echo view('layout/footer'); ?>
