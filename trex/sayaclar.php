<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Sayaçlar';
if (isset($_POST['ekle'])) { csrfDogrula(); $pdo->prepare("INSERT INTO sayaclar (baslik,deger,ikon,birim,sira) VALUES (?,?,?,?,?)")->execute([$_POST['baslik'],(int)$_POST['deger'],$_POST['ikon'],$_POST['birim'],(int)$_POST['sira']]); flashMesaj('basarili','Sayaç eklendi.'); adminRedirect("sayaclar.php"); }
if (isset($_POST['guncelle'])) { csrfDogrula(); $pdo->prepare("UPDATE sayaclar SET baslik=?,deger=?,ikon=?,birim=?,sira=?,durum=? WHERE id=?")->execute([$_POST['baslik'],(int)$_POST['deger'],$_POST['ikon'],$_POST['birim'],(int)$_POST['sira'],isset($_POST['durum'])?1:0,(int)$_POST['id']]); flashMesaj('basarili','Güncellendi.'); adminRedirect("sayaclar.php"); }
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) { csrfDogrula(); $pdo->prepare("DELETE FROM sayaclar WHERE id=?")->execute([(int)$_GET['sil']]); flashMesaj('basarili','Silindi.'); adminRedirect("sayaclar.php"); }
$sayaclar = $pdo->query("SELECT * FROM sayaclar ORDER BY sira,id")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-4 mb-4">
    <div class="admin-card">
      <div class="card-header-custom"><h5>Yeni Sayaç</h5></div>
      <div class="card-body-custom">
        <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="ekle" value="1">
          <div class="form-group"><label>Başlık</label><input type="text" name="baslik" class="form-control" required placeholder="Tamamlanan Proje"></div>
          <div class="form-group"><label>Değer</label><input type="number" name="deger" class="form-control" value="0"></div>
          <div class="form-group"><label>Birim Eki</label><input type="text" name="birim" class="form-control" placeholder="+ veya boş"></div>
          <div class="form-group"><label>İkon</label><input type="text" name="ikon" class="form-control" value="fas fa-star"></div>
          <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="0"></div>
          <button type="submit" class="btn btn-renk btn-block">Ekle</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="row">
    <?php foreach ($sayaclar as $s): ?>
    <div class="col-md-6 mb-3">
      <div class="admin-card p-3">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div style="width:48px;height:48px;background:var(--renk);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px"><i class="<?= htmlspecialchars($s['ikon']) ?>"></i></div>
          <div style="margin-left:10px">
            <strong style="font-size:22px"><?= $s['deger'] ?><?= htmlspecialchars($s['birim']) ?></strong>
            <div style="font-size:12px;color:#666"><?= htmlspecialchars($s['baslik']) ?></div>
          </div>
          <div class="ml-auto">
            <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#editSayac<?= $s['id'] ?>"><i class="fas fa-edit"></i></button>
            <a href="sayaclar.php?sil=<?= $s['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
          </div>
        </div>
        <span class="badge badge-status durum-toggle <?= $s['durum']?'badge-aktif':'badge-pasif' ?>" data-id="<?= $s['id'] ?>" data-tablo="sayaclar" style="cursor:pointer"><?= $s['durum']?'Aktif':'Pasif' ?></span>
      </div>
    </div>
    <div class="modal fade" id="editSayac<?= $s['id'] ?>"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Düzenle</h5><button class="close" data-dismiss="modal">&times;</button></div>
    <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="guncelle" value="1"><input type="hidden" name="id" value="<?= $s['id'] ?>">
    <div class="modal-body">
      <div class="form-group"><label>Başlık</label><input type="text" name="baslik" class="form-control" value="<?= htmlspecialchars($s['baslik']) ?>"></div>
      <div class="form-group"><label>Değer</label><input type="number" name="deger" class="form-control" value="<?= $s['deger'] ?>"></div>
      <div class="form-group"><label>Birim Eki</label><input type="text" name="birim" class="form-control" value="<?= htmlspecialchars($s['birim']) ?>"></div>
      <div class="form-group"><label>İkon</label><input type="text" name="ikon" class="form-control" value="<?= htmlspecialchars($s['ikon']) ?>"></div>
      <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="<?= $s['sira'] ?>"></div>
      <div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="sd<?= $s['id'] ?>" name="durum" value="1" <?= $s['durum']?'checked':'' ?>><label class="custom-control-label" for="sd<?= $s['id'] ?>">Aktif</label></div>
    </div>
    <div class="modal-footer"><button type="submit" class="btn btn-renk">Kaydet</button></div>
    </form></div></div></div>
    <?php endforeach; ?>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
