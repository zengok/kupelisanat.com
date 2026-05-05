<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Referanslar';
if (isset($_POST['ekle'])) { csrfDogrula(); $logo=''; if(!empty($_FILES['logo']['tmp_name'])){ $r=gorselYukle($_FILES['logo'],'genel'); $logo=$r['dosya']??''; } $pdo->prepare("INSERT INTO referanslar (baslik,logo,link,sira) VALUES (?,?,?,?)")->execute([$_POST['baslik'],$logo,$_POST['link'],(int)$_POST['sira']]); flashMesaj('basarili','Referans eklendi.'); adminRedirect("referanslar.php"); }
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) { csrfDogrula(); $pdo->prepare("DELETE FROM referanslar WHERE id=?")->execute([(int)$_GET['sil']]); flashMesaj('basarili','Silindi.'); adminRedirect("referanslar.php"); }
$refs = $pdo->query("SELECT * FROM referanslar ORDER BY sira,id")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-4 mb-4">
    <div class="admin-card">
      <div class="card-header-custom"><h5>Yeni Referans</h5></div>
      <div class="card-body-custom">
        <form method="POST" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="ekle" value="1">
          <div class="form-group"><label>Firma Adı *</label><input type="text" name="baslik" class="form-control" required></div>
          <div class="form-group gorsel-group"><label>Logo</label><img class="gorsel-preview w-100 mb-1 rounded" src="" style="display:none;max-height:80px;object-fit:contain;"><div class="custom-file"><input type="file" class="custom-file-input gorsel-input" name="logo" accept="image/*"><label class="custom-file-label">Logo seçin...</label></div></div>
          <div class="form-group"><label>Web Sitesi</label><input type="url" name="link" class="form-control"></div>
          <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="0"></div>
          <button type="submit" class="btn btn-renk btn-block">Ekle</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-handshake mr-2" style="color:var(--renk)"></i>Referanslar (<?= count($refs) ?>)</h5></div>
      <div class="card-body-custom">
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:16px">
          <?php foreach ($refs as $r): ?>
          <div class="text-center p-3 border rounded">
            <?php if ($r['logo']): ?><img src="<?= SITE_URL ?>/trex/assets/img/genel/<?= htmlspecialchars($r['logo']) ?>" style="max-width:100%;max-height:60px;object-fit:contain;margin-bottom:8px"><?php endif; ?>
            <div style="font-size:12px;font-weight:600"><?= htmlspecialchars($r['baslik']) ?></div>
            <div class="mt-2">
              <span class="badge badge-status durum-toggle <?= $r['durum']?'badge-aktif':'badge-pasif' ?>" data-id="<?= $r['id'] ?>" data-tablo="referanslar" style="cursor:pointer;font-size:10px"><?= $r['durum']?'Aktif':'Pasif' ?></span>
              <a href="referanslar.php?sil=<?= $r['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-xs btn-outline-danger btn-sil ml-1"><i class="fas fa-trash"></i></a>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $extra_js='<script>document.querySelectorAll(".custom-file-input").forEach(function(el){el.addEventListener("change",function(){this.nextElementSibling.textContent=this.files[0]?this.files[0].name:"Seçin...";});});</script>'; require_once __DIR__ . '/includes/footer.php'; ?>
