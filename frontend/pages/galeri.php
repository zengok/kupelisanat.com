<?php
require_once __DIR__ . '/../../trex/config/db.php';
// Galeri: tüm aktif ürün görselleri
$urunler = $pdo->query("
    SELECT u.baslik, u.slug, u.gorsel, u.gorsel2, u.gorsel3, k.baslik as kat_ad, k.slug as kat_slug
    FROM urunler u
    LEFT JOIN urun_kategorileri k ON u.kategori_id=k.id
    WHERE u.durum=1 AND u.gorsel!=''
    ORDER BY u.sira ASC, u.id ASC
")->fetchAll();

$kategoriler = $pdo->query("SELECT * FROM urun_kategorileri WHERE durum=1 ORDER BY sira ASC")->fetchAll();

$meta_title  = 'Galeri – ' . ayar('site_adi');
$meta_desc   = 'Küpeli Sanat özgün eserler galerisi.';
$sayfa_baslik = 'Galeri';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Galeri</div>
  <h1 class="page-hero-title">Eserler <em>Galerisi</em></h1>
  <p class="page-hero-sub"><?= count($urunler) ?> özgün eser</p>
</div>

<!-- Kategori Filtresi -->
<?php if (!empty($kategoriler)): ?>
<div style="padding:32px 48px 0;display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
  <a href="<?= SITE_URL ?>/galeri" class="filter-tab <?= !isset($_GET['kat']) ? 'active' : '' ?>" style="text-decoration:none;">Tümü</a>
  <?php foreach ($kategoriler as $kat): ?>
  <a href="<?= SITE_URL ?>/galeri?kat=<?= htmlspecialchars($kat['slug']) ?>"
     class="filter-tab <?= ($_GET['kat'] ?? '') === $kat['slug'] ? 'active' : '' ?>"
     style="text-decoration:none;"><?= htmlspecialchars($kat['baslik']) ?></a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<section style="padding:40px 48px 64px;background:var(--warm);">
  <div class="urunler-grid">
    <?php
    $filtre = $_GET['kat'] ?? '';
    foreach ($urunler as $u):
      if ($filtre && $u['kat_slug'] !== $filtre) continue;
      $src = SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel']);
    ?>
    <a href="<?= SITE_URL ?>/urun/<?= htmlspecialchars($u['slug']) ?>" class="urun-card" style="text-decoration:none;">
      <img src="<?= $src ?>" alt="<?= htmlspecialchars($u['baslik']) ?>" loading="lazy">
      <div class="urun-overlay">
        <div class="urun-cat"><?= htmlspecialchars($u['kat_ad'] ?: 'Eser') ?></div>
        <div class="urun-title"><?= htmlspecialchars($u['baslik']) ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
  <?php if (empty($urunler)): ?>
  <p style="text-align:center;padding:48px;color:var(--muted);">Henüz eser eklenmemiş.</p>
  <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
