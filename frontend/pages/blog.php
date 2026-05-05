<?php
require_once __DIR__ . '/../../trex/config/db.php';
$meta_title   = 'Blog – ' . ayar('site_adi');
$meta_desc    = 'Sanat dünyasından yazılar ve ilham kaynakları.';
$sayfa_baslik = 'Blog';

$kategoriler = $pdo->query("SELECT * FROM blog_kategorileri WHERE durum=1 ORDER BY sira ASC")->fetchAll();
$aktifKat    = isset($_GET['kat']) ? (int)$_GET['kat'] : 0;
$sayfa       = max(1, (int)($_GET['s'] ?? 1));
$perPage     = 9;
$offset      = ($sayfa - 1) * $perPage;

if ($aktifKat) {
    $total = $pdo->prepare("SELECT COUNT(*) FROM blog WHERE durum=1  AND kategori_id=?");
    $total->execute([$aktifKat]);
    $stmt = $pdo->prepare("SELECT b.*, k.baslik as kat_ad FROM blog b LEFT JOIN blog_kategorileri k ON b.kategori_id=k.id WHERE b.durum=1 AND b.kategori_id=? ORDER BY b.yayin_tarihi DESC LIMIT $perPage OFFSET $offset");
    $stmt->execute([$aktifKat]);
} else {
    $total = $pdo->query("SELECT COUNT(*) FROM blog WHERE durum=1 ");
    $stmt  = $pdo->query("SELECT b.*, k.baslik as kat_ad FROM blog b LEFT JOIN blog_kategorileri k ON b.kategori_id=k.id WHERE b.durum=1 ORDER BY b.yayin_tarihi DESC LIMIT $perPage OFFSET $offset");
}
$toplamYazi = $total->fetchColumn();
$bloglar    = $stmt->fetchAll();
$toplamSayfa= ceil($toplamYazi / $perPage);

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag">Blog</div>
  <h1 class="page-hero-title">Sanat Dünyasından <em>Yazılar</em></h1>
  <p class="page-hero-sub">İlham ve bilgi dolu içerikler.</p>
</div>

<section style="padding:48px;background:var(--cream);">
  <div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px;">
    <a href="<?= SITE_URL ?>/blog" style="font-size:12px;letter-spacing:1.5px;text-transform:uppercase;padding:8px 20px;border-bottom:1px solid <?= !$aktifKat?'var(--sienna)':'transparent' ?>;color:<?= !$aktifKat?'var(--dark)':'var(--muted)' ?>;font-weight:300;transition:all .3s;">Tümü</a>
    <?php foreach ($kategoriler as $k): ?>
    <a href="<?= SITE_URL ?>/blog?kat=<?= $k['id'] ?>" style="font-size:12px;letter-spacing:1.5px;text-transform:uppercase;padding:8px 20px;border-bottom:1px solid <?= $aktifKat==$k['id']?'var(--sienna)':'transparent' ?>;color:<?= $aktifKat==$k['id']?'var(--dark)':'var(--muted)' ?>;font-weight:300;transition:all .3s;"><?= htmlspecialchars($k['baslik']) ?></a>
    <?php endforeach; ?>
  </div>

  <div class="blog-list-grid">
    <?php
    $bgColors=['linear-gradient(145deg,#8B6B4A,#C9A87C)','linear-gradient(145deg,#9A7A5A,#5A3E2B)','linear-gradient(145deg,#C9A87C,#8B6B4A)','linear-gradient(145deg,#3D2B1F,#6B4A30)'];
    foreach ($bloglar as $bi => $b): ?>
    <a href="<?= SITE_URL ?>/blog/<?= htmlspecialchars($b['slug']) ?>" class="blog-card">
      <div class="blog-img">
        <?php if ($b['gorsel']): ?>
        <img src="<?= SITE_URL ?>/trex/assets/img/blog/<?= htmlspecialchars($b['gorsel']) ?>" alt="<?= htmlspecialchars($b['baslik']) ?>" loading="lazy">
        <?php else: ?>
        <div style="width:100%;height:100%;background:<?= $bgColors[$bi%4] ?>;"></div>
        <?php endif; ?>
      </div>
      <div class="blog-content">
        <div class="blog-cat"><?= htmlspecialchars($b['kat_ad'] ?: 'Makale') ?></div>
        <div class="blog-title"><?= htmlspecialchars($b['baslik']) ?></div>
        <div class="blog-date"><?= $b['yayin_tarihi'] ? date('d F Y', strtotime($b['yayin_tarihi'])) : '' ?></div>
      </div>
    </a>
    <?php endforeach; ?>
  </div>

  <?php if ($toplamSayfa > 1): ?>
  <div style="display:flex;justify-content:center;gap:8px;margin-top:48px;">
    <?php for ($p=1;$p<=$toplamSayfa;$p++): ?>
    <a href="?<?= $aktifKat?"kat=$aktifKat&" : '' ?>s=<?= $p ?>"
       style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:300;background:<?= $p==$sayfa?'var(--sienna)':'var(--warm)' ?>;color:<?= $p==$sayfa?'var(--white)':'var(--dark)' ?>;transition:all .3s;">
      <?= $p ?>
    </a>
    <?php endfor; ?>
  </div>
  <?php endif; ?>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
