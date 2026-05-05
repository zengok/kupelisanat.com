<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM mesajlar WHERE id=?"); $stmt->execute([$id]); $m = $stmt->fetch();
if (!$m) { flashMesaj('hata','Mesaj bulunamadı.'); adminRedirect("mesajlar.php"); }
// Okundu olarak işaretle
if (!$m['okundu']) $pdo->prepare("UPDATE mesajlar SET okundu=1 WHERE id=?")->execute([$id]);
$sayfa_baslik = 'Mesaj Detayı';
require_once __DIR__ . '/includes/header.php';
?>
<div class="mb-3"><a href="mesajlar.php" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i>Geri</a></div>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-envelope-open mr-2" style="color:var(--renk)"></i>Mesaj #<?= $m['id'] ?></h5>
    <span class="text-muted" style="font-size:13px"><?= tarihFormat($m['olusturma'],'d.m.Y H:i') ?></span>
  </div>
  <div class="card-body-custom">
    <div class="row mb-4">
      <div class="col-md-4"><strong>Ad Soyad:</strong><br><?= htmlspecialchars($m['ad_soyad']) ?></div>
      <div class="col-md-4"><strong>E-posta:</strong><br><a href="mailto:<?= htmlspecialchars($m['email']) ?>"><?= htmlspecialchars($m['email']) ?></a></div>
      <div class="col-md-4"><strong>Telefon:</strong><br><?= htmlspecialchars($m['telefon'] ?: '—') ?></div>
    </div>
    <?php if ($m['konu']): ?><div class="mb-3"><strong>Konu:</strong> <?= htmlspecialchars($m['konu']) ?></div><?php endif; ?>
    <div class="p-3 rounded" style="background:#f8f9fa;border-left:3px solid var(--renk);font-size:15px;line-height:1.7">
      <?= nl2br(htmlspecialchars($m['mesaj'])) ?>
    </div>
    <div class="mt-4">
      <a href="mailto:<?= htmlspecialchars($m['email']) ?>?subject=Re: <?= urlencode($m['konu'] ?: 'Mesajınız') ?>" class="btn btn-renk"><i class="fas fa-reply mr-2"></i>Yanıtla</a>
      <a href="mesajlar.php?sil=<?= $m['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-outline-danger btn-sil ml-2"><i class="fas fa-trash mr-1"></i>Sil</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
