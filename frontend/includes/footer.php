<?php
// ── Footer data ─────────────────────────────────────────────────
$wa_tel  = ayar('whatsapp') ?: ayar('telefon');
$wa_link = 'https://api.whatsapp.com/send/?phone=90' . preg_replace('/\D/', '', $wa_tel);

$hizmetlerFooter = $pdo->query("SELECT baslik,slug FROM hizmetler WHERE durum=1 ORDER BY sira ASC, id ASC LIMIT 6")->fetchAll();
$socialIg  = ayar('instagram');
$socialYt  = ayar('youtube');
$socialPin = ayar('pinterest');
$ysn       = date('Y');
?>

<!-- ═══ FOOTER ═════════════════════════════════════════════════= -->
<footer>
  <div class="footer-grid">

    <!-- Brand -->
    <div class="footer-brand">
      <?php $logo = ayar('logo'); ?>
      <?php if ($logo): ?>
        <a href="<?= SITE_URL ?>/" style="display:inline-block;margin-bottom:16px;">
          <img src="<?= SITE_URL ?>/trex/assets/img/<?= htmlspecialchars($logo) ?>"
               alt="<?= htmlspecialchars(ayar('site_adi')) ?>"
               style="height:32px;width:auto;object-fit:contain;filter:brightness(0) invert(1);opacity:.75;">
        </a>
      <?php else: ?>
        <a href="<?= SITE_URL ?>/" class="nav-logo" style="color:var(--cream);margin-bottom:16px;">
          <?= htmlspecialchars(ayar('site_adi') ?: 'Küpeli Sanat') ?>
          <span><?= htmlspecialchars(ayar('site_slogan') ?: 'Yaşam Alanlarına Dokunuşlar') ?></span>
        </a>
      <?php endif; ?>
      <p class="footer-tagline">
        <?= htmlspecialchars(ayar('footer_metin') ?: 'Cafelerden villalara, kliniklerden çocuk odalarına — yaşam alanlarınızı sanat eserine dönüştürüyoruz.') ?>
      </p>
      <div class="footer-social">
        <?php if ($socialIg): ?>
        <a href="<?= htmlspecialchars($socialIg) ?>" target="_blank" rel="noopener" aria-label="Instagram">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
        </a>
        <?php endif; ?>
        <?php if ($socialYt): ?>
        <a href="<?= htmlspecialchars($socialYt) ?>" target="_blank" rel="noopener" aria-label="YouTube">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M23.495 6.205a3.007 3.007 0 00-2.088-2.088c-1.87-.501-9.396-.501-9.396-.501s-7.507-.01-9.396.501A3.007 3.007 0 00.527 6.205a31.247 31.247 0 00-.522 5.805 31.247 31.247 0 00.522 5.783 3.007 3.007 0 002.088 2.088c1.868.502 9.396.502 9.396.502s7.506 0 9.396-.502a3.007 3.007 0 002.088-2.088 31.247 31.247 0 00.5-5.783 31.247 31.247 0 00-.5-5.805zM9.609 15.601V8.408l6.264 3.602z"/></svg>
        </a>
        <?php endif; ?>
        <?php if ($socialPin): ?>
        <a href="<?= htmlspecialchars($socialPin) ?>" target="_blank" rel="noopener" aria-label="Pinterest">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 01.083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
        </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Hizmetler col -->
    <div>
      <div class="footer-col-title">Hizmetler</div>
      <ul class="footer-links">
        <?php foreach ($hizmetlerFooter as $h): ?>
        <li><a href="<?= SITE_URL ?>/hizmet/<?= htmlspecialchars($h['slug']) ?>"><?= htmlspecialchars($h['baslik']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>

    <!-- Keşfet col -->
    <div>
      <div class="footer-col-title">Keşfet</div>
      <ul class="footer-links">
        <li><a href="<?= SITE_URL ?>/#hakkimizda">Hakkımızda</a></li>
        <li><a href="<?= SITE_URL ?>/koleksiyon">Koleksiyon</a></li>
        <li><a href="<?= SITE_URL ?>/#referanslar">Referanslar</a></li>
        <li><a href="<?= SITE_URL ?>/blog">Blog</a></li>
        <li><a href="<?= SITE_URL ?>/sss">SSS</a></li>
      </ul>
    </div>

    <!-- İletişim col -->
    <div>
      <div class="footer-col-title">İletişim</div>
      <ul class="footer-links">
        <?php $tel = ayar('telefon'); if ($tel): ?>
        <li><a href="tel:<?= preg_replace('/\s/','',$tel) ?>"><?= htmlspecialchars($tel) ?></a></li>
        <?php endif; ?>
        <?php $email = ayar('email'); if ($email): ?>
        <li><a href="mailto:<?= htmlspecialchars($email) ?>"><?= htmlspecialchars($email) ?></a></li>
        <?php endif; ?>
        <li><a href="<?= SITE_URL ?>/iletisim">Teklif Al</a></li>
        <?php if ($wa_tel): ?>
        <li><a href="<?= $wa_link ?>" target="_blank" rel="noopener">WhatsApp</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="footer-copy">© <?= $ysn ?> <?= htmlspecialchars(ayar('site_adi') ?: 'Küpeli Sanat') ?>. Tüm hakları saklıdır.</div>
    <div class="footer-copy">
      <?= htmlspecialchars(ayar('adres') ?: 'Florya – Bakırköy / İstanbul') ?>
    </div>
  </div>
</footer>

<!-- ═══ FLOATING WhatsApp ════════════════════════════════════════ -->
<?php if ($wa_tel): ?>
<a href="<?= $wa_link ?>" target="_blank" rel="noopener" class="wa-float" aria-label="WhatsApp">
  <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/><path d="M12 0C5.373 0 0 5.373 0 12c0 2.127.555 4.122 1.524 5.855L0 24l6.345-1.497A11.962 11.962 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.818 9.818 0 01-5.019-1.376l-.36-.214-3.732.881.937-3.617-.234-.372A9.785 9.785 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182S21.818 6.578 21.818 12 17.422 21.818 12 21.818z"/></svg>
</a>
<?php endif; ?>

<!-- ═══ LIGHTBOX ════════════════════════════════════════════════ -->
<div class="lightbox" id="lightbox">
  <button class="lightbox-close" onclick="closeLightbox()">✕</button>
  <button class="lightbox-prev" onclick="lightboxStep(-1)">‹</button>
  <img class="lightbox-img" id="lightboxImg" src="" alt="">
  <button class="lightbox-next" onclick="lightboxStep(1)">›</button>
</div>

<!-- ═══ ARKA PLAN MÜZİĞİ ════════════════════════════════════════ -->
<?php
$_muzikAktif = ayar('muzik_aktif');
$_muzikDosya = ayar('muzik_dosya');
if ($_muzikAktif == '1' && !empty($_muzikDosya)):
  $_muzikSes   = max(0, min(100, (int)(ayar('muzik_ses')   ?: 25)));
  $_muzikGecis = max(0, min(10,  (int)(ayar('muzik_gecis') ?: 2)));
?>
<audio id="bgMusic" loop preload="auto" style="display:none">
  <source src="<?= SITE_URL ?>/trex/assets/audio/<?= htmlspecialchars($_muzikDosya) ?>" type="audio/mpeg">
</audio>

<!-- Müzik toggle butonu -->
<button id="muzikToggle" aria-label="Müziği aç/kapat" title="Arka plan müziği"
  style="position:fixed;bottom:90px;left:18px;z-index:999;
         width:44px;height:44px;border-radius:50%;border:none;cursor:pointer;
         background:rgba(255,255,255,0.18);backdrop-filter:blur(8px);
         box-shadow:0 2px 12px rgba(0,0,0,0.18);
         display:flex;align-items:center;justify-content:center;
         font-size:20px;color:#fff;transition:background .2s;
         opacity:0;pointer-events:none;">
  🎵
</button>

<script>
(function() {
  var audio  = document.getElementById('bgMusic');
  var btn    = document.getElementById('muzikToggle');
  if (!audio || !btn) return;

  var TARGET_VOL  = <?= $_muzikSes ?> / 100;
  var FADE_SEC    = <?= $_muzikGecis ?>;
  var KEY         = 'kpls_muzik';   // sessionStorage anahtarı
  var started     = false;
  var muted       = false;

  // ── Yardımcılar ────────────────────────────────────────────────
  function fadeIn() {
    if (FADE_SEC <= 0) { audio.volume = TARGET_VOL; return; }
    audio.volume = 0;
    var step  = TARGET_VOL / (FADE_SEC * 20);
    var timer = setInterval(function() {
      var next = Math.min(audio.volume + step, TARGET_VOL);
      audio.volume = next;
      if (next >= TARGET_VOL) clearInterval(timer);
    }, 50);
  }

  function showBtn(icon) {
    btn.textContent          = icon;
    btn.style.opacity        = '1';
    btn.style.pointerEvents  = 'auto';
  }

  // ── Sayfa ayrılmadan önce durumu kaydet ───────────────────────
  window.addEventListener('pagehide', function() {
    try {
      sessionStorage.setItem(KEY, JSON.stringify({
        playing : started && !audio.paused && !muted,
        muted   : muted,
        time    : audio.currentTime
      }));
    } catch(e) {}
  });

  // ── Önceki sayfadan durum oku ──────────────────────────────────
  var saved = null;
  try {
    var raw = sessionStorage.getItem(KEY);
    if (raw) saved = JSON.parse(raw);
  } catch(e) {}

  // ── Duruma göre başlat ────────────────────────────────────────

  if (saved && saved.playing) {
    // Önceki sayfada çalıyordu → kaldığı yerden devam et
    started = true;
    audio.currentTime = saved.time || 0;
    audio.muted  = false;
    audio.volume = 0;
    audio.play().then(function() {
      fadeIn();
      showBtn('🎵');
    }).catch(function() {
      // Tarayıcı izin vermedi (nadir) — buton göster, kullanıcı başlatsın
      started = false;
      showBtn('▶');
    });

  } else if (saved && saved.muted) {
    // Kullanıcı sessize almıştı → sessizde beklet
    started = true;
    audio.currentTime = saved.time || 0;
    muted = true;
    audio.muted = true;
    showBtn('🔇');

  } else {
    // İlk ziyaret — sadece SCROLL ile başlat (diğer olaylar değil)
    function onScroll() {
      document.removeEventListener('scroll', onScroll);
      if (started) return;
      started = true;
      audio.currentTime = 0;
      audio.muted  = false;
      audio.volume = 0;
      audio.play().then(function() {
        fadeIn();
        showBtn('🎵');
      }).catch(function() {
        started = false;
        showBtn('▶');
      });
    }
    document.addEventListener('scroll', onScroll, { passive: true });
  }

  // ── Toggle butonu ──────────────────────────────────────────────
  btn.addEventListener('click', function(e) {
    e.stopPropagation();
    if (!started) {
      // Buton tıklandı ama müzik hiç başlamadı → başlat
      started = true;
      audio.currentTime = 0;
      audio.muted  = false;
      audio.volume = 0;
      audio.play().then(function() { fadeIn(); showBtn('🎵'); })
                  .catch(function() { started = false; });
      return;
    }
    if (muted) {
      audio.muted  = false;
      audio.volume = 0;
      fadeIn();
      showBtn('🎵');
      muted = false;
    } else {
      audio.muted = true;
      showBtn('🔇');
      muted = true;
    }
  });
})();
</script>
<?php endif; ?>

<!-- ═══ FLASH MESSAGE ═══════════════════════════════════════════ -->
<div class="flash-bar" id="flashBar"></div>

<!-- ═══ JAVASCRIPT ══════════════════════════════════════════════ -->
<script>
// ── Nav scroll
window.addEventListener('scroll', function() {
  var nav = document.getElementById('mainNav');
  if (!nav) return;
  nav.classList.toggle('scrolled', window.scrollY > 60);
});

// ── Mobile menu
function toggleMenu() {
  document.getElementById('mobileMenu').classList.toggle('open');
}
function closeMenu() {
  document.getElementById('mobileMenu').classList.remove('open');
}

// Close on ESC
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') { closeMenu(); closeLightbox(); }
});

// ── Language toggle
var _lang = 'tr';
function toggleLang() {
  _lang = _lang === 'tr' ? 'en' : 'tr';
  document.querySelectorAll('[data-tr]').forEach(function(el) {
    var val = el.getAttribute('data-' + _lang);
    if (val) el.innerHTML = val;
  });
  var label = _lang === 'tr' ? 'EN' : 'TR';
  var b1 = document.getElementById('langBtn');
  var b2 = document.getElementById('langBtnMobile');
  if (b1) b1.textContent = label;
  if (b2) b2.textContent = label;
}

// ── Smooth anchor links
document.querySelectorAll('a[href^="#"]').forEach(function(a) {
  a.addEventListener('click', function(e) {
    var id = this.getAttribute('href').slice(1);
    if (!id) return;
    var t = document.getElementById(id);
    if (t) {
      e.preventDefault();
      var navH = (document.getElementById('mainNav') || {offsetHeight:72}).offsetHeight;
      window.scrollTo({ top: t.offsetTop - navH - 20, behavior: 'smooth' });
    }
  });
});

// ── Filter tabs
document.querySelectorAll('.filter-tab').forEach(function(tab) {
  tab.addEventListener('click', function() {
    document.querySelectorAll('.filter-tab').forEach(function(t) { t.classList.remove('active'); });
    tab.classList.add('active');
    var kat = tab.dataset.kat || '';
    document.querySelectorAll('.urun-card').forEach(function(card) {
      if (!kat || card.dataset.kat === kat) {
        card.style.display = '';
      } else {
        card.style.display = 'none';
      }
    });
  });
});

// ── Lightbox
var _lb_imgs = [];
var _lb_idx  = 0;
function openLightbox(src, arr, idx) {
  _lb_imgs = arr || [src];
  _lb_idx  = idx || 0;
  document.getElementById('lightboxImg').src = _lb_imgs[_lb_idx];
  document.getElementById('lightbox').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeLightbox() {
  document.getElementById('lightbox').classList.remove('open');
  document.body.style.overflow = '';
}
function lightboxStep(dir) {
  if (!_lb_imgs.length) return;
  _lb_idx = (_lb_idx + dir + _lb_imgs.length) % _lb_imgs.length;
  document.getElementById('lightboxImg').src = _lb_imgs[_lb_idx];
}
document.getElementById('lightbox').addEventListener('click', function(e) {
  if (e.target === this) closeLightbox();
});

// ── Scroll Reveal
(function() {
  var revEls = document.querySelectorAll('.reveal');
  if (!revEls.length) return;
  var io = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  revEls.forEach(function(el) { io.observe(el); });
})();

// ── Counter animation
(function() {
  var counters = document.querySelectorAll('[data-count]');
  if (!counters.length) return;
  var io = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (!entry.isIntersecting) return;
      var el  = entry.target;
      var end = parseInt(el.dataset.count, 10);
      var dur = 1800;
      var start = 0;
      var step = function(ts) {
        if (!start) start = ts;
        var prog = Math.min((ts - start) / dur, 1);
        el.textContent = Math.floor(prog * end) + (el.dataset.suffix || '');
        if (prog < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
      io.unobserve(el);
    });
  }, { threshold: 0.5 });
  counters.forEach(function(c) { io.observe(c); });
})();

// ── SSS Accordion
document.querySelectorAll('.sss-q').forEach(function(q) {
  q.addEventListener('click', function() {
    var item = q.closest('.sss-item');
    var wasOpen = item.classList.contains('open');
    document.querySelectorAll('.sss-item').forEach(function(i) { i.classList.remove('open'); });
    if (!wasOpen) item.classList.add('open');
  });
});

// ── Banka IBAN kopyala
document.querySelectorAll('.banka-copy').forEach(function(btn) {
  btn.addEventListener('click', function() {
    var iban = btn.closest('.banka-card').querySelector('.banka-iban');
    if (iban) {
      navigator.clipboard.writeText(iban.textContent.trim()).then(function() {
        btn.textContent = 'Kopyalandı ✓';
        setTimeout(function() { btn.textContent = 'Kopyala'; }, 2000);
      });
    }
  });
});

// ── Flash Message (URL param)
(function() {
  var p = new URLSearchParams(window.location.search);
  var bar = document.getElementById('flashBar');
  if (!bar) return;
  if (p.get('mesaj') === 'basarili') {
    bar.textContent = 'Mesajınız alındı, en kısa sürede dönüş yapacağız.';
    bar.classList.add('show','success');
    setTimeout(function() { bar.classList.remove('show'); }, 4000);
  } else if (p.get('mesaj') === 'bos') {
    bar.textContent = 'Lütfen zorunlu alanları doldurunuz.';
    bar.classList.add('show','error');
    setTimeout(function() { bar.classList.remove('show'); }, 4000);
  }
})();

// Hero slider
(function() {
  var slides = document.querySelectorAll('.hero-slide');
  var dots   = document.querySelectorAll('.hero-dot');
  if (slides.length < 2) return;
  var cur = 0;
  function go(n) {
    slides[cur].classList.remove('active');
    dots[cur] && dots[cur].classList.remove('active');
    cur = (n + slides.length) % slides.length;
    slides[cur].classList.add('active');
    dots[cur] && dots[cur].classList.add('active');
  }
  dots.forEach(function(d, i) { d.addEventListener('click', function() { go(i); }); });
  setInterval(function() { go(cur + 1); }, 5500);
})();
</script>

<?php if (!empty($extra_js)) echo $extra_js; ?>
</body>
</html>
