<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Kategoriler';

// Ürün kategori işlemleri
if (isset($_POST['urun_kat_ekle'])) {
    csrfDogrula();
    $slug = slugOlustur($_POST['uk_baslik']);
    $pdo->prepare("INSERT INTO urun_kategorileri (baslik,slug,sira) VALUES (?,?,?)")->execute([$_POST['uk_baslik'],$slug,(int)$_POST['uk_sira']]);
    flashMesaj('basarili','Kategori eklendi.'); adminRedirect("kategoriler.php#urun");
}
if (isset($_POST['urun_kat_guncelle'])) {
    csrfDogrula();
    $slug = slugOlustur($_POST['uk_baslik']);
    $pdo->prepare("UPDATE urun_kategorileri SET baslik=?,slug=?,sira=?,durum=? WHERE id=?")->execute([$_POST['uk_baslik'],$slug,(int)$_POST['uk_sira'],isset($_POST['uk_durum'])?1:0,(int)$_POST['uk_id']]);
    flashMesaj('basarili','Kategori güncellendi.'); adminRedirect("kategoriler.php#urun");
}
if (isset($_GET['urun_sil']) && is_numeric($_GET['urun_sil'])) {
    csrfDogrula();
    $pdo->prepare("DELETE FROM urun_kategorileri WHERE id=?")->execute([(int)$_GET['urun_sil']]);
    flashMesaj('basarili','Silindi.'); adminRedirect("kategoriler.php");
}

// Blog kategori işlemleri
if (isset($_POST['blog_kat_ekle'])) {
    csrfDogrula();
    $slug = slugOlustur($_POST['bk_baslik']);
    $pdo->prepare("INSERT INTO blog_kategorileri (baslik,slug,sira) VALUES (?,?,?)")->execute([$_POST['bk_baslik'],$slug,(int)$_POST['bk_sira']]);
    flashMesaj('basarili','Blog kategorisi eklendi.'); adminRedirect("kategoriler.php#blog");
}
if (isset($_GET['blog_sil']) && is_numeric($_GET['blog_sil'])) {
    csrfDogrula();
    $pdo->prepare("DELETE FROM blog_kategorileri WHERE id=?")->execute([(int)$_GET['blog_sil']]);
    flashMesaj('basarili','Silindi.'); adminRedirect("kategoriler.php");
}

$urunKats = $pdo->query("SELECT * FROM urun_kategorileri ORDER BY sira")->fetchAll();
$blogKats  = $pdo->query("SELECT * FROM blog_kategorileri ORDER BY sira")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<ul class="nav nav-tabs mb-4" id="katTabs">
  <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#urun">Ürün Kategorileri</a></li>
  <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#blog">Blog Kategorileri</a></li>
</ul>
<div class="tab-content">

  <!-- ÜRÜN KATEGORİLERİ -->
  <div class="tab-pane fade show active" id="urun">
    <div class="row">
      <div class="col-lg-4 mb-4">
        <div class="admin-card">
          <div class="card-header-custom"><h5>Yeni Kategori</h5></div>
          <div class="card-body-custom">
            <form method="POST">
              <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
              <input type="hidden" name="urun_kat_ekle" value="1">
              <div class="form-group"><label>Başlık</label><input type="text" name="uk_baslik" class="form-control" required></div>
              <div class="form-group"><label>Sıra</label><input type="number" name="uk_sira" class="form-control" value="0"></div>
              <button type="submit" class="btn btn-renk btn-block"><i class="fas fa-plus mr-1"></i>Ekle</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="admin-card">
          <div class="card-header-custom"><h5>Ürün Kategorileri (<?= count($urunKats) ?>)</h5></div>
          <div class="card-body-custom p-0">
            <table class="table table-hover mb-0">
              <thead class="thead-light"><tr><th>#</th><th>Başlık</th><th>Slug</th><th>Sıra</th><th>Durum</th><th>İşlem</th></tr></thead>
              <tbody>
              <?php foreach ($urunKats as $k): ?>
              <tr>
                <td><?= $k['id'] ?></td>
                <td><strong><?= htmlspecialchars($k['baslik']) ?></strong></td>
                <td><code><?= htmlspecialchars($k['slug']) ?></code></td>
                <td><?= $k['sira'] ?></td>
                <td><span class="badge badge-status durum-toggle <?= $k['durum']?'badge-aktif':'badge-pasif' ?>" data-id="<?= $k['id'] ?>" data-tablo="urun_kategorileri" style="cursor:pointer"><?= $k['durum']?'Aktif':'Pasif' ?></span></td>
                <td>
                  <button class="btn btn-sm btn-outline-primary" data-toggle="modal" data-target="#editUrunKat<?= $k['id'] ?>"><i class="fas fa-edit"></i></button>
                  <a href="kategoriler.php?urun_sil=<?= $k['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
                </td>
              </tr>
              <!-- Edit Modal -->
              <div class="modal fade" id="editUrunKat<?= $k['id'] ?>"><div class="modal-dialog"><div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Düzenle</h5><button class="close" data-dismiss="modal">&times;</button></div>
                <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="urun_kat_guncelle" value="1"><input type="hidden" name="uk_id" value="<?= $k['id'] ?>">
                <div class="modal-body">
                  <div class="form-group"><label>Başlık</label><input type="text" name="uk_baslik" class="form-control" value="<?= htmlspecialchars($k['baslik']) ?>" required></div>
                  <div class="form-group"><label>Sıra</label><input type="number" name="uk_sira" class="form-control" value="<?= $k['sira'] ?>"></div>
                  <div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="ukd<?= $k['id'] ?>" name="uk_durum" value="1" <?= $k['durum']?'checked':'' ?>><label class="custom-control-label" for="ukd<?= $k['id'] ?>">Aktif</label></div>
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
  </div>

  <!-- BLOG KATEGORİLERİ -->
  <div class="tab-pane fade" id="blog">
    <div class="row">
      <div class="col-lg-4 mb-4">
        <div class="admin-card">
          <div class="card-header-custom"><h5>Yeni Blog Kategorisi</h5></div>
          <div class="card-body-custom">
            <form method="POST">
              <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
              <input type="hidden" name="blog_kat_ekle" value="1">
              <div class="form-group"><label>Başlık</label><input type="text" name="bk_baslik" class="form-control" required></div>
              <div class="form-group"><label>Sıra</label><input type="number" name="bk_sira" class="form-control" value="0"></div>
              <button type="submit" class="btn btn-renk btn-block"><i class="fas fa-plus mr-1"></i>Ekle</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="admin-card">
          <div class="card-header-custom"><h5>Blog Kategorileri (<?= count($blogKats) ?>)</h5></div>
          <div class="card-body-custom p-0">
            <table class="table table-hover mb-0">
              <thead class="thead-light"><tr><th>#</th><th>Başlık</th><th>Slug</th><th>Durum</th><th>İşlem</th></tr></thead>
              <tbody>
              <?php foreach ($blogKats as $k): ?>
              <tr>
                <td><?= $k['id'] ?></td>
                <td><strong><?= htmlspecialchars($k['baslik']) ?></strong></td>
                <td><code><?= htmlspecialchars($k['slug']) ?></code></td>
                <td><span class="badge badge-status durum-toggle <?= $k['durum']?'badge-aktif':'badge-pasif' ?>" data-id="<?= $k['id'] ?>" data-tablo="blog_kategorileri" style="cursor:pointer"><?= $k['durum']?'Aktif':'Pasif' ?></span></td>
                <td><a href="kategoriler.php?blog_sil=<?= $k['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a></td>
              </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
