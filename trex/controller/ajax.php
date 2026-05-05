<?php
// ── AJAX Endpoint ───────────────────────────────────────────────────
require_once __DIR__ . '/../../trex/config/db.php';
require_once __DIR__ . '/../../trex/config/session.php';

header('Content-Type: application/json; charset=UTF-8');
girisKontrol();
csrfDogrula();

$islem = $_POST['islem'] ?? $_GET['islem'] ?? '';

switch ($islem) {

    // ── Durum toggle
    case 'durum_toggle':
        $id    = (int)($_POST['id'] ?? 0);
        $tablo = $_POST['tablo'] ?? '';
        $izinli = ['hizmetler','urunler','blog','slider','sayfalar','sss','banka_hesaplari',
                   'kolay_erisim','referanslar','gorusler','sayaclar','urun_kategorileri','blog_kategorileri','menu'];
        if (!$id || !in_array($tablo, $izinli)) { echo json_encode(['success'=>false,'mesaj'=>'Geçersiz istek']); exit; }
        $mevcut = $pdo->prepare("SELECT durum FROM `$tablo` WHERE id=?"); $mevcut->execute([$id]);
        $row = $mevcut->fetch();
        if (!$row) { echo json_encode(['success'=>false,'mesaj'=>'Kayıt bulunamadı']); exit; }
        $yeni = $row['durum'] ? 0 : 1;
        $pdo->prepare("UPDATE `$tablo` SET durum=? WHERE id=?")->execute([$yeni, $id]);
        echo json_encode(['success'=>true,'durum'=>$yeni]);
        break;

    // ── Randevu durum güncelle
    case 'randevu_durum':
        $id    = (int)($_POST['id'] ?? 0);
        $durum = $_POST['durum'] ?? '';
        $izinli = ['yeni','incelendi','iletisime_gecildi','tamamlandi','iptal'];
        if (!$id || !in_array($durum, $izinli)) { echo json_encode(['success'=>false,'mesaj'=>'Geçersiz']); exit; }
        $pdo->prepare("UPDATE randevular SET durum=? WHERE id=?")->execute([$durum, $id]);
        echo json_encode(['success'=>true]);
        break;

    // ── Sıralama güncelle
    case 'siralama':
        $tablo  = $_POST['tablo'] ?? '';
        $siralar = $_POST['siralar'] ?? [];
        $izinli = ['hizmetler','urunler','blog','slider','menu','kolay_erisim','referanslar','gorusler','sayaclar'];
        if (!in_array($tablo, $izinli) || !is_array($siralar)) { echo json_encode(['success'=>false]); exit; }
        $stmt = $pdo->prepare("UPDATE `$tablo` SET sira=? WHERE id=?");
        foreach ($siralar as $sira => $id) { $stmt->execute([(int)$sira, (int)$id]); }
        echo json_encode(['success'=>true]);
        break;

    // ── İstatistik badge'leri
    case 'istatistik':
        echo json_encode([
            'success'    => true,
            'mesajlar'   => okunmamisMesaj(),
            'randevular' => yeniRandevu(),
        ]);
        break;

    default:
        echo json_encode(['success'=>false,'mesaj'=>'Bilinmeyen işlem']);
}
