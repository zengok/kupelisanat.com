<?php
// ── Frontend URL Router ─────────────────────────────────────────
require_once __DIR__ . '/trex/config/db.php';

$url = trim($_GET['url'] ?? '', '/');
$seg = array_values(array_filter(explode('/', $url)));

$rota  = $seg[0] ?? '';
$param = $seg[1] ?? '';

switch ($rota) {

    case '':
    case 'anasayfa':
        require __DIR__ . '/index.php';
        break;

    case 'hizmetler':
        require __DIR__ . '/frontend/pages/hizmetler.php';
        break;

    case 'hizmet':
        if ($param) {
            $_GET['slug'] = $param;
            require __DIR__ . '/frontend/pages/hizmet-detay.php';
        } else {
            require __DIR__ . '/frontend/pages/hizmetler.php';
        }
        break;

    case 'koleksiyon':
    case 'urunler':
        require __DIR__ . '/frontend/pages/urunler.php';
        break;

    case 'urun':
        $_GET['slug'] = $param;
        require __DIR__ . '/frontend/pages/urun-detay.php';
        break;

    case 'kategori':
        $_GET['slug'] = $param;
        require __DIR__ . '/frontend/pages/kategori.php';
        break;

    case 'blog':
        if ($param) {
            $_GET['slug'] = $param;
            require __DIR__ . '/frontend/pages/blog-detay.php';
        } else {
            require __DIR__ . '/frontend/pages/blog.php';
        }
        break;

    case 'hakkimizda':
    case 'hakkimizda-sayfa':
        require __DIR__ . '/frontend/pages/hakkimizda.php';
        break;

    case 'galeri':
        require __DIR__ . '/frontend/pages/galeri.php';
        break;

    case 'referanslar':
        require __DIR__ . '/frontend/pages/referanslar.php';
        break;

    case 'iletisim':
        require __DIR__ . '/frontend/pages/iletisim.php';
        break;

    case 'teklif-al':
    case 'teklif':
        require __DIR__ . '/frontend/pages/teklif-al.php';
        break;

    case 'sss':
        require __DIR__ . '/frontend/pages/sss.php';
        break;

    case 'banka-hesaplari':
    case 'odeme':
        require __DIR__ . '/frontend/pages/banka-hesaplari.php';
        break;

    default:
        // Sayfa slug dene
        $stmt = $pdo->prepare("SELECT id FROM sayfalar WHERE slug=? AND durum=1");
        $stmt->execute([$rota]);
        if ($stmt->fetch()) {
            $_GET['slug'] = $rota;
            require __DIR__ . '/frontend/pages/sayfa.php';
        } else {
            http_response_code(404);
            require __DIR__ . '/frontend/pages/404.php';
        }
        break;
}
