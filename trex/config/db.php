<?php
// ── Veritabanı Bağlantısı & Yardımcı Fonksiyonlar ──────────────────
define('DB_HOST',     '127.0.0.1');
define('DB_PORT',     '8889');
define('DB_NAME',     'kupelisanat');
define('DB_USER',     'root');
define('DB_PASS',     'root');
define('DB_CHARSET',  'utf8mb4');

define('SITE_URL',    'http://localhost:8888/kupelisanat');
define('UPLOAD_DIR',  __DIR__ . '/../../trex/assets/img/');
define('UPLOAD_URL',  SITE_URL . '/trex/assets/img/');

// ── PDO Bağlantısı
try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(503);
    exit('Veritabanı bağlantısı başarısız: ' . $e->getMessage());
}

// ── Tek ayar getir (static cache)
function ayar(string $key): string
{
    global $pdo;
    static $cache = [];
    if (!isset($cache[$key])) {
        $s = $pdo->prepare("SELECT deger FROM ayarlar WHERE anahtar = ?");
        $s->execute([$key]);
        $cache[$key] = $s->fetchColumn() ?: '';
    }
    return $cache[$key];
}

// ── Tüm ayarları dizi olarak getir
function tumAyarlar(): array
{
    global $pdo;
    $rows = $pdo->query("SELECT anahtar, deger FROM ayarlar")->fetchAll();
    $arr  = [];
    foreach ($rows as $r) $arr[$r['anahtar']] = $r['deger'];
    return $arr;
}

// ── Slug oluştur (TR destekli)
function slugOlustur(string $text): string
{
    $tr = ['ş','Ş','ı','İ','ğ','Ğ','ü','Ü','ö','Ö','ç','Ç'];
    $en = ['s','s','i','i','g','g','u','u','o','o','c','c'];
    $text = str_replace($tr, $en, $text);
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s\-]/', '', $text);
    $text = preg_replace('/[\s\-]+/', '-', $text);
    return trim($text, '-');
}

// ── XSS temizle
function temizle(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

// ── Tarih formatla
function tarihFormat(string $date, string $format = 'd.m.Y'): string
{
    if (!$date) return '-';
    return date($format, strtotime($date));
}

// ── Görsel yükle
function gorselYukle(array $file, string $klasor = 'genel'): array
{
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['hata' => 'Dosya seçilmedi.'];
    }
    $izinliTipler = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $izinliTipler)) {
        return ['hata' => 'Sadece JPG, PNG, WEBP veya GIF yüklenebilir.'];
    }
    if ($file['size'] > 10 * 1024 * 1024) {
        return ['hata' => 'Dosya boyutu 10MB\'ı geçemez.'];
    }
    $uzanti  = pathinfo($file['name'], PATHINFO_EXTENSION);
    $dosyaAdi = uniqid('img_', true) . '.' . strtolower($uzanti);
    $hedefDir = UPLOAD_DIR . $klasor . '/';
    if (!is_dir($hedefDir)) {
        mkdir($hedefDir, 0755, true);
    }
    if (!move_uploaded_file($file['tmp_name'], $hedefDir . $dosyaAdi)) {
        return ['hata' => 'Dosya taşınamadı.'];
    }
    return ['dosya' => $dosyaAdi];
}

// ── Okunmamış mesaj sayısı
function okunmamisMesaj(): int
{
    global $pdo;
    return (int)$pdo->query("SELECT COUNT(*) FROM mesajlar WHERE okundu = 0")->fetchColumn();
}

// ── Yeni randevu sayısı
function yeniRandevu(): int
{
    global $pdo;
    return (int)$pdo->query("SELECT COUNT(*) FROM randevular WHERE durum = 'yeni'")->fetchColumn();
}
