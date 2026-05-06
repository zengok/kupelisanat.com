<?php
// ── AI Endpoint ─────────────────────────────────────────────────────
// Gemini Vision ile görsel analiz + ürün/hizmet DB kaydı

require_once __DIR__ . '/../../trex/config/db.php';
require_once __DIR__ . '/../../trex/config/session.php';
require_once __DIR__ . '/../../trex/config/ai.php';

// Her zaman JSON döndür — hiçbir koşulda HTML/plaintext çıkmamalı
header('Content-Type: application/json; charset=UTF-8');

// ── Auth kontrolü — JSON döndürür, exit/redirect YAPMAZ
if (empty($_SESSION['admin_id'])) {
    echo json_encode(['ok' => false, 'hata' => 'Oturum süresi dolmuş. Lütfen sayfayı yenileyin.', 'yonlen' => true]);
    exit;
}

// ── CSRF kontrolü — JSON döndürür
$token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
    echo json_encode(['ok' => false, 'hata' => 'Güvenlik doğrulaması başarısız. Sayfayı yenileyip tekrar deneyin.']);
    exit;
}

$islem = $_POST['islem'] ?? $_GET['islem'] ?? '';

// ════════════════════════════════════════════════════════════════════
// İŞLEM 1: Görsel analiz — Gemini Vision
// ════════════════════════════════════════════════════════════════════
if ($islem === 'gorsel_analiz') {

    if (empty($_FILES['gorsel']['tmp_name']) || $_FILES['gorsel']['error'] !== UPLOAD_ERR_OK) {
        $uploadHata = [
            UPLOAD_ERR_INI_SIZE   => 'Dosya php.ini limitini aştı.',
            UPLOAD_ERR_FORM_SIZE  => 'Dosya form limitini aştı.',
            UPLOAD_ERR_PARTIAL    => 'Dosya kısmen yüklendi.',
            UPLOAD_ERR_NO_FILE    => 'Dosya seçilmedi.',
            UPLOAD_ERR_NO_TMP_DIR => 'Geçici klasör bulunamadı.',
            UPLOAD_ERR_CANT_WRITE => 'Dosya yazılamadı.',
        ];
        $kod = $_FILES['gorsel']['error'] ?? UPLOAD_ERR_NO_FILE;
        echo json_encode(['ok' => false, 'hata' => $uploadHata[$kod] ?? 'Görsel yüklenemedi.']);
        exit;
    }

    // Dosya tipi kontrolü
    $izinliMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $mime       = mime_content_type($_FILES['gorsel']['tmp_name']);
    if (!in_array($mime, $izinliMime)) {
        echo json_encode(['ok' => false, 'hata' => 'Sadece JPG, PNG, WEBP veya GIF yüklenebilir.']);
        exit;
    }

    // Boyut kontrolü (10MB)
    if ($_FILES['gorsel']['size'] > 10 * 1024 * 1024) {
        echo json_encode(['ok' => false, 'hata' => 'Dosya boyutu 10 MB\'dan büyük olamaz.']);
        exit;
    }

    $tur = $_POST['tur'] ?? 'urun';

    // ── Görseli küçült — büyük görseller API'yi yavaşlatır
    $imgData = dosyayiKucult($_FILES['gorsel']['tmp_name'], $mime);
    if ($imgData === false) {
        // Küçültme başarısız → direkt oku
        $imgData = base64_encode(file_get_contents($_FILES['gorsel']['tmp_name']));
    }

    // ── Kategori listesi
    $kategoriler = [];
    try {
        if ($tur === 'urun') {
            $rows = $pdo->query("SELECT id, baslik FROM urun_kategorileri WHERE durum=1 ORDER BY sira")->fetchAll();
            foreach ($rows as $r) $kategoriler[] = $r['id'] . ':' . $r['baslik'];
        }
    } catch (Throwable $e) {}

    $katListesi   = empty($kategoriler) ? 'Kategori yok.' : 'Kategoriler: ' . implode(', ', $kategoriler);
    $turAciklama  = match($tur) {
        'hizmet' => 'dekorasyon/sanat hizmeti',
        'blog'   => 'blog/makale konusu',
        default  => 'sanat eseri veya dekorasyon ürünü',
    };

    $prompt = "Sen bir e-ticaret içerik uzmanısın. Bu görsel bir {$turAciklama} için kullanılacak.\n"
            . "{$katListesi}\n\n"
            . "Görseli analiz et, tüm metinleri Türkçe yaz. JSON şeması:\n"
            . '{"baslik":string,"ozet":string,"icerik":string,"malzeme":string,"boyut":string,"meta_baslik":string,"meta_desc":string,"kategori_id":number,"kategori_ad":string}';

    $sonuc = geminiIste($prompt, $imgData, 'image/jpeg');

    if (!$sonuc['ok']) {
        echo json_encode(['ok' => false, 'hata' => $sonuc['hata']]);
        exit;
    }

    $veri = geminiJsonCoz($sonuc['metin']);
    if (!$veri) {
        echo json_encode([
            'ok'    => false,
            'hata'  => 'AI yanıtı ayrıştırılamadı. Lütfen tekrar deneyin.',
            'debug' => mb_substr($sonuc['metin'], 0, 200),
        ]);
        exit;
    }

    // ── Geçici görsel kaydet
    $geciciAd  = 'ai_' . session_id() . '_' . time() . '.jpg';
    $geciciYol = sys_get_temp_dir() . '/' . $geciciAd;
    move_uploaded_file($_FILES['gorsel']['tmp_name'], $geciciYol);

    echo json_encode(['ok' => true, 'veri' => $veri, 'gecici_ad' => $geciciAd, 'mime' => $mime]);
    exit;
}

// ════════════════════════════════════════════════════════════════════
// İŞLEM 2: Metin geliştir
// ════════════════════════════════════════════════════════════════════
if ($islem === 'metni_gelistir') {

    $alan  = $_POST['alan']  ?? '';
    $deger = trim($_POST['deger'] ?? '');

    if (empty($deger)) {
        echo json_encode(['ok' => false, 'hata' => 'Metin boş olamaz.']);
        exit;
    }

    $talimat = match($alan) {
        'baslik'    => 'Bu ürün başlığını daha çarpıcı ve SEO dostu yap, maks 80 karakter, sadece başlığı yaz:',
        'ozet'      => 'Bu kısa açıklamayı daha akıcı yap, maks 180 karakter, sadece metni yaz:',
        'icerik'    => 'Bu açıklamayı daha profesyonel yap, 3-5 cümle, sadece metni yaz:',
        'meta_desc' => 'Bu SEO açıklamasını 150-160 karakter olacak şekilde optimize et, sadece metni yaz:',
        default     => 'Şu metni iyileştir, sadece metni yaz:',
    };

    $sonuc = geminiIste($talimat . "\n\n" . $deger);
    if (!$sonuc['ok']) {
        echo json_encode(['ok' => false, 'hata' => $sonuc['hata']]);
        exit;
    }

    echo json_encode(['ok' => true, 'metin' => trim($sonuc['metin'])]);
    exit;
}

// ════════════════════════════════════════════════════════════════════
// İŞLEM 3: DB'ye kaydet
// ════════════════════════════════════════════════════════════════════
if ($islem === 'kaydet') {

    $tur      = $_POST['tur'] ?? 'urun';
    $geciciAd = basename($_POST['gecici_ad'] ?? '');
    $gorselAd = '';

    // Geçici görseli kalıcıya taşı
    if ($geciciAd) {
        $geciciYol = sys_get_temp_dir() . '/' . $geciciAd;
        if (file_exists($geciciYol)) {
            $uzanti   = strtolower(pathinfo($geciciAd, PATHINFO_EXTENSION) ?: 'jpg');
            $gorselAd = 'img_' . uniqid('', true) . '.' . $uzanti;
            $hedefDir = __DIR__ . '/../../trex/assets/img/' . ($tur === 'urun' ? 'urunler' : 'genel') . '/';
            if (!is_dir($hedefDir)) mkdir($hedefDir, 0755, true);
            rename($geciciYol, $hedefDir . $gorselAd);
        }
    }

    // Ek görseller
    $gorsel2 = '';
    $gorsel3 = '';
    foreach (['gorsel2' => &$gorsel2, 'gorsel3' => &$gorsel3] as $alan => &$ref) {
        if (!empty($_FILES[$alan]['tmp_name'])) {
            $r = gorselYukle($_FILES[$alan], $tur === 'urun' ? 'urunler' : 'genel');
            if (isset($r['dosya'])) $ref = $r['dosya'];
        }
    }

    try {
        if ($tur === 'urun') {
            $slug   = slugOlustur($_POST['slug'] ?: $_POST['baslik']);
            $fiyat  = (($_POST['fiyat'] ?? '') !== '') ? (float)$_POST['fiyat'] : null;
            $indirim = (($_POST['indirimli_fiyat'] ?? '') !== '') ? (float)$_POST['indirimli_fiyat'] : null;

            $pdo->prepare("
                INSERT INTO urunler
                    (kategori_id,baslik,slug,ozet,icerik,gorsel,gorsel2,gorsel3,
                     fiyat,indirimli_fiyat,para_birimi,boyut,malzeme,meta_baslik,meta_desc,sira,durum)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
            ")->execute([
                (int)($_POST['kategori_id'] ?? 0),
                trim($_POST['baslik'] ?? ''),
                $slug,
                mb_substr(trim($_POST['ozet']   ?? ''), 0, 500),
                trim($_POST['icerik'] ?? ''),
                $gorselAd, $gorsel2, $gorsel3,
                $fiyat, $indirim,
                $_POST['para_birimi'] ?? 'TL',
                trim($_POST['boyut']      ?? ''),
                trim($_POST['malzeme']    ?? ''),
                mb_substr(trim($_POST['meta_baslik'] ?? ''), 0, 100),
                mb_substr(trim($_POST['meta_desc']   ?? ''), 0, 300),
                (int)($_POST['sira'] ?? 0),
                isset($_POST['durum']) ? 1 : 0,
            ]);
            echo json_encode(['ok' => true, 'mesaj' => 'Ürün başarıyla eklendi.', 'id' => $pdo->lastInsertId(), 'yonlen' => 'urunler.php']);
            exit;
        }

        if ($tur === 'hizmet') {
            $slug = slugOlustur($_POST['slug'] ?: $_POST['baslik']);
            $pdo->prepare("
                INSERT INTO hizmetler (baslik,slug,ozet,icerik,gorsel,meta_baslik,meta_desc,sira,durum)
                VALUES (?,?,?,?,?,?,?,?,?)
            ")->execute([
                trim($_POST['baslik'] ?? ''),
                $slug,
                mb_substr(trim($_POST['ozet']   ?? ''), 0, 500),
                trim($_POST['icerik'] ?? ''),
                $gorselAd,
                mb_substr(trim($_POST['meta_baslik'] ?? ''), 0, 100),
                mb_substr(trim($_POST['meta_desc']   ?? ''), 0, 300),
                (int)($_POST['sira'] ?? 0),
                1,
            ]);
            echo json_encode(['ok' => true, 'mesaj' => 'Hizmet başarıyla eklendi.', 'id' => $pdo->lastInsertId(), 'yonlen' => 'hizmetler.php']);
            exit;
        }
    } catch (Throwable $e) {
        echo json_encode(['ok' => false, 'hata' => 'Veritabanı hatası: ' . $e->getMessage()]);
        exit;
    }

    echo json_encode(['ok' => false, 'hata' => 'Bilinmeyen içerik türü.']);
    exit;
}

// ════════════════════════════════════════════════════════════════════
// İŞLEM 4: Kategorileri getir
// ════════════════════════════════════════════════════════════════════
if ($islem === 'kategoriler') {
    $tur  = $_GET['tur'] ?? 'urun';
    $rows = [];
    if ($tur === 'urun') {
        $rows = $pdo->query("SELECT id, baslik FROM urun_kategorileri WHERE durum=1 ORDER BY sira")->fetchAll();
    }
    echo json_encode(['ok' => true, 'kategoriler' => $rows]);
    exit;
}

echo json_encode(['ok' => false, 'hata' => 'Bilinmeyen işlem: ' . htmlspecialchars($islem)]);

// ════════════════════════════════════════════════════════════════════
// YARDIMCI: Görseli yeniden boyutlandır (API hızı için)
// ════════════════════════════════════════════════════════════════════
function dosyayiKucult(string $tmpPath, string $mime): string|false
{
    if (!function_exists('imagecreatefromjpeg')) return false;

    try {
        $img = match($mime) {
            'image/jpeg' => imagecreatefromjpeg($tmpPath),
            'image/png'  => imagecreatefrompng($tmpPath),
            'image/webp' => imagecreatefromwebp($tmpPath),
            'image/gif'  => imagecreatefromgif($tmpPath),
            default      => false,
        };

        if (!$img) return false;

        $w = imagesx($img);
        $h = imagesy($img);

        // 1024px'den büyükse küçült
        $maxPx = 1024;
        if ($w > $maxPx || $h > $maxPx) {
            $oran   = min($maxPx / $w, $maxPx / $h);
            $yeniW  = (int)round($w * $oran);
            $yeniH  = (int)round($h * $oran);
            $kucuk  = imagecreatetruecolor($yeniW, $yeniH);
            imagecopyresampled($kucuk, $img, 0, 0, 0, 0, $yeniW, $yeniH, $w, $h);
            imagedestroy($img);
            $img = $kucuk;
        }

        // Belleğe JPEG olarak yaz
        ob_start();
        imagejpeg($img, null, 85);
        $data = ob_get_clean();
        imagedestroy($img);

        return base64_encode($data);
    } catch (Throwable $e) {
        return false;
    }
}
