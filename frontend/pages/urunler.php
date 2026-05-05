<?php
require_once __DIR__ . '/../../trex/config/db.php';
$meta_title   = 'Koleksiyon – ' . ayar('site_adi');
$meta_desc    = 'Özgün sanat eserleri koleksiyonu.';
$sayfa_baslik = 'Koleksiyon';

$kategoriler = $pdo->query("SELECT * FROM urun_kategorileri WHERE durum=1 ORDER BY sira ASC")->fetchAll();
$aktifKat = isset($_GET['kat']) ? (int)$_GET['kat'] : 0;
if ($aktifKat) {
    $stmt = $pdo->prepare("SELECT u.*, k.baslik as kat_ad FROM urunler u LEFT JOIN urun_kategorileri k ON u.kategori_id=k.id WHERE u.durum=1 AND u.kategori_id=? ORDER BY u.sira ASC, u.id ASC");
    $stmt->execute([$aktifKat]);
} else {
    $stmt = $pdo->query("SELECT u.*, k.baslik as kat_ad FROM urunler u LEFT JOIN urun_kategorileri k ON u.kategori_id=k.id WHERE u.durum=1 ORDER BY u.sira ASC, u.id ASC");
}
$urunler = $stmt->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Koleksiyon</div>
  <h1 class="page-hero-title">Özgün <em>Eserler</em></h1>
  <p class="page-hero-sub">Her çalışma sizin için yaratılmıştır.</p>
</div>

<section style="padding:48px;background:var(--warm);">
  <div class="urunler-header" style="padding:0 0 40px;margin:0;">
    <div></div>
    <div class="filter-tabs">
      <a href="<?= SITE_URL ?>/koleksiyon" class="filter-tab <?= !$aktifKat?'active':'' ?>">Tümü</a>
      <?php foreach ($kategoriler as $k): ?>
      <a href="<?= SITE_URL ?>/koleksiyon?kat=<?= $k['id'] ?>" class="filter-tab <?= $aktifKat==$k['id']?'active':'' ?>"><?= htmlspecialchars($k['baslik']) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="urunler-grid">
    <?php foreach ($urunler as $u): ?>
    <?php $src = $u['gorsel'] ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel']) : ''; ?>
    <a href="<?= SITE_URL ?>/urun/<?= htmlspecialchars($u['slug']) ?>" class="urun-card" style="text-decoration:none;">
      <?php if ($src): ?>
      <img src="<?= $src ?>" alt="<?= htmlspecialchars($u['baslik']) ?>" loading="lazy">
      <?php else: ?>
      <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--sienna),var(--dark));"></div>
      <?php endif; ?>
      <div class="urun-overlay">
        <div class="urun-cat"><?= htmlspecialchars($u['kat_ad'] ?: 'Eser') ?></div>
        <div class="urun-title"><?= htmlspecialchars($u['baslik']) ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
