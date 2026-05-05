<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Müşteri Görüşleri';
if (isset($_POST['ekle'])) { csrfDogrula(); $gorsel=''; if(!empty($_FILES['gorsel']['tmp_name'])){ $r=gorselYukle($_FILES['gorsel'],'genel'); $gorsel=$r['dosya']??''; } $pdo->prepare("INSERT INTO gorusler (ad_soyad,unvan,gorsel,yorum,puan,sira) VALUES (?,?,?,?,?,?)")->execute([$_POST['ad_soyad'],$_POST['unvan'],$gorsel,$_POST['yorum'],(int)$_POST['puan'],(int)$_POST['sira']]); flashMesaj('basarili','Görüş eklendi.'); adminRedirect("gorusler.php"); }
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) { csrfDogrula(); $pdo->prepare("DELETE FROM gorusler WHERE id=?")->execute([(int)$_GET['sil']]); flashMesaj('basarili','Silindi.'); adminRedirect("gorusler.php"); }
$gorusler = $pdo->query("SELECT * FROM gorusler ORDER BY sira,id")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-4 mb-4">
    <div class="admin-card">
      <div class="card-header-custom"><h5>Yeni Görüş</h5></div>
      <div class="card-body-custom">
        <form method="POST" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="ekle" value="1">
          <div class="form-group"><label>Ad Soyad *</label><input type="text" name="ad_soyad" class="form-control" required></div>
          <div class="form-group"><label>Ünvan</label><input type="text" name="unvan" class="form-control" placeholder="İç Mimar, Ev Sahibi..."></div>
          <div class="form-group gorsel-group"><label>Fotoğraf</label><img class="gorsel-preview w-100 mb-1 rounded" src="" style="display:none;max-height:80px;object-fit:cover;"><div class="custom-file"><input type="file" class="custom-file-input gorsel-input" name="gorsel" accept="image/*"><label class="custom-file-label">Seçin...</label></div></div>
          <div class="form-group"><label>Yorum *</label><textarea name="yorum" class="form-control" rows="3" required></textarea></div>
          <div class="form-group"><label>Puan (1-5)</label><input type="number" name="puan" class="form-control" value="5" min="1" max="5"></div>
          <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="0"></div>
          <button type="submit" class="btn btn-renk btn-block">Ekle</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="row">
    <?php foreach ($gorusler as $g): ?>
    <div class="col-md-6 mb-3">
      <div class="admin-card p-3 h-100">
        <div class="d-flex align-items-center gap-3 mb-2">
          <?php if ($g['gorsel']): ?><img src="<?= SITE_URL ?>/trex/assets/img/genel/<?= htmlspecialchars($g['gorsel']) ?>" style="width:44px;height:44px;border-radius:50%;object-fit:cover"><?php else: ?><div style="width:44px;height:44px;border-radius:50%;background:var(--renk);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700"><?= strtoupper(substr($g['ad_soyad'],0,1)) ?></div><?php endif; ?>
          <div style="margin-left:10px"><strong><?= htmlspecialchars($g['ad_soyad']) ?></strong><br><small class="text-muted"><?= htmlspecialchars($g['unvan']) ?></small></div>
          <div class="ml-auto">
            <span class="badge badge-status durum-toggle <?= $g['durum']?'badge-aktif':'badge-pasif' ?>" data-id="<?= $g['id'] ?>" data-tablo="gorusler" style="cursor:pointer"><?= $g['durum']?'Aktif':'Pasif' ?></span>
            <a href="gorusler.php?sil=<?= $g['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil ml-1"><i class="fas fa-trash"></i></a>
          </div>
        </div>
        <div style="color:#f59e0b;font-size:12px"><?= str_repeat('★', $g['puan']) . str_repeat('☆', 5-$g['puan']) ?></div>
        <p style="font-size:13px;color:#555;margin-top:8px">"<?= htmlspecialchars(mb_substr($g['yorum'],0,120)) ?>"</p>
      </div>
    </div>
    <?php endforeach; ?>
    </div>
  </div>
</div>
<?php $extra_js='<script>document.querySelectorAll(".custom-file-input").forEach(function(el){el.addEventListener("change",function(){this.nextElementSibling.textContent=this.files[0]?this.files[0].name:"Seçin...";});});</script>'; require_once __DIR__ . '/includes/footer.php'; ?>
