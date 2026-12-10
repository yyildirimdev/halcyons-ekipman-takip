<?php

require_once __DIR__ . '/includes/baslat.php';

giris_zorunlu();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('envanter.php');
}
$islem = metni_temizle($_POST['islem'] ?? '');

$yetkiler = [
    'ekle'         => ['admin'],
    'guncelle'     => ['admin'],
    'sil'          => ['admin'],
    'zimmetle'     => ['admin'],
    'iade'         => ['admin'],
    'onarildi'     => ['admin'],
    'ariza_bildir' => ['admin', 'oyuncu'],
];
if (!isset($yetkiler[$islem])) {
    mesaj_ekle('hata', 'Bilinmeyen işlem isteği. Hiçbir veri değiştirilmedi.');
    yonlendir('envanter.php');
}
rol_gerekli(...$yetkiler[$islem]);

if (!csrf_gecerli_mi()) {
    mesaj_ekle('hata', 'Güvenlik anahtarı geçersiz. Sayfayı yenileyip işlemi tekrar deneyin.');
    yonlendir('envanter.php');
}

$id = id_dogrula($_POST['id'] ?? '');
$donus = $_POST['donus'] ?? '';
if ($donus === 'detay' && $id) {
    $donus_adresi = 'ekipman.php?id=' . $id;
} elseif ($donus === 'bende') {
    $donus_adresi = 'bende.php';
} else {
    $donus_adresi = 'envanter.php';
}

$okuma = ekipmanlari_oku();
if (!$okuma['basarili']) {
    mesaj_ekle('hata', $okuma['hata']);
    yonlendir('envanter.php');
}
$veri = $okuma['veri'];

function kaydet_ve_don(array $veri, string $basari_mesaji, string $adres): void
{
    if (ekipmanlari_kaydet($veri)) {
        mesaj_ekle('basari', $basari_mesaji);
    } else {
        mesaj_ekle('hata', 'Değişiklik kaydedilemedi. data klasörünün yazma iznini kontrol edin.');
    }
    yonlendir($adres);
}

function kaydi_bul_veya_don(array $veri, ?int $id): int
{
    if ($id === null) {
        mesaj_ekle('hata', 'Geçersiz ekipman kimliği gönderildi. İşlem yapılmadı.');
        yonlendir('envanter.php');
    }
    $index = ekipman_indexini_bul($veri['ekipmanlar'], $id);
    if ($index === -1) {
        mesaj_ekle('hata', '#' . $id . ' numaralı ekipman bulunamadı (silinmiş olabilir). Hiçbir veri değiştirilmedi.');
        yonlendir('envanter.php');
    }
    return $index;
}

switch ($islem) {
    case 'ekle':
        [$temiz, $hatalar] = ekipman_formunu_dogrula($_POST);
        if ($hatalar) {
            mesaj_ekle('hata', 'Ekipman eklenemedi. Lütfen şunları düzeltin:', $hatalar);
            eski_girdiyi_kaydet('ekle', $_POST);
            yonlendir('ekipman_ekle.php');
        }

        $veri['son_id']++;
        $simdi = date('Y-m-d H:i');
        $yeni = [
            'id'                 => $veri['son_id'],
            'ad'                 => $temiz['ad'],
            'kategori'           => $temiz['kategori'],
            'beden'              => $temiz['beden'],
            'alim_yili'          => $temiz['alim_yili'],
            'notlar'             => $temiz['notlar'],
            'durum'              => 'musait',
            'zimmet'             => null,
            'ariza'              => null,
            'gecmis'             => [],
            'eklenme_tarihi'     => $simdi,
            'guncellenme_tarihi' => $simdi,
        ];
        gecmise_ekle($yeni, 'ekleme', 'Ekipman envantere eklendi.');
        $veri['ekipmanlar'][] = $yeni;

        kaydet_ve_don($veri, '"' . $temiz['ad'] . '" (#' . $yeni['id'] . ') envantere eklendi.', 'ekipman.php?id=' . $yeni['id']);
        break;

    case 'guncelle':
        $index = kaydi_bul_veya_don($veri, $id);
        [$temiz, $hatalar] = ekipman_formunu_dogrula($_POST);
        if ($hatalar) {
            mesaj_ekle('hata', 'Değişiklikler kaydedilmedi. Lütfen şunları düzeltin:', $hatalar);
            eski_girdiyi_kaydet('guncelle', $_POST);
            yonlendir('ekipman.php?id=' . $id . '#duzenle');
        }

        $ekipman = &$veri['ekipmanlar'][$index];
        foreach (['ad', 'kategori', 'beden', 'alim_yili', 'notlar'] as $alan) {
            $ekipman[$alan] = $temiz[$alan];
        }
        $ekipman['guncellenme_tarihi'] = date('Y-m-d H:i');
        gecmise_ekle($ekipman, 'guncelleme', 'Ekipman bilgileri güncellendi.');
        unset($ekipman);

        kaydet_ve_don($veri, '#' . $id . ' numaralı ekipmanın bilgileri güncellendi.', 'ekipman.php?id=' . $id);
        break;

    case 'sil':
        $index = kaydi_bul_veya_don($veri, $id);
        $ekipman = $veri['ekipmanlar'][$index];

        if ($ekipman['durum'] === 'zimmette') {
            mesaj_ekle('hata', '"' . $ekipman['ad'] . '" şu an ' . $ekipman['zimmet']['oyuncu_adi'] . ' adlı oyuncuda. Silmeden önce iade alın.');
            yonlendir($donus_adresi);
        }

        array_splice($veri['ekipmanlar'], $index, 1);
        kaydet_ve_don($veri, '"' . $ekipman['ad'] . '" (#' . $id . ') silindi.', 'envanter.php');
        break;

    case 'zimmetle':
        $index = kaydi_bul_veya_don($veri, $id);
        $ekipman = &$veri['ekipmanlar'][$index];

        if ($ekipman['durum'] === 'arizali') {
            mesaj_ekle('hata', 'Arızalı ekipman zimmetlenemez. Önce onarıldı olarak işaretleyin.');
            yonlendir($donus_adresi);
        }
        if ($ekipman['durum'] === 'zimmette') {
            mesaj_ekle('hata', 'Bu ekipman zaten ' . $ekipman['zimmet']['oyuncu_adi'] . ' adlı oyuncuya zimmetli.');
            yonlendir($donus_adresi);
        }

        [$temiz, $hatalar] = zimmet_formunu_dogrula($_POST);

        $oyuncu = null;
        if ($temiz['oyuncu_id'] !== null) {
            $kullanici_okuma = kullanicilari_oku();
            if (!$kullanici_okuma['basarili']) {
                mesaj_ekle('hata', $kullanici_okuma['hata']);
                yonlendir($donus_adresi);
            }
            $k_index = kullanici_indexini_bul($kullanici_okuma['veri']['kullanicilar'], $temiz['oyuncu_id']);
            if ($k_index !== -1 && $kullanici_okuma['veri']['kullanicilar'][$k_index]['rol'] === 'oyuncu') {
                $oyuncu = $kullanici_okuma['veri']['kullanicilar'][$k_index];
            } else {
                $hatalar[] = 'Seçilen oyuncu bulunamadı. Listeden kayıtlı bir oyuncu seçin.';
            }
        }

        if ($hatalar) {
            mesaj_ekle('hata', 'Zimmet yapılamadı. Lütfen şunları düzeltin:', $hatalar);
            eski_girdiyi_kaydet('zimmet', $_POST);
            yonlendir('ekipman.php?id=' . $id . '#zimmet');
        }

        $ekipman['durum']  = 'zimmette';
        $ekipman['zimmet'] = [
            'oyuncu_id'  => $oyuncu['id'],
            'oyuncu_adi' => $oyuncu['ad_soyad'],
            'forma_no'   => $oyuncu['forma_no'],
            'tarih'      => $temiz['tarih'],
        ];
        $ekipman['guncellenme_tarihi'] = date('Y-m-d H:i');
        gecmise_ekle($ekipman, 'zimmet', $oyuncu['ad_soyad'] . ' (#' . $oyuncu['forma_no'] . ') oyuncusuna ' . $temiz['tarih'] . ' tarihinde zimmetlendi.');
        $ad = $ekipman['ad'];
        unset($ekipman);

        kaydet_ve_don($veri, '"' . $ad . '" ' . $oyuncu['ad_soyad'] . ' adlı oyuncuya zimmetlendi.', $donus_adresi);
        break;

    case 'iade':
        $index = kaydi_bul_veya_don($veri, $id);
        $ekipman = &$veri['ekipmanlar'][$index];

        if ($ekipman['durum'] !== 'zimmette') {
            mesaj_ekle('hata', 'Bu ekipman kimseye zimmetli değil; iade alınacak bir şey yok.');
            yonlendir($donus_adresi);
        }

        $oyuncu = $ekipman['zimmet']['oyuncu_adi'];
        $ekipman['durum']  = 'musait';
        $ekipman['zimmet'] = null;
        $ekipman['guncellenme_tarihi'] = date('Y-m-d H:i');
        gecmise_ekle($ekipman, 'iade', $oyuncu . ' oyuncusundan iade alındı, depoya çekildi.');
        $ad = $ekipman['ad'];
        unset($ekipman);

        kaydet_ve_don($veri, '"' . $ad . '" ' . $oyuncu . ' adlı oyuncudan iade alındı ve müsait duruma geçti.', $donus_adresi);
        break;

    case 'ariza_bildir':
        $index = kaydi_bul_veya_don($veri, $id);
        $ekipman = &$veri['ekipmanlar'][$index];

        if ($ekipman['durum'] === 'arizali') {
            mesaj_ekle('hata', 'Bu ekipman için zaten açık bir arıza kaydı var.');
            yonlendir($donus_adresi);
        }

        $oyuncu_mu = rol_mu('oyuncu');
        if ($oyuncu_mu && (int) ($ekipman['zimmet']['oyuncu_id'] ?? 0) !== (int) aktif_kullanici()['id']) {
            mesaj_ekle('hata', 'Sadece sana zimmetli ekipmanlar için arıza bildirebilirsin.');
            yonlendir($donus_adresi);
        }

        [$temiz, $hatalar] = ariza_formunu_dogrula($_POST);
        if ($hatalar) {
            mesaj_ekle('hata', 'Arıza kaydı açılamadı. Lütfen şunları düzeltin:', $hatalar);
            eski_girdiyi_kaydet('ariza', $_POST);
            yonlendir($donus === 'bende' ? 'bende.php' : 'ekipman.php?id=' . $id . '#ariza');
        }

        if ($oyuncu_mu) {
            $bildiren = aktif_kullanici()['ad_soyad'];
        } elseif ($temiz['bildiren'] !== '') {
            $bildiren = $temiz['bildiren'];
        } else {
            $bildiren = $ekipman['zimmet']['oyuncu_adi'] ?? aktif_kullanici()['ad_soyad'];
        }

        if ($ekipman['durum'] === 'zimmette') {
            gecmise_ekle($ekipman, 'iade', $ekipman['zimmet']['oyuncu_adi'] . ' oyuncusundan arıza nedeniyle geri alındı.');
            $ekipman['zimmet'] = null;
        }

        $ekipman['durum'] = 'arizali';
        $ekipman['ariza'] = [
            'aciklama'    => $temiz['aciklama'],
            'bildiren'    => $bildiren,
            'bildiren_id' => (int) aktif_kullanici()['id'],
            'tarih'       => date('Y-m-d H:i'),
        ];
        $ekipman['guncellenme_tarihi'] = date('Y-m-d H:i');
        gecmise_ekle($ekipman, 'ariza', 'Arıza kaydı açıldı (' . $bildiren . '): ' . $temiz['aciklama']);
        $ad = $ekipman['ad'];
        unset($ekipman);

        $mesaj = $oyuncu_mu
            ? 'Arıza bildirimin alındı. "' . $ad . '" ekipmanını ekipman sorumlusuna teslim et.'
            : '"' . $ad . '" için arıza kaydı açıldı. Ekipman onarılana kadar zimmetlenemez.';
        kaydet_ve_don($veri, $mesaj, $donus_adresi);
        break;

    case 'onarildi':
        $index = kaydi_bul_veya_don($veri, $id);
        $ekipman = &$veri['ekipmanlar'][$index];

        if ($ekipman['durum'] !== 'arizali') {
            mesaj_ekle('hata', 'Bu ekipmanın açık bir arıza kaydı yok.');
            yonlendir($donus_adresi);
        }

        [$temiz, $hatalar] = onarim_formunu_dogrula($_POST);
        if ($hatalar) {
            mesaj_ekle('hata', 'Onarım kaydedilemedi:', $hatalar);
            yonlendir($donus_adresi);
        }

        $ekipman['durum'] = 'musait';
        $ekipman['ariza'] = null;
        $ekipman['guncellenme_tarihi'] = date('Y-m-d H:i');
        gecmise_ekle($ekipman, 'onarim', 'Arıza kapatıldı, ekipman müsait.' . ($temiz['onarim_notu'] !== '' ? ' Not: ' . $temiz['onarim_notu'] : ''));
        $ad = $ekipman['ad'];
        unset($ekipman);

        kaydet_ve_don($veri, '"' . $ad . '" onarıldı olarak işaretlendi ve tekrar müsait.', $donus_adresi);
        break;

}
