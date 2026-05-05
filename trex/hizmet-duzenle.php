<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();

$id = (int)($_GET['id'] ?? 0);
$h  = $pdo->prepare("SELECT * FROM hizmetler WHERE id=?"); $h->execute([$id]); $hizmet = $h->fetch();
if (!$hizmet) { flashMesaj('hata','Hizmet bulunamadı.'); adminRedirect("hizmetler.php"); }

$sayfa_baslik = 'Hizmet Düzenle';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfDogrula();
    $gorsel = $hizmet['gorsel'];
    if (!empty($_FILES['gorsel']['tmp_name'])) {
        $r = gorselYukle($_FILES['gorsel'], 'hizmetler');
        if (isset($r['hata'])) { flashMesaj('hata', $r['hata']); adminRedirect("hizmet-duzenle.php?id=$id"); }
        $gorsel = $r['dosya'];
    }
    $slug = slugOlustur($_POST['slug'] ?: $_POST['baslik']);
    $pdo->prepare("UPDATE hizmetler SET baslik=?,slug=?,ozet=?,icerik=?,gorsel=?,ikon=?,meta_baslik=?,meta_desc=?,meta_keywords=?,sira=?,durum=? WHERE id=?")
        ->execute([$_POST['baslik'], $slug, $_POST['ozet'], $_POST['icerik'], $gorsel,
                   $_POST['ikon'] ?: 'fas fa-paint-brush', $_POST['meta_baslik'], $_POST['meta_desc'],
                   $_POST['meta_keywords'], (int)$_POST['sira'], isset($_POST['durum']) ? 1 : 0, $id]);
    flashMesaj('basarili','Hizmet güncellendi.'); adminRedirect("hizmet-duzenle.php?id=$id");
}
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-edit mr-2" style="color:var(--renk)"></i>Hizmet Düzenle: <?= htmlspecialchars($hizmet['baslik']) ?></h5>
    <a href="hizmetler.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Geri</a>
  </div>
  <div class="card-body-custom">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="row">
        <div class="col-lg-8">
          <div class="form-group"><label>Başlık *</label><input type="text" name="baslik" id="baslik" class="form-control" value="<?= htmlspecialchars($hizmet['baslik']) ?>" required></div>
          <div class="form-group"><label>Slug</label><input type="text" name="slug" id="slug" class="form-control" value="<?= htmlspecialchars($hizmet['slug']) ?>"></div>
          <div class="form-group"><label>Kısa Açıklama</label><textarea name="ozet" class="form-control" rows="2"><?= htmlspecialchars($hizmet['ozet']) ?></textarea></div>
          <div class="form-group"><label>İçerik</label><textarea name="icerik" id="tinymce" class="form-control" rows="10"><?= htmlspecialchars($hizmet['icerik']) ?></textarea></div>
        </div>
        <div class="col-lg-4">
          <div class="admin-card p-3 mb-3">
            <h6 class="font-weight-700 mb-3">Yayın</h6>
            <div class="form-group d-flex align-items-center justify-content-between">
              <label class="mb-0">Aktif</label>
              <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="durumSwitch" name="durum" value="1" <?= $hizmet['durum'] ? 'checked' : '' ?>>
                <label class="custom-control-label" for="durumSwitch"></label>
              </div>
            </div>
            <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="<?= $hizmet['sira'] ?>"></div>
          </div>
          <div class="admin-card p-3 mb-3 gorsel-group">
            <h6 class="font-weight-700 mb-3">Görsel</h6>
            <?php if ($hizmet['gorsel']): ?>
            <img src="<?= SITE_URL ?>/trex/assets/img/hizmetler/<?= htmlspecialchars($hizmet['gorsel']) ?>" class="w-100 mb-2 rounded gorsel-preview" style="max-height:180px;object-fit:cover;">
            <?php else: ?>
            <img class="gorsel-preview w-100 mb-2 rounded" src="" style="display:none;max-height:180px;object-fit:cover;">
            <?php endif; ?>
            <div class="custom-file">
              <input type="file" class="custom-file-input gorsel-input" name="gorsel" id="gorselFile" accept="image/*">
              <label class="custom-file-label" for="gorselFile">Yeni görsel seçin...</label>
            </div>
          </div>
          <div class="admin-card p-3 mb-3">
            <h6 class="font-weight-700 mb-3">İkon</h6>
            <input type="text" name="ikon" class="form-control" value="<?= htmlspecialchars($hizmet['ikon']) ?>">
          </div>
          <div class="admin-card p-3">
            <h6 class="font-weight-700 mb-3">SEO</h6>
            <div class="form-group"><label>Meta Başlık</label><input type="text" name="meta_baslik" class="form-control" value="<?= htmlspecialchars($hizmet['meta_baslik']) ?>"></div>
            <div class="form-group"><label>Meta Açıklama</label><textarea name="meta_desc" class="form-control" rows="2"><?= htmlspecialchars($hizmet['meta_desc']) ?></textarea></div>
            <div class="form-group"><label>Anahtar Kelimeler</label><input type="text" name="meta_keywords" class="form-control" value="<?= htmlspecialchars($hizmet['meta_keywords']) ?>"></div>
          </div>
        </div>
      </div>
      <hr>
      <button type="submit" class="btn btn-renk"><i class="fas fa-save mr-2"></i>Güncelle</button>
    </form>
  </div>
</div>
<?php
$extra_js = '<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>tinymce.init({selector:"#tinymce",language:"tr_TR",height:400,plugins:"lists link image code table",toolbar:"undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image | code"});</script>
<script>document.querySelectorAll(".custom-file-input").forEach(function(el){el.addEventListener("change",function(){this.nextElementSibling.textContent=this.files[0]?this.files[0].name:"Dosya seçin...";});});</script>';
require_once __DIR__ . '/includes/footer.php';
?>
