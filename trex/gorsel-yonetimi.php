<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Görsel Yönetimi';

// ── Görsel güncelleme işlemi ────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_FILES['gorsel_dosya']['tmp_name'])) {
    csrfDogrula();
    $hedef  = $_POST['hedef']       ?? '';   // tablo adı veya 'genel'
    $hedef_alan = $_POST['hedef_alan'] ?? 'gorsel'; // sütun adı
    $hedef_id   = (int)($_POST['hedef_id'] ?? 0);   // kayıt id
    $klasor     = $_POST['klasor']   ?? 'genel';

    $r = gorselYukle($_FILES['gorsel_dosya'], $klasor);
    if (isset($r['hata'])) {
        flashMesaj('hata', $r['hata']);
    } else {
        $yeniDosya = $r['dosya'];
        switch ($hedef) {
            case 'slider':
                $pdo->prepare("UPDATE slider SET gorsel=? WHERE id=?")->execute([$yeniDosya, $hedef_id]);
                flashMesaj('basarili', 'Slider görseli güncellendi.');
                break;
            case 'hizmetler':
                $pdo->prepare("UPDATE hizmetler SET gorsel=? WHERE id=?")->execute([$yeniDosya, $hedef_id]);
                flashMesaj('basarili', 'Hizmet görseli güncellendi.');
                break;
            case 'urunler':
                $izinliAlan = ['gorsel','gorsel2','gorsel3'];
                if (in_array($hedef_alan, $izinliAlan)) {
                    $pdo->prepare("UPDATE urunler SET `$hedef_alan`=? WHERE id=?")->execute([$yeniDosya, $hedef_id]);
                    flashMesaj('basarili', 'Ürün görseli güncellendi.');
                }
                break;
            case 'blog':
                $pdo->prepare("UPDATE blog SET gorsel=? WHERE id=?")->execute([$yeniDosya, $hedef_id]);
                flashMesaj('basarili', 'Blog görseli güncellendi.');
                break;
            case 'gorusler':
                $pdo->prepare("UPDATE gorusler SET gorsel=? WHERE id=?")->execute([$yeniDosya, $hedef_id]);
                flashMesaj('basarili', 'Görüş görseli güncellendi.');
                break;
            case 'referanslar':
                $pdo->prepare("UPDATE referanslar SET logo=? WHERE id=?")->execute([$yeniDosya, $hedef_id]);
                flashMesaj('basarili', 'Referans logosu güncellendi.');
                break;
            case 'genel':
                // Logo / favicon / genel
                $stmt = $pdo->prepare("INSERT INTO ayarlar (anahtar,deger) VALUES (?,?) ON DUPLICATE KEY UPDATE deger=VALUES(deger)");
                $stmt->execute([$hedef_alan, $yeniDosya]);
                flashMesaj('basarili', ucfirst($hedef_alan) . ' güncellendi.');
                break;
            default:
                flashMesaj('hata', 'Bilinmeyen hedef.');
        }
    }
    adminRedirect('gorsel-yonetimi.php#' . ($hedef === 'genel' ? 'tab-genel' : 'tab-' . $hedef));
}

// ── Veri çek ───────────────────────────────────────────────────────
$sliderlar  = $pdo->query("SELECT id,baslik,gorsel,durum FROM slider ORDER BY sira,id")->fetchAll();
$hizmetler  = $pdo->query("SELECT id,baslik,gorsel FROM hizmetler WHERE durum=1 ORDER BY sira,id")->fetchAll();
$urunler    = $pdo->query("SELECT u.id,u.baslik,u.gorsel,u.gorsel2,u.gorsel3,k.baslik AS kat FROM urunler u LEFT JOIN urun_kategorileri k ON k.id=u.kategori_id WHERE u.durum=1 ORDER BY u.sira,u.id")->fetchAll();
$bloglar    = $pdo->query("SELECT id,baslik,gorsel FROM blog WHERE durum=1 ORDER BY yayin_tarihi DESC LIMIT 20")->fetchAll();
$gorusler   = $pdo->query("SELECT id,ad_soyad,gorsel FROM gorusler ORDER BY sira,id")->fetchAll();
$referanslar= $pdo->query("SELECT id,baslik,logo FROM referanslar ORDER BY sira,id")->fetchAll();
$_ayar      = tumAyarlar();

$csrf = csrfToken();

// Yardımcı: görsel değiştirme form kutusu
function gorselKutu(string $hedef, string $alan, int $id, string $mevcutDosya, string $klasor, string $baslik, string $csrf): string
{
    $imgUrl = $mevcutDosya
        ? SITE_URL . '/trex/assets/img/' . $klasor . '/' . htmlspecialchars($mevcutDosya)
        : '';
    $placeholder = '<div style="width:100%;height:110px;background:#f0f2f5;display:flex;align-items:center;justify-content:center;border-radius:8px;color:#aaa;font-size:28px"><i class="fas fa-image"></i></div>';

    ob_start(); ?>
    <div class="gorsel-kart" id="gk-<?= $hedef ?>-<?= $alan ?>-<?= $id ?>">
      <div class="gorsel-kart-img">
        <?php if ($imgUrl): ?>
        <img src="<?= $imgUrl ?>" class="gk-mevcut" alt="<?= htmlspecialchars($baslik) ?>">
        <?php else: echo $placeholder; endif; ?>
      </div>
      <div class="gorsel-kart-body">
        <p class="gorsel-kart-title"><?= htmlspecialchars($baslik) ?></p>
        <form method="POST" enctype="multipart/form-data" class="gorsel-yukle-form">
          <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
          <input type="hidden" name="hedef" value="<?= $hedef ?>">
          <input type="hidden" name="hedef_alan" value="<?= $alan ?>">
          <input type="hidden" name="hedef_id" value="<?= $id ?>">
          <input type="hidden" name="klasor" value="<?= $klasor ?>">
          <label class="gorsel-upload-btn">
            <i class="fas fa-upload mr-1"></i>Değiştir
            <input type="file" name="gorsel_dosya" accept="image/*" style="display:none" onchange="this.form.submit()">
          </label>
        </form>
      </div>
    </div>
    <?php return ob_get_clean();
}

require_once __DIR__ . '/includes/header.php';

$extra_css = <<<CSS
<style>
.gorsel-kart-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:16px; }
.gorsel-kart { background:#fff; border:1.5px solid #e8eaf0; border-radius:12px; overflow:hidden; transition:.2s; }
.gorsel-kart:hover { box-shadow:0 4px 20px rgba(0,0,0,.1); border-color:var(--renk); }
.gorsel-kart-img { height:120px; background:#f0f2f5; overflow:hidden; position:relative; }
.gorsel-kart-img img.gk-mevcut { width:100%; height:100%; object-fit:cover; transition:.3s; }
.gorsel-kart:hover .gk-mevcut { transform:scale(1.04); }
.gorsel-kart-body { padding:10px 12px; }
.gorsel-kart-title { font-size:12px; font-weight:600; color:#1a1e2e; margin:0 0 8px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.gorsel-upload-btn { display:inline-flex; align-items:center; gap:6px; background:var(--renk); color:#fff; font-size:11px; font-weight:600; padding:6px 12px; border-radius:100px; cursor:pointer; border:none; transition:.2s; }
.gorsel-upload-btn:hover { filter:brightness(.9); }
.section-header { display:flex; align-items:center; gap:12px; margin-bottom:20px; padding-bottom:12px; border-bottom:2px solid #f0f2f5; }
.section-header h5 { margin:0; font-size:16px; font-weight:700; }
.section-header .badge { font-size:12px; }
.nav-tabs .nav-link { font-size:13px; font-weight:600; }
.genel-gorsel-row { display:flex; align-items:center; gap:16px; padding:16px; border:1.5px solid #e8eaf0; border-radius:12px; margin-bottom:12px; }
.genel-gorsel-row img { width:80px; height:60px; object-fit:contain; border-radius:8px; background:#f8f9fa; padding:4px; }
.genel-gorsel-row .gg-placeholder { width:80px; height:60px; background:#f0f2f5; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#aaa; font-size:20px; }
.genel-gorsel-row .gg-info { flex:1 }
.genel-gorsel-row .gg-info strong { font-size:14px; display:block; margin-bottom:2px; }
.genel-gorsel-row .gg-info small { color:#888; }
</style>
CSS;
?>

<!-- Sekme Navigasyonu -->
<ul class="nav nav-tabs mb-4" id="gorselTabs">
  <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-genel"><i class="fas fa-cog mr-1"></i>Genel Görseller</a></li>
  <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-slider"><i class="fas fa-film mr-1"></i>Slider (<?= count($sliderlar) ?>)</a></li>
  <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-hizmetler"><i class="fas fa-paint-brush mr-1"></i>Hizmetler (<?= count($hizmetler) ?>)</a></li>
  <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-urunler"><i class="fas fa-images mr-1"></i>Ürünler (<?= count($urunler) ?>)</a></li>
  <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-blog"><i class="fas fa-newspaper mr-1"></i>Blog (<?= count($bloglar) ?>)</a></li>
  <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-diger"><i class="fas fa-star mr-1"></i>Diğer</a></li>
</ul>

<div class="tab-content">

  <!-- ══ GENEL GÖRSELLER ══════════════════════════════════════════ -->
  <div class="tab-pane fade show active" id="tab-genel">
    <div class="admin-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-cog mr-2" style="color:var(--renk)"></i>Site Genel Görselleri</h5>
        <span class="text-muted" style="font-size:12px">Logo, Favicon ve diğer site görselleri</span>
      </div>
      <div class="card-body-custom">

        <!-- LOGO -->
        <div class="genel-gorsel-row">
          <?php if (!empty($_ayar['logo'])): ?>
          <img src="<?= SITE_URL ?>/trex/assets/img/genel/<?= htmlspecialchars($_ayar['logo']) ?>" alt="Logo">
          <?php else: ?><div class="gg-placeholder"><i class="fas fa-image"></i></div><?php endif; ?>
          <div class="gg-info">
            <strong>Site Logosu</strong>
            <small>Header ve footer'da görünür. Önerilen: PNG şeffaf, max 200px yükseklik.</small>
          </div>
          <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="hedef" value="genel">
            <input type="hidden" name="hedef_alan" value="logo">
            <input type="hidden" name="hedef_id" value="0">
            <input type="hidden" name="klasor" value="genel">
            <label class="gorsel-upload-btn"><i class="fas fa-upload mr-1"></i>Logo Değiştir<input type="file" name="gorsel_dosya" accept="image/*" style="display:none" onchange="this.form.submit()"></label>
          </form>
        </div>

        <!-- FAVİCON -->
        <div class="genel-gorsel-row">
          <?php if (!empty($_ayar['favicon'])): ?>
          <img src="<?= SITE_URL ?>/trex/assets/img/genel/<?= htmlspecialchars($_ayar['favicon']) ?>" alt="Favicon" style="width:40px;height:40px;object-fit:contain">
          <?php else: ?><div class="gg-placeholder" style="width:40px;height:40px"><i class="fas fa-globe" style="font-size:16px"></i></div><?php endif; ?>
          <div class="gg-info">
            <strong>Favicon</strong>
            <small>Tarayıcı sekmesinde görünen ikon. Önerilen: 32×32 veya 64×64 px ICO/PNG.</small>
          </div>
          <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <input type="hidden" name="hedef" value="genel">
            <input type="hidden" name="hedef_alan" value="favicon">
            <input type="hidden" name="hedef_id" value="0">
            <input type="hidden" name="klasor" value="genel">
            <label class="gorsel-upload-btn"><i class="fas fa-upload mr-1"></i>Favicon Değiştir<input type="file" name="gorsel_dosya" accept="image/*" style="display:none" onchange="this.form.submit()"></label>
          </form>
        </div>

        <div class="alert alert-info mt-3" style="font-size:13px">
          <i class="fas fa-info-circle mr-2"></i>
          Görselleri değiştirmek için <strong>Değiştir</strong> butonuna tıklayın ve bilgisayarınızdan dosyayı seçin. Dosya otomatik yüklenecektir.
        </div>
      </div>
    </div>
  </div>

  <!-- ══ SLİDER GÖRSELLERİ ════════════════════════════════════════ -->
  <div class="tab-pane fade" id="tab-slider">
    <div class="admin-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-film mr-2" style="color:var(--renk)"></i>Slider Görselleri</h5>
        <a href="slider-ekle.php" class="btn btn-renk btn-sm"><i class="fas fa-plus mr-1"></i>Yeni Slayt</a>
      </div>
      <div class="card-body-custom">
        <?php if (empty($sliderlar)): ?><p class="text-muted">Henüz slayt eklenmemiş. <a href="slider-ekle.php">Ekle →</a></p><?php endif; ?>
        <div class="gorsel-kart-grid">
          <?php foreach ($sliderlar as $s): ?>
          <?php echo gorselKutu('slider','gorsel',$s['id'],$s['gorsel'],'slider',$s['baslik']?:('Slayt #'.$s['id']),$csrf); ?>
          <?php endforeach; ?>
        </div>
        <p class="text-muted mt-3" style="font-size:12px"><i class="fas fa-lightbulb mr-1"></i>Önerilen boyut: <strong>1920×1080 px</strong>. Dosya boyutu: max 5MB.</p>
      </div>
    </div>
  </div>

  <!-- ══ HİZMET GÖRSELLERİ ════════════════════════════════════════ -->
  <div class="tab-pane fade" id="tab-hizmetler">
    <div class="admin-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-paint-brush mr-2" style="color:var(--renk)"></i>Hizmet Görselleri</h5>
        <a href="hizmetler.php" class="btn btn-outline-secondary btn-sm">Hizmetlere Git →</a>
      </div>
      <div class="card-body-custom">
        <div class="gorsel-kart-grid">
          <?php foreach ($hizmetler as $h): ?>
          <?php echo gorselKutu('hizmetler','gorsel',$h['id'],$h['gorsel'],'hizmetler',$h['baslik'],$csrf); ?>
          <?php endforeach; ?>
        </div>
        <p class="text-muted mt-3" style="font-size:12px"><i class="fas fa-lightbulb mr-1"></i>Önerilen boyut: <strong>800×600 px</strong>. Kare veya yatay format ideal.</p>
      </div>
    </div>
  </div>

  <!-- ══ ÜRÜN GÖRSELLERİ ═══════════════════════════════════════════ -->
  <div class="tab-pane fade" id="tab-urunler">
    <div class="admin-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-images mr-2" style="color:var(--renk)"></i>Ürün Görselleri</h5>
        <a href="urunler.php" class="btn btn-outline-secondary btn-sm">Ürünlere Git →</a>
      </div>
      <div class="card-body-custom">
        <?php foreach ($urunler as $u): ?>
        <div class="mb-4">
          <div class="section-header">
            <h5><?= htmlspecialchars($u['baslik']) ?></h5>
            <span class="badge badge-secondary"><?= htmlspecialchars($u['kat'] ?? '') ?></span>
            <a href="urun-duzenle.php?id=<?= $u['id'] ?>" class="btn btn-xs btn-outline-primary ml-auto"><i class="fas fa-edit"></i></a>
          </div>
          <div class="gorsel-kart-grid" style="grid-template-columns:repeat(auto-fill,minmax(160px,1fr))">
            <?php echo gorselKutu('urunler','gorsel', $u['id'],$u['gorsel'], 'urunler','Ana Görsel',$csrf); ?>
            <?php echo gorselKutu('urunler','gorsel2',$u['id'],$u['gorsel2'],'urunler','2. Görsel',$csrf); ?>
            <?php echo gorselKutu('urunler','gorsel3',$u['id'],$u['gorsel3'],'urunler','3. Görsel',$csrf); ?>
          </div>
        </div>
        <?php endforeach; ?>
        <p class="text-muted" style="font-size:12px"><i class="fas fa-lightbulb mr-1"></i>Önerilen boyut: <strong>800×800 px</strong> (kare format).</p>
      </div>
    </div>
  </div>

  <!-- ══ BLOG GÖRSELLERİ ══════════════════════════════════════════ -->
  <div class="tab-pane fade" id="tab-blog">
    <div class="admin-card">
      <div class="card-header-custom">
        <h5><i class="fas fa-newspaper mr-2" style="color:var(--renk)"></i>Blog Kapak Görselleri</h5>
        <a href="blog.php" class="btn btn-outline-secondary btn-sm">Bloglara Git →</a>
      </div>
      <div class="card-body-custom">
        <div class="gorsel-kart-grid">
          <?php foreach ($bloglar as $b): ?>
          <?php echo gorselKutu('blog','gorsel',$b['id'],$b['gorsel'],'blog',$b['baslik'],$csrf); ?>
          <?php endforeach; ?>
        </div>
        <p class="text-muted mt-3" style="font-size:12px"><i class="fas fa-lightbulb mr-1"></i>Önerilen boyut: <strong>1200×630 px</strong>. Yatay format ideal.</p>
      </div>
    </div>
  </div>

  <!-- ══ DİĞER GÖRSELLER (Görüşler & Referanslar) ════════════════ -->
  <div class="tab-pane fade" id="tab-diger">
    <div class="row">
      <div class="col-lg-6 mb-4">
        <div class="admin-card">
          <div class="card-header-custom"><h5><i class="fas fa-star mr-2" style="color:var(--renk)"></i>Müşteri Görüşleri</h5></div>
          <div class="card-body-custom">
            <div class="gorsel-kart-grid">
              <?php foreach ($gorusler as $g): ?>
              <?php echo gorselKutu('gorusler','gorsel',$g['id'],$g['gorsel'],'genel',$g['ad_soyad'],$csrf); ?>
              <?php endforeach; ?>
              <?php if (empty($gorusler)): ?><p class="text-muted">Görüş bulunamadı. <a href="gorusler.php">Ekle →</a></p><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 mb-4">
        <div class="admin-card">
          <div class="card-header-custom"><h5><i class="fas fa-handshake mr-2" style="color:var(--renk)"></i>Referans Logoları</h5></div>
          <div class="card-body-custom">
            <div class="gorsel-kart-grid">
              <?php foreach ($referanslar as $r): ?>
              <?php echo gorselKutu('referanslar','logo',$r['id'],$r['logo'],'genel',$r['baslik'],$csrf); ?>
              <?php endforeach; ?>
              <?php if (empty($referanslar)): ?><p class="text-muted">Referans bulunamadı. <a href="referanslar.php">Ekle →</a></p><?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div><!-- /.tab-content -->

<?php
$extra_js = <<<'JS'
<script>
// Yükleme göstergesi
document.querySelectorAll('.gorsel-yukle-form input[type="file"]').forEach(function(input) {
    input.addEventListener('change', function() {
        var btn = this.closest('form').querySelector('.gorsel-upload-btn');
        if (btn) { btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Yükleniyor...'; btn.style.opacity = '0.7'; }
    });
});
// Hash tab desteği
var hash = window.location.hash;
if (hash) { var tab = document.querySelector('[href="' + hash + '"]'); if (tab) { $(tab).tab('show'); } }
</script>
JS;
require_once __DIR__ . '/includes/footer.php';
?>
