<?php echo view('layout/header', ['title' => $title]); ?>

<div style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
    <div>
        <h2 style="font-size:1.25rem;font-weight:700;color:#fff"><i class="fas fa-key" style="color:var(--accent);margin-right:8px"></i> Rilis Token Ujian CBT</h2>
        <p style="font-size:13px;color:var(--muted)"><?= esc($exam['nama_ujian']) ?> (Tahun: <?= esc($exam['tahun']) ?>)</p>
    </div>
    <div style="display:flex;gap:10px">
        <a href="<?= base_url('token/display/'.$exam['id']) ?>" target="_blank" class="btn btn-warning" style="color:#000;font-weight:700">
            <i class="fas fa-tv"></i> Buka Layar Proyektor Token
        </a>
        <a href="<?= base_url('exam') ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1.2fr;gap:24px;align-items:flex-start">
    <!-- Active Token Box & Generator -->
    <div>
        <!-- Active Token Display Card -->
        <?php $curTokenMode = $tokenMode ?? 'token'; ?>
        <div class="card mb-4" style="margin-bottom:24px;border:2px solid <?= ($curTokenMode === 'no_token') ? '#10b981' : (!empty($activeToken) && $activeToken['is_active'] ? 'var(--accent)' : 'var(--border)') ?>">
            <div class="card-header" style="background:var(--surface2)">
                <span class="card-title"><i class="fas fa-broadcast-tower"></i> Status Akses &amp; Token Ujian</span>
                <?php if($curTokenMode === 'no_token'): ?>
                    <span class="badge badge-aktif"><i class="fas fa-unlock" style="margin-right:4px"></i> Mode Tanpa Token Aktif</span>
                <?php elseif(!empty($activeToken) && $activeToken['is_active']): ?>
                    <span class="badge badge-aktif"><i class="fas fa-check-circle" style="margin-right:4px"></i> Token Aktif</span>
                <?php else: ?>
                    <span class="badge badge-absen"><i class="fas fa-times-circle" style="margin-right:4px"></i> Tidak Ada Token Aktif</span>
                <?php endif; ?>
            </div>
            <div class="card-body" style="text-align:center;padding:30px 20px">
                <?php if($curTokenMode === 'no_token'): ?>
                    <div style="padding:10px">
                        <i class="fas fa-door-open" style="font-size:44px;color:#10b981;margin-bottom:12px;display:block"></i>
                        <div style="font-size:20px;font-weight:800;color:#10b981;margin-bottom:6px">UJIAN TANPA TOKEN AKTIF</div>
                        <p style="font-size:13px;color:var(--muted);max-width:360px;margin:0 auto 18px auto;line-height:1.5">
                            Password kuis di Moodle dikosongkan. Peserta dapat langsung masuk dan mengerjakan ujian tanpa memasukkan kode token.
                        </p>
                        <form action="<?= base_url('token/save-mode/'.$exam['id']) ?>" method="POST" style="display:inline-block">
                            <?= csrf_field() ?>
                            <input type="hidden" name="mode" value="token">
                            <button type="submit" class="btn btn-outline" style="border-color:rgba(99,102,241,0.5);color:#a5b4fc">
                                <i class="fas fa-key"></i> Kembalikan ke Mode Wajib Token
                            </button>
                        </form>
                    </div>
                <?php elseif(!empty($activeToken) && $activeToken['is_active']): ?>
                    <div style="font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:0.1em;margin-bottom:8px">Kode Token CBT:</div>
                    <div style="font-size:56px;font-weight:900;letter-spacing:8px;color:#fff;background:linear-gradient(135deg, var(--accent), var(--accent2));-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin:10px 0;font-family:'Courier New', monospace">
                        <?= esc($activeToken['token']) ?>
                    </div>
                    <p style="font-size:13px;color:var(--muted);margin-top:12px">
                        Berlaku hingga: <strong style="color:var(--warning)"><?= date('H:i:s (d M Y)', strtotime($activeToken['expires_at'])) ?></strong>
                    </p>
                    <div style="margin-top:20px;display:flex;justify-content:center;gap:10px">
                        <a href="<?= base_url('token/deactivate/'.$activeToken['id']) ?>" class="btn btn-danger" onclick="event.preventDefault(); showConfirm('<?= base_url('token/deactivate/'.$activeToken['id']) ?>', 'Nonaktifkan Token CBT', 'Apakah Anda yakin ingin menonaktifkan token ini? Password kuis di Moodle akan dibersihkan.', 'btn-danger')">
                            <i class="fas fa-stop-circle"></i> Hentikan / Nonaktifkan
                        </a>
                        <a href="<?= base_url('token/display/'.$exam['id']) ?>" target="_blank" class="btn btn-primary">
                            <i class="fas fa-expand"></i> Tampilkan Layar Penuh
                        </a>
                    </div>
                <?php else: ?>
                    <div style="padding:20px;color:var(--muted)">
                        <i class="fas fa-lock" style="font-size:40px;opacity:0.3;margin-bottom:12px;display:block"></i>
                        <p style="font-size:14px">Belum ada token yang dirilis untuk ujian ini.</p>
                        <small>Gunakan form di bawah untuk membuat token baru.</small>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Master Proctor Unlock PIN Card (Berbeda dengan Token Soal) -->
        <div class="card mb-4" style="margin-bottom:24px;border:1px solid rgba(16,185,129,0.4);background:rgba(16,185,129,0.03)">
            <div class="card-header" style="background:rgba(16,185,129,0.08);display:flex;align-items:center;justify-content:space-between">
                <span class="card-title" style="color:var(--success)"><i class="fas fa-user-shield"></i> PIN Buka Kunci Pengawas (Proctor PIN)</span>
                <button type="button" class="btn btn-sm btn-outline" onclick="toggleProctorPinEdit()" style="font-size:11px;padding:4px 8px">
                    <i class="fas fa-edit"></i> Ubah PIN
                </button>
            </div>
            <div class="card-body" style="padding:18px 20px">
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
                    <div>
                        <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em">PIN Master Pengawas (Khusus):</div>
                        <div style="font-size:30px;font-weight:900;letter-spacing:4px;color:#10b981;font-family:'Courier New', monospace;margin-top:2px">
                            <?= esc($proctorPin) ?>
                        </div>
                    </div>
                    <div style="max-width:280px;font-size:12px;color:var(--muted);line-height:1.5">
                        <i class="fas fa-info-circle" style="color:#10b981;margin-right:4px"></i>
                        PIN ini <strong>BERBEDA DENGAN TOKEN SOAL</strong>. Hanya diketahui oleh Pengawas Ruangan untuk membuka kuis yang terkunci akibat siswa membuka tab/aplikasi lain.
                    </div>
                </div>

                <!-- Form Ubah PIN (Hidden by default) -->
                <div id="proctorPinForm" style="display:none;margin-top:16px;padding-top:16px;border-top:1px dashed var(--border)">
                    <form action="<?= base_url('token/save-proctor-pin/'.$exam['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="form-group" style="margin-bottom:10px">
                            <label class="form-label" style="font-size:12px">Masukkan PIN Pengawas Baru (Min. 4 Karakter)</label>
                            <input type="text" name="proctor_pin" value="<?= esc($proctorPin) ?>" class="form-control" style="font-family:'Courier New',monospace;font-weight:700;letter-spacing:2px;text-transform:uppercase" required>
                        </div>
                        <div style="display:flex;gap:8px">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save"></i> Simpan PIN Baru</button>
                            <button type="button" class="btn btn-sm btn-outline" onclick="toggleProctorPinEdit()">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Ketentuan Waktu Minimal Pengerjaan Sebelum Selesai -->
        <div class="card mb-4" style="margin-bottom:24px;border:1px solid <?= !empty($minFinishMinutes) ? 'rgba(245,158,11,0.5)' : 'var(--border)' ?>;background:<?= !empty($minFinishMinutes) ? 'rgba(245,158,11,0.04)' : 'transparent' ?>">
            <div class="card-header" style="background:<?= !empty($minFinishMinutes) ? 'rgba(245,158,11,0.1)' : 'var(--surface2)' ?>;display:flex;align-items:center;justify-content:space-between">
                <span class="card-title" style="color:<?= !empty($minFinishMinutes) ? '#f59e0b' : '#fff' ?>">
                    <i class="fas fa-hourglass-start" style="margin-right:6px"></i> Batas Waktu Minimal Selesai Ujian
                </span>
                <button type="button" class="btn btn-sm btn-outline" onclick="toggleMinFinishEdit()" style="font-size:11px;padding:4px 8px">
                    <i class="fas fa-edit"></i> Atur Waktu
                </button>
            </div>
            <div class="card-body" style="padding:18px 20px">
                <?php $curMode = $minFinishMode ?? 'elapsed'; ?>
                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
                    <div>
                        <div style="font-size:11px;color:var(--muted);text-transform:uppercase;letter-spacing:0.06em">
                            <?= ($curMode === 'remaining') ? 'Bisa Selesai Jika Sisa Waktu < :' : 'Waktu Pengerjaan Minimal:' ?>
                        </div>
                        <div style="font-size:28px;font-weight:900;letter-spacing:2px;color:<?= !empty($minFinishMinutes) ? '#f59e0b' : 'var(--muted)' ?>;margin-top:2px">
                            <?php if(!empty($minFinishMinutes)): ?>
                                <?= ($curMode === 'remaining' ? '&lt; ' : '') . (int)$minFinishMinutes ?> <span style="font-size:16px;font-weight:600">Menit</span>
                            <?php else: ?>
                                Bebas <span style="font-size:14px;font-weight:500;color:var(--muted)">(Tanpa Batas)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div style="max-width:300px;font-size:12px;color:var(--muted);line-height:1.5">
                        <i class="fas fa-info-circle" style="color:#f59e0b;margin-right:4px"></i>
                        <?php if(!empty($minFinishMinutes)): ?>
                            <?php if($curMode === 'remaining'): ?>
                                Siswa <strong>TIDAK BISA</strong> menekan tombol selesai sebelum <strong>sisa waktu ujian kurang dari <?= (int)$minFinishMinutes ?> menit</strong> (menjelang waktu ujian habis).
                            <?php else: ?>
                                Siswa <strong>TIDAK BISA</strong> mengklik tombol "Kumpulkan semua dan selesai" sebelum pengerjaan mencapai minimal <strong><?= (int)$minFinishMinutes ?> menit</strong> sejak mulai.
                            <?php endif; ?>
                        <?php else: ?>
                            Saat ini dinonaktifkan. Siswa dapat menekan tombol selesai / submit kapan saja tanpa batasan waktu minimal.
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Form Atur Waktu Minimal (Hidden by default) -->
                <div id="minFinishForm" style="display:none;margin-top:16px;padding-top:16px;border-top:1px dashed var(--border)">
                    <form action="<?= base_url('token/save-min-finish-minutes/'.$exam['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="form-group" style="margin-bottom:12px">
                            <label class="form-label" style="font-size:12px;font-weight:700">Pilih Mode Aturan Waktu Selesai</label>
                            <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:10px">
                                <label style="display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--text);cursor:pointer;background:var(--surface2);padding:8px 10px;border-radius:6px;border:1px solid var(--border)">
                                    <input type="radio" name="min_finish_mode" value="remaining" <?= ($curMode === 'remaining') ? 'checked' : '' ?>>
                                    <span><strong>Sisa waktu kurang dari X menit</strong> (misal 5 menit &rarr; baru bisa selesai di 5 menit terakhir)</span>
                                </label>
                                <label style="display:flex;align-items:center;gap:8px;font-size:12.5px;color:var(--text);cursor:pointer;background:var(--surface2);padding:8px 10px;border-radius:6px;border:1px solid var(--border)">
                                    <input type="radio" name="min_finish_mode" value="elapsed" <?= ($curMode !== 'remaining') ? 'checked' : '' ?>>
                                    <span><strong>Minimal sudah mengerjakan X menit</strong> (dihitung sejak siswa mulai mengerjakan)</span>
                                </label>
                            </div>

                            <label class="form-label" style="font-size:12px">Pilih / Tentukan Durasi (Menit)</label>
                            <div style="display:flex;gap:6px;margin-bottom:8px;flex-wrap:wrap">
                                <button type="button" class="btn btn-sm btn-outline" onclick="setMinMinutes(0)">0 (Bebas)</button>
                                <button type="button" class="btn btn-sm btn-outline" onclick="setMinMinutes(5)">5 Menit</button>
                                <button type="button" class="btn btn-sm btn-outline" onclick="setMinMinutes(15)">15 Menit</button>
                                <button type="button" class="btn btn-sm btn-outline" onclick="setMinMinutes(30)">30 Menit</button>
                                <button type="button" class="btn btn-sm btn-outline" onclick="setMinMinutes(45)">45 Menit</button>
                                <button type="button" class="btn btn-sm btn-outline" onclick="setMinMinutes(60)">60 Menit</button>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px">
                                <input type="number" id="inputMinMinutes" name="min_finish_minutes" value="<?= (int)$minFinishMinutes ?>" min="0" max="300" class="form-control" style="font-weight:700;font-size:16px;width:120px" required>
                                <span style="font-size:13px;color:var(--muted)">Menit</span>
                            </div>
                            <small style="color:var(--muted);font-size:11px;margin-top:4px;display:block">
                                * Isi <strong>0</strong> jika siswa diizinkan menyelesaikan ujian kapan saja tanpa batas minimal.
                            </small>
                        </div>
                        <div style="display:flex;gap:8px">
                            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save"></i> Simpan Ketentuan</button>
                            <button type="button" class="btn btn-sm btn-outline" onclick="toggleMinFinishEdit()">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Form Rilis Token Baru / Mode Tanpa Token -->
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-plus-circle"></i> Rilis Token Mapel / Tanpa Token</span>
            </div>
            <div class="card-body">
                <form action="<?= base_url('token/generate/'.$exam['id']) ?>" method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label">Pilih Mode Akses Ujian</label>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:4px">
                            <label style="display:flex;align-items:center;gap:8px;background:var(--surface2);padding:10px 12px;border-radius:8px;border:1px solid var(--border);cursor:pointer;font-size:12.5px">
                                <input type="radio" name="access_mode" value="token" <?= ($curTokenMode !== 'no_token') ? 'checked' : '' ?> onchange="toggleAccessModeUI(this.value)">
                                <span><i class="fas fa-key" style="color:var(--accent);margin-right:4px"></i> <strong>Pakai Token</strong></span>
                            </label>
                            <label style="display:flex;align-items:center;gap:8px;background:var(--surface2);padding:10px 12px;border-radius:8px;border:1px solid var(--border);cursor:pointer;font-size:12.5px">
                                <input type="radio" name="access_mode" value="no_token" <?= ($curTokenMode === 'no_token') ? 'checked' : '' ?> onchange="toggleAccessModeUI(this.value)">
                                <span><i class="fas fa-unlock" style="color:#10b981;margin-right:4px"></i> <strong>Tanpa Token</strong></span>
                            </label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pilih Mapel (Opsional)</label>
                        <select name="subject_id" class="form-control">
                            <option value="">-- Berlaku untuk Semua Mapel --</option>
                            <?php foreach($subjects as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= esc($s['nama_mapel']) ?> (Kelas <?= esc($s['kelas']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" id="tokenDurationGroup" style="<?= ($curTokenMode === 'no_token') ? 'display:none' : '' ?>">
                        <label class="form-label">Masa Berlaku Token (Menit)</label>
                        <select name="durasi_menit" class="form-control">
                            <option value="15" selected>15 Menit (Standar)</option>
                            <option value="30">30 Menit</option>
                            <option value="45">45 Menit</option>
                            <option value="60">60 Menit (1 Jam)</option>
                            <option value="120">120 Menit (2 Jam)</option>
                        </select>
                    </div>
                    <button type="submit" id="btnSubmitTokenMode" class="btn <?= ($curTokenMode === 'no_token') ? 'btn-success' : 'btn-primary' ?>" style="width:100%;justify-content:center;padding:12px">
                        <?php if($curTokenMode === 'no_token'): ?>
                            <i class="fas fa-unlock"></i> Aktifkan Ujian Tanpa Token
                        <?php else: ?>
                            <i class="fas fa-sync-alt"></i> Rilis Token Sekarang
                        <?php endif; ?>
                    </button>
                </form>
            </div>
        </div>
        <script>
        function toggleAccessModeUI(mode) {
            var dur = document.getElementById('tokenDurationGroup');
            var btn = document.getElementById('btnSubmitTokenMode');
            if (mode === 'no_token') {
                if (dur) dur.style.display = 'none';
                if (btn) {
                    btn.className = 'btn btn-success';
                    btn.innerHTML = '<i class="fas fa-unlock"></i> Aktifkan Ujian Tanpa Token';
                }
            } else {
                if (dur) dur.style.display = 'block';
                if (btn) {
                    btn.className = 'btn btn-primary';
                    btn.innerHTML = '<i class="fas fa-sync-alt"></i> Rilis Token Sekarang';
                }
            }
        }
        </script>
    </div>

    <!-- Riwayat Token -->
    <div>
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-history"></i> Riwayat Token Ujian</span>
            </div>
            <div class="card-body" style="padding:0">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Token</th>
                                <th>Mapel</th>
                                <th>Dirilis Oleh</th>
                                <th>Waktu Rilis</th>
                                <th>Kedaluwarsa</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recentTokens as $t): ?>
                            <tr>
                                <td>
                                    <strong style="font-family:'Courier New', monospace;font-size:15px;color:var(--accent);letter-spacing:1px">
                                        <?= esc($t['token']) ?>
                                    </strong>
                                </td>
                                <td>
                                    <?php if(!empty($t['nama_mapel'])): ?>
                                        <span style="font-size:12px"><?= esc($t['nama_mapel']) ?></span>
                                        <small style="color:var(--muted);display:block"><?= esc($t['kelas']) ?></small>
                                    <?php else: ?>
                                        <span class="badge badge-draft" style="font-size:10px">Semua Mapel</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span style="font-size:12px;color:#fff"><?= esc($t['pembuat'] ?: ($t['pembuat_username'] ?: 'Admin')) ?></span>
                                </td>
                                <td><small><?= date('H:i (d/m)', strtotime($t['created_at'])) ?></small></td>
                                <td><small><?= date('H:i (d/m)', strtotime($t['expires_at'])) ?></small></td>
                                <td>
                                    <?php if($t['is_active'] && strtotime($t['expires_at']) > time()): ?>
                                        <span class="badge badge-aktif"><i class="fas fa-check" style="margin-right:3px"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-draft">Kedaluwarsa</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($recentTokens)): ?>
                            <tr>
                                <td colspan="6" style="text-align:center;padding:30px;color:var(--muted)">Belum ada riwayat log rilis token.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleProctorPinEdit() {
    var form = document.getElementById('proctorPinForm');
    if (form) {
        form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
    }
}
function toggleMinFinishEdit() {
    var form = document.getElementById('minFinishForm');
    if (form) {
        form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
    }
}
function setMinMinutes(val) {
    var inp = document.getElementById('inputMinMinutes');
    if (inp) {
        inp.value = val;
    }
}
</script>

<?php echo view('layout/footer'); ?>
