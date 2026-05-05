<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/session.php';
girisKontrol();
$sayfa_baslik = 'Slider Yönetimi';

if (isset($_GET['sil']) && is_numeric($_GET['sil'])) {
    csrfDogrula();
    $pdo->prepare("DELETE FROM slider WHERE id=?")->execute([(int)$_GET['sil']]);
    flashMesaj('basarili','Slider silindi.'); adminRedirect("slider.php");
}

$sliderlar = $pdo->query("SELECT * FROM slider ORDER BY sira ASC, id ASC")->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<div class="admin-card">
  <div class="card-header-custom">
    <h5><i class="fas fa-film mr-2" style="color:var(--renk)"></i>Hero Slider (<?= count($sliderlar) ?>)</h5>
    <a href="slider-ekle.php" class="btn btn-renk btn-sm"><i class="fas fa-plus mr-1"></i>Yeni Slayt</a>
  </div>
  <div class="card-body-custom p-0">

    <!-- Önizleme Alanı -->
    <?php if (!empty($sliderlar)): ?>
    <div style="background:#1a1e2e;padding:20px;border-radius:0">
      <p class="text-white-50 mb-2" style="font-size:12px;text-transform:uppercase;letter-spacing:1px;"><i class="fas fa-eye mr-1"></i>Önizleme</p>
      <div style="position:relative;height:200px;border-radius:10px;overflow:hidden;background:#2d3250">
        <?php
        $ilk = $sliderlar[0];
        if ($ilk['gorsel']):
        ?>
        <img src="<?= SITE_URL ?>/trex/assets/img/slider/<?= htmlspecialchars($ilk['gorsel']) ?>"
             style="width:100%;height:100%;object-fit:cover;opacity:0.7;">
        <?php endif; ?>
        <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:20px">
          <h3 style="color:#fff;font-family:'Cormorant Garamond',serif;font-size:24px;margin:0 0 8px"><?= htmlspecialchars($ilk['baslik']) ?></h3>
          <p style="color:rgba(255,255,255,.7);font-size:13px;margin:0 0 12px"><?= htmlspecialchars($ilk['altyazi']) ?></p>
          <?php if ($ilk['buton_metin']): ?><span style="background:var(--renk);color:#fff;padding:8px 20px;border-radius:100px;font-size:12px"><?= htmlspecialchars($ilk['buton_metin']) ?></span><?php endif; ?>
        </div>
      </div>
      <p class="text-white-50 mt-2 mb-0" style="font-size:11px">* İlk slayt gösteriliyor. Sırayı aşağıdaki tablodan yönetebilirsiniz.</p>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
    <table class="table table-hover mb-0" id="sliderTable">
      <thead class="thead-light">
        <tr>
          <th width="30"><i class="fas fa-grip-vertical text-muted"></i></th>
          <th width="100">Görsel</th>
          <th>Başlık</th>
          <th>Altyazı</th>
          <th>Buton</th>
          <th>Sıra</th>
          <th>Durum</th>
          <th width="110">İşlem</th>
        </tr>
      </thead>
      <tbody id="sliderSortable">
      <?php foreach ($sliderlar as $s): ?>
      <tr data-id="<?= $s['id'] ?>">
        <td><i class="fas fa-grip-vertical text-muted" style="cursor:grab"></i></td>
        <td>
          <?php if ($s['gorsel']): ?>
          <img src="<?= SITE_URL ?>/trex/assets/img/slider/<?= htmlspecialchars($s['gorsel']) ?>"
               style="width:80px;height:50px;object-fit:cover;border-radius:6px;">
          <?php else: ?>
          <div style="width:80px;height:50px;background:#f0f2f5;border-radius:6px;display:flex;align-items:center;justify-content:center">
            <i class="fas fa-image text-muted"></i>
          </div>
          <?php endif; ?>
        </td>
        <td class="font-weight-600"><?= htmlspecialchars($s['baslik'] ?: '—') ?></td>
        <td style="font-size:12px;color:#666"><?= htmlspecialchars(mb_substr($s['altyazi'],0,50)) ?><?= strlen($s['altyazi'])>50?'…':'' ?></td>
        <td><?php if ($s['buton_metin']): ?><span class="badge badge-info"><?= htmlspecialchars($s['buton_metin']) ?></span><?php else: ?>—<?php endif; ?></td>
        <td><?= $s['sira'] ?></td>
        <td>
          <span class="badge badge-status durum-toggle <?= $s['durum']?'badge-aktif':'badge-pasif' ?>"
                data-id="<?= $s['id'] ?>" data-tablo="slider" style="cursor:pointer">
            <?= $s['durum']?'Aktif':'Pasif' ?>
          </span>
        </td>
        <td>
          <a href="slider-ekle.php?id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-primary" title="Düzenle"><i class="fas fa-edit"></i></a>
          <a href="slider.php?sil=<?= $s['id'] ?>&csrf_token=<?= csrfToken() ?>" class="btn btn-sm btn-outline-danger btn-sil" title="Sil"><i class="fas fa-trash"></i></a>
        </td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<?php
$extra_js = <<<JS
<script>
// Sürükle-bırak sıralama
var sortable = Sortable.create(document.getElementById('sliderSortable'), {
    animation: 150,
    handle: '.fa-grip-vertical',
    onEnd: function() {
        var siralar = {};
        document.querySelectorAll('#sliderSortable tr').forEach(function(tr, idx) {
            siralar[idx] = tr.dataset.id;
        });
        $.post('<?= SITE_URL ?>/trex/controller/ajax.php?<?= session_name() ?>=<?= session_id() ?>', {
            islem: 'siralama', tablo: 'slider', siralar: siralar,
            csrf_token: '<?= csrfToken() ?>'
        }, function(r) {
            if (!r.success) alert('Sıralama kaydedilemedi.');
        }, 'json');
    }
});
</script>
JS;
require_once __DIR__ . '/includes/footer.php';
?>
