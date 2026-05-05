-- ══════════════════════════════════════════════════════════════════
-- Küpeli Sanat — Tam Veritabanı Şeması
-- Karakter Seti: utf8mb4 | Collation: utf8mb4_turkish_ci
-- ══════════════════════════════════════════════════════════════════

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -------------------------------------------------------------------
-- Admin kullanıcıları
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `id`         INT UNSIGNED    NOT NULL AUTO_INCREMENT,
  `kullanici`  VARCHAR(80)     NOT NULL UNIQUE,
  `sifre`      VARCHAR(255)    NOT NULL,
  `ad_soyad`   VARCHAR(120)    NOT NULL DEFAULT '',
  `email`      VARCHAR(160)    NOT NULL DEFAULT '',
  `avatar`     VARCHAR(255)    NOT NULL DEFAULT '',
  `rol`        ENUM('super','editor') NOT NULL DEFAULT 'editor',
  `son_giris`  DATETIME             DEFAULT NULL,
  `olusturma`  DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- Varsayılan admin: admin / admin123
INSERT INTO `admin` (`kullanici`, `sifre`, `ad_soyad`, `email`, `rol`) VALUES
('admin', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Site Yöneticisi', 'admin@kupelisanat.com', 'super');

-- -------------------------------------------------------------------
-- Site ayarları (key-value)
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `ayarlar` (
  `anahtar`  VARCHAR(80)  NOT NULL,
  `deger`    TEXT         NOT NULL DEFAULT '',
  PRIMARY KEY (`anahtar`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `ayarlar` (`anahtar`, `deger`) VALUES
('site_adi',         'Küpeli Sanat'),
('site_slogan',      'Sanat Yaşam Alanlarınıza Dokunuyor'),
('site_renk',        '#90C8B4'),
('meta_desc',        'Küpeli Sanat ile duvar resimleri, tablo, fresk ve özgün sanat eserleri. Profesyonel sanatçı ekibimizle yaşam alanlarınıza değer katıyoruz.'),
('meta_keywords',    'duvar resmi, tablo, fresk, sanat, küpeli sanat, dekoratif sanat'),
('email',            'info@kupelisanat.com'),
('telefon',          '+90 555 123 45 67'),
('whatsapp',         '905551234567'),
('adres',            'İstanbul, Türkiye'),
('facebook',         ''),
('instagram',        'https://instagram.com/kupelisanat'),
('youtube',          ''),
('pinterest',        ''),
('google_analytics', ''),
('google_ads',       ''),
('yandex_metrika',   ''),
('logo',             ''),
('favicon',          'favicon.jpg'),
('footer_telif',     ''),
('kolay_erisim_aktif','1'),
('muzik_aktif',      '0'),
('muzik_dosya',      ''),
('google_maps',      '');

-- -------------------------------------------------------------------
-- Menü
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `menu` (
  `id`      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ust_id`  INT UNSIGNED NOT NULL DEFAULT 0,
  `baslik`  VARCHAR(120) NOT NULL,
  `link`    VARCHAR(255) NOT NULL DEFAULT '#',
  `hedef`   VARCHAR(10)  NOT NULL DEFAULT '_self',
  `ikon`    VARCHAR(80)  NOT NULL DEFAULT '',
  `sira`    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`   TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `menu` (`ust_id`, `baslik`, `link`, `sira`) VALUES
(0, 'Anasayfa',    '',              1),
(0, 'Hizmetler',   'hizmetler',     2),
(0, 'Ürünler',     'urunler',       3),
(0, 'Blog',        'blog',          4),
(0, 'Hakkımızda',  'sayfa-hakkimizda-1', 5),
(0, 'İletişim',    'iletisim',      6),
(0, 'Teklif Al',   'teklif-al',     7);

-- -------------------------------------------------------------------
-- Hero Slider
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `slider` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `baslik`      VARCHAR(180) NOT NULL DEFAULT '',
  `altyazi`     VARCHAR(300) NOT NULL DEFAULT '',
  `gorsel`      VARCHAR(255) NOT NULL DEFAULT '',
  `buton_metin` VARCHAR(80)  NOT NULL DEFAULT '',
  `buton_link`  VARCHAR(255) NOT NULL DEFAULT '',
  `sira`        TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`       TINYINT(1)   NOT NULL DEFAULT 1,
  `olusturma`   DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `slider` (`baslik`, `altyazi`, `buton_metin`, `buton_link`, `sira`) VALUES
('Sanata Açılan Kapı', 'Duvar resimlerinden tablo sanatına, her köşeye özgün dokunuşlar.', 'Hizmetleri Keşfet', 'hizmetler', 1),
('Özgün Tablo Sanatı', 'El işçiliği ve özgün tasarımlarla evlerinize renk katıyoruz.', 'Ürünleri İncele', 'urunler', 2),
('Profesyonel Fresk', 'Tarihi tekniklerle modern mekânlara eşsiz freskler.', 'Teklif Al', 'teklif-al', 3);

-- -------------------------------------------------------------------
-- Hizmetler
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `hizmetler` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `baslik`       VARCHAR(180) NOT NULL,
  `slug`         VARCHAR(200) NOT NULL UNIQUE,
  `ozet`         VARCHAR(400) NOT NULL DEFAULT '',
  `icerik`       LONGTEXT     NOT NULL DEFAULT '',
  `gorsel`       VARCHAR(255) NOT NULL DEFAULT '',
  `ikon`         VARCHAR(80)  NOT NULL DEFAULT 'fas fa-paint-brush',
  `meta_baslik`  VARCHAR(180) NOT NULL DEFAULT '',
  `meta_desc`    VARCHAR(300) NOT NULL DEFAULT '',
  `meta_keywords`VARCHAR(300) NOT NULL DEFAULT '',
  `sira`         TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`        TINYINT(1)   NOT NULL DEFAULT 1,
  `olusturma`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `hizmetler` (`baslik`, `slug`, `ozet`, `ikon`, `sira`) VALUES
('Duvar Resimleri',   'duvar-resimleri',   'İç ve dış mekân duvarlarına özgün, el yapımı sanat eserleri.', 'fas fa-paint-brush', 1),
('Tablo Sanatı',      'tablo-sanati',      'Her boyut ve tarzda, talebe özel tablo üretimi.', 'fas fa-image', 2),
('Fresk',             'fresk',             'Geleneksel fresk tekniğiyle uzun ömürlü duvar sanatı.', 'fas fa-palette', 3),
('Dekoratif Boyama',  'dekoratif-boyama',  'Özel tekniklerle mekânlara karakter katan dekoratif yüzeyler.', 'fas fa-spray-can', 4),
('Mozaik',            'mozaik',            'Renkli taş ve cam parçalarıyla özgün mozaik uygulamaları.', 'fas fa-th', 5),
('Ahşap Sanatı',      'ahsap-sanati',      'Ahşap üzerine yakma, oyma ve boyama teknikleri.', 'fas fa-tree', 6),
('Seramik Sanatı',    'seramik-sanati',    'El yapımı seramik objeler ve dekoratif kaplamalar.', 'fas fa-circle', 7),
('Cam Sanatı',        'cam-sanati',        'Vitray ve boyalı cam uygulamaları.', 'fas fa-gem', 8);

-- -------------------------------------------------------------------
-- Ürün Kategorileri
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `urun_kategorileri` (
  `id`       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `baslik`   VARCHAR(120) NOT NULL,
  `slug`     VARCHAR(140) NOT NULL UNIQUE,
  `gorsel`   VARCHAR(255) NOT NULL DEFAULT '',
  `sira`     TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`    TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `urun_kategorileri` (`baslik`, `slug`, `sira`) VALUES
('Tablolar',         'tablolar',         1),
('Duvar Sanatı',     'duvar-sanati',     2),
('Seramik & Heykel', 'seramik-heykel',   3),
('Özgün Eserler',    'ozgun-eserler',    4);

-- -------------------------------------------------------------------
-- Ürünler
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `urunler` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori_id`  INT UNSIGNED NOT NULL DEFAULT 1,
  `baslik`       VARCHAR(180) NOT NULL,
  `slug`         VARCHAR(200) NOT NULL UNIQUE,
  `ozet`         VARCHAR(400) NOT NULL DEFAULT '',
  `icerik`       LONGTEXT     NOT NULL DEFAULT '',
  `gorsel`       VARCHAR(255) NOT NULL DEFAULT '',
  `gorsel2`      VARCHAR(255) NOT NULL DEFAULT '',
  `gorsel3`      VARCHAR(255) NOT NULL DEFAULT '',
  `fiyat`        DECIMAL(10,2)          DEFAULT NULL,
  `indirimli_fiyat` DECIMAL(10,2)       DEFAULT NULL,
  `para_birimi`  VARCHAR(10)  NOT NULL DEFAULT 'TL',
  `boyut`        VARCHAR(80)  NOT NULL DEFAULT '',
  `malzeme`      VARCHAR(180) NOT NULL DEFAULT '',
  `meta_baslik`  VARCHAR(180) NOT NULL DEFAULT '',
  `meta_desc`    VARCHAR(300) NOT NULL DEFAULT '',
  `sira`         SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`        TINYINT(1)   NOT NULL DEFAULT 1,
  `olusturma`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kategori` (`kategori_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `urunler` (`kategori_id`, `baslik`, `slug`, `ozet`, `sira`) VALUES
(1, 'Soyut Akış No.1',   'soyut-akis-no1',   'Akrilik ve yağlı boya karışımı, 80x100 cm.', 1),
(1, 'Natürmort Serisi',  'naturmort-serisi',  'Çağdaş yorumla klasik natürmort, 60x80 cm.', 2),
(2, 'Geometrik Panel',   'geometrik-panel',   'Duvar paneli, ahşap üzeri akrilik, 120x60 cm.', 3),
(3, 'El Yapımı Kase',    'el-yapimi-kase',    'Raku tekniği seramik kase, çap 25 cm.', 4),
(4, 'Özgün Portre',      'ozgun-portre',      'Yağlı boya portre, siparişe özel boyut.', 5);

-- -------------------------------------------------------------------
-- Blog Kategorileri
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog_kategorileri` (
  `id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `baslik` VARCHAR(120) NOT NULL,
  `slug`   VARCHAR(140) NOT NULL UNIQUE,
  `sira`   TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`  TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `blog_kategorileri` (`baslik`, `slug`, `sira`) VALUES
('Sanat & Tasarım', 'sanat-tasarim', 1),
('İlham', 'ilham', 2),
('Teknik', 'teknik', 3);

-- -------------------------------------------------------------------
-- Blog Yazıları
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `blog` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kategori_id`  INT UNSIGNED NOT NULL DEFAULT 1,
  `baslik`       VARCHAR(220) NOT NULL,
  `slug`         VARCHAR(240) NOT NULL UNIQUE,
  `ozet`         VARCHAR(500) NOT NULL DEFAULT '',
  `icerik`       LONGTEXT     NOT NULL DEFAULT '',
  `gorsel`       VARCHAR(255) NOT NULL DEFAULT '',
  `yazar`        VARCHAR(100) NOT NULL DEFAULT 'Küpeli Sanat',
  `meta_baslik`  VARCHAR(220) NOT NULL DEFAULT '',
  `meta_desc`    VARCHAR(300) NOT NULL DEFAULT '',
  `meta_keywords`VARCHAR(300) NOT NULL DEFAULT '',
  `yayin_tarihi` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `durum`        TINYINT(1)   NOT NULL DEFAULT 1,
  `olusturma`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kategori` (`kategori_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `blog` (`kategori_id`, `baslik`, `slug`, `ozet`, `durum`) VALUES
(1, 'Duvar Resminin Evinize Kattığı Değer', 'duvar-resminin-evinize-kattigi-deger', 'Profesyonel bir duvar resmi, yaşam alanlarınızı tamamen dönüştürebilir. Renkler, formlar ve kişiselleştirme ile ortamı nasıl canlandırdığını anlattık.', 1),
(1, 'Fresk Sanatının Tarihi ve Bugünkü Yeri', 'fresk-sanatinin-tarihi', 'Antik Yunan\'dan günümüze uzanan fresk geleneği, modern mekânlarda nasıl yorumlanıyor?', 1),
(3, 'Akrilik mi, Yağlı Boya mı?', 'akrilik-mi-yagli-boya-mi', 'İki malzemenin farkları, avantajları ve projenize uygun olanı seçmek için rehber.', 1);

-- -------------------------------------------------------------------
-- Sayfalar (Statik)
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sayfalar` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `baslik`       VARCHAR(220) NOT NULL,
  `slug`         VARCHAR(240) NOT NULL UNIQUE,
  `icerik`       LONGTEXT     NOT NULL DEFAULT '',
  `gorsel`       VARCHAR(255) NOT NULL DEFAULT '',
  `meta_baslik`  VARCHAR(220) NOT NULL DEFAULT '',
  `meta_desc`    VARCHAR(300) NOT NULL DEFAULT '',
  `sira`         TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`        TINYINT(1)   NOT NULL DEFAULT 1,
  `olusturma`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `sayfalar` (`baslik`, `slug`, `icerik`, `sira`) VALUES
('Hakkımızda', 'hakkimizda', '<p>Küpeli Sanat, 2010 yılından bu yana Türkiye\'nin önde gelen sanat stüdyolarından biri olarak faaliyet göstermektedir. Uzman sanatçı kadromuzla bireysel ve kurumsal projelerde özgün eserler üretiyoruz.</p>', 1);

-- -------------------------------------------------------------------
-- Sık Sorulan Sorular
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sss` (
  `id`        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `soru`      VARCHAR(300) NOT NULL,
  `cevap`     TEXT         NOT NULL,
  `sira`      TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`     TINYINT(1)   NOT NULL DEFAULT 1,
  `olusturma` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `sss` (`soru`, `cevap`, `sira`) VALUES
('Teklif almak için ne yapmalıyım?', 'Web sitemizin "Teklif Al" sayfasından formu doldurabilir ya da doğrudan bizi arayabilirsiniz.', 1),
('Çalışma bölgeniz neresi?', 'Ağırlıklı olarak İstanbul ve çevresinde hizmet veriyoruz. Yurt içi proje taleplerinizi de değerlendiriyoruz.', 2),
('Teslim süresi ne kadar?', 'Proje kapsamına göre değişmekle birlikte ortalama 1–4 hafta arasında teslimat yapılmaktadır.', 3),
('Ödeme yöntemleri nelerdir?', 'Nakit, EFT/havale ve kredi kartı ile ödeme kabul ediyoruz. Ayrıntılar için banka hesapları sayfamızı inceleyebilirsiniz.', 4);

-- -------------------------------------------------------------------
-- Banka Hesapları
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `banka_hesaplari` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `banka_adi`   VARCHAR(100) NOT NULL,
  `hesap_sahibi`VARCHAR(140) NOT NULL DEFAULT '',
  `iban`        VARCHAR(40)  NOT NULL DEFAULT '',
  `hesap_no`    VARCHAR(40)  NOT NULL DEFAULT '',
  `sube`        VARCHAR(100) NOT NULL DEFAULT '',
  `para_birimi` VARCHAR(10)  NOT NULL DEFAULT 'TRY',
  `sira`        TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`       TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `banka_hesaplari` (`banka_adi`, `hesap_sahibi`, `iban`, `para_birimi`, `sira`) VALUES
('Ziraat Bankası', 'Küpeli Sanat Ltd. Şti.', 'TR00 0001 0000 0000 0000 0000 00', 'TRY', 1),
('Garanti BBVA',   'Küpeli Sanat Ltd. Şti.', 'TR00 0006 2000 0000 0000 0000 00', 'TRY', 2);

-- -------------------------------------------------------------------
-- Mesajlar (İletişim Formu)
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mesajlar` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ad_soyad`   VARCHAR(140) NOT NULL,
  `email`      VARCHAR(160) NOT NULL,
  `telefon`    VARCHAR(30)  NOT NULL DEFAULT '',
  `konu`       VARCHAR(220) NOT NULL DEFAULT '',
  `mesaj`      TEXT         NOT NULL,
  `okundu`     TINYINT(1)   NOT NULL DEFAULT 0,
  `ip`         VARCHAR(45)  NOT NULL DEFAULT '',
  `olusturma`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- -------------------------------------------------------------------
-- Randevular / Teklif Talepleri
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `randevular` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ad_soyad`   VARCHAR(140) NOT NULL,
  `email`      VARCHAR(160) NOT NULL,
  `telefon`    VARCHAR(30)  NOT NULL DEFAULT '',
  `hizmet`     VARCHAR(140) NOT NULL DEFAULT '',
  `aciklama`   TEXT         NOT NULL DEFAULT '',
  `tarih`      DATE                  DEFAULT NULL,
  `durum`      ENUM('yeni','incelendi','iletisime_gecildi','tamamlandi','iptal') NOT NULL DEFAULT 'yeni',
  `notlar`     TEXT         NOT NULL DEFAULT '',
  `ip`         VARCHAR(45)  NOT NULL DEFAULT '',
  `olusturma`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- -------------------------------------------------------------------
-- Kolay Erişim (FAB Butonları)
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `kolay_erisim` (
  `id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `baslik` VARCHAR(80)  NOT NULL,
  `link`   VARCHAR(255) NOT NULL,
  `ikon`   VARCHAR(80)  NOT NULL DEFAULT 'fas fa-link',
  `renk`   VARCHAR(20)  NOT NULL DEFAULT '#90C8B4',
  `sira`   TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`  TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `kolay_erisim` (`baslik`, `link`, `ikon`, `renk`, `sira`) VALUES
('WhatsApp',   'https://wa.me/905551234567',   'fab fa-whatsapp',    '#25D366', 1),
('Instagram',  'https://instagram.com/kupelisanat', 'fab fa-instagram', '#E1306C', 2),
('Ara',        'tel:+905551234567',             'fas fa-phone',       '#2196F3', 3),
('Teklif Al',  'teklif-al',                     'fas fa-file-invoice','#FF9800', 4),
('İletişim',   'iletisim',                      'fas fa-envelope',    '#607D8B', 5);

-- -------------------------------------------------------------------
-- Referanslar
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `referanslar` (
  `id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `baslik` VARCHAR(180) NOT NULL,
  `logo`   VARCHAR(255) NOT NULL DEFAULT '',
  `link`   VARCHAR(255) NOT NULL DEFAULT '',
  `sira`   TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`  TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

-- -------------------------------------------------------------------
-- Görüşler / Testimonials
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gorusler` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ad_soyad`   VARCHAR(140) NOT NULL,
  `unvan`      VARCHAR(140) NOT NULL DEFAULT '',
  `gorsel`     VARCHAR(255) NOT NULL DEFAULT '',
  `yorum`      TEXT         NOT NULL,
  `puan`       TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `sira`       TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`      TINYINT(1)   NOT NULL DEFAULT 1,
  `olusturma`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `gorusler` (`ad_soyad`, `unvan`, `yorum`, `puan`, `sira`) VALUES
('Ayşe Kaya',    'İç Mimar',     'Küpeli Sanat ekibiyle çalışmak bir ayrıcalık. Duvar resmi projemizi tam istediğimiz gibi hayata geçirdiler.', 5, 1),
('Mehmet Demir', 'Ev Sahibi',    'Oturma odama yaptırdığım tablo çalışması muhteşem oldu. Fiyat performans açısından da çok memnunum.', 5, 2),
('Zeynep Arslan','Galeri Müdürü','Sergi için ürettikleri eserler tam anlamıyla sanat. Herkese tavsiye ederim.', 5, 3),
('Can Yılmaz',   'Otel Sahibi',  'Otelimizdeki tüm koridor fresklerini onlara yaptırdık. Misafirlerimizden müthiş geri dönüşler alıyoruz.', 5, 4);

-- -------------------------------------------------------------------
-- Sayaçlar (Stats Band)
-- -------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sayaclar` (
  `id`     INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `baslik` VARCHAR(120) NOT NULL,
  `deger`  INT UNSIGNED NOT NULL DEFAULT 0,
  `ikon`   VARCHAR(80)  NOT NULL DEFAULT 'fas fa-star',
  `birim`  VARCHAR(20)  NOT NULL DEFAULT '',
  `sira`   TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `durum`  TINYINT(1)   NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_turkish_ci;

INSERT INTO `sayaclar` (`baslik`, `deger`, `ikon`, `birim`, `sira`) VALUES
('Tamamlanan Proje',  500, 'fas fa-paint-brush', '+', 1),
('Mutlu Müşteri',     350, 'fas fa-smile',        '+', 2),
('Yıllık Deneyim',     14, 'fas fa-award',         '',  3),
('Şehir',              12, 'fas fa-map-marker-alt','',  4);

SET FOREIGN_KEY_CHECKS = 1;
