<?php

require_once __DIR__ . '/includes/baslat.php';

rol_gerekli('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    yonlendir('kullanicilar.php');
}
if (!csrf_gecerli_mi()) {
    mesaj_ekle('hata', 'Güvenlik anahtarı geçersiz. Sayfayı yenileyip tekrar deneyin.');
    yonlendir('kullanicilar.php');
}

$okuma = kullanicilari_oku();
if (!$okuma['basarili']) {
    mesaj_ekle('hata', $okuma['hata']);
    yonlendir('kullanicilar.php');
}
$veri = $okuma['veri'];

$islem = metni_temizle($_POST['islem'] ?? '');

switch ($islem) {
    case 'ekle':
        [$temiz, $hatalar] = kullanici_formunu_dogrula($_POST);

        foreach ($veri['kullanicilar'] as $k) {
            if ($k['kullanici_adi'] === $temiz['kullanici_adi']) {
                $hatalar[] = '"' . $temiz['kullanici_adi'] . '" kullanıcı adı zaten kullanılıyor.';
            }
            if ($temiz['rol'] === 'oyuncu' && $k['rol'] === 'oyuncu' && $temiz['forma_no'] !== null && (int) $k['forma_no'] === $temiz['forma_no']) {
                $hatalar[] = '#' . $temiz['forma_no'] . ' numaralı forma ' . $k['ad_soyad'] . ' adlı oyuncuda kayıtlı.';
            }
        }

        if ($hatalar) {
            mesaj_ekle('hata', 'Hesap oluşturulamadı. Lütfen şunları düzeltin:', $hatalar);
            eski_girdiyi_kaydet('kullanici', $_POST);
            yonlendir('kullanicilar.php');
        }

        $veri['son_id']++;
        $veri['kullanicilar'][] = [
            'id'               => $veri['son_id'],
            'kullanici_adi'    => $temiz['kullanici_adi'],
            'ad_soyad'         => $temiz['ad_soyad'],
            'rol'              => $temiz['rol'],
            'forma_no'         => $temiz['forma_no'],
            'parola_hash'      => password_hash($temiz['parola'], PASSWORD_DEFAULT),
            'olusturma_tarihi' => date('Y-m-d H:i'),
        ];

        if (kullanicilari_kaydet($veri)) {
            mesaj_ekle('basari', $temiz['ad_soyad'] . ' (' . ROLLER[$temiz['rol']] . ') hesabı oluşturuldu. Kullanıcı adı: ' . $temiz['kullanici_adi']);
        } else {
            mesaj_ekle('hata', 'Hesap kaydedilemedi. data klasörünün yazma iznini kontrol edin.');
        }
        yonlendir('kullanicilar.php');
        break;

    case 'sil':
        $id = id_dogrula($_POST['id'] ?? '');
        $index = $id === null ? -1 : kullanici_indexini_bul($veri['kullanicilar'], $id);
        if ($index === -1) {
            mesaj_ekle('hata', 'Kullanıcı bulunamadı (silinmiş olabilir). Hiçbir veri değiştirilmedi.');
            yonlendir('kullanicilar.php');
        }
        $kullanici = $veri['kullanicilar'][$index];

        if ((int) $kullanici['id'] === (int) aktif_kullanici()['id']) {
            mesaj_ekle('hata', 'Giriş yaptığın kendi hesabını silemezsin.');
            yonlendir('kullanicilar.php');
        }

        if ($kullanici['rol'] === 'oyuncu') {
            $ekipman_okuma = ekipmanlari_oku();
            if (!$ekipman_okuma['basarili']) {
                mesaj_ekle('hata', $ekipman_okuma['hata']);
                yonlendir('kullanicilar.php');
            }
            $zimmetli = 0;
            foreach ($ekipman_okuma['veri']['ekipmanlar'] as $e) {
                if ($e['durum'] === 'zimmette' && (int) $e['zimmet']['oyuncu_id'] === (int) $kullanici['id']) {
                    $zimmetli++;
                }
            }
            if ($zimmetli > 0) {
                mesaj_ekle('hata', $kullanici['ad_soyad'] . ' üzerinde ' . $zimmetli . ' zimmetli ekipman var. Silmeden önce iade alın.');
                yonlendir('kullanicilar.php');
            }
        }

        array_splice($veri['kullanicilar'], $index, 1);
        if (kullanicilari_kaydet($veri)) {
            mesaj_ekle('basari', $kullanici['ad_soyad'] . ' hesabı silindi. Bu kişi artık giriş yapamaz.');
        } else {
            mesaj_ekle('hata', 'Değişiklik kaydedilemedi. data klasörünün yazma iznini kontrol edin.');
        }
        yonlendir('kullanicilar.php');
        break;

    default:
        mesaj_ekle('hata', 'Bilinmeyen işlem isteği. Hiçbir veri değiştirilmedi.');
        yonlendir('kullanicilar.php');
}
