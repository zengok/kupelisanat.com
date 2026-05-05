<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();

$sayfa_baslik = 'Gösterge Paneli';

// İstatistikler
$stats = [
    'hizmetler'  => $pdo->query("SELECT COUNT(*) FROM hizmetler WHERE durum=1")->fetchColumn(),
    'urunler'    => $pdo->query("SELECT COUNT(*) FROM urunler WHERE durum=1")->fetchColumn(),
    'blog'       => $pdo->query("SELECT COUNT(*) FROM blog WHERE durum=1")->fetchColumn(),
    'mesajlar'   => $pdo->query("SELECT COUNT(*) FROM mesajlar WHERE okundu=0")->fetchColumn(),
    'randevular' => $pdo->query("SELECT COUNT(*) FROM randevular WHERE durum='yeni'")->fetchColumn(),
    'kategoriler'=> (int)$pdo->query("SELECT COUNT(*) FROM urun_kategorileri")->fetchColumn()
                  + (int)$pdo->query("SELECT COUNT(*) FROM blog_kategorileri")->fetchColumn(),
];

// Son 5 mesaj
$sonMesajlar = $pdo->query("SELECT * FROM mesajlar ORDER BY olusturma DESC LIMIT 5")->fetchAll();

// Son 5 randevu
$sonRandevular = $pdo->query("SELECT * FROM randevular ORDER BY olusturma DESC LIMIT 5")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <!-- Stat Kartları -->
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#90C8B4,#5AABA8)">
            <div class="stat-icon"><i class="fas fa-paint-brush"></i></div>
            <div><div class="stat-num"><?= $stats['hizmetler'] ?></div><div class="stat-label">Aktif Hizmet</div></div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#667eea,#764ba2)">
            <div class="stat-icon"><i class="fas fa-images"></i></div>
            <div><div class="stat-num"><?= $stats['urunler'] ?></div><div class="stat-label">Aktif Ürün</div></div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#f093fb,#f5576c)">
            <div class="stat-icon"><i class="fas fa-newspaper"></i></div>
            <div><div class="stat-num"><?= $stats['blog'] ?></div><div class="stat-label">Blog Yazısı</div></div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <a href="<?= adminUrl('mesajlar.php') ?>" style="text-decoration:none;">
        <div class="stat-card" style="background:linear-gradient(135deg,#4facfe,#00f2fe)">
            <div class="stat-icon"><i class="fas fa-envelope"></i></div>
            <div><div class="stat-num"><?= $stats['mesajlar'] ?></div><div class="stat-label">Okunmamış</div></div>
        </div></a>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <a href="<?= adminUrl('randevular.php') ?>" style="text-decoration:none;">
        <div class="stat-card" style="background:linear-gradient(135deg,#fa709a,#fee140)">
            <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            <div><div class="stat-num"><?= $stats['randevular'] ?></div><div class="stat-label">Yeni Teklif</div></div>
        </div></a>
    </div>
    <div class="col-xl-2 col-md-4 col-6 mb-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#a8edea,#fed6e3)">
            <div class="stat-icon"><i class="fas fa-folder" style="color:#555"></i></div>
            <div><div class="stat-num" style="color:#333"><?= $stats['kategoriler'] ?></div><div class="stat-label" style="color:#555">Kategori</div></div>
        </div>
    </div>
</div>

<!-- Hızlı Erişim -->
<div class="admin-card mb-4">
    <div class="card-header-custom"><h5><i class="fas fa-bolt mr-2" style="color:var(--renk)"></i>Hızlı Erişim</h5></div>
    <div class="card-body-custom">
        <div class="d-flex flex-wrap gap-2" style="gap:10px">
            <a href="<?= adminUrl('slider.php') ?>" class="btn btn-sm btn-renk"><i class="fas fa-film mr-1"></i>Slider Yönet</a>
            <a href="<?= adminUrl('gorsel-yonetimi.php') ?>" class="btn btn-sm btn-renk"><i class="fas fa-photo-video mr-1"></i>Görseller</a>
            <a href="<?= adminUrl('hizmet-ekle.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-plus mr-1"></i>Hizmet Ekle</a>
            <a href="<?= adminUrl('urun-ekle.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-plus mr-1"></i>Ürün Ekle</a>
            <a href="<?= adminUrl('blog-ekle.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-plus mr-1"></i>Blog Yaz</a>
            <a href="<?= adminUrl('genel-ayarlar.php') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-cog mr-1"></i>Ayarlar</a>
            <a href="<?= SITE_URL ?>/" target="_blank" class="btn btn-sm btn-outline-info"><i class="fas fa-external-link-alt mr-1"></i>Siteyi Gör</a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Son Mesajlar -->
    <div class="col-lg-6 mb-4">
        <div class="admin-card h-100">
            <div class="card-header-custom">
                <h5><i class="fas fa-envelope mr-2" style="color:var(--renk)"></i>Son Mesajlar</h5>
                <a href="<?= adminUrl('mesajlar.php') ?>" class="btn btn-sm btn-renk">Tümünü Gör</a>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead class="thead-light"><tr><th>Ad</th><th>Konu</th><th>Tarih</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($sonMesajlar as $m): ?>
                    <tr style="<?= !$m['okundu'] ? 'font-weight:600;' : '' ?>">
                        <td><?= htmlspecialchars($m['ad_soyad']) ?></td>
                        <td><?= htmlspecialchars(mb_substr($m['konu'] ?: $m['mesaj'], 0, 30)) ?>…</td>
                        <td><?= tarihFormat($m['olusturma']) ?></td>
                        <td><a href="<?= adminUrl('mesaj-detay.php?id=' . $m['id']) ?>" class="btn btn-xs btn-outline-secondary"><i class="fas fa-eye"></i></a></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($sonMesajlar)): ?><tr><td colspan="4" class="text-center text-muted py-3">Henüz mesaj yok</td></tr><?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Son Teklifler -->
    <div class="col-lg-6 mb-4">
        <div class="admin-card h-100">
            <div class="card-header-custom">
                <h5><i class="fas fa-calendar-check mr-2" style="color:var(--renk)"></i>Son Teklifler</h5>
                <a href="<?= adminUrl('randevular.php') ?>" class="btn btn-sm btn-renk">Tümünü Gör</a>
            </div>
            <div class="card-body-custom p-0">
                <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size:13px;">
                    <thead class="thead-light"><tr><th>Ad</th><th>Hizmet</th><th>Durum</th><th>Tarih</th></tr></thead>
                    <tbody>
                    <?php foreach ($sonRandevular as $r):
                        $durumRenk = match($r['durum']) {
                            'yeni' => 'primary', 'incelendi' => 'info',
                            'iletisime_gecildi' => 'warning', 'tamamlandi' => 'success', 'iptal' => 'danger', default => 'secondary'
                        };
                        $durumLabel = ['yeni'=>'Yeni','incelendi'=>'İncelendi','iletisime_gecildi'=>'İletişime Geçildi','tamamlandi'=>'Tamamlandı','iptal'=>'İptal'][$r['durum']] ?? $r['durum'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($r['ad_soyad']) ?></td>
                        <td><?= htmlspecialchars(mb_substr($r['hizmet'], 0, 20)) ?></td>
                        <td><span class="badge badge-<?= $durumRenk ?>"><?= $durumLabel ?></span></td>
                        <td><?= tarihFormat($r['olusturma']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($sonRandevular)): ?><tr><td colspan="4" class="text-center text-muted py-3">Henüz teklif talebi yok</td></tr><?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
