<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Ürünler';

if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    csrfDogrula();
    $pdo->prepare("DELETE FROM urunler WHERE id=?")->execute([(int)$_GET['sil']]);
    flashMesaj('basarili','Ürün silindi.'); adminRedirect("urunler.php");
}

$katFilter = (int)($_GET['kat'] ?? 0);
$sql = "SELECT u.*, k.baslik AS kat_baslik FROM urunler u LEFT JOIN urun_kategorileri k ON k.id=u.kategori_id";
if ($katFilter) $sql .= " WHERE u.kategori_id=$katFilter";
$sql .= " ORDER BY u.sira ASC, u.id DESC";
$urunler = $pdo->query($sql)->fetchAll();
$kategoriler = $pdo->query("SELECT * FROM urun_kategorileri ORDER BY sira")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap:10px">
  <div>
    <a href="urunler.php" class="btn btn-sm <?= !$katFilter ? 'btn-renk' : 'btn-outline-secondary' ?>">Tümü</a>
    <?php foreach ($kategoriler as $k): ?>
    <a href="urunler.php?kat=<?= $k['id'] ?>" class="btn btn-sm <?= $katFilter==$k['id'] ? 'btn-renk' : 'btn-outline-secondary' ?>"><?= htmlspecialchars($k['baslik']) ?></a>
    <?php endforeach; ?>
  </div>
  <a href="urun-ekle.php" class="btn btn-renk btn-sm"><i class="fas fa-plus mr-1"></i>Yeni Ürün</a>
</div>
<div class="admin-card">
  <div class="card-header-custom"><h5><i class="fas fa-images mr-2" style="color:var(--renk)"></i>Ürünler (<?= count($urunler) ?>)</h5></div>
  <div class="card-body-custom p-0">
    <div class="table-responsive">
    <table class="table datatable table-hover mb-0">
      <thead class="thead-light"><tr><th>#</th><th>Görsel</th><th>Başlık</th><th>Kategori</th><th>Fiyat</th><th>Durum</th><th>İşlem</th></tr></thead>
      <tbody>
      <?php foreach ($urunler as $u): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?php if ($u['gorsel']): ?><img src="<?= SITE_URL ?>/trex/assets/img/urunler/<?= htmlspecialchars($u['gorsel']) ?>" class="table-img"><?php else: ?><div class="table-img d-flex align-items-center justify-content-center text-muted"><i class="fas fa-image"></i></div><?php endif; ?></td>
        <td class="font-weight-600"><?= htmlspecialchars($u['baslik']) ?></td>
        <td><?= htmlspecialchars($u['kat_baslik'] ?? '-') ?></td>
        <td><?php if ($u['fiyat']): ?><?php if ($u['indirimli_fiyat']): ?><del class="text-muted"><?= number_format($u['fiyat'],2) ?></del> <strong><?= number_format($u['indirimli_fiyat'],2) ?></strong><?php else: ?><?= number_format($u['fiyat'],2) ?><?php endif; ?> <?= $u['para_birimi'] ?><?php else: ?><span class="text-muted">—</span><?php endif; ?></td>
        <td><span class="badge badge-status durum-toggle <?= $u['durum'] ? 'badge-aktif' : 'badge-pasif' ?>" data-id="<?= $u['id'] ?>" data-tablo="urunler" style="cursor:pointer"><?= $u['durum'] ? 'Aktif' : 'Pasif' ?></span></td>
        <td>
          <a href="urun-duzenle.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
          <a href="<?= SITE_URL ?>/urun-<?= htmlspecialchars($u['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
          <a href="urunler.php?sil=<?= $u['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
