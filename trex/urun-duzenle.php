<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM urunler WHERE id=?"); $stmt->execute([$id]); $urun = $stmt->fetch();
if (!$urun) { flashMesaj('hata','Ürün bulunamadı.'); adminRedirect("urunler.php"); }
$sayfa_baslik = 'Ürün Düzenle';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfDogrula();
    $gorseller = [];
    foreach (['gorsel','gorsel2','gorsel3'] as $alan) {
        if (!empty($_FILES[$alan]['tmp_name'])) {
            $r = gorselYukle($_FILES[$alan], 'urunler');
            $gorseller[$alan] = isset($r['dosya']) ? $r['dosya'] : $urun[$alan];
        } else { $gorseller[$alan] = $urun[$alan]; }
    }
    $slug = slugOlustur($_POST['slug'] ?: $_POST['baslik']);
    $fiyat = $_POST['fiyat'] !== '' ? (float)$_POST['fiyat'] : null;
    $indirim = $_POST['indirimli_fiyat'] !== '' ? (float)$_POST['indirimli_fiyat'] : null;
    $pdo->prepare("UPDATE urunler SET kategori_id=?,baslik=?,slug=?,ozet=?,icerik=?,gorsel=?,gorsel2=?,gorsel3=?,fiyat=?,indirimli_fiyat=?,para_birimi=?,boyut=?,malzeme=?,meta_baslik=?,meta_desc=?,sira=?,durum=? WHERE id=?")
        ->execute([(int)$_POST['kategori_id'],$_POST['baslik'],$slug,$_POST['ozet'],$_POST['icerik'],
                   $gorseller['gorsel'],$gorseller['gorsel2'],$gorseller['gorsel3'],
                   $fiyat,$indirim,$_POST['para_birimi'],$_POST['boyut'],$_POST['malzeme'],
                   $_POST['meta_baslik'],$_POST['meta_desc'],(int)$_POST['sira'],isset($_POST['durum'])?1:0,$id]);
    flashMesaj('basarili','Ürün güncellendi.'); adminRedirect("urun-duzenle.php?id=$id");
}
$kategoriler = $pdo->query("SELECT * FROM urun_kategorileri WHERE durum=1 ORDER BY sira")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-edit mr-2" style="color:var(--renk)"></i>Ürün Düzenle: <?= htmlspecialchars($urun['baslik']) ?></h5>
    <a href="urunler.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Geri</a>
  </div>
  <div class="card-body-custom">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="row">
        <div class="col-lg-8">
          <div class="form-group"><label>Başlık *</label><input type="text" name="baslik" id="baslik" class="form-control" value="<?= htmlspecialchars($urun['baslik']) ?>" required></div>
          <div class="form-group"><label>Slug</label><input type="text" name="slug" id="slug" class="form-control" value="<?= htmlspecialchars($urun['slug']) ?>"></div>
          <div class="form-group"><label>Kısa Açıklama</label><textarea name="ozet" class="form-control" rows="2"><?= htmlspecialchars($urun['ozet']) ?></textarea></div>
          <div class="form-group"><label>Detaylı İçerik</label><textarea name="icerik" id="tinymce" class="form-control" rows="8"><?= htmlspecialchars($urun['icerik']) ?></textarea></div>
          <div class="row">
            <div class="col-md-6"><div class="form-group"><label>Boyut</label><input type="text" name="boyut" class="form-control" value="<?= htmlspecialchars($urun['boyut']) ?>"></div></div>
            <div class="col-md-6"><div class="form-group"><label>Malzeme</label><input type="text" name="malzeme" class="form-control" value="<?= htmlspecialchars($urun['malzeme']) ?>"></div></div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="admin-card p-3 mb-3">
            <h6 class="font-weight-700 mb-3">Yayın</h6>
            <div class="form-group d-flex align-items-center justify-content-between">
              <label class="mb-0">Aktif</label>
              <div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="durumSwitch" name="durum" value="1" <?= $urun['durum']?'checked':'' ?>><label class="custom-control-label" for="durumSwitch"></label></div>
            </div>
            <div class="form-group"><label>Kategori</label>
              <select name="kategori_id" class="form-control select2">
                <?php foreach ($kategoriler as $k): ?><option value="<?= $k['id'] ?>" <?= $k['id']==$urun['kategori_id']?'selected':'' ?>><?= htmlspecialchars($k['baslik']) ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="<?= $urun['sira'] ?>"></div>
          </div>
          <div class="admin-card p-3 mb-3">
            <h6 class="font-weight-700 mb-3">Fiyat</h6>
            <div class="form-group"><label>Fiyat</label><input type="number" name="fiyat" class="form-control" step="0.01" value="<?= $urun['fiyat'] ?>"></div>
            <div class="form-group"><label>İndirimli</label><input type="number" name="indirimli_fiyat" class="form-control" step="0.01" value="<?= $urun['indirimli_fiyat'] ?>"></div>
            <div class="form-group"><label>Para Birimi</label>
              <select name="para_birimi" class="form-control">
                <?php foreach (['TL','USD','EUR'] as $pb): ?><option <?= $pb==$urun['para_birimi']?'selected':'' ?>><?= $pb ?></option><?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="admin-card p-3 mb-3">
            <h6 class="font-weight-700 mb-3">Görseller</h6>
            <?php foreach (['gorsel'=>'Ana Görsel','gorsel2'=>'2. Görsel','gorsel3'=>'3. Görsel'] as $alan=>$etiket): ?>
            <div class="form-group gorsel-group">
              <label><?= $etiket ?></label>
              <?php if ($urun[$alan]): ?><img src="<?= SITE_URL ?>/trex/assets/img/urunler/<?= htmlspecialchars($urun[$alan]) ?>" class="w-100 mb-1 rounded gorsel-preview" style="max-height:80px;object-fit:cover;"><?php else: ?><img class="gorsel-preview w-100 mb-1 rounded" src="" style="display:none;max-height:80px;object-fit:cover;"><?php endif; ?>
              <div class="custom-file"><input type="file" class="custom-file-input gorsel-input" name="<?= $alan ?>" accept="image/*"><label class="custom-file-label">Değiştir...</label></div>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="admin-card p-3">
            <h6 class="font-weight-700 mb-3">SEO</h6>
            <div class="form-group"><label>Meta Başlık</label><input type="text" name="meta_baslik" class="form-control" value="<?= htmlspecialchars($urun['meta_baslik']) ?>"></div>
            <div class="form-group"><label>Meta Açıklama</label><textarea name="meta_desc" class="form-control" rows="2"><?= htmlspecialchars($urun['meta_desc']) ?></textarea></div>
          </div>
        </div>
      </div>
      <hr><button type="submit" class="btn btn-renk"><i class="fas fa-save mr-2"></i>Güncelle</button>
    </form>
  </div>
</div>
<?php
$extra_js = '<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script><script>tinymce.init({selector:"#tinymce",language:"tr_TR",height:300,plugins:"lists link image code",toolbar:"bold italic | bullist numlist | link image | code"});</script><script>document.querySelectorAll(".custom-file-input").forEach(function(el){el.addEventListener("change",function(){this.nextElementSibling.textContent=this.files[0]?this.files[0].name:"Seçin...";});});</script>';
require_once __DIR__ . '/includes/footer.php';
?>
