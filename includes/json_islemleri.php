<?php

function json_dosyasini_oku(string $dosya, array $ilk_yapi): array
{
    if (!file_exists($dosya)) {
        if (file_exists($dosya . '.bak')) {
            return [
                'basarili' => false,
                'veri'     => null,
                'hata'     => basename($dosya) . ' bulunamadı. Son sağlam yedek: data/' . basename($dosya)
                            . '.bak — bu dosyayı ' . basename($dosya) . ' adıyla kopyalayarak verileri geri yükleyebilirsiniz.',
            ];
        }

        if (!json_dosyasina_yaz($dosya, $ilk_yapi)) {
            return ['basarili' => false, 'veri' => null, 'hata' => basename($dosya) . ' oluşturulamadı. data klasörünün yazma iznini kontrol edin.'];
        }
        return ['basarili' => true, 'veri' => $ilk_yapi, 'hata' => ''];
    }

    $icerik = @file_get_contents($dosya);
    if ($icerik === false) {
        return ['basarili' => false, 'veri' => null, 'hata' => basename($dosya) . ' okunamadı. Dosya izinlerini kontrol edin.'];
    }

    $veri = json_decode($icerik, true);
    if (trim($icerik) === '' || json_last_error() !== JSON_ERROR_NONE || !is_array($veri)) {
        $neden = trim($icerik) === '' ? 'dosya boş' : json_last_error_msg();
        return [
            'basarili' => false,
            'veri'     => null,
            'hata'     => basename($dosya) . ' bozuk (' . $neden . '). Veriniz korunması için hiçbir değişiklik kaydedilmeyecek. '
                        . 'Dosyayı düzeltin veya data/' . basename($dosya) . '.bak yedeğini geri yükleyin.',
        ];
    }

    return ['basarili' => true, 'veri' => $veri, 'hata' => ''];
}

function json_dosyasina_yaz(string $dosya, array $veri): bool
{
    $json = json_encode($veri, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($json === false) {
        return false;
    }

    if (file_exists($dosya)) {
        @copy($dosya, $dosya . '.bak');
    }

    $gecici = $dosya . '.tmp';
    if (@file_put_contents($gecici, $json, LOCK_EX) === false) {
        return false;
    }
    return @rename($gecici, $dosya);
}

function ekipmanlari_oku(): array
{
    $sonuc = json_dosyasini_oku(EKIPMAN_DOSYASI, ['son_id' => 0, 'ekipmanlar' => []]);

    if ($sonuc['basarili'] && (!isset($sonuc['veri']['son_id'], $sonuc['veri']['ekipmanlar']) || !is_array($sonuc['veri']['ekipmanlar']))) {
        return ['basarili' => false, 'veri' => null, 'hata' => 'ekipmanlar.json beklenen yapıda değil ("son_id" ve "ekipmanlar" alanları gerekli). Veri korunması için değişiklik yapılmadı.'];
    }
    return $sonuc;
}

function ekipmanlari_kaydet(array $veri): bool
{
    return json_dosyasina_yaz(EKIPMAN_DOSYASI, $veri);
}

function ekipman_indexini_bul(array $ekipmanlar, int $id): int
{
    foreach ($ekipmanlar as $index => $ekipman) {
        if ((int) $ekipman['id'] === $id) {
            return $index;
        }
    }
    return -1;
}

function gecmise_ekle(array &$ekipman, string $tur, string $aciklama): void
{
    $ekipman['gecmis'][] = [
        'tarih'    => date('Y-m-d H:i'),
        'tur'      => $tur,
        'aciklama' => $aciklama,
    ];
}

function kullanicilari_oku(): array
{
    $sonuc = json_dosyasini_oku(KULLANICI_DOSYASI, ['son_id' => 0, 'kullanicilar' => []]);

    if ($sonuc['basarili'] && (!isset($sonuc['veri']['son_id'], $sonuc['veri']['kullanicilar']) || !is_array($sonuc['veri']['kullanicilar']))) {
        return ['basarili' => false, 'veri' => null, 'hata' => 'kullanicilar.json beklenen yapıda değil ("son_id" ve "kullanicilar" alanları gerekli). Veri korunması için değişiklik yapılmadı.'];
    }
    return $sonuc;
}

function kullanicilari_kaydet(array $veri): bool
{
    return json_dosyasina_yaz(KULLANICI_DOSYASI, $veri);
}

function kullanici_indexini_bul(array $kullanicilar, int $id): int
{
    foreach ($kullanicilar as $index => $kullanici) {
        if ((int) $kullanici['id'] === $id) {
            return $index;
        }
    }
    return -1;
}
