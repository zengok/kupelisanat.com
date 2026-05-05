<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Kolay Erişim Butonları';
if (isset($_POST['ekle'])) { csrfDogrula(); $pdo->prepare("INSERT INTO kolay_erisim (baslik,link,ikon,renk,sira) VALUES (?,?,?,?,?)")->execute([$_POST['baslik'],$_POST['link'],$_POST['ikon'],$_POST['renk']?:'#90C8B4',(int)$_POST['sira']]); flashMesaj('basarili','Buton eklendi.'); adminRedirect("kolay-erisim.php"); }
if (isset($_POST['guncelle'])) { csrfDogrula(); $pdo->prepare("UPDATE kolay_erisim SET baslik=?,link=?,ikon=?,renk=?,sira=?,durum=? WHERE id=?")->execute([$_POST['baslik'],$_POST['link'],$_POST['ikon'],$_POST['renk'],(int)$_POST['sira'],isset($_POST['durum'])?1:0,(int)$_POST['id']]); flashMesaj('basarili','Güncellendi.'); adminRedirect("kolay-erisim.php"); }
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) { csrfDogrula(); $pdo->prepare("DELETE FROM kolay_erisim WHERE id=?")->execute([(int)$_GET['sil']]); flashMesaj('basarili','Silindi.'); adminRedirect("kolay-erisim.php"); }
$butonlar = $pdo->query("SELECT * FROM kolay_erisim ORDER BY sira")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-4 mb-4">
    <div class="admin-card">
      <div class="card-header-custom"><h5>Yeni Buton</h5></div>
      <div class="card-body-custom">
        <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="ekle" value="1">
          <div class="form-group"><label>Başlık</label><input type="text" name="baslik" class="form-control" required></div>
          <div class="form-group"><label>Link</label><input type="text" name="link" class="form-control" required></div>
          <div class="form-group"><label>İkon <small><a href="https://fontawesome.com/icons" target="_blank">FA</a></small></label><input type="text" name="ikon" class="form-control" value="fas fa-link"></div>
          <div class="form-group"><label>Renk</label><input type="color" name="renk" class="form-control" value="#90C8B4" style="height:40px"></div>
          <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="0"></div>
          <button type="submit" class="btn btn-renk btn-block">Ekle</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-grip-dots-vertical mr-2" style="color:var(--renk)"></i>Butonlar (<?= count($butonlar) ?>)</h5></div>
      <div class="card-body-custom p-0">
        <table class="table table-hover mb-0">
          <thead class="thead-light"><tr><th>İkon</th><th>Başlık</th><th>Link</th><th>Durum</th><th>İşlem</th></tr></thead>
          <tbody>
          <?php foreach ($butonlar as $b): ?>
          <tr>
            <td><span style="background:<?= htmlspecialchars($b['renk']) ?>;color:#fff;width:34px;height:34px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center"><i class="<?= htmlspecialchars($b['ikon']) ?>"></i></span></td>
            <td><strong><?= htmlspecialchars($b['baslik']) ?></strong></td>
            <td style="font-size:12px"><code><?= htmlspecialchars(mb_substr($b['link'],0,40)) ?></code></td>
            <td><span class="badge badge-status durum-toggle <?= $b['durum']?'badge-aktif':'badge-pasif' ?>" data-id="<?= $b['id'] ?>" data-tablo="kolay_erisim" style="cursor:pointer"><?= $b['durum']?'Aktif':'Pasif' ?></span></td>
            <td>
              <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#editKE<?= $b['id'] ?>"><i class="fas fa-edit"></i></button>
              <a href="kolay-erisim.php?sil=<?= $b['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <div class="modal fade" id="editKE<?= $b['id'] ?>"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Düzenle</h5><button class="close" data-dismiss="modal">&times;</button></div>
          <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="guncelle" value="1"><input type="hidden" name="id" value="<?= $b['id'] ?>">
          <div class="modal-body">
            <div class="form-group"><label>Başlık</label><input type="text" name="baslik" class="form-control" value="<?= htmlspecialchars($b['baslik']) ?>"></div>
            <div class="form-group"><label>Link</label><input type="text" name="link" class="form-control" value="<?= htmlspecialchars($b['link']) ?>"></div>
            <div class="form-group"><label>İkon</label><input type="text" name="ikon" class="form-control" value="<?= htmlspecialchars($b['ikon']) ?>"></div>
            <div class="form-group"><label>Renk</label><input type="color" name="renk" class="form-control" value="<?= htmlspecialchars($b['renk']) ?>" style="height:40px"></div>
            <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="<?= $b['sira'] ?>"></div>
            <div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="ked<?= $b['id'] ?>" name="durum" value="1" <?= $b['durum']?'checked':'' ?>><label class="custom-control-label" for="ked<?= $b['id'] ?>">Aktif</label></div>
          </div>
          <div class="modal-footer"><button type="submit" class="btn btn-renk">Kaydet</button></div>
          </form></div></div></div>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
