<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Blog';
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    csrfDogrula();
    $pdo->prepare("DELETE FROM blog WHERE id=?")->execute([(int)$_GET['sil']]);
    flashMesaj('basarili','Blog yazısı silindi.'); adminRedirect("blog.php");
}
$yazilar = $pdo->query("SELECT b.*, k.baslik AS kat FROM blog b LEFT JOIN blog_kategorileri k ON k.id=b.kategori_id ORDER BY b.yayin_tarihi DESC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-newspaper mr-2" style="color:var(--renk)"></i>Blog (<?= count($yazilar) ?>)</h5>
    <a href="blog-ekle.php" class="btn btn-renk btn-sm"><i class="fas fa-plus mr-1"></i>Yeni Yazı</a>
  </div>
  <div class="card-body-custom p-0">
    <div class="table-responsive">
    <table class="table datatable table-hover mb-0">
      <thead class="thead-light"><tr><th>#</th><th>Görsel</th><th>Başlık</th><th>Kategori</th><th>Yazar</th><th>Yayın Tarihi</th><th>Durum</th><th>İşlem</th></tr></thead>
      <tbody>
      <?php foreach ($yazilar as $y): ?>
      <tr>
        <td><?= $y['id'] ?></td>
        <td><?php if ($y['gorsel']): ?><img src="<?= SITE_URL ?>/trex/assets/img/blog/<?= htmlspecialchars($y['gorsel']) ?>" class="table-img"><?php else: ?><div class="table-img d-flex align-items-center justify-content-center text-muted"><i class="fas fa-newspaper"></i></div><?php endif; ?></td>
        <td class="font-weight-600"><?= htmlspecialchars($y['baslik']) ?></td>
        <td><?= htmlspecialchars($y['kat'] ?? '-') ?></td>
        <td><?= htmlspecialchars($y['yazar']) ?></td>
        <td><?= tarihFormat($y['yayin_tarihi']) ?></td>
        <td><span class="badge badge-status durum-toggle <?= $y['durum'] ? 'badge-aktif' : 'badge-pasif' ?>" data-id="<?= $y['id'] ?>" data-tablo="blog" style="cursor:pointer"><?= $y['durum'] ? 'Aktif' : 'Pasif' ?></span></td>
        <td>
          <a href="blog-duzenle.php?id=<?= $y['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
          <a href="<?= SITE_URL ?>/blog-<?= htmlspecialchars($y['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
          <a href="blog.php?sil=<?= $y['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
