<?php
// ── Oturum Yönetimi ────────────────────────────────────────────────
if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = '/tmp/mamp_sessions';
    // Dizin yoksa oluştur (sistem yeniden başlatmalarında /tmp temizlenir)
    if (!is_dir($sessionPath)) {
        @mkdir($sessionPath, 0777, true);
        @chmod($sessionPath, 0777);
    }
    if (is_dir($sessionPath) && is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }
    session_set_cookie_params([
        'lifetime' => 86400,
        'path'     => '/',
        'secure'   => false,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ── Admin URL: session ID'yi her zaman ekle
function adminUrl(string $page): string
{
    $sid = session_id();
    if (!$sid) return SITE_URL . '/trex/' . $page;
    $sep = strpos($page, '?') !== false ? '&' : '?';
    return SITE_URL . '/trex/' . $page . $sep . session_name() . '=' . $sid;
}

// ── Admin Redirect: session ID'li yönlendirme
function adminRedirect(string $page): void
{
    $sid = session_id();
    if ($sid) {
        // # anchor varsa PHPSESSID'yi ondan önce ekle
        $anchor = '';
        if (($hashPos = strpos($page, '#')) !== false) {
            $anchor = substr($page, $hashPos);
            $page   = substr($page, 0, $hashPos);
        }
        $sep  = strpos($page, '?') !== false ? '&' : '?';
        $page = $page . $sep . session_name() . '=' . $sid . $anchor;
    }
    // Göreli URL'leri mutlak yap
    if (!str_starts_with($page, 'http')) {
        $page = SITE_URL . '/trex/' . $page;
    }
    session_write_close();
    header('Location: ' . $page);
    exit;
}

// ── Giriş kontrolü
function girisKontrol(): void
{
    if (empty($_SESSION['admin_id'])) {
        header('Location: ' . SITE_URL . '/trex/index.php');
        exit;
    }
}

// ── Flash mesaj set
function flashMesaj(string $tip, string $metin): void
{
    $_SESSION['flash'] = ['tip' => $tip, 'metin' => $metin];
}

// ── Flash mesaj göster ve temizle
function flashGoster(): string
{
    if (empty($_SESSION['flash'])) return '';
    $f    = $_SESSION['flash'];
    unset($_SESSION['flash']);
    $renk = match($f['tip']) {
        'basarili' => 'success',
        'hata'     => 'danger',
        'uyari'    => 'warning',
        default    => 'info',
    };
    return '<div class="alert alert-' . $renk . ' alert-dismissible fade show" role="alert">'
         . htmlspecialchars($f['metin'], ENT_QUOTES, 'UTF-8')
         . '<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>'
         . '</div>';
}

// ── CSRF token üret
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// ── CSRF doğrula
function csrfDogrula(): void
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(403);
        exit('Güvenlik doğrulaması başarısız.');
    }
}
