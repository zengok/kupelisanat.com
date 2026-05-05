<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Menü Yönetimi';

if (isset($_POST['ekle'])) { csrfDogrula(); $pdo->prepare("INSERT INTO menu (ust_id,baslik,link,hedef,sira) VALUES (?,?,?,?,?)")->execute([(int)$_POST['ust_id'],$_POST['baslik'],$_POST['link'],$_POST['hedef']?:'_self',(int)$_POST['sira']]); flashMesaj('basarili','Menü öğesi eklendi.'); adminRedirect("menu-yonetimi.php"); }
if (isset($_POST['guncelle'])) { csrfDogrula(); $pdo->prepare("UPDATE menu SET ust_id=?,baslik=?,link=?,hedef=?,sira=?,durum=? WHERE id=?")->execute([(int)$_POST['ust_id'],$_POST['baslik'],$_POST['link'],$_POST['hedef']?:'_self',(int)$_POST['sira'],isset($_POST['durum'])?1:0,(int)$_POST['id']]); flashMesaj('basarili','Güncellendi.'); adminRedirect("menu-yonetimi.php"); }
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) { csrfDogrula(); $pdo->prepare("DELETE FROM menu WHERE id=? OR ust_id=?")->execute([(int)$_GET['sil'],(int)$_GET['sil']]); flashMesaj('basarili','Silindi.'); adminRedirect("menu-yonetimi.php"); }

$menuler = $pdo->query("SELECT * FROM menu ORDER BY ust_id ASC, sira ASC")->fetchAll();
$ustMenuler = array_filter($menuler, fn($m) => $m['ust_id'] == 0);
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-4 mb-4">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-plus mr-2" style="color:var(--renk)"></i>Yeni Menü Öğesi</h5></div>
      <div class="card-body-custom">
        <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="ekle" value="1">
          <div class="form-group"><label>Başlık *</label><input type="text" name="baslik" class="form-control" required></div>
          <div class="form-group"><label>Link</label><input type="text" name="link" class="form-control" placeholder="hizmetler veya # veya https://..."></div>
          <div class="form-group"><label>Üst Menü</label>
            <select name="ust_id" class="form-control">
              <option value="0">— Ana Menü —</option>
              <?php foreach ($ustMenuler as $m): ?><option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['baslik']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div class="form-group"><label>Hedef</label>
            <select name="hedef" class="form-control"><option value="_self">Aynı Sekme</option><option value="_blank">Yeni Sekme</option></select>
          </div>
          <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="0"></div>
          <button type="submit" class="btn btn-renk btn-block">Ekle</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-bars mr-2" style="color:var(--renk)"></i>Menü Yapısı</h5></div>
      <div class="card-body-custom p-0">
        <table class="table table-hover mb-0">
          <thead class="thead-light"><tr><th>#</th><th>Başlık</th><th>Link</th><th>Üst</th><th>Sıra</th><th>Durum</th><th>İşlem</th></tr></thead>
          <tbody>
          <?php foreach ($menuler as $m): ?>
          <tr>
            <td><?= $m['id'] ?></td>
            <td><?= $m['ust_id'] ? '<span style="margin-left:16px;color:#aaa">↳</span> ' : '' ?><strong><?= htmlspecialchars($m['baslik']) ?></strong></td>
            <td><code><?= htmlspecialchars($m['link']) ?></code></td>
            <td><?= $m['ust_id'] ?: '—' ?></td>
            <td><?= $m['sira'] ?></td>
            <td><span class="badge badge-status durum-toggle <?= $m['durum']?'badge-aktif':'badge-pasif' ?>" data-id="<?= $m['id'] ?>" data-tablo="menu" style="cursor:pointer"><?= $m['durum']?'Aktif':'Pasif' ?></span></td>
            <td>
              <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#editMenu<?= $m['id'] ?>"><i class="fas fa-edit"></i></button>
              <a href="menu-yonetimi.php?sil=<?= $m['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <div class="modal fade" id="editMenu<?= $m['id'] ?>"><div class="modal-dialog"><div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Düzenle</h5><button class="close" data-dismiss="modal">&times;</button></div>
            <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="guncelle" value="1"><input type="hidden" name="id" value="<?= $m['id'] ?>">
            <div class="modal-body">
              <div class="form-group"><label>Başlık</label><input type="text" name="baslik" class="form-control" value="<?= htmlspecialchars($m['baslik']) ?>"></div>
              <div class="form-group"><label>Link</label><input type="text" name="link" class="form-control" value="<?= htmlspecialchars($m['link']) ?>"></div>
              <div class="form-group"><label>Üst Menü</label><select name="ust_id" class="form-control"><option value="0">— Ana —</option><?php foreach($ustMenuler as $um): ?><option value="<?= $um['id'] ?>" <?= $um['id']==$m['ust_id']?'selected':'' ?>><?= htmlspecialchars($um['baslik']) ?></option><?php endforeach; ?></select></div>
              <div class="form-group"><label>Hedef</label><select name="hedef" class="form-control"><option value="_self" <?= $m['hedef']==='_self'?'selected':'' ?>>Aynı</option><option value="_blank" <?= $m['hedef']==='_blank'?'selected':'' ?>>Yeni Sekme</option></select></div>
              <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="<?= $m['sira'] ?>"></div>
              <div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="md<?= $m['id'] ?>" name="durum" value="1" <?= $m['durum']?'checked':'' ?>><label class="custom-control-label" for="md<?= $m['id'] ?>">Aktif</label></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-renk">Kaydet</button></div>
            </form>
          </div></div></div>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
