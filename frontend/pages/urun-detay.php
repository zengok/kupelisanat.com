<?php
require_once __DIR__ . '/../../trex/config/db.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT u.*, k.ad as kat_ad FROM urunler u LEFT JOIN urun_kategorileri k ON u.kategori_id=k.id WHERE u.slug=? AND u.durum=1");
$stmt->execute([$slug]);
$u = $stmt->fetch();
if (!$u) { header('Location: ' . SITE_URL . '/koleksiyon'); exit; }

$meta_title   = htmlspecialchars($u['baslik']) . ' – ' . ayar('site_adi');
$meta_desc    = mb_substr(strip_tags($u['aciklama'] ?? ''), 0, 160);
$meta_og_image = $u['gorsel'] ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel']) : '';
$sayfa_baslik  = $u['baslik'];

$gorseller = array_filter([
    $u['gorsel']  ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel'])  : null,
    !empty($u['gorsel2']) ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel2']) : null,
    !empty($u['gorsel3']) ? SITE_URL.'/trex/assets/img/urunler/'.htmlspecialchars($u['gorsel3']) : null,
]);
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero" style="padding-bottom:40px;">
  <div class="section-tag page-hero-tag"><?= htmlspecialchars($u['kat_ad'] ?: 'Eser') ?></div>
  <h1 class="page-hero-title"><?= htmlspecialchars($u['baslik']) ?></h1>
</div>

<div class="urun-detail-grid">
  <div class="urun-detail-gallery">
    <div class="urun-detail-main" id="mainThumb"
         onclick="openLightbox('<?= $gorseller ? reset($gorseller) : '' ?>', <?= json_encode(array_values($gorseller)) ?>, 0)">
      <?php if ($gorseller): ?>
      <img src="<?= reset($gorseller) ?>" alt="<?= htmlspecialchars($u['baslik']) ?>" id="mainImg">
      <?php endif; ?>
    </div>
    <?php if (count($gorseller) > 1): ?>
    <div class="urun-detail-thumbs">
      <?php foreach (array_values($gorseller) as $gi => $g): ?>
      <div class="urun-detail-thumb <?= $gi===0?'active':'' ?>" onclick="switchImg('<?= $g ?>',<?= $gi ?>)">
        <img src="<?= $g ?>" alt="" loading="lazy">
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <div class="urun-detail-info">
    <div class="section-tag"><?= htmlspecialchars($u['kat_ad'] ?: 'Eser') ?></div>
    <h2 style="font-family:var(--font-serif);font-size:2rem;font-weight:300;color:var(--dark);margin:8px 0;">
      <?= htmlspecialchars($u['baslik']) ?>
    </h2>
    <?php if (!empty($u['fiyat'])): ?>
    <div class="urun-price"><?= number_format($u['fiyat'], 2, ',', '.') ?> ₺</div>
    <?php endif; ?>
    <div class="prose" style="margin-bottom:32px;"><?= $u['aciklama'] ?? '' ?></div>
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
      <a href="<?= SITE_URL ?>/#siparis" class="btn-primary">Teklif Al →</a>
      <a href="<?= SITE_URL ?>/koleksiyon" class="btn-outline">← Koleksiyona Dön</a>
    </div>
  </div>
</div>

<?php
$gorsArr = json_encode(array_values($gorseller));
$extra_js = <<<JS
<script>
var _thumbs = $gorsArr;
function switchImg(src, idx) {
  document.getElementById('mainImg').src = src;
  document.querySelectorAll('.urun-detail-thumb').forEach(function(t,i){
    t.classList.toggle('active', i===idx);
  });
}
</script>
JS;
require_once __DIR__ . '/../includes/footer.php';
?>
