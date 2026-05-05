<?php
// ── Frontend Form İşleyicisi ────────────────────────────────────────
require_once __DIR__ . '/../../trex/config/db.php';
require_once __DIR__ . '/../../trex/config/session.php';

$geri = $_SERVER['HTTP_REFERER'] ?? (SITE_URL . '/');

// ── İLETİŞİM FORMU
if (isset($_POST['iletisimform'])) {
    $ad    = trim($_POST['ad_soyad'] ?? '');
    $email = trim($_POST['email']    ?? '');
    $tel   = trim($_POST['telefon']  ?? '');
    $konu  = trim($_POST['konu']     ?? '');
    $mesaj = trim($_POST['mesaj']    ?? '');

    if (!$ad || !$email || !$mesaj) {
        header('Location: ' . $geri . '?mesaj=bos'); exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ' . $geri . '?mesaj=bos'); exit;
    }

    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    $pdo->prepare("INSERT INTO mesajlar (ad_soyad,email,telefon,konu,mesaj,ip) VALUES (?,?,?,?,?,?)")
        ->execute([$ad, $email, $tel, $konu, $mesaj, $ip]);

    // Site sahibine e-posta bildirimi (opsiyonel)
    $siteEmail = ayar('email');
    if ($siteEmail) {
        $baslik = 'Yeni Mesaj: ' . ($konu ?: 'İletişim Formu');
        $govde  = "Ad Soyad: $ad\nE-posta: $email\nTelefon: $tel\n\n$mesaj";
        @mail($siteEmail, $baslik, $govde, "From: noreply@" . parse_url(SITE_URL, PHP_URL_HOST) . "\r\nContent-Type: text/plain; charset=UTF-8");
    }

    header('Location: ' . $geri . '?mesaj=basarili'); exit;
}

// ── TEKLİF / RANDEVU FORMU
if (isset($_POST['randevu'])) {
    $ad      = trim($_POST['ad_soyad'] ?? '');
    $email   = trim($_POST['email']    ?? '');
    $tel     = trim($_POST['telefon']  ?? '');
    $hizmet  = trim($_POST['hizmet']   ?? '');
    $aciklama= trim($_POST['aciklama'] ?? '');
    $tarih   = $_POST['tarih']   ?? null;

    if (!$ad || !$email) {
        header('Location: ' . $geri . '?mesaj=bos'); exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ' . $geri . '?mesaj=bos'); exit;
    }

    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    $pdo->prepare("INSERT INTO randevular (ad_soyad,email,telefon,hizmet,aciklama,tarih,ip) VALUES (?,?,?,?,?,?,?)")
        ->execute([$ad, $email, $tel, $hizmet, $aciklama, $tarih ?: null, $ip]);

    header('Location: ' . $geri . '?mesaj=basarili'); exit;
}

// Tanımsız
header('Location: ' . $geri); exit;
