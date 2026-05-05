<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$id = (int)($_GET['id'] ?? 0);
$sayfa = null;
if ($id) { $stmt=$pdo->prepare("SELECT * FROM sayfalar WHERE id=?"); $stmt->execute([$id]); $sayfa=$stmt->fetch(); if(!$sayfa){flashMesaj('hata','Bulunamadı.');adminRedirect("sayfalar.php");} }
$sayfa_baslik = $sayfa ? 'Sayfa Düzenle' : 'Yeni Sayfa';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrfDogrula();
    $gorsel = $sayfa['gorsel'] ?? '';
    if (!empty($_FILES['gorsel']['tmp_name'])) { $r=gorselYukle($_FILES['gorsel'],'genel'); $gorsel=$r['dosya']??$gorsel; }
    $slug = slugOlustur($_POST['slug']?:$_POST['baslik']);
    $data = [$_POST['baslik'],$slug,$_POST['icerik'],$gorsel,$_POST['meta_baslik'],$_POST['meta_desc'],(int)$_POST['sira'],isset($_POST['durum'])?1:0];
    if ($sayfa) { $data[]=$id; $pdo->prepare("UPDATE sayfalar SET baslik=?,slug=?,icerik=?,gorsel=?,meta_baslik=?,meta_desc=?,sira=?,durum=? WHERE id=?")->execute($data); flashMesaj('basarili','Güncellendi.'); }
    else { $pdo->prepare("INSERT INTO sayfalar (baslik,slug,icerik,gorsel,meta_baslik,meta_desc,sira,durum) VALUES (?,?,?,?,?,?,?,?)")->execute($data); flashMesaj('basarili','Sayfa eklendi.'); }
    adminRedirect("sayfalar.php");
}
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom"><h5><?= $sayfa_baslik ?></h5><a href="sayfalar.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Geri</a></div>
  <div class="card-body-custom">
    <form method="POST" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="row">
        <div class="col-lg-8">
          <div class="form-group"><label>Başlık *</label><input type="text" name="baslik" id="baslik" class="form-control" value="<?= htmlspecialchars($sayfa['baslik']??'') ?>" required></div>
          <div class="form-group"><label>Slug</label><input type="text" name="slug" id="slug" class="form-control" value="<?= htmlspecialchars($sayfa['slug']??'') ?>"></div>
          <div class="form-group"><label>İçerik</label><textarea name="icerik" id="tinymce" class="form-control" rows="16"><?= htmlspecialchars($sayfa['icerik']??'') ?></textarea></div>
        </div>
        <div class="col-lg-4">
          <div class="admin-card p-3 mb-3"><h6 class="font-weight-700 mb-3">Yayın</h6>
            <div class="form-group d-flex align-items-center justify-content-between"><label class="mb-0">Aktif</label><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="ds" name="durum" value="1" <?= ($sayfa['durum']??1)?'checked':'' ?>><label class="custom-control-label" for="ds"></label></div></div>
            <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="<?= $sayfa['sira']??0 ?>"></div>
          </div>
          <div class="admin-card p-3 mb-3 gorsel-group"><h6 class="font-weight-700 mb-3">Kapak Görseli</h6>
            <?php if (!empty($sayfa['gorsel'])): ?><img src="<?= SITE_URL ?>/trex/assets/img/genel/<?= htmlspecialchars($sayfa['gorsel']) ?>" class="w-100 mb-2 rounded gorsel-preview" style="max-height:140px;object-fit:cover;"><?php else: ?><img class="gorsel-preview w-100 mb-2 rounded" src="" style="display:none;max-height:140px;object-fit:cover;"><?php endif; ?>
            <div class="custom-file"><input type="file" class="custom-file-input gorsel-input" name="gorsel" accept="image/*"><label class="custom-file-label">Seçin...</label></div>
          </div>
          <div class="admin-card p-3"><h6 class="font-weight-700 mb-3">SEO</h6>
            <div class="form-group"><label>Meta Başlık</label><input type="text" name="meta_baslik" class="form-control" value="<?= htmlspecialchars($sayfa['meta_baslik']??'') ?>"></div>
            <div class="form-group"><label>Meta Açıklama</label><textarea name="meta_desc" class="form-control" rows="2"><?= htmlspecialchars($sayfa['meta_desc']??'') ?></textarea></div>
          </div>
        </div>
      </div>
      <hr><button type="submit" class="btn btn-renk"><i class="fas fa-save mr-2"></i>Kaydet</button>
    </form>
  </div>
</div>
<?php
$extra_js = '<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script><script>tinymce.init({selector:"#tinymce",language:"tr_TR",height:500,plugins:"lists link image code table media",toolbar:"undo redo | bold italic | alignleft aligncenter alignright | bullist numlist | link image media | code"});</script><script>document.querySelectorAll(".custom-file-input").forEach(function(el){el.addEventListener("change",function(){this.nextElementSibling.textContent=this.files[0]?this.files[0].name:"Seçin...";});});</script>';
require_once __DIR__ . '/includes/footer.php';
?>
