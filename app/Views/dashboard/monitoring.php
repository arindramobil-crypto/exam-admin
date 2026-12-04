<?php echo view('layout/header', ['title' => $title]); ?>

<div style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
    <div>
        <h2 style="font-size:1.25rem;font-weight:700;color:#fff"><i class="fas fa-desktop" style="color:var(--accent);margin-right:8px"></i> Monitoring Live: <?= esc($exam['nama_ujian']) ?></h2>
        <p style="font-size:13px;color:var(--muted)">
            <?= date('d M Y', strtotime($exam['tgl_mulai'])) ?> s/d <?= date('d M Y', strtotime($exam['tgl_selesai'])) ?>
        </p>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
        <!-- Refresh interval selector -->
        <div style="display:flex;align-items:center;gap:6px;background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:6px 10px">
            <i class="fas fa-sync-alt" style="color:var(--muted);font-size:12px" id="refreshIcon"></i>
            <select id="refreshInterval" style="background:transparent;border:none;color:var(--text);font-size:13px;outline:none;cursor:pointer">
                <option value="0">Tanpa Auto-Refresh</option>
                <option value="10">Setiap 10 detik</option>
                <option value="30" selected>Setiap 30 detik</option>
                <option value="60">Setiap 1 menit</option>
            </select>
        </div>
        <!-- Sound alert toggle -->
        <button type="button" id="btnSoundAlert" onclick="toggleMonitorSound()" class="btn btn-outline" title="Bunyikan notifikasi suara jika ada siswa terkunci">
            <i class="fas fa-volume-up" id="soundAlertIcon"></i> <span id="soundAlertText">Suara Alert: ON</span>
        </button>
        <!-- Countdown display -->
        <div id="refreshCountdown" style="font-size:13px;color:var(--muted);min-width:80px;text-align:center"></div>
        <button class="btn btn-outline" onclick="window.location.reload()"><i class="fas fa-sync-alt"></i> Refresh</button>
        <a href="<?= base_url('exam') ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
</div>

<?php if(empty($monitoring)): ?>
    <div class="card">
        <div class="card-body" style="text-align:center;padding:50px;color:var(--muted)">
            <i class="fas fa-tasks" style="font-size:48px;opacity:0.3;margin-bottom:16px;display:block"></i>
            <h4 style="color:#fff;margin-bottom:8px">Belum Ada Mapel Tertaut Quiz Moodle</h4>
            <p>Silakan tautkan mata pelajaran ke Quiz Moodle pada menu <strong>Manajemen Ujian &rsaquo; Mapel</strong>.</p>
            <a href="<?= base_url('exam/subjects/'.$exam['id']) ?>" class="btn btn-primary" style="margin-top:16px">
                <i class="fas fa-link"></i> Kelola Mapel
            </a>
        </div>
    </div>
<?php else: ?>
    <?php if(($exam['status'] ?? '') === 'selesai'): ?>
        <div style="background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.3);border-radius:12px;padding:14px 18px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
            <div style="display:flex;align-items:center;gap:12px">
                <div style="width:38px;height:38px;border-radius:50%;background:rgba(59,130,246,0.2);display:flex;align-items:center;justify-content:center;color:#60a5fa;font-size:16px">
                    <i class="fas fa-flag-checkered"></i>
                </div>
                <div>
                    <h5 style="color:#fff;margin:0 0 4px;font-size:14px;font-weight:700">Paket Ujian Ini Berstatus: SELESAI</h5>
                    <p style="color:#93c5fd;margin:0;font-size:12px">Sesi ujian telah berakhir. Rekap nilai dapat diunduh, atau Anda dapat mereset riwayat aktivitas jika kuis ini ingin digunakan kembali.</p>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:8px">
                <a href="<?= base_url('grade/summary/' . $exam['id']) ?>" class="btn btn-sm btn-primary">
                    <i class="fas fa-file-excel"></i> Rekap Nilai Gabungan
                </a>
                <?php if(!empty($recentViolations)): ?>
                    <button type="button" onclick="openResetLogsModal()" class="btn btn-sm btn-outline" style="color:#f87171;border-color:rgba(239,68,68,0.4)">
                        <i class="fas fa-trash-alt"></i> Bersihkan Log Pelanggaran
                    </button>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Ringkasan global pengerjaan & Kiosk Anti-Cheat -->
    <?php
        $totalGlobal   = array_sum(array_column($monitoring, 'total'));
        $selesaiGlobal = array_sum(array_column($monitoring, 'selesai'));
        $belumGlobal   = array_sum(array_column($monitoring, 'belum'));
        $pctGlobal     = $totalGlobal > 0 ? round(($selesaiGlobal / $totalGlobal) * 100) : 0;
    ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:20px">
        <div class="stat-card">
            <div class="stat-label">Total Pengerjaan</div>
            <div class="stat-value"><?= $totalGlobal ?></div>
            <i class="stat-icon fas fa-users"></i>
        </div>
        <div class="stat-card" style="--accent-c:var(--success)">
            <div class="stat-label" style="color:var(--success)">Sudah Selesai</div>
            <div class="stat-value" style="color:var(--success)"><?= $selesaiGlobal ?></div>
            <i class="stat-icon fas fa-check-circle" style="color:var(--success)"></i>
        </div>
        <div class="stat-card">
            <div class="stat-label" style="color:var(--warning)">Sedang Mengerjakan</div>
            <div class="stat-value" style="color:var(--warning)"><?= $belumGlobal ?></div>
            <i class="stat-icon fas fa-pen" style="color:var(--warning)"></i>
        </div>
        <div class="stat-card">
            <div class="stat-label">Penyelesaian Global</div>
            <div class="stat-value" style="color:var(--accent)"><?= $pctGlobal ?>%</div>
            <i class="stat-icon fas fa-chart-pie"></i>
        </div>
    </div>

    <!-- Kiosk Anti-Cheat Live Stats & Proctor PIN -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:20px">
        <div class="stat-card" style="border:1px solid rgba(239,68,68,0.3);background:rgba(239,68,68,0.03)">
            <div class="stat-label" style="color:#f87171">Pelanggaran Tab/Aplikasi</div>
            <div class="stat-value" style="color:#ef4444"><?= $totalViolations ?></div>
            <i class="stat-icon fas fa-exclamation-triangle" style="color:#ef4444"></i>
        </div>
        <div class="stat-card" style="border:1px solid rgba(239,68,68,0.4);background:rgba(239,68,68,0.06)">
            <div class="stat-label" style="color:#f87171">Siswa Terkunci Saat Ini</div>
            <div class="stat-value" style="color:#ef4444"><?= $totalLocked ?></div>
            <i class="stat-icon fas fa-lock" style="color:#ef4444"></i>
        </div>
        <div class="stat-card" style="border:1px solid rgba(239,68,68,<?= !empty($totalMultiDevice) ? '0.7' : '0.25' ?>);background:rgba(239,68,68,<?= !empty($totalMultiDevice) ? '0.12' : '0.03' ?>)">
            <div class="stat-label" style="color:#fca5a5">Login Ganda (2 Perangkat)</div>
            <div class="stat-value" style="color:#ef4444"><?= (int)($totalMultiDevice ?? 0) ?></div>
            <i class="stat-icon fas fa-user-secret" style="color:#ef4444"></i>
        </div>
        <div class="stat-card" style="border:1px solid rgba(56,189,248,0.3);background:rgba(56,189,248,0.03)">
            <div class="stat-label" style="color:#38bdf8">Dibuka Kembali Pengawas</div>
            <div class="stat-value" style="color:#38bdf8"><?= $totalUnlocked ?></div>
            <i class="stat-icon fas fa-unlock-alt" style="color:#38bdf8"></i>
        </div>
        <div class="stat-card" style="border:1px solid rgba(16,185,129,0.4);background:rgba(16,185,129,0.05);position:relative">
            <div style="display:flex;justify-content:space-between;align-items:center">
                <div class="stat-label" style="color:#10b981;margin-bottom:0">PIN Pengawas (Buka Kunci)</div>
                <button type="button" onclick="openProctorPinModal()" class="btn btn-sm" style="padding:2px 8px;font-size:11px;background:rgba(16,185,129,0.2);color:#10b981;border:1px solid rgba(16,185,129,0.4);border-radius:6px;cursor:pointer">
                    <i class="fas fa-edit"></i> Ubah PIN
                </button>
            </div>
            <div class="stat-value" style="color:#10b981;font-family:'Courier New',monospace;letter-spacing:2px;font-size:24px;margin-top:6px">
                <?= esc($proctorPin) ?>
            </div>
            <i class="stat-icon fas fa-key" style="color:#10b981"></i>
        </div>
    </div>

    <!-- Dropdown Filter Pemilih Mapel -->
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:12px 18px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
        <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
            <span style="font-size:13px;font-weight:600;color:var(--text);display:flex;align-items:center;gap:6px">
                <i class="fas fa-book-open" style="color:var(--accent)"></i> Tampilkan Mapel:
            </span>
            <div style="position:relative">
                <select id="filterSubjectDropdown" onchange="changeSubjectFilter(this.value)" style="background:var(--surface2, #1e293b);border:1px solid var(--border);border-radius:8px;padding:8px 14px;color:#fff;font-size:13px;font-weight:600;outline:none;cursor:pointer;min-width:240px">
                    <option value="all">📚 Tampilkan Semua Mapel (<?= count($monitoring) ?> Mapel)</option>
                    <?php foreach($monitoring as $m_opt): ?>
                        <?php $s_opt = $m_opt['subject']; ?>
                        <option value="<?= $s_opt['id'] ?>">
                            <?= esc($s_opt['nama_mapel']) ?> (Kelas: <?= esc($s_opt['kelas']) ?> &bull; Quiz #<?= $s_opt['moodle_quiz_id'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div style="font-size:12px;color:var(--muted);display:flex;align-items:center;gap:6px">
            <i class="fas fa-check-circle" style="color:var(--success)"></i>
            <span>Pilihan tersimpan otomatis saat auto-refresh</span>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:24px" id="monitoringSubjectsContainer">
        <?php foreach($monitoring as $m): ?>
            <?php
                $sub     = $m['subject'];
                $total   = $m['total'];
                $selesai = $m['selesai'];
                $belum   = $m['belum'];
                $pct     = $total > 0 ? round(($selesai / $total) * 100) : 0;
                $barColor = $pct >= 80 ? 'var(--success)' : ($pct >= 40 ? 'var(--warning)' : 'var(--danger)');
            ?>
            <div class="card card-monitoring-subject" id="card-subject-<?= $sub['id'] ?>">
                <div class="card-header" style="background:var(--surface2);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px">
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <span style="font-weight:700;font-size:16px;color:#fff"><?= esc($sub['nama_mapel']) ?></span>
                        <span class="badge badge-draft">Kelas: <?= esc($sub['kelas']) ?></span>
                        <span class="badge badge-aktif">Quiz #<?= $sub['moodle_quiz_id'] ?></span>
                    </div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <a href="<?= base_url('grade/view/'.$exam['id'].'/'.$sub['id']) ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-chart-bar"></i> Rekap Nilai
                        </a>
                        <?php if(!empty($m['attempts'])): ?>
                            <button type="button" class="btn btn-sm btn-outline" style="color:#f87171;border-color:rgba(239,68,68,0.35);font-size:12px" onclick="confirmResetAttempts(<?= (int)$sub['moodle_quiz_id'] ?>, '<?= esc($sub['nama_mapel']) ?>')" title="Bersihkan pengerjaan/attempt siswa pada kuis ini (misal setelah gladi bersih)">
                                <i class="fas fa-undo"></i> Reset Pengerjaan
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Stats per mapel -->
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:18px">
                        <div style="background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:14px">
                            <div style="font-size:11px;color:var(--muted)">Memulai Ujian</div>
                            <div style="font-size:22px;font-weight:700;color:#fff;margin-top:4px"><?= $total ?></div>
                        </div>
                        <div style="background:rgba(16,185,129,0.08);border:1px solid rgba(16,185,129,0.25);border-radius:10px;padding:14px">
                            <div style="font-size:11px;color:var(--success)">Selesai (Submit)</div>
                            <div style="font-size:22px;font-weight:700;color:var(--success);margin-top:4px"><?= $selesai ?></div>
                        </div>
                        <div style="background:rgba(245,158,11,0.08);border:1px solid rgba(245,158,11,0.25);border-radius:10px;padding:14px">
                            <div style="font-size:11px;color:var(--warning)">Sedang Mengerjakan</div>
                            <div style="font-size:22px;font-weight:700;color:var(--warning);margin-top:4px"><?= $belum ?></div>
                        </div>
                    </div>

                    <!-- Progress Bar berwarna dinamis -->
                    <div style="margin-bottom:20px">
                        <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--muted);margin-bottom:6px">
                            <span>Tingkat Penyelesaian</span>
                            <span><strong><?= $pct ?>%</strong> (<?= $selesai ?> dari <?= $total ?> siswa)</span>
                        </div>
                        <div class="progress" style="height:10px">
                            <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $barColor ?>"></div>
                        </div>
                    </div>

                    <!-- Tabel attempts -->
                    <h6 style="color:var(--muted);font-size:11px;text-transform:uppercase;letter-spacing:.06em;margin-bottom:10px">Aktivitas Siswa di Moodle</h6>
                    <?php if(empty($m['attempts'])): ?>
                        <p style="color:var(--muted);font-size:13px;font-style:italic">Belum ada siswa yang memulai quiz ini di Moodle.</p>
                    <?php else: ?>
                        <!-- Toolbar: Filter Status + Search + Dropdown Page Size -->
                        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:14px;background:rgba(255,255,255,0.02);padding:10px 14px;border-radius:8px;border:1px solid rgba(255,255,255,0.05)">
                            <!-- Status filter buttons -->
                            <div style="display:flex;gap:6px;flex-wrap:wrap">
                                <button onclick="setTableFilter('<?= $sub['id'] ?>', 'all')" class="btn btn-sm btn-outline filter-btn-<?= $sub['id'] ?> active" data-filter="all">Semua (<?= $total ?>)</button>
                                <button onclick="setTableFilter('<?= $sub['id'] ?>', 'inprogress')" class="btn btn-sm btn-outline filter-btn-<?= $sub['id'] ?>" data-filter="inprogress" style="color:var(--warning);border-color:rgba(245,158,11,.3)">
                                    <i class="fas fa-spinner"></i> Mengerjakan (<?= $belum ?>)
                                </button>
                                <button onclick="setTableFilter('<?= $sub['id'] ?>', 'finished')" class="btn btn-sm btn-outline filter-btn-<?= $sub['id'] ?>" data-filter="finished" style="color:var(--success);border-color:rgba(16,185,129,.3)">
                                    <i class="fas fa-check"></i> Selesai (<?= $selesai ?>)
                                </button>
                            </div>

                            <!-- Search box & Page size selector -->
                            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                                <div style="position:relative">
                                    <i class="fas fa-search" style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:var(--muted);font-size:12px"></i>
                                    <input type="text" id="search-<?= $sub['id'] ?>" onkeyup="searchTable('<?= $sub['id'] ?>')" placeholder="Cari nama / NIS..." style="padding:6px 12px 6px 30px;background:var(--surface2, #1e293b);border:1px solid var(--border);border-radius:6px;color:#fff;font-size:12px;outline:none;width:180px">
                                </div>
                                <div style="display:flex;align-items:center;gap:6px">
                                    <span style="font-size:12px;color:var(--muted)">Tampil:</span>
                                    <select id="pagesize-<?= $sub['id'] ?>" onchange="changePageSize('<?= $sub['id'] ?>', this.value)" style="padding:6px 10px;background:var(--surface2, #1e293b);border:1px solid var(--border);border-radius:6px;color:#fff;font-size:12px;outline:none;cursor:pointer">
                                        <option value="10" selected>10 baris</option>
                                        <option value="25">25 baris</option>
                                        <option value="50">50 baris</option>
                                        <option value="all">Semua Siswa</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="table-wrap">
                            <table id="table-<?= $sub['id'] ?>">
                                <thead>
                                    <tr>
                                        <th>Nama Siswa</th>
                                        <th>Username</th>
                                        <th>Status Quiz</th>
                                        <th>Status Kiosk</th>
                                        <th>Waktu Mulai</th>
                                        <th>Waktu Selesai</th>
                                        <th>Nilai</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($m['attempts'] as $att): ?>
                                    <?php
                                        $uid = (int)$att['user_id'];
                                        $st  = $violationStats[$uid] ?? null;
                                    ?>
                                    <tr data-state="<?= esc($att['state']) ?>">
                                        <td><strong><?= esc($att['firstname'] . ' ' . $att['lastname']) ?></strong></td>
                                        <td>
                                            <code><?= esc($att['username']) ?></code>
                                            <?php if(!empty($att['idnumber'])): ?>
                                                <small style="color:var(--muted);margin-left:4px">(<?= esc($att['idnumber']) ?>)</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if($att['state'] === 'finished'): ?>
                                                <span class="badge badge-aktif"><i class="fas fa-check-circle" style="margin-right:4px"></i>Selesai</span>
                                            <?php elseif($att['state'] === 'inprogress'): ?>
                                                <div style="display:flex;flex-direction:column;gap:4px;align-items:flex-start">
                                                    <span class="badge" style="background:rgba(245,158,11,.15);color:var(--warning)"><i class="fas fa-spinner fa-spin" style="margin-right:4px"></i>Mengerjakan</span>
                                                    <button type="button" class="btn btn-sm" style="background:rgba(239,68,68,0.18);color:#fca5a5;border:1px solid rgba(239,68,68,0.4);padding:2px 7px;font-size:10.5px;font-weight:600;border-radius:6px;cursor:pointer" onclick="forceFinishStudent(<?= (int)$att['attempt_id'] ?>, '<?= esc($att['firstname'] . ' ' . $att['lastname']) ?>', this)" title="Paksa selesai jika perangkat siswa mati / lupa klik selesai">
                                                        <i class="fas fa-flag-checkered"></i> Paksa Selesai
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <span class="badge badge-draft"><?= esc(ucfirst($att['state'])) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(!empty($st) && !empty($st['is_locked'])): ?>
                                                <div style="display:flex;flex-direction:column;gap:4px;align-items:flex-start">
                                                    <span class="badge" style="background:#ef4444;color:#fff;font-weight:700;box-shadow:0 0 10px rgba(239,68,68,0.6)">
                                                        <i class="fas fa-lock"></i> TERKUNCI (3x)
                                                    </span>
                                                    <button type="button" class="btn btn-sm" style="background:#10b981;color:#fff;border:none;padding:3px 8px;font-size:11px;font-weight:600;border-radius:6px;cursor:pointer" onclick="remoteUnlockStudent(<?= (int)$sub['moodle_quiz_id'] ?>, <?= $uid ?>, '<?= esc($att['firstname'] . ' ' . $att['lastname']) ?>')">
                                                        <i class="fas fa-key"></i> Buka Kunci
                                                    </button>
                                                </div>
                                            <?php elseif(!empty($st) && !empty($st['is_unlocked'])): ?>
                                                <span class="badge" style="background:rgba(56,189,248,.18);color:#38bdf8">
                                                    <i class="fas fa-unlock"></i> Dibuka Proktor (2/3)
                                                </span>
                                            <?php elseif(!empty($st) && !empty($st['total_violations'])): ?>
                                                <span class="badge" style="background:rgba(245,158,11,.18);color:#f59e0b">
                                                    <i class="fas fa-exclamation-triangle"></i> <?= $st['total_violations'] ?>x Peringatan
                                                </span>
                                            <?php else: ?>
                                                <span class="badge" style="background:rgba(16,185,129,.15);color:#10b981">
                                                    <i class="fas fa-shield-alt"></i> Aman (0)
                                                </span>
                                            <?php endif; ?>
                                            <?php if(!empty($st['has_multi_device'])): ?>
                                                <div style="margin-top:4px">
                                                    <span class="badge" style="background:#dc2626;color:#fff;font-weight:700;box-shadow:0 0 8px rgba(220,38,38,0.6)" title="<?= esc($st['multi_device_reason'] ?? '') ?>">
                                                        <i class="fas fa-user-secret"></i> LOGIN GANDA (2 Perangkat)
                                                    </span>
                                                    <small style="color:#fca5a5;display:block;margin-top:2px;font-size:10px;line-height:1.3">
                                                        <?= esc($st['multi_device_reason'] ?? '') ?>
                                                    </small>
                                                </div>
                                            <?php endif; ?>
                                            <?php if(!empty($st['last_device'])): ?>
                                                <small style="color:var(--muted);display:block;margin-top:2px;font-size:10px">
                                                    <?= esc($st['last_device']) ?>
                                                </small>
                                            <?php endif; ?>
                                        </td>
                                        <td><small><?= $att['timestart'] ? date('H:i:s', $att['timestart']) : '-' ?></small></td>
                                        <td>
                                            <?php if($att['timefinish']): ?>
                                                <small style="color:var(--success)"><?= date('H:i:s', $att['timefinish']) ?></small>
                                            <?php else: ?>
                                                <small style="color:var(--muted)">Belum selesai</small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(isset($att['sumgrades']) && $att['sumgrades'] !== null): ?>
                                                <strong style="color:var(--accent)"><?= round($att['sumgrades'], 1) ?></strong>
                                                <?php if(!empty($att['maxgrade'])): ?>
                                                    <small style="color:var(--muted)">/ <?= round($att['maxgrade'], 0) ?></small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span style="color:var(--muted)">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Footer -->
                        <div id="pagination-wrapper-<?= $sub['id'] ?>" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-top:14px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.06)">
                            <div id="pageinfo-<?= $sub['id'] ?>" style="font-size:12px;color:var(--muted)">
                                Menampilkan 1 - 10 dari <?= $total ?> siswa
                            </div>
                            <div id="pagenav-<?= $sub['id'] ?>" style="display:flex;align-items:center;gap:4px;flex-wrap:wrap">
                                <!-- Tombol halaman di-render otomatis oleh JS -->
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Real-time Violation Audit Log Card -->
    <div class="card" style="margin-top:24px;border:1px solid rgba(239,68,68,0.3)">
        <div class="card-header" style="background:rgba(239,68,68,0.06);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
            <div>
                <span class="card-title" style="color:#f87171">
                    <i class="fas fa-history" style="margin-right:6px"></i> Log Audit Pelanggaran Kiosk Real-Time (Tab-Switch)
                </span>
                <span class="badge badge-draft" style="margin-left:8px"><?= count($recentViolations) ?> Aktivitas Terakhir</span>
            </div>
            <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap">
                <!-- Filter Waktu: Hari Ini Saja vs Semua Riwayat -->
                <div style="display:flex;align-items:center;gap:6px">
                    <span style="font-size:11px;color:var(--muted)">Waktu:</span>
                    <select id="timefilter-violations" onchange="changeTimeFilterViolations(this.value)" style="padding:4px 8px;background:var(--surface2, #1e293b);border:1px solid var(--border);border-radius:6px;color:#fff;font-size:11px;outline:none;cursor:pointer">
                        <option value="today">Hari Ini</option>
                        <option value="all" selected>Semua Riwayat</option>
                    </select>
                </div>

                <?php if(count($recentViolations) > 10): ?>
                    <div style="display:flex;align-items:center;gap:6px">
                        <span style="font-size:11px;color:var(--muted)">Tampil:</span>
                        <select id="pagesize-violations" onchange="changePageSize('violations', this.value)" style="padding:4px 8px;background:var(--surface2, #1e293b);border:1px solid var(--border);border-radius:6px;color:#fff;font-size:11px;outline:none;cursor:pointer">
                            <option value="10" selected>10 baris</option>
                            <option value="25">25 baris</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                <?php endif; ?>

                <div style="font-size:12px;color:var(--muted)">
                    PIN Buka Kunci: <strong style="color:#10b981;font-family:monospace;letter-spacing:1px"><?= esc($proctorPin) ?></strong>
                </div>

                <?php if(!empty($recentViolations)): ?>
                    <button type="button" onclick="openResetLogsModal()" class="btn btn-sm btn-outline" style="color:#f87171;border-color:rgba(239,68,68,0.4);font-size:11px;padding:3px 8px" title="Hapus seluruh riwayat log pelanggaran untuk ujian ini">
                        <i class="fas fa-trash-alt"></i> Bersihkan Log
                    </button>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body">
            <?php if(empty($recentViolations)): ?>
                <div style="text-align:center;padding:30px;color:var(--muted)">
                    <i class="fas fa-shield-alt" style="font-size:36px;color:#10b981;opacity:0.4;margin-bottom:10px;display:block"></i>
                    Belum ada pelanggaran tab atau aplikasi yang tercatat pada sesi ujian ini.
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table id="table-violations">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Siswa</th>
                                <th>Username</th>
                                <th>Mapel / Quiz</th>
                                <th>Kejadian</th>
                                <th>Detail Pelanggaran</th>
                                <th>Perangkat</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recentViolations as $v): ?>
                            <tr data-date="<?= date('Y-m-d', $v['timecreated']) ?>">
                                <td><small style="color:var(--muted)"><?= date('H:i:s (d/m)', $v['timecreated']) ?></small></td>
                                <td><strong><?= esc($v['firstname'] . ' ' . $v['lastname']) ?></strong></td>
                                <td><code><?= esc($v['username']) ?></code></td>
                                <td><small><?= esc($v['quiz_name'] ?: 'Quiz #' . $v['quizid']) ?></small></td>
                                <td>
                                    <?php if($v['action'] === 'locked'): ?>
                                        <span class="badge" style="background:#ef4444;color:#fff;font-weight:700">
                                            <i class="fas fa-lock"></i> TERKUNCI (3x)
                                        </span>
                                    <?php elseif($v['action'] === 'unlocked'): ?>
                                        <span class="badge" style="background:#0284c7;color:#fff;font-weight:700">
                                            <i class="fas fa-unlock"></i> DIBUKA PENGAWAS
                                        </span>
                                    <?php elseif($v['action'] === 'warning_2'): ?>
                                        <span class="badge" style="background:rgba(245,158,11,0.2);color:#f59e0b">
                                            Peringatan 2/3
                                        </span>
                                    <?php else: ?>
                                        <span class="badge" style="background:rgba(245,158,11,0.15);color:#fbbf24">
                                            Peringatan 1/3
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><small><?= esc($v['reason']) ?></small></td>
                                <td>
                                    <span class="badge badge-draft" style="font-size:11px">
                                        <?= strpos($v['device_type'] ?? '', 'HP') !== false ? '📱 ' : '💻 ' ?><?= esc($v['device_type'] ?? '-') ?>
                                    </span>
                                </td>
                                <td><small style="color:var(--muted)"><?= esc($v['ip_address']) ?></small></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination Footer for Violations Log -->
                <div id="pagination-wrapper-violations" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-top:14px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.06)">
                    <div id="pageinfo-violations" style="font-size:12px;color:var(--muted)"></div>
                    <div id="pagenav-violations" style="display:flex;align-items:center;gap:4px;flex-wrap:wrap"></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<script>
// ─── Auto-refresh dengan countdown ───────────────────────────────────────────
var refreshTimer = null;
var countdownTimer = null;
var remaining = 0;

function startRefresh(seconds) {
    clearInterval(refreshTimer);
    clearInterval(countdownTimer);
    var cd = document.getElementById('refreshCountdown');
    var icon = document.getElementById('refreshIcon');

    if (seconds === 0) {
        cd.textContent = '';
        icon.classList.remove('fa-spin');
        return;
    }

    icon.classList.add('fa-spin');
    remaining = seconds;

    countdownTimer = setInterval(function() {
        remaining--;
        cd.textContent = 'Refresh dalam ' + remaining + 's';
        if (remaining <= 0) {
            clearInterval(countdownTimer);
            window.location.reload();
        }
    }, 1000);
}

document.getElementById('refreshInterval').addEventListener('change', function() {
    startRefresh(parseInt(this.value));
});
// Default: 30 detik
startRefresh(30);

// ─── Dropdown Filter Mapel (Subject Filter) ──────────────────────────────────
function changeSubjectFilter(subjectId) {
    sessionStorage.setItem('monitoring_selected_subject_<?= $exam['id'] ?>', subjectId);
    var cards = document.querySelectorAll('.card-monitoring-subject');
    cards.forEach(function(card) {
        if (subjectId === 'all' || card.id === 'card-subject-' + subjectId) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
}

// ─── Engine Paginasi & Pencarian Tabel Monitoring Siswa ──────────────────────
var monitoringTables = {};

function initMonitoringTable(quizId) {
    var table = document.getElementById('table-' + quizId);
    if (!table) return;

    var rows = Array.from(table.querySelectorAll('tbody tr'));
    
    // Check if preferences already exist in sessionStorage
    var savedPageSize = sessionStorage.getItem('monitoring_pagesize_' + quizId) || '10';
    var savedFilterState = sessionStorage.getItem('monitoring_filterstate_' + quizId) || 'all';
    var savedTimeFilter = sessionStorage.getItem('monitoring_timefilter_' + quizId) || 'all';

    monitoringTables[quizId] = {
        rows: rows,
        currentPage: 1,
        pageSize: savedPageSize === 'all' ? 'all' : parseInt(savedPageSize),
        filterState: savedFilterState,
        timeFilter: savedTimeFilter,
        searchQuery: ''
    };

    var psSelect = document.getElementById('pagesize-' + quizId);
    if (psSelect) psSelect.value = savedPageSize;

    if (quizId === 'violations') {
        var tfSelect = document.getElementById('timefilter-violations');
        if (tfSelect) tfSelect.value = savedTimeFilter;
    }

    updateFilterButtons(quizId, savedFilterState);
    renderMonitoringTable(quizId);
}

function renderMonitoringTable(quizId) {
    var state = monitoringTables[quizId];
    if (!state) return;

    // Filter baris berdasarkan state status, rentang waktu, dan search query
    var filteredRows = state.rows.filter(function(row) {
        var rowState = row.getAttribute('data-state');
        var stateMatch = (!rowState || state.filterState === 'all' || rowState === state.filterState);
        
        var dateMatch = true;
        if (quizId === 'violations' && state.timeFilter === 'today') {
            var rowDate = row.getAttribute('data-date');
            var todayStr = '<?= date('Y-m-d') ?>';
            dateMatch = (rowDate === todayStr);
        }

        var queryMatch = true;
        if (state.searchQuery) {
            var text = row.innerText.toLowerCase();
            queryMatch = text.indexOf(state.searchQuery.toLowerCase()) !== -1;
        }

        return stateMatch && dateMatch && queryMatch;
    });

    var totalFiltered = filteredRows.length;
    var pageSize = state.pageSize === 'all' ? (totalFiltered || 1) : state.pageSize;
    var totalPages = Math.ceil(totalFiltered / pageSize);
    if (totalPages < 1) totalPages = 1;

    if (state.currentPage > totalPages) {
        state.currentPage = totalPages;
    }
    if (state.currentPage < 1) {
        state.currentPage = 1;
    }

    var startIndex = (state.currentPage - 1) * pageSize;
    var endIndex = state.pageSize === 'all' ? totalFiltered : Math.min(startIndex + pageSize, totalFiltered);

    // Sembunyikan semua baris terlebih dahulu
    state.rows.forEach(function(row) {
        row.style.display = 'none';
    });

    // Tampilkan hanya baris pada halaman aktif
    for (var i = startIndex; i < endIndex; i++) {
        if (filteredRows[i]) {
            filteredRows[i].style.display = '';
        }
    }

    // Info Halaman
    var infoEl = document.getElementById('pageinfo-' + quizId);
    if (infoEl) {
        if (totalFiltered === 0) {
            infoEl.innerHTML = '<span style="color:var(--muted)">Tidak ada data siswa yang sesuai filter/pencarian.</span>';
        } else {
            var isFiltered = (state.searchQuery || state.filterState !== 'all');
            var filterBadge = isFiltered ? ' <span class="badge badge-draft" style="font-size:10px">Disaring</span>' : '';
            infoEl.innerHTML = 'Menampilkan <strong>' + (startIndex + 1) + ' &ndash; ' + endIndex + '</strong> dari <strong>' + totalFiltered + '</strong> ' + (quizId === 'violations' ? 'aktivitas' : 'siswa') + filterBadge;
        }
    }

    // Tombol Navigasi Halaman
    var navEl = document.getElementById('pagenav-' + quizId);
    if (navEl) {
        if (totalPages <= 1 || state.pageSize === 'all') {
            navEl.innerHTML = '';
        } else {
            var html = '';
            
            // Prev button
            var prevDisabled = (state.currentPage <= 1);
            html += '<button type="button" class="btn btn-sm btn-outline" ' +
                    (prevDisabled ? 'disabled style="opacity:0.35;cursor:not-allowed;padding:4px 8px"' : 'onclick="goToPage(\'' + quizId + '\', ' + (state.currentPage - 1) + ')" style="padding:4px 8px"') +
                    '><i class="fas fa-chevron-left"></i> Prev</button>';

            // Page numbers
            var maxButtons = 5;
            var startP = Math.max(1, state.currentPage - 2);
            var endP = Math.min(totalPages, startP + maxButtons - 1);
            if (endP - startP < maxButtons - 1) {
                startP = Math.max(1, endP - maxButtons + 1);
            }

            if (startP > 1) {
                html += '<button type="button" class="btn btn-sm btn-outline" style="min-width:30px;padding:4px 6px" onclick="goToPage(\'' + quizId + '\', 1)">1</button>';
                if (startP > 2) html += '<span style="color:var(--muted);padding:0 2px">&hellip;</span>';
            }

            for (var p = startP; p <= endP; p++) {
                var isActive = (p === state.currentPage);
                html += '<button type="button" class="btn btn-sm ' + (isActive ? 'btn-primary' : 'btn-outline') + '" ' +
                        'style="min-width:30px;padding:4px 6px;font-weight:' + (isActive ? '700' : '400') + '" ' +
                        'onclick="goToPage(\'' + quizId + '\', ' + p + ')">' + p + '</button>';
            }

            if (endP < totalPages) {
                if (endP < totalPages - 1) html += '<span style="color:var(--muted);padding:0 2px">&hellip;</span>';
                html += '<button type="button" class="btn btn-sm btn-outline" style="min-width:30px;padding:4px 6px" onclick="goToPage(\'' + quizId + '\', ' + totalPages + ')">' + totalPages + '</button>';
            }

            // Next button
            var nextDisabled = (state.currentPage >= totalPages);
            html += '<button type="button" class="btn btn-sm btn-outline" ' +
                    (nextDisabled ? 'disabled style="opacity:0.35;cursor:not-allowed;padding:4px 8px"' : 'onclick="goToPage(\'' + quizId + '\', ' + (state.currentPage + 1) + ')" style="padding:4px 8px"') +
                    '>Next <i class="fas fa-chevron-right"></i></button>';

            navEl.innerHTML = html;
        }
    }
}

function goToPage(quizId, page) {
    if (monitoringTables[quizId]) {
        monitoringTables[quizId].currentPage = page;
        renderMonitoringTable(quizId);
    }
}

function changePageSize(quizId, size) {
    if (monitoringTables[quizId]) {
        sessionStorage.setItem('monitoring_pagesize_' + quizId, size);
        monitoringTables[quizId].pageSize = size === 'all' ? 'all' : parseInt(size);
        monitoringTables[quizId].currentPage = 1;
        renderMonitoringTable(quizId);
    }
}

function searchTable(quizId) {
    var input = document.getElementById('search-' + quizId);
    if (!input || !monitoringTables[quizId]) return;
    monitoringTables[quizId].searchQuery = input.value.trim();
    monitoringTables[quizId].currentPage = 1;
    renderMonitoringTable(quizId);
}

function updateFilterButtons(quizId, filter) {
    document.querySelectorAll('.filter-btn-' + quizId).forEach(function(btn) {
        var f = btn.getAttribute('data-filter');
        if (f === filter) {
            btn.classList.add('active');
            btn.style.opacity = '1';
            btn.style.fontWeight = '700';
        } else {
            btn.classList.remove('active');
            btn.style.opacity = '0.55';
            btn.style.fontWeight = '400';
        }
    });
}

function setTableFilter(quizId, filter) {
    if (!monitoringTables[quizId]) return;
    sessionStorage.setItem('monitoring_filterstate_' + quizId, filter);
    monitoringTables[quizId].filterState = filter;
    monitoringTables[quizId].currentPage = 1;
    updateFilterButtons(quizId, filter);
    renderMonitoringTable(quizId);
}

// Alias untuk backward compatibility
function filterTable(quizId, filter) {
    setTableFilter(quizId, filter);
}

// ─── Buka Kunci Siswa Jarak Jauh (Remote Unlock) ──────────────────────────────
function remoteUnlockStudent(quizId, userId, studentName) {
    if (!confirm('Apakah Anda yakin ingin membuka kunci ujian untuk siswa:\n' + studentName + '?\n\nSiswa akan diberikan 1 kesempatan toleransi terakhir.')) {
        return;
    }

    var formData = new FormData();
    formData.append('quiz_id', quizId);
    formData.append('user_id', userId);
    formData.append('student_name', studentName);

    fetch('<?= base_url('dashboard/remote-unlock/' . $exam['id']) ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data && data.success) {
            alert(data.message || 'Kunci ujian berhasil dibuka!');
            window.location.reload();
        } else {
            alert('Gagal: ' + ((data && data.message) ? data.message : 'Terjadi kesalahan sistem.'));
        }
    })
    .catch(function(err) {
        alert('Terjadi kesalahan jaringan saat membuka kunci ujian.');
    });
}

function openProctorPinModal() {
    var m = document.getElementById('modalProctorPin');
    if (m) m.style.display = 'flex';
}
function closeProctorPinModal() {
    var m = document.getElementById('modalProctorPin');
    if (m) m.style.display = 'none';
}

function changeTimeFilterViolations(timeRange) {
    if (monitoringTables['violations']) {
        sessionStorage.setItem('monitoring_timefilter_violations', timeRange);
        monitoringTables['violations'].timeFilter = timeRange;
        monitoringTables['violations'].currentPage = 1;
        renderMonitoringTable('violations');
    }
}

function openResetLogsModal() {
    var m = document.getElementById('modalResetLogs');
    if (m) m.style.display = 'flex';
}
function closeResetLogsModal() {
    var m = document.getElementById('modalResetLogs');
    if (m) m.style.display = 'none';
}

function confirmResetAttempts(quizId, subjectName) {
    var form = document.getElementById('formResetAttempts');
    var label = document.getElementById('resetAttemptSubjectName');
    if (form) form.action = '<?= base_url('dashboard/reset-quiz-attempts/' . $exam['id']) ?>/' + quizId;
    if (label) label.textContent = subjectName + ' (Quiz #' + quizId + ')';
    var m = document.getElementById('modalResetAttempts');
    if (m) m.style.display = 'flex';
}
function closeResetAttemptsModal() {
    var m = document.getElementById('modalResetAttempts');
    if (m) m.style.display = 'none';
}

// ─── Paksa Selesai Attempt (Force Finish) ────────────────────────────────────
function forceFinishStudent(attemptId, studentName, btnEl) {
    if (!confirm('Paksa selesaikan ujian untuk ' + studentName + '?\n\nJawaban yang sudah tersimpan di Moodle akan langsung dikumpulkan dan dinilai.')) {
        return;
    }
    var origHtml = btnEl ? btnEl.innerHTML : '';
    if (btnEl) {
        btnEl.disabled = true;
        btnEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    }
    var fd = new FormData();
    fd.append('attempt_id', attemptId);
    fd.append('student_name', studentName);
    fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

    fetch('<?= base_url('dashboard/force-finish/' . $exam['id']) ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: fd
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        if (data && data.success) {
            if (typeof showToast === 'function') showToast(data.message, 'success');
            setTimeout(function() { window.location.reload(); }, 800);
        } else {
            alert((data && data.message) ? data.message : 'Gagal memaksa selesai ujian.');
            if (btnEl) { btnEl.disabled = false; btnEl.innerHTML = origHtml; }
        }
    })
    .catch(function() {
        alert('Terjadi kesalahan jaringan saat memproses Paksa Selesai.');
        if (btnEl) { btnEl.disabled = false; btnEl.innerHTML = origHtml; }
    });
}

// ─── Notifikasi Suara untuk Siswa Terkunci ───────────────────────────────────
function updateSoundAlertUI() {
    var enabled = (localStorage.getItem('cbt_monitor_sound') !== 'false');
    var icon = document.getElementById('soundAlertIcon');
    var txt  = document.getElementById('soundAlertText');
    var btn  = document.getElementById('btnSoundAlert');
    if (icon) icon.className = enabled ? 'fas fa-volume-up' : 'fas fa-volume-mute';
    if (txt)  txt.textContent = enabled ? 'Suara Alert: ON' : 'Suara Alert: OFF';
    if (btn)  btn.style.color = enabled ? '#10b981' : 'var(--muted)';
}
function toggleMonitorSound() {
    var cur = (localStorage.getItem('cbt_monitor_sound') !== 'false');
    localStorage.setItem('cbt_monitor_sound', cur ? 'false' : 'true');
    updateSoundAlertUI();
    if (!cur) playLockedAlertChime();
}
function playLockedAlertChime() {
    try {
        var AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;
        var ctx = new AudioCtx();
        [660, 880].forEach(function(freq, i) {
            var osc = ctx.createOscillator();
            var gain = ctx.createGain();
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.type = 'sine';
            var start = ctx.currentTime + (i * 0.14);
            osc.frequency.setValueAtTime(freq, start);
            gain.gain.setValueAtTime(0.18, start);
            gain.gain.exponentialRampToValueAtTime(0.001, start + 0.22);
            osc.start(start);
            osc.stop(start + 0.22);
        });
    } catch (e) {}
}

// Inisialisasi semua tabel saat DOM siap
document.addEventListener('DOMContentLoaded', function() {
    // 1. Pulihkan filter dropdown mapel jika sebelumnya sudah dipilih
    var savedSubject = sessionStorage.getItem('monitoring_selected_subject_<?= $exam['id'] ?>');
    var subjectDropdown = document.getElementById('filterSubjectDropdown');
    if (savedSubject && subjectDropdown) {
        if (subjectDropdown.querySelector('option[value="' + savedSubject + '"]')) {
            subjectDropdown.value = savedSubject;
            changeSubjectFilter(savedSubject);
        }
    }

    // 2. Inisialisasi paginasi pada masing-masing tabel mapel
    <?php foreach($monitoring as $m_init): ?>
        <?php if(!empty($m_init['attempts'])): ?>
            initMonitoringTable('<?= $m_init['subject']['id'] ?>');
        <?php endif; ?>
    <?php endforeach; ?>

    // 3. Inisialisasi paginasi pada tabel log audit jika ada data
    <?php if(!empty($recentViolations)): ?>
        initMonitoringTable('violations');
    <?php endif; ?>

    // 4. Inisialisasi status suara alert & bunyikan jika ada siswa terkunci atau login ganda
    updateSoundAlertUI();
    var lockedCount      = <?= (int)($totalLocked ?? 0) ?>;
    var multiDeviceCount = <?= (int)($totalMultiDevice ?? 0) ?>;
    if ((lockedCount > 0 || multiDeviceCount > 0) && localStorage.getItem('cbt_monitor_sound') !== 'false') {
        playLockedAlertChime();
    }
});
</script>

<!-- Modal Ubah PIN Pengawas -->
<div id="modalProctorPin" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.65);z-index:99999;align-items:center;justify-content:center;padding:16px">
    <div style="background:var(--card-bg, #1e293b);border:1px solid var(--border, #334155);border-radius:14px;padding:24px;max-width:420px;width:100%;box-shadow:0 20px 50px rgba(0,0,0,0.6)">
        <h4 style="margin:0 0 10px;color:#fff;display:flex;align-items:center;gap:8px;font-size:17px">
            <i class="fas fa-key" style="color:#10b981"></i> Ubah PIN Buka Kunci Pengawas
        </h4>
        <p style="color:var(--muted, #94a3b8);font-size:13px;margin:0 0 18px;line-height:1.5">
            PIN ini digunakan oleh Pengawas Ruangan untuk membuka lembar ujian siswa yang terkunci akibat membuka tab/aplikasi lain. Berbeda dengan token soal.
        </p>
        <form action="<?= base_url('token/save-proctor-pin/'.$exam['id']) ?>" method="POST">
            <?= csrf_field() ?>
            <div class="form-group" style="margin-bottom:18px">
                <label style="display:block;font-size:12px;font-weight:600;color:var(--muted);margin-bottom:6px">PIN Pengawas Baru (Min. 4 Karakter)</label>
                <input type="text" name="proctor_pin" value="<?= esc($proctorPin) ?>" class="form-control" style="font-family:'Courier New',monospace;font-weight:700;letter-spacing:2px;text-transform:uppercase;font-size:16px" required autofocus>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" onclick="closeProctorPinModal()" class="btn btn-sm btn-outline">Batal</button>
                <button type="submit" class="btn btn-sm btn-success" style="background:#10b981;border:none"><i class="fas fa-save"></i> Simpan PIN Baru</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reset Log Pelanggaran Kiosk -->
<div id="modalResetLogs" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.65);z-index:99999;align-items:center;justify-content:center;padding:16px">
    <div style="background:var(--card-bg, #1e293b);border:1px solid rgba(239,68,68,0.4);border-radius:14px;padding:24px;max-width:440px;width:100%;box-shadow:0 20px 50px rgba(0,0,0,0.7)">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
            <div style="width:40px;height:40px;border-radius:50%;background:rgba(239,68,68,0.15);display:flex;align-items:center;justify-content:center;color:#ef4444;font-size:18px">
                <i class="fas fa-trash-alt"></i>
            </div>
            <div>
                <h4 style="margin:0;color:#fff;font-size:16px;font-weight:700">Bersihkan Log Pelanggaran</h4>
                <small style="color:var(--muted)">Paket: <?= esc($exam['nama_ujian']) ?></small>
            </div>
        </div>
        <p style="color:var(--muted, #94a3b8);font-size:13px;margin:0 0 18px;line-height:1.5">
            Apakah Anda yakin ingin <strong style="color:#f87171">menghapus seluruh log audit pelanggaran</strong> pada ujian ini?<br><br>
            Tindakan ini akan mengosongkan riwayat perpindahan tab dan mereset status peringatan siswa kembali ke <strong style="color:#10b981">Aman (0/3)</strong>. Data yang dihapus tidak dapat dikembalikan.
        </p>
        <form action="<?= base_url('dashboard/reset-violations/' . $exam['id']) ?>" method="POST">
            <?= csrf_field() ?>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" onclick="closeResetLogsModal()" class="btn btn-sm btn-outline">Batal</button>
                <button type="submit" class="btn btn-sm" style="background:#ef4444;color:#fff;border:none;padding:6px 14px;font-weight:600">
                    <i class="fas fa-trash-alt"></i> Ya, Bersihkan Seluruh Log
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Reset Pengerjaan Kuis di Moodle -->
<div id="modalResetAttempts" style="display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.65);z-index:99999;align-items:center;justify-content:center;padding:16px">
    <div style="background:var(--card-bg, #1e293b);border:1px solid rgba(245,158,11,0.4);border-radius:14px;padding:24px;max-width:460px;width:100%;box-shadow:0 20px 50px rgba(0,0,0,0.7)">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
            <div style="width:40px;height:40px;border-radius:50%;background:rgba(245,158,11,0.15);display:flex;align-items:center;justify-content:center;color:#f59e0b;font-size:18px">
                <i class="fas fa-undo"></i>
            </div>
            <div>
                <h4 style="margin:0;color:#fff;font-size:16px;font-weight:700">Reset Pengerjaan Siswa di Moodle</h4>
                <small id="resetAttemptSubjectName" style="color:#f59e0b;font-weight:600"></small>
            </div>
        </div>
        <p style="color:var(--muted, #94a3b8);font-size:13px;margin:0 0 18px;line-height:1.5">
            Fitur ini digunakan jika Anda telah melakukan <strong>gladi bersih / uji coba</strong> dan ingin membersihkan seluruh lembar jawaban & nilai siswa pada kuis Moodle ini agar kuis bersih kembali siap untuk ujian sesungguhnya.<br><br>
            <span style="color:#f87171;font-weight:600">Perhatian: Seluruh nilai dan jawaban peserta pada kuis ini di Moodle akan dihapus permanen.</span>
        </p>
        <form id="formResetAttempts" action="" method="POST">
            <?= csrf_field() ?>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" onclick="closeResetAttemptsModal()" class="btn btn-sm btn-outline">Batal</button>
                <button type="submit" class="btn btn-sm" style="background:#f59e0b;color:#000;border:none;font-weight:700;padding:6px 14px">
                    <i class="fas fa-undo"></i> Ya, Reset Pengerjaan Kuis
                </button>
            </div>
        </form>
    </div>
</div>

<?php echo view('layout/footer'); ?>
