<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();

$id     = (int)($_GET['id'] ?? 0);
$slayt  = null;
$duzenle = false;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM slider WHERE id=?"); $stmt->execute([$id]);
    $slayt = $stmt->fetch();
    if (!$slayt) { flashMesaj('hata','Slayt bulunamadı.'); adminRedirect("slider.php"); }
    $duzenle = true;
}
$sayfa_baslik = $duzenle ? 'Slayt Düzenle' : 'Yeni Slayt Ekle';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfDogrula();
    $gorsel = $slayt['gorsel'] ?? '';
    if (!empty($_FILES['gorsel']['tmp_name'])) {
        $r = gorselYukle($_FILES['gorsel'], 'slider');
        if (isset($r['hata'])) { flashMesaj('hata', $r['hata']); adminRedirect("slider-ekle.php" . ($id?"?id=$id":'')); }
        $gorsel = $r['dosya'];
    }
    $data = [
        $_POST['baslik'], $_POST['altyazi'], $gorsel,
        $_POST['buton_metin'], $_POST['buton_link'],
        (int)$_POST['sira'], isset($_POST['durum']) ? 1 : 0
    ];
    if ($duzenle) {
        $data[] = $id;
        $pdo->prepare("UPDATE slider SET baslik=?,altyazi=?,gorsel=?,buton_metin=?,buton_link=?,sira=?,durum=? WHERE id=?")->execute($data);
        flashMesaj('basarili','Slayt güncellendi.');
    } else {
        $pdo->prepare("INSERT INTO slider (baslik,altyazi,gorsel,buton_metin,buton_link,sira,durum) VALUES (?,?,?,?,?,?,?)")->execute($data);
        flashMesaj('basarili','Slayt eklendi.');
    }
    adminRedirect("slider.php");
}
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-film mr-2" style="color:var(--renk)"></i><?= $sayfa_baslik ?></h5>
    <a href="slider.php" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left mr-1"></i>Geri</a>
  </div>
  <div class="card-body-custom">
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="row">
        <div class="col-lg-8">
          <div class="form-group">
            <label>Başlık</label>
            <input type="text" name="baslik" class="form-control" value="<?= htmlspecialchars($slayt['baslik'] ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Altyazı</label>
            <textarea name="altyazi" class="form-control" rows="2"><?= htmlspecialchars($slayt['altyazi'] ?? '') ?></textarea>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Buton Metni</label>
                <input type="text" name="buton_metin" class="form-control" value="<?= htmlspecialchars($slayt['buton_metin'] ?? '') ?>" placeholder="Hizmetleri Keşfet">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Buton Linki</label>
                <input type="text" name="buton_link" class="form-control" value="<?= htmlspecialchars($slayt['buton_link'] ?? '') ?>" placeholder="hizmetler">
                <small class="text-muted">Tam URL veya sayfa adı (ör: hizmetler)</small>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="admin-card p-3 mb-3">
            <h6 class="font-weight-700 mb-3">Yayın</h6>
            <div class="form-group d-flex align-items-center justify-content-between">
              <label class="mb-0">Aktif</label>
              <div class="custom-control custom-switch">
                <input type="checkbox" class="custom-control-input" id="durumSwitch" name="durum" value="1" <?= ($slayt['durum'] ?? 1) ? 'checked' : '' ?>>
                <label class="custom-control-label" for="durumSwitch"></label>
              </div>
            </div>
            <div class="form-group">
              <label>Sıra</label>
              <input type="number" name="sira" class="form-control" value="<?= $slayt['sira'] ?? 0 ?>" min="0">
            </div>
          </div>
          <div class="admin-card p-3 gorsel-group">
            <h6 class="font-weight-700 mb-3">Slayt Görseli</h6>
            <p class="text-muted" style="font-size:12px">Önerilen boyut: 1920×1080 px. JPG veya PNG.</p>
            <?php if (!empty($slayt['gorsel'])): ?>
            <img src="<?= SITE_URL ?>/trex/assets/img/slider/<?= htmlspecialchars($slayt['gorsel']) ?>"
                 class="w-100 mb-2 rounded gorsel-preview" style="max-height:160px;object-fit:cover;">
            <?php else: ?>
            <img class="gorsel-preview w-100 mb-2 rounded" src="" style="display:none;max-height:160px;object-fit:cover;">
            <?php endif; ?>
            <div class="custom-file">
              <input type="file" class="custom-file-input gorsel-input" name="gorsel" id="gorselFile" accept="image/*">
              <label class="custom-file-label" for="gorselFile"><?= $duzenle ? 'Görseli değiştir...' : 'Görsel seçin...' ?></label>
            </div>
          </div>
        </div>
      </div>
      <hr>
      <button type="submit" class="btn btn-renk"><i class="fas fa-save mr-2"></i><?= $duzenle ? 'Güncelle' : 'Ekle' ?></button>
    </form>
  </div>
</div>
<?php
$extra_js = '<script>document.querySelectorAll(".custom-file-input").forEach(function(el){el.addEventListener("change",function(){this.nextElementSibling.textContent=this.files[0]?this.files[0].name:"Seçin...";});});</script>';
require_once __DIR__ . '/includes/footer.php';
?>
