<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Sayfalar';
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) { csrfDogrula(); $pdo->prepare("DELETE FROM sayfalar WHERE id=?")->execute([(int)$_GET['sil']]); flashMesaj('basarili','Silindi.'); adminRedirect("sayfalar.php"); }
$sayfalar = $pdo->query("SELECT * FROM sayfalar ORDER BY sira,id")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-file-alt mr-2" style="color:var(--renk)"></i>Statik Sayfalar (<?= count($sayfalar) ?>)</h5>
    <a href="sayfa-ekle.php" class="btn btn-renk btn-sm"><i class="fas fa-plus mr-1"></i>Yeni Sayfa</a>
  </div>
  <div class="card-body-custom p-0">
    <table class="table datatable table-hover mb-0">
      <thead class="thead-light"><tr><th>#</th><th>Başlık</th><th>Slug (URL)</th><th>Sıra</th><th>Durum</th><th>İşlem</th></tr></thead>
      <tbody>
      <?php foreach ($sayfalar as $s): ?>
      <tr>
        <td><?= $s['id'] ?></td>
        <td class="font-weight-600"><?= htmlspecialchars($s['baslik']) ?></td>
        <td><code><?= htmlspecialchars($s['slug']) ?></code></td>
        <td><?= $s['sira'] ?></td>
        <td><span class="badge badge-status durum-toggle <?= $s['durum']?'badge-aktif':'badge-pasif' ?>" data-id="<?= $s['id'] ?>" data-tablo="sayfalar" style="cursor:pointer"><?= $s['durum']?'Aktif':'Pasif' ?></span></td>
        <td>
          <a href="sayfa-ekle.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
          <a href="<?= SITE_URL ?>/sayfa-<?= htmlspecialchars($s['slug']) ?>-<?= $s['id'] ?>" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-eye"></i></a>
          <a href="sayfalar.php?sil=<?= $s['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
