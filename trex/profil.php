<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Profil & Şifre';
$adminId = $_SESSION['admin_id'];
$admin = $pdo->prepare("SELECT * FROM admin WHERE id=?"); $admin->execute([$adminId]); $admin = $admin->fetch();

if (isset($_POST['profil'])) {
    csrfDogrula();
    $pdo->prepare("UPDATE admin SET ad_soyad=?,email=? WHERE id=?")->execute([$_POST['ad_soyad'],$_POST['email'],$adminId]);
    flashMesaj('basarili','Profil güncellendi.'); adminRedirect("profil.php");
}
if (isset($_POST['sifre'])) {
    csrfDogrula();
    if (!password_verify($_POST['eski_sifre'],$admin['sifre'])) { flashMesaj('hata','Mevcut şifre hatalı.'); adminRedirect("profil.php"); }
    if ($_POST['yeni_sifre'] !== $_POST['yeni_sifre2']) { flashMesaj('hata','Yeni şifreler eşleşmiyor.'); adminRedirect("profil.php"); }
    if (strlen($_POST['yeni_sifre']) < 6) { flashMesaj('hata','Şifre en az 6 karakter olmalı.'); adminRedirect("profil.php"); }
    $hash = password_hash($_POST['yeni_sifre'], PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE admin SET sifre=? WHERE id=?")->execute([$hash,$adminId]);
    flashMesaj('basarili','Şifre güncellendi.'); adminRedirect("profil.php");
}
require_once __DIR__ . '/includes/header.php';
?>
<div class="row">
  <div class="col-lg-5 mb-4">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-user-cog mr-2" style="color:var(--renk)"></i>Profil Bilgileri</h5></div>
      <div class="card-body-custom">
        <div class="text-center mb-4">
          <div style="width:72px;height:72px;border-radius:50%;background:var(--renk);display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:900;color:#fff;margin:0 auto 12px"><?= strtoupper(substr($admin['kullanici'],0,1)) ?></div>
          <strong><?= htmlspecialchars($admin['kullanici']) ?></strong><br>
          <span class="badge badge-secondary"><?= $admin['rol'] === 'super' ? 'Süper Admin' : 'Editör' ?></span>
        </div>
        <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="profil" value="1">
          <div class="form-group"><label>Ad Soyad</label><input type="text" name="ad_soyad" class="form-control" value="<?= htmlspecialchars($admin['ad_soyad']) ?>"></div>
          <div class="form-group"><label>E-posta</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>"></div>
          <div class="form-group"><label>Son Giriş</label><input type="text" class="form-control" value="<?= tarihFormat($admin['son_giris']??'','d.m.Y H:i') ?>" disabled></div>
          <button type="submit" class="btn btn-renk btn-block"><i class="fas fa-save mr-2"></i>Güncelle</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="admin-card">
      <div class="card-header-custom"><h5><i class="fas fa-lock mr-2" style="color:var(--renk)"></i>Şifre Değiştir</h5></div>
      <div class="card-body-custom">
        <form method="POST"><input type="hidden" name="csrf_token" value="<?= csrfToken() ?>"><input type="hidden" name="sifre" value="1">
          <div class="form-group"><label>Mevcut Şifre</label><input type="password" name="eski_sifre" class="form-control" required></div>
          <div class="form-group"><label>Yeni Şifre</label><input type="password" name="yeni_sifre" class="form-control" minlength="6" required></div>
          <div class="form-group"><label>Yeni Şifre (Tekrar)</label><input type="password" name="yeni_sifre2" class="form-control" required></div>
          <button type="submit" class="btn btn-outline-warning btn-block"><i class="fas fa-key mr-2"></i>Şifreyi Değiştir</button>
        </form>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
