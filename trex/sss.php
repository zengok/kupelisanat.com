<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Sık Sorulan Sorular';
if (isset($_POST['ekle'])) { csrfDogrula(); $pdo->prepare("INSERT INTO sss (soru,cevap,sira) VALUES (?,?,?)")->execute([$_POST['soru'],$_POST['cevap'],(int)$_POST['sira']]); flashMesaj('basarili','SSS eklendi.'); adminRedirect("sss.php"); }
if (isset($_POST['guncelle'])) { csrfDogrula(); $pdo->prepare("UPDATE sss SET soru=?,cevap=?,sira=?,durum=? WHERE id=?")->execute([$_POST['soru'],$_POST['cevap'],(int)$_POST['sira'],isset($_POST['durum'])?1:0,(int)$_POST['id']]); flashMesaj('basarili','Güncellendi.'); adminRedirect("sss.php"); }
if (isset($_GET['sil']) && is_numeric($_GET['sil'])) { csrfDogrula(); $pdo->prepare("DELETE FROM sss WHERE id=?")->execute([(int)$_GET['sil']]); flashMesaj('basarili','Silindi.'); adminRedirect("sss.php"); }
$sorular = $pdo->query("SELECT * FROM sss ORDER BY sira ASC, id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-4 mb-4">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-plus mr-2" style="color:var(--renk)"></i>Yeni SSS</h5></div>
      <div class="card-body-custom">
        <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="ekle" value="1">
          <div class="form-group"><label>Soru</label><input type="text" name="soru" class="form-control" required></div>
          <div class="form-group"><label>Cevap</label><textarea name="cevap" class="form-control" rows="4" required></textarea></div>
          <div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="0"></div>
          <button type="submit" class="btn btn-renk btn-block">Ekle</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-question-circle mr-2" style="color:var(--renk)"></i>SSS Listesi (<?= count($sorular) ?>)</h5></div>
      <div class="card-body-custom">
        <?php foreach ($sorular as $s): ?>
        <div class="border rounded p-3 mb-3">
          <div class="d-flex justify-content-between align-items-start">
            <strong><?= htmlspecialchars($s['soru']) ?></strong>
            <div style="white-space:nowrap;margin-left:12px">
              <button class="btn btn-xs btn-outline-primary" data-toggle="modal" data-target="#sssEdit<?= $s['id'] ?>"><i class="fas fa-edit"></i></button>
              <a href="sss.php?sil=<?= $s['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-xs btn-outline-danger btn-sil"><i class="fas fa-trash"></i></a>
            </div>
          </div>
          <p class="text-muted mt-2 mb-0" style="font-size:13px"><?= htmlspecialchars(mb_substr($s['cevap'],0,120)) ?>...</p>
        </div>
        <!-- Edit Modal -->
        <div class="modal fade" id="sssEdit<?= $s['id'] ?>"><div class="modal-dialog modal-lg"><div class="modal-content">
          <div class="modal-header"><h5 class="modal-title">Düzenle</h5><button class="close" data-dismiss="modal">&times;</button></div>
          <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="guncelle" value="1"><input type="hidden" name="id" value="<?= $s['id'] ?>">
          <div class="modal-body">
            <div class="form-group"><label>Soru</label><input type="text" name="soru" class="form-control" value="<?= htmlspecialchars($s['soru']) ?>" required></div>
            <div class="form-group"><label>Cevap</label><textarea name="cevap" class="form-control" rows="5"><?= htmlspecialchars($s['cevap']) ?></textarea></div>
            <div class="row"><div class="col"><div class="form-group"><label>Sıra</label><input type="number" name="sira" class="form-control" value="<?= $s['sira'] ?>"></div></div><div class="col"><div class="form-group pt-4"><div class="custom-control custom-switch"><input type="checkbox" class="custom-control-input" id="sssd<?= $s['id'] ?>" name="durum" value="1" <?= $s['durum']?'checked':'' ?>><label class="custom-control-label" for="sssd<?= $s['id'] ?>">Aktif</label></div></div></div></div>
          </div>
          <div class="modal-footer"><button type="submit" class="btn btn-renk">Kaydet</button></div>
          </form>
        </div></div></div>
        <?php endforeach; ?>
        <?php if (empty($sorular)): ?><p class="text-center text-muted">Henüz SSS eklenmemiş.</p><?php endif; ?>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
