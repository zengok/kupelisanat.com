<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Hizmetler';

// Sil
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    csrfDogrula();
    $pdo->prepare("DELETE FROM hizmetler WHERE id=?")->execute([(int)$_GET['sil']]);
    flashMesaj('basarili','Hizmet silindi.'); adminRedirect("hizmetler.php");
}

$hizmetler = $pdo->query("SELECT * FROM hizmetler ORDER BY sira ASC, id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-paint-brush mr-2" style="color:var(--renk)"></i>Hizmetler (<?= count($hizmetler) ?>)</h5>
    <a href="<?= adminUrl('hizmet-ekle.php') ?>" class="btn btn-renk btn-sm"><i class="fas fa-plus mr-1"></i>Yeni Hizmet</a>
  </div>
  <div class="card-body-custom p-0">
    <div class="table-responsive">
    <table class="table datatable table-hover mb-0">
      <thead class="thead-light">
        <tr><th width="50">#</th><th width="70">Görsel</th><th>Başlık</th><th>Slug</th><th>Sıra</th><th>Durum</th><th width="130">İşlem</th></tr>
      </thead>
      <tbody>
      <?php foreach ($hizmetler as $h): ?>
      <tr>
        <td><?= $h['id'] ?></td>
        <td>
          <?php if ($h['gorsel']): ?>
          <img src="<?= SITE_URL ?>/trex/assets/img/hizmetler/<?= htmlspecialchars($h['gorsel']) ?>" class="table-img">
          <?php else: ?>
          <div class="table-img d-flex align-items-center justify-content-center text-muted"><i class="<?= htmlspecialchars($h['ikon']) ?>"></i></div>
          <?php endif; ?>
        </td>
        <td class="font-weight-600"><?= htmlspecialchars($h['baslik']) ?></td>
        <td><code><?= htmlspecialchars($h['slug']) ?></code></td>
        <td><?= $h['sira'] ?></td>
        <td>
          <span class="badge badge-status durum-toggle <?= $h['durum'] ? 'badge-aktif' : 'badge-pasif' ?>"
                data-id="<?= $h['id'] ?>" data-tablo="hizmetler" style="cursor:pointer">
            <?= $h['durum'] ? 'Aktif' : 'Pasif' ?>
          </span>
        </td>
        <td>
          <a href="<?= adminUrl('hizmet-duzenle.php?id=' . $h['id']) ?>" class="btn btn-sm btn-outline-primary" title="Düzenle"><i class="fas fa-edit"></i></a>
          <a href="<?= SITE_URL ?>/hizmet-<?= htmlspecialchars($h['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-info" title="Görüntüle"><i class="fas fa-eye"></i></a>
          <a href="hizmetler.php?sil=<?= $h['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil" title="Sil"><i class="fas fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
