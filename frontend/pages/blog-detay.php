<?php
require_once __DIR__ . '/../../trex/config/db.php';
$slug = $_GET['slug'] ?? '';
$stmt = $pdo->prepare("SELECT b.*, k.baslik as kat_ad FROM blog b LEFT JOIN blog_kategorileri k ON b.kategori_id=k.id WHERE b.slug=? AND b.durum=1 ");
$stmt->execute([$slug]);
$b = $stmt->fetch();
if (!$b) { header('Location: ' . SITE_URL . '/blog'); exit; }

$meta_title    = htmlspecialchars($b['baslik']) . ' – ' . ayar('site_adi');
$meta_desc     = mb_substr(strip_tags($b['icerik']), 0, 160);
$meta_og_image = $b['gorsel'] ? SITE_URL.'/trex/assets/img/blog/'.htmlspecialchars($b['gorsel']) : '';
$sayfa_baslik  = $b['baslik'];

$diger = $pdo->query("SELECT baslik,slug,gorsel FROM blog WHERE durum=1 ORDER BY yayin_tarihi DESC LIMIT 4")->fetchAll();
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-hero">
  <div class="section-tag page-hero-tag"><?= htmlspecialchars($b['kat_ad'] ?: 'Blog') ?></div>
  <h1 class="page-hero-title" style="max-width:700px;"><?= htmlspecialchars($b['baslik']) ?></h1>
  <p class="page-hero-sub"><?= $b['yayin_tarihi'] ? date('d F Y', strtotime($b['yayin_tarihi'])) : '' ?></p>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:48px;padding:64px 48px;max-width:1200px;margin:0 auto;">
  <article>
    <?php if ($b['gorsel']): ?>
    <div style="aspect-ratio:16/9;overflow:hidden;margin-bottom:40px;">
      <img src="<?= SITE_URL ?>/trex/assets/img/blog/<?= htmlspecialchars($b['gorsel']) ?>"
           alt="<?= htmlspecialchars($b['baslik']) ?>" style="width:100%;height:100%;object-fit:cover;">
    </div>
    <?php endif; ?>
    <div class="prose"><?= $b['icerik'] ?></div>
  </article>

  <aside>
    <div style="background:var(--warm);padding:32px;margin-bottom:24px;">
      <div class="section-tag" style="margin-bottom:16px;">Son Yazılar</div>
      <?php foreach ($diger as $d): ?>
      <?php if ($d['slug'] !== $slug): ?>
      <a href="<?= SITE_URL ?>/blog/<?= htmlspecialchars($d['slug']) ?>"
         style="display:block;padding:12px 0;border-bottom:1px solid rgba(61,43,31,0.1);font-size:14px;font-weight:300;color:var(--dark);transition:color .3s;"
         onmouseover="this.style.color='var(--sienna)'" onmouseout="this.style.color='var(--dark)'">
        <?= htmlspecialchars($d['baslik']) ?> →
      </a>
      <?php endif; ?>
      <?php endforeach; ?>
    </div>
    <a href="<?= SITE_URL ?>/#siparis" style="display:block;background:var(--sienna);padding:32px;color:var(--white);font-family:var(--font-serif);font-size:1.2rem;font-weight:300;transition:background .3s;" onmouseover="this.style.background='var(--dark)'" onmouseout="this.style.background='var(--sienna)'">
      Projeniz için teklif alın →
    </a>
  </aside>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
