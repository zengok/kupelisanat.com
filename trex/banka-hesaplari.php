<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Banka Hesapları';
if (isset($_POST['ekle'])) { csrfDogrula(); $pdo->prepare("INSERT INTO banka_hesaplari (banka_adi,hesap_sahibi,iban,hesap_no,sube,para_birimi,sira) VALUES (?,?,?,?,?,?,?)")->execute([$_POST['banka_adi'],$_POST['hesap_sahibi'],$_POST['iban'],$_POST['hesap_no'],$_POST['sube'],$_POST['para_birimi'],(int)$_POST['sira']]); flashMesaj('basarili','Hesap eklendi.'); adminRedirect("banka-hesaplari.php"); }
if (isset($_POST['guncelle'])) { csrfDogrula(); $pdo->prepare("UPDATE banka_hesaplari SET banka_adi=?,hesap_sahibi=?,iban=?,hesap_no=?,sube=?,para_birimi=?,sira=?,durum=? WHERE id=?")->execute([$_POST['banka_adi'],$_POST['hesap_sahibi'],$_POST['iban'],$_POST['hesap_no'],$_POST['sube'],$_POST['para_birimi'],(int)$_POST['sira'],isset($_POST['durum'])?1:0,(int)$_POST['id']]); flashMesaj('basarili','Güncellendi.'); adminRedirect("banka-hesaplari.php"); }
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) { csrfDogrula(); $pdo->prepare("DELETE FROM banka_hesaplari WHERE id=?")->execute([(int)$_GET['sil']]); flashMesaj('basarili','Silindi.'); adminRedirect("banka-hesaplari.php"); }
$hesaplar = $pdo->query("SELECT * FROM banka_hesaplari ORDER BY sira")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-4 mb-4">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-plus mr-2" style="color:var(--renk)"></i>Yeni Hesap</h5></div>
      <div class="card-body-custom">
        <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="ekle" value="1">
          <div class="form-group"><label>Banka Adı *</label><input type="text" name="banka_adi" class="form-control" required></div>
          <div class="form-group"><label>Hesap Sahibi</label><input type="text" name="hesap_sahibi" class="form-control"></div>
          <div class="form-group"><label>IBAN</label><input type="text" name="iban" class="form-control" placeholder="TR00 0000 ..."></div>
          <div class="form-group"><label>Hesap No</label><input type="text" name="hesap_no" class="form-control"></div>
          <div class="form-group"><label>Şube</label><input type="text" name="sube" class="form-control"></div>
          <div class="form-group"><label>Para Birimi</label><select name="para_birimi" class="form-control"><option>TRY</option><option>USD</option><option>EUR</option></select></div>
          <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="0"></div>
          <button type="submit" class="btn btn-renk btn-block">Ekle</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <?php foreach ($hesaplar as $h): ?>
    <div class="admin-card mb-3">
      <div class="card-body-custom">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="mb-0 font-weight-700"><i class="fas fa-university mr-2" style="color:var(--renk)"></i><?= htmlspecialchars($h['banka_adi']) ?></h6>
          <div>
            <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#editBanka<?= $h['id'] ?>"><i class="fas fa-edit"></i></button>
            <a href="banka-hesaplari.php?sil=<?= $h['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
          </div>
        </div>
        <?php if ($h['hesap_sahibi']): ?><div><small class="text-muted">Hesap Sahibi:</small> <?= htmlspecialchars($h['hesap_sahibi']) ?></div><?php endif; ?>
        <?php if ($h['iban']): ?><div><small class="text-muted">IBAN:</small> <code><?= htmlspecialchars($h['iban']) ?></code></div><?php endif; ?>
        <?php if ($h['sube']): ?><div><small class="text-muted">Şube:</small> <?= htmlspecialchars($h['sube']) ?></div><?php endif; ?>
        <div><small class="text-muted">Para Birimi:</small> <?= htmlspecialchars($h['para_birimi']) ?></div>
      </div>
    </div>
    <!-- Edit Modal -->
    <div class="modal fade" id="editBanka<?= $h['id'] ?>"><div class="modal-dialog"><div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Düzenle</h5><button class="close" data-dismiss="modal">&times;</button></div>
      <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="guncelle" value="1"><input type="hidden" name="id" value="<?= $h['id'] ?>">
      <div class="modal-body">
        <div class="form-group"><label>Banka Adı</label><input type="text" name="banka_adi" class="form-control" value="<?= htmlspecialchars($h['banka_adi']) ?>"></div>
        <div class="form-group"><label>Hesap Sahibi</label><input type="text" name="hesap_sahibi" class="form-control" value="<?= htmlspecialchars($h['hesap_sahibi']) ?>"></div>
        <div class="form-group"><label>IBAN</label><input type="text" name="iban" class="form-control" value="<?= htmlspecialchars($h['iban']) ?>"></div>
        <div class="form-group"><label>Hesap No</label><input type="text" name="hesap_no" class="form-control" value="<?= htmlspecialchars($h['hesap_no']) ?>"></div>
        <div class="form-group"><label>Şube</label><input type="text" name="sube" class="form-control" value="<?= htmlspecialchars($h['sube']) ?>"></div>
        <div class="form-group"><label>Para Birimi</label><select name="para_birimi" class="form-control"><?php foreach(['TRY','USD','EUR'] as $pb): ?><option <?= $pb==$h['para_birimi']?'selected':'' ?>><?= $pb ?></option><?php endforeach; ?></select></div>
        <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="<?= $h['sira'] ?>"></div>
        <div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="bkd<?= $h['id'] ?>" name="durum" value="1" <?= $h['durum']?'checked':'' ?>><label class="custom-control-label" for="bkd<?= $h['id'] ?>">Aktif</label></div>
      </div>
      <div class="modal-footer"><button type="submit" class="btn btn-renk">Kaydet</button></div>
      </form>
    </div></div></div>
    <?php endforeach; ?>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
