<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
require_once __DIR__ . '/config/ai.php';
girisKontrol();
$sayfa_baslik = 'AI İçerik Asistanı';

// API key kontrolü
$apiKey      = ayar('gemini_api_key');
$apiKeyYok   = empty($apiKey);

// Kategorileri çek
$urunKats = $pdo->query("SELECT id, baslik FROM urun_kategorileri WHERE durum=1 ORDER BY sira")->fetchAll();

$extra_css = <<<'CSS'
<style>
/* ── AI Asistan genel ─────────────────────────────────── */
.ai-wrap {
  max-width: 860px;
  margin: 0 auto;
}

/* ── Adım göstergesi ──────────────────────────────────── */
.ai-steps {
  display: flex;
  align-items: center;
  gap: 0;
  margin-bottom: 32px;
}
.ai-step {
  display: flex;
  align-items: center;
  gap: 10px;
  flex: 1;
  position: relative;
}
.ai-step:not(:last-child)::after {
  content: '';
  position: absolute;
  right: 0;
  top: 50%;
  transform: translateY(-50%);
  width: calc(100% - 140px);
  height: 2px;
  background: #e5e7eb;
  left: 140px;
}
.ai-step.done::after  { background: var(--renk); }
.ai-step-num {
  width: 36px; height: 36px;
  border-radius: 50%;
  background: #e5e7eb;
  color: #9ca3af;
  display: flex; align-items: center; justify-content: center;
  font-weight: 700; font-size: 14px;
  flex-shrink: 0;
  transition: .3s;
}
.ai-step.active .ai-step-num { background: var(--renk); color: #fff; box-shadow: 0 0 0 4px rgba(144,200,180,.25); }
.ai-step.done   .ai-step-num { background: #10b981; color: #fff; }
.ai-step-label { font-size: 12px; color: #6b7280; font-weight: 600; white-space: nowrap; }
.ai-step.active .ai-step-label { color: var(--renk); }
.ai-step.done   .ai-step-label { color: #10b981; }

/* ── Panel kartları ───────────────────────────────────── */
.ai-panel {
  display: none;
}
.ai-panel.visible {
  display: block;
  animation: fadeUp .35s ease;
}
@keyframes fadeUp {
  from { opacity:0; transform:translateY(12px); }
  to   { opacity:1; transform:translateY(0); }
}

/* ── Drag & Drop Zone ─────────────────────────────────── */
.drop-zone {
  border: 2px dashed #d1d5db;
  border-radius: 16px;
  padding: 60px 24px;
  text-align: center;
  cursor: pointer;
  transition: .25s;
  background: #fafafa;
  position: relative;
}
.drop-zone:hover,
.drop-zone.dragover {
  border-color: var(--renk);
  background: rgba(144,200,180,.06);
}
.drop-zone .drop-icon {
  font-size: 48px;
  color: #d1d5db;
  margin-bottom: 12px;
  transition: .25s;
}
.drop-zone:hover .drop-icon { color: var(--renk); }
.drop-zone .drop-text { font-size: 16px; font-weight: 600; color: #374151; }
.drop-zone .drop-sub  { font-size: 13px; color: #9ca3af; margin-top: 4px; }
.drop-zone input[type=file] {
  position: absolute; inset: 0;
  opacity: 0; cursor: pointer;
  width: 100%; height: 100%;
}
.drop-preview {
  display: none;
  margin-top: 16px;
  position: relative;
  border-radius: 12px;
  overflow: hidden;
  max-height: 280px;
}
.drop-preview img {
  width: 100%; max-height: 280px;
  object-fit: cover; border-radius: 12px;
}
.drop-preview .drop-change {
  position: absolute; bottom: 10px; right: 10px;
  background: rgba(0,0,0,.55);
  color: #fff; font-size: 12px;
  padding: 4px 12px; border-radius: 20px;
  cursor: pointer;
}

/* ── Tür seçici ───────────────────────────────────────── */
.tur-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}
.tur-card {
  border: 2px solid #e5e7eb;
  border-radius: 12px;
  padding: 16px;
  cursor: pointer;
  text-align: center;
  transition: .2s;
}
.tur-card:hover { border-color: var(--renk); background: rgba(144,200,180,.05); }
.tur-card.selected { border-color: var(--renk); background: rgba(144,200,180,.1); }
.tur-card i { font-size: 24px; color: var(--renk); margin-bottom: 8px; display: block; }
.tur-card span { font-size: 13px; font-weight: 600; color: #374151; }

/* ── AI Yükleniyor ────────────────────────────────────── */
.ai-loading {
  display: none;
  text-align: center;
  padding: 48px 24px;
}
.ai-loading.visible { display: block; }
.ai-spinner {
  width: 56px; height: 56px;
  border: 4px solid #e5e7eb;
  border-top-color: var(--renk);
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 16px;
}
@keyframes spin { to { transform: rotate(360deg); } }
.ai-loading-text { font-size: 15px; color: #6b7280; }
.ai-loading-dots span {
  animation: blink 1.4s infinite;
  animation-fill-mode: both;
}
.ai-loading-dots span:nth-child(2) { animation-delay: .2s; }
.ai-loading-dots span:nth-child(3) { animation-delay: .4s; }
@keyframes blink { 0%,80%,100%{opacity:0} 40%{opacity:1} }

/* ── Sonuç alanı ──────────────────────────────────────── */
.ai-result-grid {
  display: grid;
  grid-template-columns: 220px 1fr;
  gap: 24px;
  align-items: start;
}
.ai-result-img {
  border-radius: 12px;
  overflow: hidden;
  position: sticky;
  top: 80px;
}
.ai-result-img img {
  width: 100%;
  object-fit: cover;
  border-radius: 12px;
}
.ai-badge {
  display: inline-flex; align-items: center; gap: 6px;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: #fff; font-size: 11px; font-weight: 700;
  padding: 3px 10px; border-radius: 20px;
  margin-bottom: 12px;
}

/* ── Alan satırı ──────────────────────────────────────── */
.ai-field-row {
  margin-bottom: 16px;
}
.ai-field-row label {
  font-size: 12px; font-weight: 700;
  color: #6b7280; text-transform: uppercase;
  letter-spacing: .6px; display: block;
  margin-bottom: 4px;
}
.ai-field-row .ai-field-actions {
  display: flex; gap: 6px; margin-top: 6px;
}
.btn-ai-improve {
  font-size: 11px; padding: 3px 10px;
  border: 1px solid #e5e7eb;
  background: #fff; border-radius: 6px;
  cursor: pointer; color: #6b7280;
  transition: .2s;
}
.btn-ai-improve:hover {
  border-color: var(--renk); color: var(--renk);
}
.btn-ai-improve i { margin-right: 4px; }

/* ── Kategori kartları ────────────────────────────────── */
.kat-grid {
  display: flex; flex-wrap: wrap; gap: 8px;
  margin-top: 6px;
}
.kat-pill {
  border: 2px solid #e5e7eb;
  border-radius: 20px;
  padding: 5px 14px;
  font-size: 12px; font-weight: 600;
  cursor: pointer; transition: .2s;
  color: #374151;
}
.kat-pill:hover   { border-color: var(--renk); color: var(--renk); }
.kat-pill.selected { border-color: var(--renk); background: var(--renk); color: #fff; }

/* ── Kaydet butonu ────────────────────────────────────── */
.btn-ai-save {
  background: linear-gradient(135deg, var(--renk), #5ba892);
  color: #fff; border: none;
  padding: 14px 32px; border-radius: 12px;
  font-size: 15px; font-weight: 700;
  cursor: pointer; transition: .2s;
  display: inline-flex; align-items: center; gap: 10px;
}
.btn-ai-save:hover { filter: brightness(.93); }
.btn-ai-save:disabled { opacity: .6; cursor: not-allowed; }

/* ── Başarı ekranı ────────────────────────────────────── */
.ai-success {
  text-align: center; padding: 48px 24px;
}
.ai-success .success-icon {
  width: 72px; height: 72px; border-radius: 50%;
  background: #d1fae5; display: flex;
  align-items: center; justify-content: center;
  margin: 0 auto 20px; font-size: 32px;
}
</style>
CSS;

require_once __DIR__ . '/includes/header.php';
?>

<div class="ai-wrap">

  <?php if ($apiKeyYok): ?>
  <!-- API Key Uyarısı -->
  <div class="admin-card">
    <div class="card-body-custom text-center py-5">
      <div style="font-size:56px;margin-bottom:16px;">🔑</div>
      <h4 class="font-weight-700 mb-2">Gemini API Key Gerekli</h4>
      <p class="text-muted mb-4">AI asistanını kullanmak için önce ücretsiz Google Gemini API anahtarınızı ekleyin.</p>
      <a href="https://aistudio.google.com/app/apikey" target="_blank" rel="noopener" class="btn btn-outline-primary mr-2">
        <i class="fas fa-external-link-alt mr-2"></i>API Key Al (Ücretsiz)
      </a>
      <a href="<?= adminUrl('genel-ayarlar.php') ?>#tab-ai" class="btn btn-renk">
        <i class="fas fa-cog mr-2"></i>Ayarlara Git
      </a>
    </div>
  </div>
  <?php else: ?>

  <!-- ── Adım Göstergesi ────────────────────────────────────── -->
  <div class="ai-steps mb-4">
    <div class="ai-step active" id="step-ind-1">
      <div class="ai-step-num">1</div>
      <div class="ai-step-label">Görsel & Tür</div>
    </div>
    <div class="ai-step" id="step-ind-2">
      <div class="ai-step-num">2</div>
      <div class="ai-step-label">AI Önerileri</div>
    </div>
    <div class="ai-step" id="step-ind-3">
      <div class="ai-step-num">3</div>
      <div class="ai-step-label">Onayla & Kaydet</div>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       PANEL 1 — Görsel yükle & tür seç
  ══════════════════════════════════════════════════════════════ -->
  <div class="admin-card ai-panel visible" id="panel-1">
    <div class="card-header-custom">
      <h5><i class="fas fa-cloud-upload-alt mr-2" style="color:var(--renk)"></i>Görsel Yükle</h5>
    </div>
    <div class="card-body-custom">

      <div class="row">
        <div class="col-md-7">
          <!-- Drag & Drop -->
          <div class="drop-zone" id="dropZone">
            <input type="file" id="gorselInput" accept="image/jpeg,image/png,image/webp,image/gif">
            <div class="drop-icon"><i class="fas fa-image"></i></div>
            <div class="drop-text">Görseli buraya sürükleyin</div>
            <div class="drop-sub">veya tıklayarak seçin · JPG, PNG, WEBP · Maks 10 MB</div>
          </div>
          <div class="drop-preview" id="dropPreview">
            <img id="previewImg" src="" alt="Önizleme">
            <span class="drop-change" onclick="gorselSifirla()"><i class="fas fa-redo mr-1"></i>Değiştir</span>
          </div>
        </div>

        <div class="col-md-5">
          <label class="font-weight-700 mb-3 d-block">İçerik Türü Seçin</label>
          <div class="tur-grid">
            <div class="tur-card selected" data-tur="urun" onclick="turSec(this)">
              <i class="fas fa-images"></i>
              <span>Ürün</span>
            </div>
            <div class="tur-card" data-tur="hizmet" onclick="turSec(this)">
              <i class="fas fa-paint-brush"></i>
              <span>Hizmet</span>
            </div>
          </div>
          <div class="mt-4">
            <small class="text-muted">
              <i class="fas fa-magic mr-1" style="color:var(--renk)"></i>
              Görsel yüklediğinizde AI otomatik olarak analiz edecek ve içerik önerileri sunacak.
            </small>
          </div>
        </div>
      </div>

      <div class="mt-4">
        <button class="btn btn-renk btn-lg" id="btnAnaliz" onclick="gorselAnaliz()" disabled>
          <i class="fas fa-robot mr-2"></i>AI ile Analiz Et
        </button>
      </div>

    </div>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       AI Yükleniyor
  ══════════════════════════════════════════════════════════════ -->
  <div class="admin-card ai-loading" id="aiLoading">
    <div class="card-body-custom">
      <div class="ai-spinner"></div>
      <div class="ai-loading-text">
        <strong>AI görseli analiz ediyor</strong><br>
        <span class="ai-loading-dots">
          <span>.</span><span>.</span><span>.</span>
        </span>
        <br><small class="text-muted mt-2 d-block">Ortalama 5-15 saniye sürer</small>
      </div>
    </div>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       PANEL 2 — AI Önerileri & Düzenleme
  ══════════════════════════════════════════════════════════════ -->
  <div class="admin-card ai-panel" id="panel-2">
    <div class="card-header-custom">
      <h5>
        <i class="fas fa-robot mr-2" style="color:var(--renk)"></i>AI Önerileri
        <span class="ai-badge ml-2"><i class="fas fa-magic"></i> Gemini AI</span>
      </h5>
      <button class="btn btn-sm btn-outline-secondary" onclick="basDan()">
        <i class="fas fa-redo mr-1"></i>Yeniden Başla
      </button>
    </div>
    <div class="card-body-custom">
      <div class="ai-result-grid">

        <!-- Sol: Görsel -->
        <div class="ai-result-img">
          <img id="resultImg" src="" alt="">
          <div class="mt-3 text-center">
            <small class="text-muted">Yüklenen görsel</small>
          </div>
        </div>

        <!-- Sağ: Form alanları -->
        <div>

          <!-- Kategori (sadece ürün için) -->
          <div class="ai-field-row" id="katRow">
            <label><i class="fas fa-folder mr-1"></i>Kategori</label>
            <input type="hidden" id="seciliKatId" value="0">
            <div class="kat-grid" id="katGrid">
              <?php foreach ($urunKats as $k): ?>
              <div class="kat-pill" data-id="<?= $k['id'] ?>" onclick="katSec(this)">
                <?= htmlspecialchars($k['baslik']) ?>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Başlık -->
          <div class="ai-field-row">
            <label><i class="fas fa-heading mr-1"></i>Başlık</label>
            <input type="text" class="form-control" id="f_baslik" maxlength="120">
            <div class="ai-field-actions">
              <button class="btn-ai-improve" onclick="metniGelistir('baslik')">
                <i class="fas fa-magic"></i>AI ile İyileştir
              </button>
            </div>
          </div>

          <!-- Kısa Açıklama -->
          <div class="ai-field-row">
            <label><i class="fas fa-align-left mr-1"></i>Kısa Açıklama</label>
            <textarea class="form-control" id="f_ozet" rows="2" maxlength="250"></textarea>
            <div class="ai-field-actions">
              <button class="btn-ai-improve" onclick="metniGelistir('ozet')">
                <i class="fas fa-magic"></i>AI ile İyileştir
              </button>
            </div>
          </div>

          <!-- Detaylı İçerik -->
          <div class="ai-field-row">
            <label><i class="fas fa-file-alt mr-1"></i>Detaylı İçerik</label>
            <textarea class="form-control" id="f_icerik" rows="4"></textarea>
            <div class="ai-field-actions">
              <button class="btn-ai-improve" onclick="metniGelistir('icerik')">
                <i class="fas fa-magic"></i>AI ile İyileştir
              </button>
            </div>
          </div>

          <!-- Malzeme & Boyut (sadece ürün) -->
          <div id="malzemeRow">
            <div class="row">
              <div class="col-md-6">
                <div class="ai-field-row">
                  <label><i class="fas fa-layer-group mr-1"></i>Malzeme</label>
                  <input type="text" class="form-control" id="f_malzeme">
                </div>
              </div>
              <div class="col-md-6">
                <div class="ai-field-row">
                  <label><i class="fas fa-ruler-combined mr-1"></i>Boyut</label>
                  <input type="text" class="form-control" id="f_boyut" placeholder="örn: 50x70 cm">
                </div>
              </div>
            </div>
          </div>

          <!-- SEO -->
          <div class="ai-field-row">
            <label><i class="fas fa-search mr-1"></i>Meta Başlık (SEO)</label>
            <input type="text" class="form-control" id="f_meta_baslik" maxlength="70">
          </div>
          <div class="ai-field-row">
            <label><i class="fas fa-align-justify mr-1"></i>Meta Açıklama (SEO)</label>
            <textarea class="form-control" id="f_meta_desc" rows="2" maxlength="170"></textarea>
            <div class="ai-field-actions">
              <button class="btn-ai-improve" onclick="metniGelistir('meta_desc')">
                <i class="fas fa-magic"></i>AI ile İyileştir
              </button>
              <small class="text-muted ml-auto" id="metaCharCount">0 / 160</small>
            </div>
          </div>

          <!-- Ekstra görseller -->
          <div class="ai-field-row" id="ekstraGorselRow">
            <label><i class="fas fa-images mr-1"></i>Ek Görseller (İsteğe Bağlı)</label>
            <div class="row">
              <div class="col-6">
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="gorsel2" accept="image/*">
                  <label class="custom-file-label" for="gorsel2">2. Görsel</label>
                </div>
              </div>
              <div class="col-6">
                <div class="custom-file">
                  <input type="file" class="custom-file-input" id="gorsel3" accept="image/*">
                  <label class="custom-file-label" for="gorsel3">3. Görsel</label>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>

      <hr>
      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div>
          <div class="custom-control custom-switch d-inline-flex align-items-center">
            <input type="checkbox" class="custom-control-input" id="durumSwitch" checked>
            <label class="custom-control-label ml-2" for="durumSwitch">Yayında</label>
          </div>
        </div>
        <button class="btn-ai-save" id="btnKaydet" onclick="icerikKaydet()">
          <i class="fas fa-check-circle"></i>Onayla & Yayınla
        </button>
      </div>

    </div>
  </div>

  <!-- ══════════════════════════════════════════════════════════
       PANEL 3 — Başarı
  ══════════════════════════════════════════════════════════════ -->
  <div class="admin-card ai-panel" id="panel-3">
    <div class="card-body-custom">
      <div class="ai-success">
        <div class="success-icon">✅</div>
        <h4 class="font-weight-700 mb-2">Başarıyla Eklendi!</h4>
        <p class="text-muted mb-4" id="successMsg">İçerik başarıyla kaydedildi.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
          <button class="btn btn-renk" onclick="basDan()">
            <i class="fas fa-plus mr-2"></i>Yeni İçerik Ekle
          </button>
          <a href="#" id="successLink" class="btn btn-outline-secondary">
            <i class="fas fa-list mr-2"></i>Listeye Git
          </a>
        </div>
      </div>
    </div>
  </div>

  <?php endif; ?>
</div>

<?php
$csrfToken = csrfToken();
$ajaxUrl   = SITE_URL . '/trex/controller/ai-endpoint.php?' . session_name() . '=' . session_id();
$adminBase = SITE_URL . '/trex/';

$extra_js = <<<JS
<script>
// ── Durum değişkenleri ────────────────────────────────────────────
var _gorselDosya  = null;
var _geciciAd     = '';
var _seciliTur    = 'urun';
var _csrfToken    = '{$csrfToken}';
var _ajaxUrl      = '{$ajaxUrl}';
var _adminBase    = '{$adminBase}';

// ── Yardımcılar ───────────────────────────────────────────────────
function adimGoster(n) {
  [1,2,3].forEach(function(i) {
    document.getElementById('panel-' + i)?.classList.remove('visible');
    var step = document.getElementById('step-ind-' + i);
    if (step) {
      step.classList.remove('active','done');
      if (i < n)  step.classList.add('done');
      if (i === n) step.classList.add('active');
    }
  });
  document.getElementById('aiLoading')?.classList.remove('visible');
  if (n <= 3) document.getElementById('panel-' + n)?.classList.add('visible');
}

function yuklemeGoster(goster) {
  [1,2,3].forEach(function(i) {
    document.getElementById('panel-' + i)?.classList.remove('visible');
  });
  var el = document.getElementById('aiLoading');
  if (el) goster ? el.classList.add('visible') : el.classList.remove('visible');
}

// ── Drag & Drop ───────────────────────────────────────────────────
var dropZone = document.getElementById('dropZone');
if (dropZone) {
  dropZone.addEventListener('dragover',  function(e){ e.preventDefault(); dropZone.classList.add('dragover'); });
  dropZone.addEventListener('dragleave', function()  { dropZone.classList.remove('dragover'); });
  dropZone.addEventListener('drop', function(e) {
    e.preventDefault();
    dropZone.classList.remove('dragover');
    var f = e.dataTransfer.files[0];
    if (f) gorselOnizle(f);
  });
}

document.getElementById('gorselInput')?.addEventListener('change', function() {
  if (this.files[0]) gorselOnizle(this.files[0]);
});

function gorselOnizle(dosya) {
  if (dosya.size > 10 * 1024 * 1024) { Swal.fire('Hata', 'Dosya 10 MB\'dan büyük olamaz.', 'error'); return; }
  _gorselDosya = dosya;
  var reader = new FileReader();
  reader.onload = function(e) {
    document.getElementById('previewImg').src = e.target.result;
    document.getElementById('dropPreview').style.display = 'block';
    document.getElementById('dropZone').style.display    = 'none';
    document.getElementById('btnAnaliz').disabled = false;
  };
  reader.readAsDataURL(dosya);
}

function gorselSifirla() {
  _gorselDosya = null;
  document.getElementById('previewImg').src = '';
  document.getElementById('dropPreview').style.display = 'none';
  document.getElementById('dropZone').style.display    = '';
  document.getElementById('gorselInput').value = '';
  document.getElementById('btnAnaliz').disabled = true;
}

// ── Tür seç ───────────────────────────────────────────────────────
function turSec(el) {
  document.querySelectorAll('.tur-card').forEach(function(c) { c.classList.remove('selected'); });
  el.classList.add('selected');
  _seciliTur = el.dataset.tur;
}

// ── Görsel Analiz ─────────────────────────────────────────────────
function gorselAnaliz() {
  if (!_gorselDosya) return;

  yuklemeGoster(true);

  var fd = new FormData();
  fd.append('islem',       'gorsel_analiz');
  fd.append('csrf_token',  _csrfToken);
  fd.append('tur',         _seciliTur);
  fd.append('gorsel',      _gorselDosya);

  fetch(_ajaxUrl, { method: 'POST', body: fd })
    .then(function(r) {
      // JSON olmayan yanıt (HTML, redirect) için kontrol
      var ct = r.headers.get('content-type') || '';
      if (!ct.includes('application/json')) {
        throw new Error('Sunucu geçersiz yanıt döndürdü (HTTP ' + r.status + '). Sayfayı yenileyip tekrar deneyin.');
      }
      return r.json();
    })
    .then(function(d) {
      if (!d.ok) {
        yuklemeGoster(false);
        adimGoster(1);
        // Oturum sona erdi mi?
        if (d.yonlen) {
          Swal.fire({
            icon: 'warning',
            title: 'Oturum Sona Erdi',
            text: d.hata,
            confirmButtonText: 'Sayfayı Yenile'
          }).then(function() { location.reload(); });
          return;
        }
        var hata = d.hata || 'Bilinmeyen hata';
        // Yoğunluk hatası için özel mesaj
        if (hata.toLowerCase().includes('demand') || hata.toLowerCase().includes('yoğun') || hata.toLowerCase().includes('quota')) {
          hata = 'AI sunucuları şu an yoğun. Lütfen birkaç saniye bekleyip tekrar deneyin.';
        }
        Swal.fire({ icon: 'error', title: 'Hata', text: hata, confirmButtonText: 'Tekrar Dene' });
        return;
      }
      _geciciAd = d.gecici_ad;
      formuDoldur(d.veri);
      adimGoster(2);

      // Görseli panel 2'ye de koy
      var reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('resultImg').src = e.target.result;
      };
      reader.readAsDataURL(_gorselDosya);
    })
    .catch(function(err) {
      yuklemeGoster(false);
      adimGoster(1);
      Swal.fire({ icon: 'error', title: 'Bağlantı Hatası', text: err.message, confirmButtonText: 'Tamam' });
    });
}

// ── Formu doldur ──────────────────────────────────────────────────
function formuDoldur(v) {
  document.getElementById('f_baslik').value    = v.baslik    || '';
  document.getElementById('f_ozet').value      = v.ozet      || '';
  document.getElementById('f_icerik').value    = v.icerik    || '';
  document.getElementById('f_malzeme').value   = v.malzeme   || '';
  document.getElementById('f_boyut').value     = v.boyut     || '';
  document.getElementById('f_meta_baslik').value = v.meta_baslik || v.baslik || '';
  document.getElementById('f_meta_desc').value = v.meta_desc || '';
  metaKarakter();

  // Tür bazlı alanlar
  document.getElementById('katRow').style.display      = _seciliTur === 'urun' ? '' : 'none';
  document.getElementById('malzemeRow').style.display  = _seciliTur === 'urun' ? '' : 'none';
  document.getElementById('ekstraGorselRow').style.display = _seciliTur === 'urun' ? '' : 'none';

  // Kategori seç
  if (_seciliTur === 'urun' && v.kategori_id) {
    document.querySelectorAll('.kat-pill').forEach(function(p) {
      p.classList.remove('selected');
      if (parseInt(p.dataset.id) === parseInt(v.kategori_id)) {
        p.classList.add('selected');
        document.getElementById('seciliKatId').value = v.kategori_id;
      }
    });
  }
}

// ── Kategori seç ──────────────────────────────────────────────────
function katSec(el) {
  document.querySelectorAll('.kat-pill').forEach(function(p) { p.classList.remove('selected'); });
  el.classList.add('selected');
  document.getElementById('seciliKatId').value = el.dataset.id;
}

// ── Meta karakter sayacı ──────────────────────────────────────────
function metaKarakter() {
  var el = document.getElementById('f_meta_desc');
  var cnt = document.getElementById('metaCharCount');
  if (el && cnt) {
    cnt.textContent = el.value.length + ' / 160';
    cnt.style.color = el.value.length > 160 ? '#e74c3c' : '#9ca3af';
  }
}
document.getElementById('f_meta_desc')?.addEventListener('input', metaKarakter);

// ── Metni AI ile İyileştir ────────────────────────────────────────
function metniGelistir(alan) {
  var inputMap = {
    baslik: 'f_baslik', ozet: 'f_ozet',
    icerik: 'f_icerik', meta_desc: 'f_meta_desc'
  };
  var el = document.getElementById(inputMap[alan]);
  if (!el || !el.value.trim()) {
    Swal.fire('Uyarı', 'Önce bir metin girin.', 'warning');
    return;
  }

  var fd = new FormData();
  fd.append('islem',      'metni_gelistir');
  fd.append('csrf_token', _csrfToken);
  fd.append('alan',       alan);
  fd.append('deger',      el.value);
  fd.append('tur',        _seciliTur);

  el.disabled = true;
  fetch(_ajaxUrl, { method: 'POST', body: fd })
    .then(function(r) { return r.json(); })
    .then(function(d) {
      el.disabled = false;
      if (d.ok) {
        el.value = d.metin;
        if (alan === 'meta_desc') metaKarakter();
        el.style.background = '#f0fdf4';
        setTimeout(function() { el.style.background = ''; }, 1200);
      } else {
        Swal.fire('Hata', d.hata, 'error');
      }
    })
    .catch(function(e) { el.disabled = false; Swal.fire('Hata', e.message, 'error'); });
}

// ── İçeriği Kaydet ───────────────────────────────────────────────
function icerikKaydet() {
  var baslik = document.getElementById('f_baslik').value.trim();
  if (!baslik) { Swal.fire('Uyarı', 'Başlık zorunludur.', 'warning'); return; }
  if (!_geciciAd) { Swal.fire('Uyarı', 'Görsel bulunamadı, lütfen yeniden başlayın.', 'warning'); return; }

  var btn = document.getElementById('btnKaydet');
  btn.disabled = true;
  btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Kaydediliyor...';

  var fd = new FormData();
  fd.append('islem',         'kaydet');
  fd.append('csrf_token',    _csrfToken);
  fd.append('tur',           _seciliTur);
  fd.append('gecici_ad',     _geciciAd);
  fd.append('baslik',        document.getElementById('f_baslik').value);
  fd.append('slug',          '');
  fd.append('ozet',          document.getElementById('f_ozet').value);
  fd.append('icerik',        document.getElementById('f_icerik').value);
  fd.append('malzeme',       document.getElementById('f_malzeme')?.value || '');
  fd.append('boyut',         document.getElementById('f_boyut')?.value   || '');
  fd.append('meta_baslik',   document.getElementById('f_meta_baslik').value);
  fd.append('meta_desc',     document.getElementById('f_meta_desc').value);
  fd.append('kategori_id',   document.getElementById('seciliKatId')?.value || '0');
  fd.append('fiyat',         '');
  fd.append('indirimli_fiyat', '');
  fd.append('para_birimi',   'TL');
  fd.append('sira',          '0');
  if (document.getElementById('durumSwitch').checked) fd.append('durum', '1');

  // Ek görseller
  var g2 = document.getElementById('gorsel2');
  var g3 = document.getElementById('gorsel3');
  if (g2?.files[0]) fd.append('gorsel2', g2.files[0]);
  if (g3?.files[0]) fd.append('gorsel3', g3.files[0]);

  fetch(_ajaxUrl, { method: 'POST', body: fd })
    .then(function(r) { return r.json(); })
    .then(function(d) {
      btn.disabled = false;
      btn.innerHTML = '<i class="fas fa-check-circle"></i>Onayla & Yayınla';
      if (d.ok) {
        document.getElementById('successMsg').textContent = d.mesaj;
        document.getElementById('successLink').href = _adminBase + (d.yonlen || 'urunler.php');
        adimGoster(3);
        document.getElementById('step-ind-3').classList.add('done');
      } else {
        Swal.fire('Kayıt Hatası', d.hata || 'Bilinmeyen hata', 'error');
      }
    })
    .catch(function(e) {
      btn.disabled = false;
      btn.innerHTML = '<i class="fas fa-check-circle"></i>Onayla & Yayınla';
      Swal.fire('Bağlantı Hatası', e.message, 'error');
    });
}

// ── Baştan başla ──────────────────────────────────────────────────
function basDan() {
  _gorselDosya = null;
  _geciciAd    = '';
  gorselSifirla();
  adimGoster(1);
}

// ── Ek görsel etiket ──────────────────────────────────────────────
document.querySelectorAll('.custom-file-input').forEach(function(el) {
  el.addEventListener('change', function() {
    this.nextElementSibling.textContent = this.files[0] ? this.files[0].name : 'Seçin...';
  });
});
</script>
JS;

require_once __DIR__ . '/includes/footer.php';
?>
