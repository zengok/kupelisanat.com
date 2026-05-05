<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM blog WHERE id=?"); $stmt->execute([$id]); $yazi = $stmt->fetch();
if (!$yazi) { flashMesaj('hata','Yazı bulunamadı.'); adminRedirect("blog.php"); }
$sayfa_baslik = 'Blog Düzenle';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfDogrula();
    $gorsel = $yazi['gorsel'];
    if (!empty($_FILES['gorsel']['tmp_name'])) { $r = gorselYukle($_FILES['gorsel'],'blog'); $gorsel = $r['dosya'] ?? $gorsel; }
    $slug = slugOlustur($_POST['slug'] ?: $_POST['baslik']);
    $pdo->prepare("UPDATE blog SET kategori_id=?,baslik=?,slug=?,ozet=?,icerik=?,gorsel=?,yazar=?,meta_baslik=?,meta_desc=?,meta_keywords=?,yayin_tarihi=?,durum=? WHERE id=?")
        ->execute([(int)$_POST['kategori_id'],$_POST['baslik'],$slug,$_POST['ozet'],$_POST['icerik'],$gorsel,$_POST['yazar'],$_POST['meta_baslik'],$_POST['meta_desc'],$_POST['meta_keywords'],$_POST['yayin_tarihi'],isset($_POST['durum'])?1:0,$id]);
    flashMesaj('basarili','Yazı güncellendi.'); adminRedirect("blog-duzenle.php?id=$id");
}
$kategoriler = $pdo->query("SELECT * FROM blog_kategorileri WHERE durum=1 ORDER BY sira")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-edit mr-2" style="color:var(--renk)"></i>Blog Düzenle</h5>
    <a href="blog.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Geri</a>
  </div>
  <div class="card-body-custom">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="row">
        <div class="col-lg-8">
          <div class="form-group"><label>Başlık *</label><input type="text" name="baslik" id="baslik" class="form-control" value="<?= htmlspecialchars($yazi['baslik']) ?>" required></div>
          <div class="form-group"><label>Slug</label><input type="text" name="slug" id="slug" class="form-control" value="<?= htmlspecialchars($yazi['slug']) ?>"></div>
          <div class="form-group"><label>Özet</label><textarea name="ozet" class="form-control" rows="2"><?= htmlspecialchars($yazi['ozet']) ?></textarea></div>
          <div class="form-group"><label>İçerik</label><textarea name="icerik" id="tinymce" class="form-control" rows="12"><?= htmlspecialchars($yazi['icerik']) ?></textarea></div>
        </div>
        <div class="col-lg-4">
          <div class="admin-card p-3 mb-3">
            <h6 class="font-weight-700 mb-3">Yayın</h6>
            <div class="form-group d-flex align-items-center justify-content-between">
              <label class="mb-0">Aktif</label>
              <div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="durumSwitch" name="durum" value="1" <?= $yazi['durum']?'checked':'' ?>><label class="custom-control-label" for="durumSwitch"></label></div>
            </div>
            <div class="form-group"><label>Kategori</label>
              <select name="kategori_id" class="form-control select2">
                <?php foreach ($kategoriler as $k): ?><option value="<?= $k['id'] ?>" <?= $k['id']==$yazi['kategori_id']?'selected':'' ?>><?= htmlspecialchars($k['baslik']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label>Yazar</label><input type="text" name="yazar" class="form-control" value="<?= htmlspecialchars($yazi['yazar']) ?>"></div>
            <div class="form-group"><label>Yayın Tarihi</label><input type="datetime-local" name="yayin_tarihi" class="form-control" value="<?= date('Y-m-d\TH:i', strtotime($yazi['yayin_tarihi'])) ?>"></div>
          </div>
          <div class="admin-card p-3 mb-3 gorsel-group">
            <h6 class="font-weight-700 mb-3">Kapak Görseli</h6>
            <?php if ($yazi['gorsel']): ?><img src="<?= SITE_URL ?>/trex/assets/img/blog/<?= htmlspecialchars($yazi['gorsel']) ?>" class="w-100 mb-2 rounded gorsel-preview" style="max-height:160px;object-fit:cover;"><?php else: ?><img class="gorsel-preview w-100 mb-2 rounded" src="" style="display:none;max-height:160px;object-fit:cover;"><?php endif; ?>
            <div class="custom-file"><input type="file" class="custom-file-input gorsel-input" name="gorsel" accept="image/*"><label class="custom-file-label">Değiştir...</label></div>
          </div>
          <div class="admin-card p-3">
            <h6 class="font-weight-700 mb-3">SEO</h6>
            <div class="form-group"><label>Meta Başlık</label><input type="text" name="meta_baslik" class="form-control" value="<?= htmlspecialchars($yazi['meta_baslik']) ?>"></div>
            <div class="form-group"><label>Meta Açıklama</label><textarea name="meta_desc" class="form-control" rows="2"><?= htmlspecialchars($yazi['meta_desc']) ?></textarea></div>
            <div class="form-group"><label>Anahtar Kelimeler</label><input type="text" name="meta_keywords" class="form-control" value="<?= htmlspecialchars($yazi['meta_keywords']) ?>"></div>
          </div>
        </div>
      </div>
      <hr><button type="submit" class="btn btn-renk"><i class="fas fa-save mr-2"></i>Güncelle</button>
    </form>
  </div>
</div>
<?php
$extra_js = '<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script><script>tinymce.init({selector:"#tinymce",language:"tr_TR",height:450,plugins:"lists link image code table media",toolbar:"undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image media | code"});</script><script>document.querySelectorAll(".custom-file-input").forEach(function(el){el.addEventListener("change",function(){this.nextElementSibling.textContent=this.files[0]?this.files[0].name:"Seçin...";});});</script>';
require_once __DIR__ . '/includes/footer.php';
?>
