<?php
// ── Gemini AI Yapılandırması ─────────────────────────────────────────
// Google Gemini 2.5 Flash — Ücretsiz tier: 15 istek/dk, 1500/gün

defined('GEMINI_MODEL') || define('GEMINI_MODEL', 'gemini-2.5-flash');
defined('GEMINI_API_URL') || define('GEMINI_API_URL',
    'https://generativelanguage.googleapis.com/v1beta/models/' . GEMINI_MODEL . ':generateContent'
);

/**
 * Gemini API'ye istek gönderir.
 *
 * @param string      $prompt   Metin istemi
 * @param string|null $imgBase64 Varsa görsel (base64)
 * @param string      $imgMime  Görsel MIME türü (varsayılan image/jpeg)
 * @return array ['ok'=>bool, 'metin'=>string, 'hata'=>string]
 */
function geminiIste(string $prompt, ?string $imgBase64 = null, string $imgMime = 'image/jpeg'): array
{
    global $pdo;

    // API anahtarını DB'den al
    $apiKey = '';
    try {
        $s = $pdo->prepare("SELECT deger FROM ayarlar WHERE anahtar = 'gemini_api_key'");
        $s->execute();
        $apiKey = trim((string)$s->fetchColumn());
    } catch (Throwable $e) {}

    if (empty($apiKey)) {
        return ['ok' => false, 'metin' => '', 'hata' => 'Gemini API anahtarı ayarlanmamış. Genel Ayarlar > AI sekmesinden ekleyin.'];
    }

    // İçerik parçaları oluştur
    $parts = [];
    if ($imgBase64 !== null && $imgBase64 !== '') {
        $parts[] = ['inlineData' => ['mimeType' => $imgMime, 'data' => $imgBase64]];
    }
    $parts[] = ['text' => $prompt];

    $body = json_encode([
        'contents'        => [['parts' => $parts]],
        'generationConfig' => [
            'temperature'      => 0.7,
            'maxOutputTokens'  => 4096,
            'responseMimeType' => 'application/json',
        ],
    ]);

    // Yedek model sırası: önce 2.5-flash, yoğunsa 2.0-flash-lite dene
    $modeller = ['gemini-2.5-flash', 'gemini-2.0-flash-lite', 'gemini-2.0-flash'];
    $sonHata  = '';

    foreach ($modeller as $model) {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/'
             . $model . ':generateContent?key=' . urlencode($apiKey);

        // 2 deneme hakkı (geçici yoğunluk için)
        for ($deneme = 1; $deneme <= 2; $deneme++) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $body,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_TIMEOUT        => 45,
                CURLOPT_SSL_VERIFYPEER => true,
            ]);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr  = curl_error($ch);
            curl_close($ch);

            if ($curlErr) {
                $sonHata = 'Bağlantı hatası: ' . $curlErr;
                continue;
            }

            $json = json_decode($response, true);

            // Başarı
            if ($httpCode === 200) {
                $metin = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
                if (!empty($metin)) {
                    return ['ok' => true, 'metin' => $metin, 'hata' => '', 'model' => $model];
                }
                $sonHata = 'Boş yanıt döndü.';
                break; // Bu modelden boş geldi, sonrakini dene
            }

            $errCode = $json['error']['code']    ?? $httpCode;
            $errMsg  = $json['error']['message'] ?? "HTTP $httpCode";

            // 503 / 429 yoğunluk hatası → 2 sn bekle tekrar dene
            if (in_array($errCode, [503, 429, 'UNAVAILABLE', 'RESOURCE_EXHAUSTED'])) {
                $sonHata = $errMsg;
                if ($deneme < 2) sleep(2);
                continue;
            }

            // Başka hata → bu modeli atla
            $sonHata = $errMsg;
            break;
        }
    }

    return ['ok' => false, 'metin' => '', 'hata' => $sonHata];
}

/**
 * Gemini yanıtından JSON bloğunu çıkarır.
 * Model bazen ```json ... ``` veya ``` bloğu içinde döndürür.
 */
function geminiJsonCoz(string $metin): ?array
{
    $metin = trim($metin);

    // 1. Önce direkt parse dene (responseMimeType:application/json ile düz gelir)
    $arr = json_decode($metin, true);
    if (is_array($arr)) return $arr;

    // 2. ```json ... ``` bloğunu çıkar
    if (preg_match('/```(?:json)?\s*([\s\S]+?)\s*```/i', $metin, $m)) {
        $arr = json_decode(trim($m[1]), true);
        if (is_array($arr)) return $arr;
    }

    // 3. İlk { ... } bloğunu bul
    if (preg_match('/\{[\s\S]+\}/u', $metin, $m)) {
        $arr = json_decode($m[0], true);
        if (is_array($arr)) return $arr;
    }

    return null;
}
