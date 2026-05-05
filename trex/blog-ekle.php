<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Blog Yazısı Ekle';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfDogrula();
    $gorsel = '';
    if (!empty($_FILES['gorsel']['tmp_name'])) { $r = gorselYukle($_FILES['gorsel'],'blog'); $gorsel = $r['dosya'] ?? ''; }
    $slug = slugOlustur($_POST['slug'] ?: $_POST['baslik']);
    $pdo->prepare("INSERT INTO blog (kategori_id,baslik,slug,ozet,icerik,gorsel,yazar,meta_baslik,meta_desc,meta_keywords,yayin_tarihi,durum) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)")
        ->execute([(int)$_POST['kategori_id'],$_POST['baslik'],$slug,$_POST['ozet'],$_POST['icerik'],$gorsel,$_POST['yazar'],$_POST['meta_baslik'],$_POST['meta_desc'],$_POST['meta_keywords'],$_POST['yayin_tarihi'],isset($_POST['durum'])?1:0]);
    flashMesaj('basarili','Blog yazısı eklendi.'); adminRedirect("blog.php");
}
$kategoriler = $pdo->query("SELECT * FROM blog_kategorileri WHERE durum=1 ORDER BY sira")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-plus mr-2" style="color:var(--renk)"></i>Yeni Blog Yazısı</h5>
    <a href="blog.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Geri</a>
  </div>
  <div class="card-body-custom">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="row">
        <div class="col-lg-8">
          <div class="form-group"><label>Başlık *</label><input type="text" name="baslik" id="baslik" class="form-control" required></div>
          <div class="form-group"><label>Slug</label><input type="text" name="slug" id="slug" class="form-control"></div>
          <div class="form-group"><label>Özet</label><textarea name="ozet" class="form-control" rows="2"></textarea></div>
          <div class="form-group"><label>İçerik</label><textarea name="icerik" id="tinymce" class="form-control" rows="12"></textarea></div>
        </div>
        <div class="col-lg-4">
          <div class="admin-card p-3 mb-3">
            <h6 class="font-weight-700 mb-3">Yayın</h6>
            <div class="form-group d-flex align-items-center justify-content-between">
              <label class="mb-0">Aktif</label>
              <div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="durumSwitch" name="durum" value="1" checked><label class="custom-control-label" for="durumSwitch"></label></div>
            </div>
            <div class="form-group"><label>Kategori</label>
              <select name="kategori_id" class="form-control select2">
                <?php foreach ($kategoriler as $k): ?><option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['baslik']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label>Yazar</label><input type="text" name="yazar" class="form-control" value="Küpeli Sanat"></div>
            <div class="form-group"><label>Yayın Tarihi</label><input type="datetime-local" name="yayin_tarihi" class="form-control" value="<?= date('Y-m-d\TH:i') ?>"></div>
          </div>
          <div class="admin-card p-3 mb-3 gorsel-group">
            <h6 class="font-weight-700 mb-3">Kapak Görseli</h6>
            <img class="gorsel-preview w-100 mb-2 rounded" src="" style="display:none;max-height:160px;object-fit:cover;">
            <div class="custom-file"><input type="file" class="custom-file-input gorsel-input" name="gorsel" accept="image/*"><label class="custom-file-label">Görsel seçin...</label></div>
          </div>
          <div class="admin-card p-3">
            <h6 class="font-weight-700 mb-3">SEO</h6>
            <div class="form-group"><label>Meta Başlık</label><input type="text" name="meta_baslik" class="form-control"></div>
            <div class="form-group"><label>Meta Açıklama</label><textarea name="meta_desc" class="form-control" rows="2"></textarea></div>
            <div class="form-group"><label>Anahtar Kelimeler</label><input type="text" name="meta_keywords" class="form-control"></div>
          </div>
        </div>
      </div>
      <hr><button type="submit" class="btn btn-renk"><i class="fas fa-save mr-2"></i>Yayınla</button>
    </form>
  </div>
</div>
<?php
$extra_js = '<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script><script>tinymce.init({selector:"#tinymce",language:"tr_TR",height:450,plugins:"lists link image code table media",toolbar:"undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image media | code"});</script><script>document.querySelectorAll(".custom-file-input").forEach(function(el){el.addEventListener("change",function(){this.nextElementSibling.textContent=this.files[0]?this.files[0].name:"Seçin...";});});</script>';
require_once __DIR__ . '/includes/footer.php';
?>
