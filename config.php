<?php
declare(strict_types=1);

session_start();

$DB_HOST = 'localhost';
$DB_NAME = 'roomly';
$DB_USER = 'root';
$DB_PASS = '';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit(
        'Koneksi database gagal. Pastikan MySQL aktif, database roomly sudah diimpor, '
        . 'dan pengaturan config.php benar. Detail: '
        . htmlspecialchars($e->getMessage())
    );
}

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    if (!user()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void
{
    require_login();

    if (user()['role'] !== 'admin') {
        http_response_code(403);
        exit('Akses hanya untuk admin.');
    }
}

function go(string $url): never
{
    header("Location: $url");
    exit;
}

function flash(string $msg, string $type = 'success'): void
{
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . e($f['type']) . '">'
            . e($f['msg'])
            . '</div>';
    }
}

function nav(string $page): void
{
    $isAdmin = user()['role'] === 'admin';
    $items = [
        ['dashboard', 'Dashboard', 'index.php', 'bi-house-door'],
        ['status', 'Status Reservasi', 'status.php', 'bi-calendar3'],
        ['laporan', 'Laporan', 'laporan.php', 'bi-file-earmark-text'],
        ['reservasi', 'Data Reservasi', 'data-reservasi.php', 'bi-card-list'],
        ['pengguna', 'Data Pengguna', 'data-pengguna.php', 'bi-person'],
        ['ruang', 'Data Ruang', 'data-ruang.php', 'bi-door-open'],
    ];

    echo '<div class="layout">'
        . '<aside class="sidebar">'
        . '<div class="brand">Roomly</div>'
        . '<div class="brand-sub">Reservasi Ruang Belajar</div>'
        . '<nav>';

    foreach ($items as $m) {
        if (
            user()['role'] !== 'admin'
            && in_array($m[0], ['laporan', 'reservasi', 'pengguna', 'ruang'], true)
        ) {
            continue;
        }

        echo '<a class="nav-btn ' . ($page === $m[0] ? 'active' : '') . '" '
            . 'href="' . e($m[2]) . '">'
            . '<i class="bi ' . e($m[3]) . '"></i>'
            . e($m[1])
            . '</a>';
    }

    echo '</nav>'
        . '<div class="sidebar-profile mt-auto">'
        . '<div class="sidebar-identity">'
        . '<span class="profile-avatar">' . e(strtoupper(substr(user()['nama'], 0, 1))) . '</span>'
        . '<span class="sidebar-user-text"><strong>' . e(user()['nama']) . '</strong>'
        . '<small>' . e(user()['role']) . '</small></span>'
        . '</div>'
        . '<a href="logout.php" class="nav-btn sidebar-logout mt-2">'
        . '<i class="bi bi-box-arrow-right"></i>Keluar'
        . '</a>'
        . '</div>'
        . '</aside>'
        . '<main class="main">';
}

function end_page(): void
{
    echo '</main></div>'
        . '<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">'
        . '</script>'
        . '</body></html>';
}

function page_head(string $title): void
{
    echo '<!doctype html><html lang="id"><head>'
        . '<meta charset="utf-8">'
        . '<meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>' . e($title) . ' | Roomly</title>'
        . '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" '
        . 'rel="stylesheet">'
        . '<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" '
        . 'rel="stylesheet">'
        . '<link href="style.css?v=' . filemtime(__DIR__ . '/style.css') . '" rel="stylesheet">'
        . '</head><body' . (user() ? ' class="roomly-theme"' : '') . '>';
}
