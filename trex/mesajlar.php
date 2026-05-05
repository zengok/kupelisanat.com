<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Mesajlar';
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    csrfDogrula();
    $pdo->prepare("DELETE FROM mesajlar WHERE id=?")->execute([(int)$_GET['sil']]);
    flashMesaj('basarili','Mesaj silindi.'); adminRedirect("mesajlar.php");
}
$mesajlar = $pdo->query("SELECT * FROM mesajlar ORDER BY olusturma DESC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-envelope mr-2" style="color:var(--renk)"></i>Mesajlar (<?= count($mesajlar) ?>)</h5>
  </div>
  <div class="card-body-custom p-0">
    <div class="table-responsive">
    <table class="table datatable table-hover mb-0">
      <thead class="thead-light"><tr><th>#</th><th>Ad Soyad</th><th>E-posta</th><th>Telefon</th><th>Konu</th><th>Tarih</th><th>Durum</th><th>İşlem</th></tr></thead>
      <tbody>
      <?php foreach ($mesajlar as $m): ?>
      <tr style="<?= !$m['okundu'] ? 'font-weight:600;background:#fafff9;' : '' ?>">
        <td><?= $m['id'] ?></td>
        <td><?= htmlspecialchars($m['ad_soyad']) ?></td>
        <td><?= htmlspecialchars($m['email']) ?></td>
        <td><?= htmlspecialchars($m['telefon'] ?: '—') ?></td>
        <td><?= htmlspecialchars(mb_substr($m['konu'] ?: $m['mesaj'], 0, 40)) ?>...</td>
        <td><?= tarihFormat($m['olusturma'], 'd.m.Y H:i') ?></td>
        <td><?= $m['okundu'] ? '<span class="badge badge-secondary">Okundu</span>' : '<span class="badge badge-success">Yeni</span>' ?></td>
        <td>
          <a href="mesaj-detay.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
          <a href="mesajlar.php?sil=<?= $m['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
