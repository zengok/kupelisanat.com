<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Teklif Talepleri';
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    csrfDogrula();
    $pdo->prepare("DELETE FROM randevular WHERE id=?")->execute([(int)$_GET['sil']]);
    flashMesaj('basarili','Kayıt silindi.'); adminRedirect("randevular.php");
}
$durumFilter = $_GET['durum'] ?? '';
$sql = "SELECT * FROM randevular";
$params = [];
if ($durumFilter) { $sql .= " WHERE durum=?"; $params[] = $durumFilter; }
$sql .= " ORDER BY olusturma DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$randevular = $stmt->fetchAll();
$durumLabels = ['yeni'=>'Yeni','incelendi'=>'İncelendi','iletisime_gecildi'=>'İletişime Geçildi','tamamlandi'=>'Tamamlandı','iptal'=>'İptal'];
$durumRenkler = ['yeni'=>'primary','incelendi'=>'info','iletisime_gecildi'=>'warning','tamamlandi'=>'success','iptal'=>'danger'];
require_once __DIR__ . '/includes/header.php';
?>
<div class="mb-3">
  <a href="randevular.php" class="btn btn-sm <?= !$durumFilter?'btn-renk':'btn-outline-secondary' ?>">Tümü</a>
  <?php foreach ($durumLabels as $d => $l): ?>
  <a href="randevular.php?durum=<?= $d ?>" class="btn btn-sm <?= $durumFilter===$d?'btn-renk':'btn-outline-secondary' ?>"><?= $l ?></a>
  <?php endforeach; ?>
</div>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-calendar-check mr-2" style="color:var(--renk)"></i>Teklifler (<?= count($randevular) ?>)</h5>
  </div>
  <div class="card-body-custom p-0">
    <div class="table-responsive">
    <table class="table datatable table-hover mb-0">
      <thead class="thead-light"><tr><th>#</th><th>Ad Soyad</th><th>E-posta</th><th>Telefon</th><th>Hizmet</th><th>Tarih</th><th>Durum</th><th>İşlem</th></tr></thead>
      <tbody>
      <?php foreach ($randevular as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td class="font-weight-600"><?= htmlspecialchars($r['ad_soyad']) ?></td>
        <td><?= htmlspecialchars($r['email']) ?></td>
        <td><?= htmlspecialchars($r['telefon'] ?: '—') ?></td>
        <td><?= htmlspecialchars(mb_substr($r['hizmet'],0,30)) ?></td>
        <td><?= tarihFormat($r['olusturma'],'d.m.Y') ?></td>
        <td>
          <select class="form-control form-control-sm randevu-durum-select" data-id="<?= $r['id'] ?>" style="min-width:130px">
            <?php foreach ($durumLabels as $d => $l): ?>
            <option value="<?= $d ?>" <?= $r['durum']===$d?'selected':'' ?>><?= $l ?></option>
            <?php endforeach; ?>
          </select>
        </td>
        <td><a href="randevular.php?sil=<?= $r['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>
<?php
$extra_js = '<script>
$(document).on("change",".randevu-durum-select",function(){
  var id=$(this).data("id"), durum=$(this).val();
  $.post("<?= SITE_URL ?>/trex/controller/ajax.php?<?= session_name() ?>=<?= session_id() ?>",{islem:"randevu_durum",id:id,durum:durum,csrf_token:"<?= csrfToken() ?>"},function(r){
    if(!r.success) alert("Hata: "+(r.mesaj||"Bilinmeyen"));
  },"json");
});
</script>';
require_once __DIR__ . '/includes/footer.php'; ?>
