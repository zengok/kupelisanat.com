<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Genel Ayarlar';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfDogrula();
    $alanlar = [
        'site_adi','site_slogan','site_renk','footer_telif',
        'email','telefon','whatsapp','adres','google_maps',
        'facebook','instagram','youtube','pinterest',
        'meta_desc','meta_keywords','google_analytics','google_ads','yandex_metrika',
        'kolay_erisim_aktif','muzik_aktif','gemini_api_key',
    ];
    $stmt = $pdo->prepare("INSERT INTO ayarlar (anahtar,deger) VALUES (?,?) ON DUPLICATE KEY UPDATE deger=VALUES(deger)");
    foreach ($alanlar as $alan) {
        $deger = isset($_POST[$alan]) ? trim($_POST[$alan]) : '0';
        $stmt->execute([$alan, $deger]);
    }
    // Sayısal ses ayarları
    $muzikSes   = max(0, min(100, (int)($_POST['muzik_ses']   ?? 25)));
    $muzikGecis = max(0, min(10,  (int)($_POST['muzik_gecis'] ?? 2)));
    $stmt->execute(['muzik_ses',   $muzikSes]);
    $stmt->execute(['muzik_gecis', $muzikGecis]);

    // Logo yükle
    if (!empty($_FILES['logo']['tmp_name'])) {
        $r = gorselYukle($_FILES['logo'], 'genel');
        if (isset($r['dosya'])) $stmt->execute(['logo', $r['dosya']]);
        elseif (isset($r['hata'])) { flashMesaj('hata', $r['hata']); adminRedirect("genel-ayarlar.php"); }
    }
    // Favicon yükle
    if (!empty($_FILES['favicon']['tmp_name'])) {
        $r = gorselYukle($_FILES['favicon'], 'genel');
        if (isset($r['dosya'])) $stmt->execute(['favicon', $r['dosya']]);
    }
    // Müzik yükle — audio/ klasörüne
    if (!empty($_FILES['muzik_dosya']['tmp_name'])) {
        $izinliMime = ['audio/mpeg','audio/mp3','audio/wav','audio/ogg','audio/x-wav'];
        $mime = mime_content_type($_FILES['muzik_dosya']['tmp_name']);
        if (in_array($mime, $izinliMime)) {
            $uzanti = strtolower(pathinfo($_FILES['muzik_dosya']['name'], PATHINFO_EXTENSION));
            $ad     = 'muzik_' . uniqid() . '.' . ($uzanti ?: 'mp3');
            $hedef  = __DIR__ . '/assets/audio/' . $ad;
            if (!is_dir(__DIR__ . '/assets/audio/')) {
                mkdir(__DIR__ . '/assets/audio/', 0755, true);
            }
            if (move_uploaded_file($_FILES['muzik_dosya']['tmp_name'], $hedef)) {
                $stmt->execute(['muzik_dosya', $ad]);
            } else {
                flashMesaj('hata', 'Ses dosyası yüklenemedi.');
                adminRedirect("genel-ayarlar.php");
            }
        } else {
            flashMesaj('hata', 'Sadece MP3, WAV veya OGG formatı kabul edilir.');
            adminRedirect("genel-ayarlar.php");
        }
    }
    flashMesaj('basarili', 'Ayarlar kaydedildi.');
    adminRedirect("genel-ayarlar.php");
}

$_ayar = tumAyarlar();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-cog mr-2" style="color:var(--renk)"></i>Genel Ayarlar</h5>
  </div>
  <div class="card-body-custom">

    <!-- Sekmeler -->
    <ul class="nav nav-tabs mb-4" id="ayarTabs">
      <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-genel">Genel</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-gorsel">Görsel</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-iletisim">İletişim</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-sosyal">Sosyal Medya</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-seo">SEO & Analitik</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-muzik">🎵 Müzik</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-ai">🤖 AI Asistan</a></li>
      <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-diger">Diğer</a></li>
    </ul>

    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">

      <div class="tab-content">

        <!-- GENEL -->
        <div class="tab-pane fade show active" id="tab-genel">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Site Adı</label>
                <input type="text" name="site_adi" class="form-control" value="<?= htmlspecialchars($_ayar['site_adi'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Site Sloganı</label>
                <input type="text" name="site_slogan" class="form-control" value="<?= htmlspecialchars($_ayar['site_slogan'] ?? '') ?>">
              </div>
              <div class="form-group">
                <label>Footer Telif Yazısı <small class="text-muted">(boş bırakırsanız otomatik)</small></label>
                <input type="text" name="footer_telif" class="form-control" value="<?= htmlspecialchars($_ayar['footer_telif'] ?? '') ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Ana Renk</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text p-1"><input type="color" name="site_renk" id="colorPicker" value="<?= htmlspecialchars($_ayar['site_renk'] ?? '#90C8B4') ?>" style="width:40px;height:34px;border:none;padding:0;cursor:pointer;background:none;"></span>
                  </div>
                  <input type="text" id="colorHex" class="form-control" value="<?= htmlspecialchars($_ayar['site_renk'] ?? '#90C8B4') ?>" maxlength="7" placeholder="#90C8B4">
                </div>
                <small class="text-muted">Site genelinde kullanılan ana renk</small>
              </div>
            </div>
          </div>
        </div>

        <!-- GÖRSEL -->
        <div class="tab-pane fade" id="tab-gorsel">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group gorsel-group">
                <label>Logo</label>
                <?php if (!empty($_ayar['logo'])): ?>
                <div class="mb-2"><img src="<?= SITE_URL ?>/trex/assets/img/genel/<?= htmlspecialchars($_ayar['logo']) ?>" class="gorsel-preview" style="height:60px;border-radius:8px;border:1px solid #eee;padding:6px;"></div>
                <?php endif; ?>
                <div class="custom-file">
                  <input type="file" class="custom-file-input gorsel-input" name="logo" accept="image/*" id="logoFile">
                  <label class="custom-file-label" for="logoFile">Logo seçin...</label>
                </div>
                <?php if (!empty($_ayar['logo'])): ?>
                <img class="gorsel-preview mt-2" src="" style="display:none;height:60px;border-radius:8px;">
                <?php else: ?>
                <img class="gorsel-preview mt-2" src="" style="display:none;height:60px;border-radius:8px;">
                <?php endif; ?>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group gorsel-group">
                <label>Favicon</label>
                <?php if (!empty($_ayar['favicon'])): ?>
                <div class="mb-2"><img src="<?= SITE_URL ?>/trex/assets/img/genel/<?= htmlspecialchars($_ayar['favicon']) ?>" style="width:32px;height:32px;border-radius:4px;"></div>
                <?php endif; ?>
                <div class="custom-file">
                  <input type="file" class="custom-file-input gorsel-input" name="favicon" accept="image/*" id="faviconFile">
                  <label class="custom-file-label" for="faviconFile">Favicon seçin...</label>
                </div>
                <img class="gorsel-preview mt-2" src="" style="display:none;width:32px;height:32px;border-radius:4px;">
              </div>
            </div>
          </div>
        </div>

        <!-- İLETİŞİM -->
        <div class="tab-pane fade" id="tab-iletisim">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group"><label>E-posta</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($_ayar['email'] ?? '') ?>"></div>
              <div class="form-group"><label>Telefon</label><input type="text" name="telefon" class="form-control" value="<?= htmlspecialchars($_ayar['telefon'] ?? '') ?>"></div>
              <div class="form-group"><label>WhatsApp <small class="text-muted">(ülke kodu ile, örn: 905551234567)</small></label><input type="text" name="whatsapp" class="form-control" value="<?= htmlspecialchars($_ayar['whatsapp'] ?? '') ?>"></div>
              <div class="form-group"><label>Adres</label><textarea name="adres" class="form-control" rows="2"><?= htmlspecialchars($_ayar['adres'] ?? '') ?></textarea></div>
            </div>
            <div class="col-md-6">
              <div class="form-group"><label>Google Maps Embed Kodu</label><textarea name="google_maps" class="form-control" rows="5" placeholder='<iframe src="..." ...></iframe>'><?= htmlspecialchars($_ayar['google_maps'] ?? '') ?></textarea></div>
            </div>
          </div>
        </div>

        <!-- SOSYAL MEDYA -->
        <div class="tab-pane fade" id="tab-sosyal">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group"><label><i class="fab fa-facebook mr-2 text-primary"></i>Facebook URL</label><input type="url" name="facebook" class="form-control" value="<?= htmlspecialchars($_ayar['facebook'] ?? '') ?>"></div>
              <div class="form-group"><label><i class="fab fa-instagram mr-2 text-danger"></i>Instagram URL</label><input type="url" name="instagram" class="form-control" value="<?= htmlspecialchars($_ayar['instagram'] ?? '') ?>"></div>
              <div class="form-group"><label><i class="fab fa-youtube mr-2 text-danger"></i>YouTube URL</label><input type="url" name="youtube" class="form-control" value="<?= htmlspecialchars($_ayar['youtube'] ?? '') ?>"></div>
              <div class="form-group"><label><i class="fab fa-pinterest mr-2 text-danger"></i>Pinterest URL</label><input type="url" name="pinterest" class="form-control" value="<?= htmlspecialchars($_ayar['pinterest'] ?? '') ?>"></div>
            </div>
          </div>
        </div>

        <!-- SEO -->
        <div class="tab-pane fade" id="tab-seo">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group"><label>Meta Açıklama</label><textarea name="meta_desc" class="form-control" rows="3"><?= htmlspecialchars($_ayar['meta_desc'] ?? '') ?></textarea></div>
              <div class="form-group"><label>Meta Anahtar Kelimeler</label><input type="text" name="meta_keywords" class="form-control" value="<?= htmlspecialchars($_ayar['meta_keywords'] ?? '') ?>"></div>
            </div>
            <div class="col-md-6">
              <div class="form-group"><label>Google Analytics ID</label><input type="text" name="google_analytics" class="form-control" placeholder="G-XXXXXXXXXX" value="<?= htmlspecialchars($_ayar['google_analytics'] ?? '') ?>"></div>
              <div class="form-group"><label>Google Ads ID</label><input type="text" name="google_ads" class="form-control" placeholder="AW-XXXXXXXXX" value="<?= htmlspecialchars($_ayar['google_ads'] ?? '') ?>"></div>
              <div class="form-group"><label>Yandex Metrika ID</label><input type="text" name="yandex_metrika" class="form-control" placeholder="12345678" value="<?= htmlspecialchars($_ayar['yandex_metrika'] ?? '') ?>"></div>
            </div>
          </div>
        </div>

        <!-- MÜZİK -->
        <div class="tab-pane fade" id="tab-muzik">
          <div class="row">
            <div class="col-md-7">

              <!-- Aktif/Pasif toggle -->
              <div class="form-group d-flex align-items-center justify-content-between p-3 border rounded">
                <div>
                  <strong>Arka Plan Müziği</strong><br>
                  <small class="text-muted">Site açıldığında loopa alınarak çalar</small>
                </div>
                <div class="custom-control custom-switch">
                  <input type="checkbox" class="custom-control-input" id="muzikSwitch" name="muzik_aktif" value="1"
                    <?= ($_ayar['muzik_aktif'] ?? '0') == '1' ? 'checked' : '' ?>>
                  <label class="custom-control-label" for="muzikSwitch"></label>
                </div>
              </div>

              <!-- Ses seviyesi -->
              <div class="form-group mt-3">
                <label>Ses Seviyesi — <strong><span id="muzikSesLabel"><?= (int)($_ayar['muzik_ses'] ?? 25) ?></span>%</strong></label>
                <input type="range" class="custom-range" name="muzik_ses" id="muzikSesRange"
                       min="0" max="100" step="1"
                       value="<?= (int)($_ayar['muzik_ses'] ?? 25) ?>">
                <small class="text-muted">0 = sessiz &nbsp;·&nbsp; 100 = tam ses</small>
              </div>

              <!-- Fade-in süresi -->
              <div class="form-group">
                <label>Fade-in Süresi (saniye)</label>
                <div class="input-group" style="max-width:200px">
                  <input type="number" class="form-control" name="muzik_gecis"
                         min="0" max="10" step="1"
                         value="<?= (int)($_ayar['muzik_gecis'] ?? 2) ?>">
                  <div class="input-group-append"><span class="input-group-text">sn</span></div>
                </div>
                <small class="text-muted">0 = anında başlar &nbsp;·&nbsp; maks 10 saniye</small>
              </div>

              <!-- Müzik dosyası yükle -->
              <div class="form-group">
                <label>Müzik Dosyası <small class="text-muted">(MP3 / WAV / OGG)</small></label>
                <?php if (!empty($_ayar['muzik_dosya'])): ?>
                <div class="alert alert-light py-2 mb-2 d-flex align-items-center justify-content-between">
                  <span><i class="fas fa-music mr-2 text-muted"></i><small><?= htmlspecialchars($_ayar['muzik_dosya']) ?></small></span>
                  <button type="button" id="muzikTestBtn" class="btn btn-sm btn-outline-secondary ml-2">
                    <i class="fas fa-play mr-1"></i>Test
                  </button>
                </div>
                <audio id="muzikTestAudio" preload="none"
                       src="<?= SITE_URL ?>/trex/assets/audio/<?= htmlspecialchars($_ayar['muzik_dosya']) ?>"></audio>
                <?php endif; ?>
                <div class="custom-file">
                  <input type="file" class="custom-file-input" name="muzik_dosya" id="muzikFile" accept="audio/mpeg,audio/mp3,audio/wav,audio/ogg">
                  <label class="custom-file-label" for="muzikFile">Yeni dosya seçin...</label>
                </div>
                <small class="text-muted mt-1 d-block">Yeni dosya seçilmezse mevcut korunur.</small>
              </div>

            </div>
          </div>
        </div>

        <!-- AI ASISTAN -->
        <div class="tab-pane fade" id="tab-ai">
          <div class="row">
            <div class="col-md-7">
              <div class="alert alert-info py-2 mb-3">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Google Gemini</strong> — Ücretsiz tier: günde 1.500 istek.
                <a href="https://aistudio.google.com/app/apikey" target="_blank" rel="noopener" class="ml-2">
                  <i class="fas fa-external-link-alt mr-1"></i>API Key Al
                </a>
              </div>
              <div class="form-group">
                <label>Gemini API Key</label>
                <div class="input-group">
                  <input type="password" name="gemini_api_key" id="geminiKeyInput" class="form-control"
                         placeholder="AIzaSy..."
                         value="<?= htmlspecialchars($_ayar['gemini_api_key'] ?? '') ?>">
                  <div class="input-group-append">
                    <button type="button" class="btn btn-outline-secondary" id="toggleGeminiKey">
                      <i class="fas fa-eye"></i>
                    </button>
                  </div>
                </div>
                <small class="text-muted">
                  <a href="https://aistudio.google.com/app/apikey" target="_blank" rel="noopener">
                    aistudio.google.com
                  </a>'dan ücretsiz alabilirsiniz.
                </small>
              </div>
              <?php if (!empty($_ayar['gemini_api_key'])): ?>
              <div class="alert alert-success py-2">
                <i class="fas fa-check-circle mr-2"></i>API Key kayıtlı.
                <a href="<?= adminUrl('ai-asistan.php') ?>" class="btn btn-sm btn-success ml-3">
                  <i class="fas fa-robot mr-1"></i>AI Asistanı Aç
                </a>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- DİĞER -->
        <div class="tab-pane fade" id="tab-diger">
          <div class="row">
            <div class="col-md-6">
              <div class="form-group d-flex align-items-center justify-content-between p-3 border rounded">
                <div><strong>Kolay Erişim Butonu</strong><br><small class="text-muted">FAB butonunu göster/gizle</small></div>
                <div class="custom-control custom-switch">
                  <input type="checkbox" class="custom-control-input" id="kErisimSwitch" name="kolay_erisim_aktif" value="1" <?= ($_ayar['kolay_erisim_aktif'] ?? '1') == '1' ? 'checked' : '' ?>>
                  <label class="custom-control-label" for="kErisimSwitch"></label>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div><!-- /.tab-content -->

      <hr>
      <button type="submit" class="btn btn-renk btn-lg"><i class="fas fa-save mr-2"></i>Kaydet</button>
    </form>
  </div>
</div>

<?php
$extra_js = <<<'JS'
<script>
// Renk picker senkronu
document.getElementById('colorPicker').addEventListener('input',function(){ document.getElementById('colorHex').value=this.value; document.querySelector(':root').style.setProperty('--renk',this.value); });
document.getElementById('colorHex').addEventListener('input',function(){ if(/^#[0-9a-fA-F]{6}$/.test(this.value)){ document.getElementById('colorPicker').value=this.value; document.querySelector(':root').style.setProperty('--renk',this.value); } });
// Custom file input label
document.querySelectorAll('.custom-file-input').forEach(function(el){ el.addEventListener('change',function(){ var name=this.files[0]?this.files[0].name:'Dosya seçin...'; this.nextElementSibling.textContent=name; }); });

// Gemini API Key göster/gizle
(function(){
  var btn   = document.getElementById('toggleGeminiKey');
  var input = document.getElementById('geminiKeyInput');
  if (!btn || !input) return;
  btn.addEventListener('click', function(){
    var isPass = input.type === 'password';
    input.type = isPass ? 'text' : 'password';
    btn.innerHTML = isPass ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
  });
})();

// Ses seviyesi slider etiketi
(function(){
  var range = document.getElementById('muzikSesRange');
  var label = document.getElementById('muzikSesLabel');
  if(range && label){
    range.addEventListener('input', function(){ label.textContent = this.value; });
  }
})();

// Test oynatma butonu
(function(){
  var btn   = document.getElementById('muzikTestBtn');
  var audio = document.getElementById('muzikTestAudio');
  if(!btn || !audio) return;
  var playing = false;
  btn.addEventListener('click', function(){
    if(playing){
      audio.pause(); audio.currentTime = 0;
      btn.innerHTML = '<i class="fas fa-play mr-1"></i>Test';
      playing = false;
    } else {
      audio.volume = (document.getElementById('muzikSesRange')
                      ? parseInt(document.getElementById('muzikSesRange').value,10)/100
                      : 0.25);
      audio.play().then(function(){
        btn.innerHTML = '<i class="fas fa-stop mr-1"></i>Durdur';
        playing = true;
      }).catch(function(){
        btn.innerHTML = '<i class="fas fa-play mr-1"></i>Test';
      });
    }
  });
  audio.addEventListener('ended', function(){
    btn.innerHTML = '<i class="fas fa-play mr-1"></i>Test';
    playing = false;
  });
})();
</script>
JS;
require_once __DIR__ . '/includes/footer.php';
?>
