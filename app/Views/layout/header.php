<?php
    $__settingModel = new \App\Models\SettingModel();
    $__schoolLogo   = $__settingModel->getVal('logo');
    $__hasLogo      = !empty($__schoolLogo) && file_exists(FCPATH . $__schoolLogo);
    $__logoUrl      = $__hasLogo ? base_url($__schoolLogo) . '?v=' . @filemtime(FCPATH . $__schoolLogo) : '';
    $__faviconUrl   = $__hasLogo ? $__logoUrl : base_url('favicon.ico');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= $title ?? 'CBT Admin' ?> &mdash; CBT Admin Panel</title>
<link rel="icon" href="<?= esc($__faviconUrl) ?>">
<link rel="shortcut icon" href="<?= esc($__faviconUrl) ?>">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>
(function(){
    var t = localStorage.getItem('cbt_admin_theme') || 'indigo';
    document.documentElement.setAttribute('data-cbt-theme', t);
})();
</script>
<style>
*{margin:0;padding:0;box-sizing:border-box}
:root{
    --sidebar:#0f172a;
    --sidebar-hover:#1e293b;
    --accent:#6366f1;
    --accent2:#8b5cf6;
    --bg:#0f172a;
    --surface:#1e293b;
    --surface2:#334155;
    --text:#e2e8f0;
    --heading:#ffffff;
    --muted:#94a3b8;
    --border:#334155;
    --success:#10b981;
    --warning:#f59e0b;
    --danger:#ef4444;
}
[data-cbt-theme="emerald"]{
    --sidebar:#051b14;
    --sidebar-hover:#0b2e23;
    --accent:#10b981;
    --accent2:#14b8a6;
    --bg:#061e17;
    --surface:#0c2b21;
    --surface2:#134032;
    --text:#e2f5ee;
    --heading:#ffffff;
    --muted:#86b8a6;
    --border:#174738;
}
[data-cbt-theme="ocean"]{
    --sidebar:#071324;
    --sidebar-hover:#0e2340;
    --accent:#0ea5e9;
    --accent2:#3b82f6;
    --bg:#08162a;
    --surface:#0e203a;
    --surface2:#173257;
    --text:#e0f2fe;
    --heading:#ffffff;
    --muted:#8bb1d6;
    --border:#1b3963;
}
[data-cbt-theme="sunset"]{
    --sidebar:#180d24;
    --sidebar-hover:#27163b;
    --accent:#f43f5e;
    --accent2:#f59e0b;
    --bg:#160b22;
    --surface:#231336;
    --surface2:#341e4f;
    --text:#f5e8ff;
    --heading:#ffffff;
    --muted:#b49ac9;
    --border:#3b2259;
}
[data-cbt-theme="light"]{
    --sidebar:#ffffff;
    --sidebar-hover:#f1f5f9;
    --accent:#4f46e5;
    --accent2:#7c3aed;
    --bg:#f1f5f9;
    --surface:#ffffff;
    --surface2:#e2e8f0;
    --text:#1e293b;
    --heading:#0f172a;
    --muted:#64748b;
    --border:#cbd5e1;
}
[data-cbt-theme="cream"]{
    --sidebar:#fffdf9;
    --sidebar-hover:#f3efe6;
    --accent:#0d9488;
    --accent2:#0284c7;
    --bg:#f7f4ec;
    --surface:#ffffff;
    --surface2:#ede8dc;
    --text:#292524;
    --heading:#1c1917;
    --muted:#78716c;
    --border:#dfd9cc;
}
[data-cbt-theme="light"] .brand-text h2,
[data-cbt-theme="light"] .topbar h1,
[data-cbt-theme="light"] .stat-value,
[data-cbt-theme="light"] .card-title,
[data-cbt-theme="light"] .user-name,
[data-cbt-theme="light"] .nav-item:hover,
[data-cbt-theme="light"] .topbar strong,
[data-cbt-theme="light"] h2,
[data-cbt-theme="light"] h3,
[data-cbt-theme="light"] h4,
[data-cbt-theme="light"] h5,
[data-cbt-theme="cream"] .brand-text h2,
[data-cbt-theme="cream"] .topbar h1,
[data-cbt-theme="cream"] .stat-value,
[data-cbt-theme="cream"] .card-title,
[data-cbt-theme="cream"] .user-name,
[data-cbt-theme="cream"] .nav-item:hover,
[data-cbt-theme="cream"] .topbar strong,
[data-cbt-theme="cream"] h2,
[data-cbt-theme="cream"] h3,
[data-cbt-theme="cream"] h4,
[data-cbt-theme="cream"] h5{color:var(--heading) !important}
[data-cbt-theme="light"] .card,
[data-cbt-theme="light"] .stat-card,
[data-cbt-theme="cream"] .card,
[data-cbt-theme="cream"] .stat-card{box-shadow:0 2px 10px rgba(15,23,42,0.05)}
[data-cbt-theme="light"] .form-control,
[data-cbt-theme="cream"] .form-control{background:#fff !important;color:var(--heading) !important;border-color:var(--border) !important}
[data-cbt-theme="light"] tbody td,
[data-cbt-theme="cream"] tbody td{border-bottom:1px solid var(--border)}
[data-cbt-theme="light"] tbody tr:hover,
[data-cbt-theme="cream"] tbody tr:hover{background:rgba(15,23,42,0.03)}
[data-cbt-theme="light"] .sidebar select,
[data-cbt-theme="cream"] .sidebar select{background:var(--surface2) !important;color:var(--heading) !important}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);display:flex;min-height:100vh;overflow-x:hidden}

/* Sidebar */
.sidebar{
    width:260px;
    background:var(--sidebar);
    border-right:1px solid var(--border);
    display:flex;
    flex-direction:column;
    position:fixed;
    height:100vh;
    z-index:100;
    transition:transform .25s ease-in-out;
}
.sidebar-brand{padding:20px;border-bottom:1px solid var(--border);display:flex;align-items:center;gap:12px}
.brand-icon{width:40px;height:40px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;color:#fff;flex-shrink:0}
.brand-text h2{font-size:15px;font-weight:700;color:#fff}
.brand-text p{font-size:11px;color:var(--muted);margin-top:1px}
.sidebar-nav{flex:1;padding:16px 12px;overflow-y:auto}
.nav-section{font-size:10px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;padding:8px 8px 4px;margin-top:8px}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;color:var(--muted);text-decoration:none;font-size:13.5px;font-weight:500;transition:all .15s;margin-bottom:2px}
.nav-item:hover,.nav-item.active{background:var(--sidebar-hover);color:#fff}
.nav-item.active{background:rgba(99,102,241,.15);color:var(--accent)}
.nav-item .icon{width:18px;text-align:center;font-size:14px}
.sidebar-footer{padding:16px 20px;border-top:1px solid var(--border)}
.user-info{display:flex;align-items:center;gap:10px}
.avatar{width:36px;height:36px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:14px;color:#fff;font-weight:600;flex-shrink:0}
.user-name{font-size:13px;font-weight:600;color:#fff}
.user-role{font-size:11px;color:var(--muted)}
.logout-btn{margin-left:auto;background:none;border:none;color:var(--muted);cursor:pointer;padding:6px;border-radius:6px;transition:.15s}
.logout-btn:hover{color:var(--danger);background:rgba(239,68,68,.1)}

/* Mobile Backdrop */
.sidebar-backdrop{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.6);
    backdrop-filter:blur(3px);
    z-index:90;
    transition:opacity .25s ease;
}

/* Main Content Area */
.main{margin-left:260px;flex:1;display:flex;flex-direction:column;min-width:0;width:calc(100% - 260px)}
.topbar{height:60px;background:var(--sidebar);border-bottom:1px solid var(--border);display:flex;align-items:center;padding:0 24px;gap:16px;position:sticky;top:0;z-index:80}
.topbar h1{font-size:16px;font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.topbar-actions{margin-left:auto;display:flex;gap:8px;align-items:center}
.mobile-toggle{display:none;background:none;border:1px solid var(--border);color:var(--text);padding:8px 10px;border-radius:8px;cursor:pointer;font-size:14px}
.mobile-toggle:hover{background:var(--surface2)}
.content{padding:24px;flex:1}

/* Cards & Layout */
.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-bottom:24px}
.stat-card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:20px;position:relative;overflow:hidden}
.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--accent),var(--accent2))}
.stat-label{font-size:12px;color:var(--muted);font-weight:500;margin-bottom:8px}
.stat-value{font-size:26px;font-weight:700;color:#fff;line-height:1}
.stat-icon{position:absolute;right:16px;top:50%;transform:translateY(-50%);font-size:32px;opacity:.08;color:var(--accent)}
.card{background:var(--surface);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.card-header{padding:16px 20px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px}
.card-title{font-size:15px;font-weight:600;color:#fff}
.card-body{padding:20px}

/* Table */
.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;border-collapse:collapse;font-size:13.5px}
thead th{padding:10px 14px;text-align:left;font-size:11px;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;border-bottom:1px solid var(--border);white-space:nowrap}
tbody td{padding:11px 14px;border-bottom:1px solid rgba(255,255,255,.03);color:var(--text)}
tbody tr:hover{background:rgba(255,255,255,.02)}

/* Badges */
.badge{display:inline-flex;align-items:center;padding:3px 10px;border-radius:100px;font-size:11px;font-weight:600;white-space:nowrap}
.badge-draft{background:rgba(148,163,184,.15);color:var(--muted)}
.badge-aktif{background:rgba(16,185,129,.15);color:var(--success)}
.badge-selesai{background:rgba(99,102,241,.15);color:var(--accent)}
.badge-hadir{background:rgba(16,185,129,.15);color:var(--success)}
.badge-absen{background:rgba(239,68,68,.15);color:var(--danger)}

/* Buttons */
.btn{display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:500;font-family:'Inter',sans-serif;cursor:pointer;border:none;transition:all .15s;text-decoration:none;position:relative}
.btn-primary{background:linear-gradient(135deg,var(--accent),var(--accent2));color:#fff;box-shadow:0 2px 8px rgba(99,102,241,.25)}
.btn-primary:hover{transform:translateY(-1px);box-shadow:0 4px 12px rgba(99,102,241,.35)}
.btn-sm{padding:5px 10px;font-size:12px}
.btn-outline{background:transparent;border:1px solid var(--border);color:var(--text)}
.btn-outline:hover{background:var(--surface2)}
.btn-danger{background:rgba(239,68,68,.15);color:var(--danger);border:1px solid rgba(239,68,68,.2)}
.btn-danger:hover{background:rgba(239,68,68,.25)}
.btn-success{background:rgba(16,185,129,.15);color:var(--success);border:1px solid rgba(16,185,129,.2)}
.btn-warning{background:rgba(245,158,11,.15);color:var(--warning);border:1px solid rgba(245,158,11,.2)}

/* Button Loading State */
.btn.is-loading{
    pointer-events:none;
    opacity:0.75;
    cursor:not-allowed;
}

/* Forms */
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:13px;font-weight:500;color:var(--muted);margin-bottom:6px}
.form-control{width:100%;background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:9px 12px;color:var(--text);font-size:13.5px;font-family:'Inter',sans-serif;outline:none;transition:.15s}
.form-control:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(99,102,241,.1)}
.form-control option{background:var(--surface)}

/* Progress Bars */
.progress{height:8px;background:var(--surface2);border-radius:100px;overflow:hidden}
.progress-bar{height:100%;background:linear-gradient(90deg,var(--accent),var(--accent2));border-radius:100px;transition:width .5s ease}

/* Modern Floating Toast Notifications */
.toast-container{
    position:fixed;
    top:20px;
    right:20px;
    z-index:1100;
    display:flex;
    flex-direction:column;
    gap:10px;
    max-width:380px;
    width:calc(100% - 40px);
    pointer-events:none;
}
.toast-item{
    pointer-events:auto;
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:10px;
    padding:14px 16px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    display:flex;
    align-items:center;
    gap:12px;
    color:#fff;
    font-size:13px;
    transition:all .3s cubic-bezier(0.16, 1, 0.3, 1);
    transform:translateX(0);
    opacity:1;
}
.toast-item.hiding{
    opacity:0;
    transform:translateX(50px);
}
.toast-success{border-left:4px solid var(--success)}
.toast-danger{border-left:4px solid var(--danger)}
.toast-warning{border-left:4px solid var(--warning)}
.toast-icon{font-size:18px;flex-shrink:0}
.toast-text{flex:1;line-height:1.4}
.toast-close{background:none;border:none;color:var(--muted);cursor:pointer;padding:4px;font-size:14px;margin-left:auto}
.toast-close:hover{color:#fff}

/* Confirm Dialog Modal */
.confirm-overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.65);
    backdrop-filter:blur(4px);
    z-index:1200;
    align-items:center;
    justify-content:center;
    padding:16px;
}
.confirm-overlay.show{display:flex}
.confirm-box{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:14px;
    padding:24px;
    max-width:400px;
    width:100%;
    box-shadow:0 20px 60px rgba(0,0,0,.6);
    animation:modalPop .2s ease-out;
}
@keyframes modalPop{
    from{transform:scale(0.92);opacity:0}
    to{transform:scale(1);opacity:1}
}
.confirm-title{font-size:16px;font-weight:700;color:#fff;margin-bottom:8px;display:flex;align-items:center;gap:8px}
.confirm-msg{font-size:13.5px;color:var(--muted);margin-bottom:20px;line-height:1.5}
.confirm-actions{display:flex;gap:10px;justify-content:flex-end}

/* Responsive CSS for Tablet & Mobile */
@media (max-width: 768px){
    .sidebar{
        transform:translateX(-100%);
        z-index:200;
        box-shadow:0 0 30px rgba(0,0,0,0.8);
    }
    .sidebar.show{
        transform:translateX(0);
    }
    .sidebar-backdrop.show{
        display:block;
    }
    .main{
        margin-left:0;
        width:100%;
    }
    .mobile-toggle{
        display:inline-flex;
        align-items:center;
        justify-content:center;
    }
    .topbar{
        padding:0 16px;
    }
    .content{
        padding:16px;
    }
    .stats-grid{
        grid-template-columns:1fr;
    }
}

/* Custom Dropdown Menus */
.dropdown-menu-custom {
    display: none;
    position: fixed;
    background: #1e293b;
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 10px;
    box-shadow: 0 16px 36px rgba(0,0,0,0.65);
    min-width: 220px;
    z-index: 99999;
    padding: 6px 0;
    text-align: left;
    backdrop-filter: blur(12px);
    animation: fadeInDrop .15s ease-out;
}
.dropdown-menu-custom.show {
    display: block;
}
@keyframes fadeInDrop {
    from { opacity: 0; transform: translateY(-6px); }
    to { opacity: 1; transform: translateY(0); }
}
.dropdown-item-custom {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 16px;
    color: #e2e8f0;
    font-size: 13px;
    text-decoration: none;
    transition: all 0.15s ease;
}
.dropdown-item-custom:hover {
    background: rgba(99,102,241,0.15);
    color: #fff;
    padding-left: 20px;
}
</style>
</head>
<body>

<!-- Mobile Sidebar Backdrop -->
<div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

<!-- Floating Toast Notification Container -->
<div class="toast-container" id="toastContainer"></div>

<?php
$activeExam = \App\Libraries\ExamContext::getActiveExam();
$allExams   = \App\Libraries\ExamContext::getAllExams();
?>

<aside class="sidebar" id="sidebarNav">
    <div class="sidebar-brand">
        <div class="brand-icon" style="<?= $__hasLogo ? 'background:#fff;padding:4px;' : '' ?>">
            <?php if ($__hasLogo): ?>
                <img src="<?= esc($__logoUrl) ?>" alt="Logo" style="width:100%;height:100%;object-fit:contain;border-radius:6px">
            <?php else: ?>
                <i class="fas fa-graduation-cap"></i>
            <?php endif; ?>
        </div>
        <div class="brand-text">
            <h2>CBT Admin</h2>
            <p>Manajemen Ujian</p>
        </div>
        <button class="mobile-toggle" onclick="toggleSidebar()" style="margin-left:auto;border:none" title="Tutup Menu">
            <i class="fas fa-times"></i>
        </button>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Utama</div>
        <a href="<?= base_url('dashboard') ?>" class="nav-item <?= (uri_string() === 'dashboard') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-home"></i></span> Dashboard
        </a>
        <a href="<?= base_url('exam') ?>" class="nav-item <?= (uri_string() === 'exam' || str_starts_with(uri_string(),'exam/')) ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-clipboard-list"></i></span> Manajemen Ujian
        </a>

        <div class="nav-section">Persiapan</div>
        <a href="<?= base_url('room') ?>" class="nav-item <?= str_starts_with(uri_string(),'room') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-door-open"></i></span> Ruang Ujian
        </a>

        <div class="nav-section" style="display:flex;align-items:center;justify-content:space-between;padding-right:8px">
            <span>Pelaksanaan CBT</span>
            <?php if ($activeExam && $activeExam['status'] === 'aktif'): ?>
                <span class="badge badge-aktif" style="font-size:9px;padding:2px 6px">Aktif</span>
            <?php endif; ?>
        </div>

        <?php if (!empty($allExams)): ?>
        <div style="padding:0 12px 10px 12px">
            <div style="background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:8px;padding:8px 10px">
                <div style="font-size:10px;color:var(--muted);margin-bottom:5px;display:flex;align-items:center;justify-content:space-between">
                    <span style="font-weight:600;letter-spacing:0.5px;text-transform:uppercase"><i class="fas fa-layer-group" style="color:var(--accent);margin-right:4px"></i> Paket Terpilih:</span>
                    <a href="<?= base_url('exam') ?>" title="Kelola Paket Ujian" style="color:var(--muted);font-size:11px"><i class="fas fa-cog"></i></a>
                </div>
                <select onchange="window.location.href='<?= base_url('exam/set-active') ?>/' + this.value" style="width:100%;background:rgba(15,23,42,0.95);border:1px solid rgba(99,102,241,0.3);color:#fff;border-radius:6px;padding:5px 8px;font-size:11.5px;outline:none;cursor:pointer;font-weight:600">
                    <?php foreach ($allExams as $ex): ?>
                        <option value="<?= $ex['id'] ?>" <?= ($activeExam && $ex['id'] == $activeExam['id']) ? 'selected' : '' ?>>
                            <?= esc($ex['nama_ujian']) ?> (<?= esc($ex['status']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <?php endif; ?>

        <a href="<?= $activeExam ? base_url('dashboard/monitoring/' . $activeExam['id']) : base_url('dashboard/monitoring') ?>" class="nav-item <?= str_contains(uri_string(), 'monitoring') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-desktop"></i></span> Monitoring Live
        </a>
        <a href="<?= $activeExam ? base_url('participant/' . $activeExam['id']) : base_url('participant') ?>" class="nav-item <?= str_starts_with(uri_string(), 'participant') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-users"></i></span> Peserta &amp; Kartu
        </a>
        <a href="<?= $activeExam ? base_url('token/' . $activeExam['id']) : base_url('token') ?>" class="nav-item <?= str_starts_with(uri_string(), 'token') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-key"></i></span> Rilis Token CBT
        </a>
        <a href="<?= $activeExam ? base_url('supervisor/' . $activeExam['id']) : base_url('supervisor') ?>" class="nav-item <?= str_starts_with(uri_string(), 'supervisor') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-user-shield"></i></span> Pengawas &amp; Proktor
        </a>
        <a href="<?= $activeExam ? base_url('attendance/' . $activeExam['id']) : base_url('attendance') ?>" class="nav-item <?= str_starts_with(uri_string(), 'attendance') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-check-square"></i></span> Daftar Hadir
        </a>
        <a href="<?= $activeExam ? base_url('minutes/' . $activeExam['id']) : base_url('minutes') ?>" class="nav-item <?= str_starts_with(uri_string(), 'minutes') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-file-alt"></i></span> Berita Acara
        </a>

        <div class="nav-section">Pelaporan &amp; Analisis</div>
        <a href="<?= $activeExam ? base_url('grade/' . $activeExam['id']) : base_url('grade') ?>" class="nav-item <?= str_starts_with(uri_string(), 'grade') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-chart-bar"></i></span> Download Nilai
        </a>
        <a href="<?= $activeExam ? base_url('analysis/' . $activeExam['id']) : base_url('analysis') ?>" class="nav-item <?= str_starts_with(uri_string(), 'analysis') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-chart-pie"></i></span> Analisis Butir Soal
        </a>

        <div class="nav-section">Integrasi &amp; Pengaturan</div>
        <a href="<?= base_url('setting') ?>" class="nav-item <?= (uri_string() === 'setting') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-school"></i></span> Pengaturan Sekolah
        </a>
        <a href="<?= base_url('user') ?>" class="nav-item <?= str_starts_with(uri_string(),'user') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-users-cog"></i></span> Manajemen Admin
        </a>
        <a href="<?= base_url('moodle') ?>" class="nav-item <?= str_starts_with(uri_string(),'moodle') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-network-wired"></i></span> Koneksi Moodle
        </a>
        <a href="<?= base_url('moodle/courses') ?>" class="nav-item <?= (uri_string() === 'moodle/courses') ? 'active' : '' ?>">
            <span class="icon"><i class="fas fa-graduation-cap"></i></span> Kursus &amp; Quiz
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="avatar"><?= strtoupper(substr(session()->get('admin_nama') ?? 'A', 0, 1)) ?></div>
            <div>
                <div class="user-name"><?= esc(session()->get('admin_nama')) ?></div>
                <div class="user-role"><?= ucfirst(session()->get('admin_role')) ?></div>
            </div>
            <a href="<?= base_url('auth/logout') ?>" class="logout-btn" title="Keluar"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
</aside>

<div class="main">
    <div class="topbar">
        <button class="mobile-toggle" onclick="toggleSidebar()" aria-label="Toggle Navigation">
            <i class="fas fa-bars"></i>
        </button>
        <h1><?= $title ?? 'Dashboard' ?></h1>
        <div class="topbar-actions">
            <!-- Pemilih Tema Tampilan -->
            <div style="position:relative">
                <button type="button" onclick="toggleThemeMenu()" class="btn btn-sm btn-outline" style="border-radius:20px;padding:5px 12px;font-size:12px" title="Ganti Tema Warna">
                    <i class="fas fa-palette" style="color:var(--accent)"></i> <span class="hide-mobile">Tema</span>
                </button>
                <div id="themeMenu" style="display:none;position:absolute;right:0;top:calc(100% + 8px);width:210px;background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:8px;box-shadow:0 12px 32px rgba(0,0,0,0.35);z-index:200">
                    <div style="font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;padding:4px 8px 6px">Pilih Tema Panel</div>
                    <button type="button" onclick="setCbtTheme('indigo')" class="theme-opt" data-theme="indigo" style="width:100%;display:flex;align-items:center;gap:10px;padding:7px 10px;border:none;background:transparent;color:var(--text);font-size:12.5px;border-radius:8px;cursor:pointer;text-align:left">
                        <span style="width:14px;height:14px;border-radius:50%;background:linear-gradient(135deg,#0f172a,#6366f1);border:1px solid rgba(255,255,255,0.2);flex-shrink:0"></span> Midnight Indigo
                    </button>
                    <button type="button" onclick="setCbtTheme('emerald')" class="theme-opt" data-theme="emerald" style="width:100%;display:flex;align-items:center;gap:10px;padding:7px 10px;border:none;background:transparent;color:var(--text);font-size:12.5px;border-radius:8px;cursor:pointer;text-align:left">
                        <span style="width:14px;height:14px;border-radius:50%;background:linear-gradient(135deg,#061e17,#10b981);border:1px solid rgba(255,255,255,0.2);flex-shrink:0"></span> Emerald Forest
                    </button>
                    <button type="button" onclick="setCbtTheme('ocean')" class="theme-opt" data-theme="ocean" style="width:100%;display:flex;align-items:center;gap:10px;padding:7px 10px;border:none;background:transparent;color:var(--text);font-size:12.5px;border-radius:8px;cursor:pointer;text-align:left">
                        <span style="width:14px;height:14px;border-radius:50%;background:linear-gradient(135deg,#08162a,#0ea5e9);border:1px solid rgba(255,255,255,0.2);flex-shrink:0"></span> Ocean Blue
                    </button>
                    <button type="button" onclick="setCbtTheme('sunset')" class="theme-opt" data-theme="sunset" style="width:100%;display:flex;align-items:center;gap:10px;padding:7px 10px;border:none;background:transparent;color:var(--text);font-size:12.5px;border-radius:8px;cursor:pointer;text-align:left">
                        <span style="width:14px;height:14px;border-radius:50%;background:linear-gradient(135deg,#160b22,#f43f5e);border:1px solid rgba(255,255,255,0.2);flex-shrink:0"></span> Royal Sunset
                    </button>
                    <div style="border-top:1px solid var(--border);margin:4px 0"></div>
                    <button type="button" onclick="setCbtTheme('light')" class="theme-opt" data-theme="light" style="width:100%;display:flex;align-items:center;gap:10px;padding:7px 10px;border:none;background:transparent;color:var(--text);font-size:12.5px;border-radius:8px;cursor:pointer;text-align:left">
                        <span style="width:14px;height:14px;border-radius:50%;background:linear-gradient(135deg,#f8fafc,#4f46e5);border:1px solid #cbd5e1;flex-shrink:0"></span> Clean Light
                    </button>
                    <button type="button" onclick="setCbtTheme('cream')" class="theme-opt" data-theme="cream" style="width:100%;display:flex;align-items:center;gap:10px;padding:7px 10px;border:none;background:transparent;color:var(--text);font-size:12.5px;border-radius:8px;cursor:pointer;text-align:left">
                        <span style="width:14px;height:14px;border-radius:50%;background:linear-gradient(135deg,#f7f4ec,#0d9488);border:1px solid #d6d3d1;flex-shrink:0"></span> Warm Cream
                    </button>
                </div>
            </div>
            <?php if (!empty($activeExam)): ?>
            <div style="display:flex;align-items:center;gap:8px;background:rgba(128,128,128,0.12);padding:5px 12px;border-radius:20px;border:1px solid var(--border);font-size:12px">
                <span style="color:var(--muted)"><i class="fas fa-bullseye" style="color:var(--accent)"></i> Paket:</span>
                <strong style="color:var(--heading)"><?= esc($activeExam['nama_ujian']) ?></strong>
                <a href="<?= base_url('exam') ?>" style="color:var(--accent);font-size:11px;margin-left:4px" title="Ganti Paket Ujian"><i class="fas fa-sync-alt"></i></a>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="content">

<!-- Confirm Dialog Modal -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-box">
        <div class="confirm-title" id="confirmTitle"><i class="fas fa-exclamation-triangle" style="color:var(--danger)"></i> Konfirmasi</div>
        <div class="confirm-msg" id="confirmMsg">Apakah Anda yakin ingin melanjutkan tindakan ini?</div>
        <div class="confirm-actions">
            <button type="button" class="btn btn-outline" onclick="closeConfirm()">Batal</button>
            <form id="confirmPostForm" method="POST" action="" style="display:inline;margin:0">
                <?= csrf_field() ?>
                <button type="submit" id="confirmBtn" class="btn btn-danger">Ya, Lanjutkan</button>
            </form>
        </div>
    </div>
</div>

<script>
// ─── Theme Switcher ───────────────────────────────────────────────────────────
function toggleThemeMenu() {
    var m = document.getElementById('themeMenu');
    if (m) m.style.display = (m.style.display === 'none' || m.style.display === '') ? 'block' : 'none';
}
function setCbtTheme(name) {
    document.documentElement.setAttribute('data-cbt-theme', name);
    localStorage.setItem('cbt_admin_theme', name);
    document.querySelectorAll('#themeMenu .theme-opt').forEach(function(el) {
        el.style.background = (el.getAttribute('data-theme') === name) ? 'rgba(99,102,241,0.18)' : 'transparent';
        el.style.fontWeight = (el.getAttribute('data-theme') === name) ? '700' : '500';
    });
    var m = document.getElementById('themeMenu');
    if (m) m.style.display = 'none';
}
document.addEventListener('click', function(e) {
    var m = document.getElementById('themeMenu');
    if (m && m.style.display === 'block' && !e.target.closest('#themeMenu') && !e.target.closest('[onclick="toggleThemeMenu()"]')) {
        m.style.display = 'none';
    }
});
document.addEventListener('DOMContentLoaded', function() {
    var cur = localStorage.getItem('cbt_admin_theme') || 'indigo';
    document.querySelectorAll('#themeMenu .theme-opt').forEach(function(el) {
        if (el.getAttribute('data-theme') === cur) {
            el.style.background = 'rgba(99,102,241,0.18)';
            el.style.fontWeight = '700';
        }
    });
});

// ─── Responsive Sidebar Mobile Toggle ────────────────────────────────────────
function toggleSidebar() {
    var sidebar  = document.getElementById('sidebarNav');
    var backdrop = document.getElementById('sidebarBackdrop');
    if (!sidebar) return;

    var isOpen = sidebar.classList.toggle('show');
    if (backdrop) {
        if (isOpen) {
            backdrop.classList.add('show');
        } else {
            backdrop.classList.remove('show');
        }
    }
}

// ─── Reusable Confirm Dialog ──────────────────────────────────────────────────
function showConfirm(url, title, msg, btnClass) {
    document.getElementById('confirmTitle').innerHTML = '<i class="fas fa-exclamation-triangle" style="color:var(--danger)"></i> ' + (title || 'Konfirmasi');
    document.getElementById('confirmMsg').textContent = msg || 'Apakah Anda yakin ingin melanjutkan?';
    var form = document.getElementById('confirmPostForm');
    if (form) form.action = url;
    var btn = document.getElementById('confirmBtn');
    btn.className = 'btn ' + (btnClass || 'btn-danger');
    btn.innerHTML = '<i class="fas fa-check"></i> Ya, Lanjutkan';
    document.getElementById('confirmOverlay').classList.add('show');
}
function closeConfirm() {
    document.getElementById('confirmOverlay').classList.remove('show');
}
document.getElementById('confirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeConfirm();
});

// ─── Modern Toast Notification System ─────────────────────────────────────────
function showToast(message, type) {
    var container = document.getElementById('toastContainer');
    if (!container) return;

    type = type || 'success';
    var iconClass = 'fa-check-circle';
    var iconColor = 'var(--success)';

    if (type === 'danger' || type === 'error') {
        type = 'danger';
        iconClass = 'fa-times-circle';
        iconColor = 'var(--danger)';
    } else if (type === 'warning') {
        iconClass = 'fa-exclamation-triangle';
        iconColor = 'var(--warning)';
    }

    var toast = document.createElement('div');
    toast.className = 'toast-item toast-' + type;
    toast.innerHTML = '<i class="fas ' + iconClass + ' toast-icon" style="color:' + iconColor + '"></i>' +
                      '<div class="toast-text">' + message + '</div>' +
                      '<button class="toast-close" onclick="dismissToast(this.parentElement)">&times;</button>';

    container.appendChild(toast);

    // Auto dismiss after 4 seconds
    setTimeout(function() {
        dismissToast(toast);
    }, 4000);
}

function dismissToast(el) {
    if (!el || el.classList.contains('hiding')) return;
    el.classList.add('hiding');
    setTimeout(function() {
        if (el.parentElement) el.parentElement.removeChild(el);
    }, 300);
}

// ─── Custom Floating Dropdown Toggle ─────────────────────────────────────────
function toggleDropdown(e, id) {
    e.stopPropagation();
    var menu = document.getElementById(id);
    if (!menu) return;
    var isOpen = menu.classList.contains('show');
    document.querySelectorAll('.dropdown-menu-custom').forEach(function(el) {
        el.classList.remove('show');
    });
    if (!isOpen) {
        menu.classList.add('show');
        var rect = e.currentTarget.getBoundingClientRect();
        var menuWidth = 220;
        var top = rect.bottom + 6;
        var left = rect.right - menuWidth;
        if (left < 10) left = 10;
        menu.style.top = top + 'px';
        menu.style.left = left + 'px';
    }
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.dropdown-menu-custom')) {
        document.querySelectorAll('.dropdown-menu-custom').forEach(function(el) {
            el.classList.remove('show');
        });
    }
});
window.addEventListener('resize', function() {
    document.querySelectorAll('.dropdown-menu-custom').forEach(function(el) {
        el.classList.remove('show');
    });
});
window.addEventListener('scroll', function() {
    document.querySelectorAll('.dropdown-menu-custom').forEach(function(el) {
        el.classList.remove('show');
    });
}, true);

// ─── Global Button Loading States for Forms ───────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('form').forEach(function(form) {
        form.addEventListener('submit', function() {
            var submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !form.dataset.noLoading) {
                submitBtn.classList.add('is-loading');
                var originalHtml = submitBtn.innerHTML;
                submitBtn.setAttribute('data-original-html', originalHtml);
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin" style="margin-right:6px"></i> Memproses...';
            }
        });
    });

    // Flash messages rendered via Toast
    <?php if(session()->getFlashdata('success')): ?>
        showToast(<?= json_encode(session()->getFlashdata('success')) ?>, 'success');
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        showToast(<?= json_encode(session()->getFlashdata('error')) ?>, 'danger');
    <?php endif; ?>
    <?php if(session()->getFlashdata('warning')): ?>
        showToast(<?= json_encode(session()->getFlashdata('warning')) ?>, 'warning');
    <?php endif; ?>
});
</script>
