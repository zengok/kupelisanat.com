<?php
// ── AI Endpoint ─────────────────────────────────────────────────────
// Gemini Vision ile görsel analiz + ürün/hizmet DB kaydı
require_once __DIR__ . '/../../trex/config/db.php';
require_once __DIR__ . '/../../trex/config/session.php';
require_once __DIR__ . '/../../trex/config/ai.php';

header('Content-Type: application/json; charset=UTF-8');
girisKontrol();

$islem = $_POST['islem'] ?? $_GET['islem'] ?? '';

// ════════════════════════════════════════════════════════════════════
// İŞLEM 1: Görsel analiz — Gemini Vision
// POST: gorsel (file), tur (urun|hizmet|blog|slider)
// ════════════════════════════════════════════════════════════════════
if ($islem === 'gorsel_analiz') {
    csrfDogrula();

    if (empty($_FILES['gorsel']['tmp_name'])) {
        echo json_encode(['ok' => false, 'hata' => 'Görsel yüklenmedi.']);
        exit;
    }

    $tur = $_POST['tur'] ?? 'urun'; // urun | hizmet | blog | slider

    // ── Dosya doğrulama
    $izinliMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $mime       = mime_content_type($_FILES['gorsel']['tmp_name']);
    if (!in_array($mime, $izinliMime)) {
        echo json_encode(['ok' => false, 'hata' => 'Sadece JPG, PNG, WEBP veya GIF yüklenebilir.']);
        exit;
    }
    if ($_FILES['gorsel']['size'] > 10 * 1024 * 1024) {
        echo json_encode(['ok' => false, 'hata' => 'Dosya boyutu 10 MB\'ı geçemez.']);
        exit;
    }

    // ── Base64 dönüşümü
    $imgData = base64_encode(file_get_contents($_FILES['gorsel']['tmp_name']));
    $imgMime = $mime;

    // ── Kategori listesi (DB'den)
    $kategoriler = [];
    try {
        if ($tur === 'urun') {
            $rows = $pdo->query("SELECT id, baslik FROM urun_kategorileri WHERE durum=1 ORDER BY sira")->fetchAll();
        } elseif ($tur === 'hizmet') {
            $rows = $pdo->query("SELECT id, baslik FROM hizmetler WHERE durum=1 ORDER BY sira LIMIT 20")->fetchAll();
            $rows = []; // hizmetlerde kategori yok, boş bırak
        } else {
            $rows = [];
        }
        foreach ($rows as $r) {
            $kategoriler[] = $r['id'] . ':' . $r['baslik'];
        }
    } catch (Throwable $e) {}

    $katListesi = empty($kategoriler)
        ? 'Kategori yok, en uygun kategori adını öner.'
        : 'Mevcut kategoriler: ' . implode(', ', $kategoriler);

    // ── Türe göre prompt
    $turAciklama = match($tur) {
        'hizmet' => 'dekorasyon/sanat hizmeti',
        'blog'   => 'blog/makale konusu',
        'slider' => 'vitrin/slider görseli',
        default  => 'sanat eseri veya dekorasyon ürünü',
    };

    $prompt = <<<PROMPT
Bu görsel bir {$turAciklama} için kullanılacak.
{$katListesi}

Lütfen aşağıdaki JSON formatında SADECE JSON döndür, başka hiçbir şey yazma:

{
  "baslik": "Ürün/içerik için çarpıcı, kısa Türkçe başlık (maks 80 karakter)",
  "ozet": "2-3 cümle kısa Türkçe açıklama (maks 200 karakter)",
  "icerik": "Detaylı Türkçe açıklama, 3-5 cümle, ürünün/içeriğin özelliklerini ve kullanım alanlarını anlat",
  "malzeme": "Görselden tahmin edilen malzeme (örn: Tuval üzeri akrilik, Seramik, vb.) — ürün değilse boş bırak",
  "boyut": "Tahmin edilen veya tipik boyut (örn: 50x70 cm) — belli değilse boş bırak",
  "meta_desc": "SEO için 150-160 karakter Türkçe meta açıklaması",
  "meta_baslik": "SEO için kısa başlık (maks 60 karakter)",
  "kategori_id": kategori ID numarası (sadece sayı, yukarıdaki listeden en uygununu seç — yoksa 0),
  "kategori_ad": "Seçilen kategori adı"
}
PROMPT;

    $sonuc = geminiIste($prompt, $imgData, $imgMime);

    if (!$sonuc['ok']) {
        echo json_encode(['ok' => false, 'hata' => $sonuc['hata']]);
        exit;
    }

    $veri = geminiJsonCoz($sonuc['metin']);

    if (!$veri) {
        // JSON parse başarısız olursa ham metni de gönder (debug için)
        echo json_encode([
            'ok'   => false,
            'hata' => 'AI yanıtı işlenemedi. Ham yanıt: ' . mb_substr($sonuc['metin'], 0, 300),
        ]);
        exit;
    }

    // ── Görseli geçici olarak kaydet (bir sonraki adımda kullanmak için)
    $geciciAd  = 'ai_tmp_' . session_id() . '_' . time() . '.' . strtolower(pathinfo($_FILES['gorsel']['name'], PATHINFO_EXTENSION) ?: 'jpg');
    $geciciYol = sys_get_temp_dir() . '/' . $geciciAd;
    move_uploaded_file($_FILES['gorsel']['tmp_name'], $geciciYol);

    echo json_encode([
        'ok'        => true,
        'veri'      => $veri,
        'gecici_ad' => $geciciAd,
        'mime'      => $mime,
    ]);
    exit;
}

// ════════════════════════════════════════════════════════════════════
// İŞLEM 2: Metin geliştir — başlık/açıklama yeniden yaz
// POST: alan (baslik|ozet|icerik|meta_desc), deger, tur
// ════════════════════════════════════════════════════════════════════
if ($islem === 'metni_gelistir') {
    csrfDogrula();

    $alan  = $_POST['alan']  ?? '';
    $deger = trim($_POST['deger'] ?? '');
    $tur   = $_POST['tur']   ?? 'urun';

    if (empty($deger)) {
        echo json_encode(['ok' => false, 'hata' => 'Metin boş olamaz.']);
        exit;
    }

    $talimat = match($alan) {
        'baslik'    => "Bu ürün/içerik başlığını daha çarpıcı ve SEO dostu hale getir, maks 80 karakter, sadece başlığı yaz:",
        'ozet'      => "Bu kısa açıklamayı daha akıcı ve ilgi çekici hale getir, maks 200 karakter, sadece metni yaz:",
        'icerik'    => "Bu ürün açıklamasını daha profesyonel ve detaylı hale getir, 3-5 cümle, sadece metni yaz:",
        'meta_desc' => "Bu SEO meta açıklamasını 150-160 karakter arasında olacak şekilde optimize et, sadece metni yaz:",
        default     => "Şu metni daha iyi hale getir, sadece metni yaz:",
    };

    $prompt = $talimat . "\n\n" . $deger;
    $sonuc  = geminiIste($prompt);

    if (!$sonuc['ok']) {
        echo json_encode(['ok' => false, 'hata' => $sonuc['hata']]);
        exit;
    }

    echo json_encode(['ok' => true, 'metin' => trim($sonuc['metin'])]);
    exit;
}

// ════════════════════════════════════════════════════════════════════
// İŞLEM 3: Ürünü DB'ye kaydet
// POST: tüm form alanları + gecici_ad (geçici görsel adı)
// ════════════════════════════════════════════════════════════════════
if ($islem === 'kaydet') {
    csrfDogrula();

    $tur = $_POST['tur'] ?? 'urun';

    // ── Geçici görseli kalıcı konuma taşı
    $geciciAd  = basename($_POST['gecici_ad'] ?? '');
    $geciciYol = sys_get_temp_dir() . '/' . $geciciAd;
    $gorselAd  = '';

    if ($geciciAd && file_exists($geciciYol)) {
        $uzanti   = strtolower(pathinfo($geciciAd, PATHINFO_EXTENSION) ?: 'jpg');
        $gorselAd = 'img_' . uniqid('', true) . '.' . $uzanti;
        $hedefDir = __DIR__ . '/../../trex/assets/img/' . ($tur === 'urun' ? 'urunler' : 'genel') . '/';
        if (!is_dir($hedefDir)) mkdir($hedefDir, 0755, true);
        rename($geciciYol, $hedefDir . $gorselAd);
    }

    // ── Ek görseller (isteğe bağlı)
    $gorsel2 = '';
    $gorsel3 = '';
    foreach (['gorsel2' => &$gorsel2, 'gorsel3' => &$gorsel3] as $alan => &$ref) {
        if (!empty($_FILES[$alan]['tmp_name'])) {
            $r = gorselYukle($_FILES[$alan], $tur === 'urun' ? 'urunler' : 'genel');
            if (isset($r['dosya'])) $ref = $r['dosya'];
        }
    }

    if ($tur === 'urun') {
        $slug   = slugOlustur($_POST['slug'] ?: $_POST['baslik']);
        $fiyat  = $_POST['fiyat'] !== '' ? (float)$_POST['fiyat'] : null;
        $indirim = $_POST['indirimli_fiyat'] !== '' ? (float)$_POST['indirimli_fiyat'] : null;

        $pdo->prepare("
            INSERT INTO urunler
                (kategori_id, baslik, slug, ozet, icerik, gorsel, gorsel2, gorsel3,
                 fiyat, indirimli_fiyat, para_birimi, boyut, malzeme,
                 meta_baslik, meta_desc, sira, durum)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ")->execute([
            (int)($_POST['kategori_id'] ?? 0),
            trim($_POST['baslik'] ?? ''),
            $slug,
            trim($_POST['ozet']   ?? ''),
            trim($_POST['icerik'] ?? ''),
            $gorselAd,
            $gorsel2,
            $gorsel3,
            $fiyat,
            $indirim,
            $_POST['para_birimi'] ?? 'TL',
            trim($_POST['boyut']    ?? ''),
            trim($_POST['malzeme']  ?? ''),
            trim($_POST['meta_baslik'] ?? ''),
            trim($_POST['meta_desc']   ?? ''),
            (int)($_POST['sira'] ?? 0),
            isset($_POST['durum']) ? 1 : 0,
        ]);

        $yeniId = $pdo->lastInsertId();
        echo json_encode([
            'ok'     => true,
            'mesaj'  => 'Ürün başarıyla eklendi.',
            'id'     => $yeniId,
            'yonlen' => 'urunler.php',
        ]);
        exit;
    }

    if ($tur === 'hizmet') {
        $slug = slugOlustur($_POST['slug'] ?: $_POST['baslik']);
        $pdo->prepare("
            INSERT INTO hizmetler
                (baslik, slug, ozet, icerik, gorsel, meta_baslik, meta_desc, sira, durum)
            VALUES (?,?,?,?,?,?,?,?,?)
        ")->execute([
            trim($_POST['baslik'] ?? ''),
            $slug,
            trim($_POST['ozet']   ?? ''),
            trim($_POST['icerik'] ?? ''),
            $gorselAd,
            trim($_POST['meta_baslik'] ?? ''),
            trim($_POST['meta_desc']   ?? ''),
            (int)($_POST['sira'] ?? 0),
            1,
        ]);

        $yeniId = $pdo->lastInsertId();
        echo json_encode([
            'ok'     => true,
            'mesaj'  => 'Hizmet başarıyla eklendi.',
            'id'     => $yeniId,
            'yonlen' => 'hizmetler.php',
        ]);
        exit;
    }

    echo json_encode(['ok' => false, 'hata' => 'Bilinmeyen içerik türü.']);
    exit;
}

// ════════════════════════════════════════════════════════════════════
// İŞLEM 4: Kategorileri getir (AJAX)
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

echo json_encode(['ok' => false, 'hata' => 'Bilinmeyen işlem.']);
