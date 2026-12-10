<?php

function metni_temizle($deger): string
{
    return is_string($deger) ? trim($deger) : '';
}

function uzunluk(string $metin): int
{
    return function_exists('mb_strlen') ? mb_strlen($metin, 'UTF-8') : (int) preg_match_all('/./us', $metin);
}

function tam_sayiya_cevir(string $metin): ?int
{
    return preg_match('/^-?[0-9]+$/', $metin) ? (int) $metin : null;
}

function ekipman_formunu_dogrula(array $girdi): array
{
    $hatalar = [];

    $ad       = metni_temizle($girdi['ad'] ?? '');
    $kategori = metni_temizle($girdi['kategori'] ?? '');
    $beden    = metni_temizle($girdi['beden'] ?? '');
    $yil_ham  = metni_temizle($girdi['alim_yili'] ?? '');
    $notlar   = metni_temizle($girdi['notlar'] ?? '');

    if ($ad === '') {
        $hatalar[] = 'Ekipman adı boş bırakılamaz.';
    } elseif (uzunluk($ad) < 2 || uzunluk($ad) > 80) {
        $hatalar[] = 'Ekipman adı 2 ile 80 karakter arasında olmalıdır.';
    }

    if (!isset(KATEGORI_BEDENLERI[$kategori])) {
        $hatalar[] = 'Geçerli bir ekipman türü seçin (' . implode(', ', array_keys(KATEGORI_BEDENLERI)) . ').';
    } elseif (!in_array($beden, KATEGORI_BEDENLERI[$kategori], true)) {
        $hatalar[] = $kategori . ' için geçerli bedenler: ' . implode(', ', KATEGORI_BEDENLERI[$kategori]) . '.';
    }

    $alim_yili = tam_sayiya_cevir($yil_ham);
    $bu_yil = (int) date('Y');
    if ($yil_ham === '') {
        $hatalar[] = 'Alım yılı boş bırakılamaz.';
    } elseif ($alim_yili === null) {
        $hatalar[] = 'Alım yılı tam sayı olmalıdır (örnek: 2024).';
    } elseif ($alim_yili < EN_ESKI_ALIM_YILI || $alim_yili > $bu_yil) {
        $hatalar[] = 'Alım yılı ' . EN_ESKI_ALIM_YILI . ' ile ' . $bu_yil . ' arasında olmalıdır; negatif veya gelecek bir yıl girilemez.';
    }

    if (uzunluk($notlar) > 500) {
        $hatalar[] = 'Notlar en fazla 500 karakter olabilir.';
    }

    $temiz = [
        'ad'        => $ad,
        'kategori'  => $kategori,
        'beden'     => $beden,
        'alim_yili' => $alim_yili,
        'notlar'    => $notlar,
    ];
    return [$temiz, $hatalar];
}

function zimmet_formunu_dogrula(array $girdi): array
{
    $hatalar = [];

    $oyuncu_id = id_dogrula($girdi['oyuncu_id'] ?? '');
    $tarih     = metni_temizle($girdi['zimmet_tarihi'] ?? '');

    if ($oyuncu_id === null) {
        $hatalar[] = 'Listeden bir oyuncu seçin.';
    }

    $tarih_nesnesi = DateTime::createFromFormat('!Y-m-d', $tarih);
    if ($tarih === '') {
        $hatalar[] = 'Zimmet tarihi boş bırakılamaz.';
    } elseif (!$tarih_nesnesi || $tarih_nesnesi->format('Y-m-d') !== $tarih) {
        $hatalar[] = 'Zimmet tarihi geçerli bir tarih olmalıdır (YYYY-AA-GG).';
    } elseif ($tarih > date('Y-m-d')) {
        $hatalar[] = 'Zimmet tarihi bugünden ileri bir tarih olamaz.';
    }

    return [['oyuncu_id' => $oyuncu_id, 'tarih' => $tarih], $hatalar];
}

function ariza_formunu_dogrula(array $girdi): array
{
    $hatalar = [];
    $aciklama = metni_temizle($girdi['ariza_aciklamasi'] ?? '');
    $bildiren = metni_temizle($girdi['bildiren'] ?? '');

    if ($aciklama === '') {
        $hatalar[] = 'Arıza açıklaması boş bırakılamaz (ne bozuldu?).';
    } elseif (uzunluk($aciklama) < 5 || uzunluk($aciklama) > 300) {
        $hatalar[] = 'Arıza açıklaması 5 ile 300 karakter arasında olmalıdır.';
    }
    if (uzunluk($bildiren) > 60) {
        $hatalar[] = 'Bildiren adı en fazla 60 karakter olabilir.';
    }

    return [['aciklama' => $aciklama, 'bildiren' => $bildiren], $hatalar];
}

function onarim_formunu_dogrula(array $girdi): array
{
    $hatalar = [];
    $not = metni_temizle($girdi['onarim_notu'] ?? '');
    if (uzunluk($not) > 300) {
        $hatalar[] = 'Onarım notu en fazla 300 karakter olabilir.';
    }
    return [['onarim_notu' => $not], $hatalar];
}

function kullanici_formunu_dogrula(array $girdi): array
{
    $hatalar = [];

    $ad_soyad      = metni_temizle($girdi['ad_soyad'] ?? '');
    $kullanici_adi = strtolower(metni_temizle($girdi['kullanici_adi'] ?? ''));
    $rol           = metni_temizle($girdi['rol'] ?? '');
    $no_ham        = metni_temizle($girdi['forma_no'] ?? '');
    $parola        = is_string($girdi['parola'] ?? null) ? $girdi['parola'] : '';
    $parola_tekrar = is_string($girdi['parola_tekrar'] ?? null) ? $girdi['parola_tekrar'] : '';

    if ($ad_soyad === '') {
        $hatalar[] = 'Ad soyad boş bırakılamaz.';
    } elseif (uzunluk($ad_soyad) < 3 || uzunluk($ad_soyad) > 60) {
        $hatalar[] = 'Ad soyad 3 ile 60 karakter arasında olmalıdır.';
    }

    if ($kullanici_adi === '') {
        $hatalar[] = 'Kullanıcı adı boş bırakılamaz.';
    } elseif (!preg_match('/^[a-z0-9._]{3,20}$/', $kullanici_adi)) {
        $hatalar[] = 'Kullanıcı adı 3-20 karakter olmalı; sadece küçük harf (Türkçe karakter hariç), rakam, nokta ve alt çizgi içerebilir.';
    }

    if (!isset(ROLLER[$rol])) {
        $hatalar[] = 'Geçerli bir rol seçin (Ekipman Sorumlusu, Koç veya Oyuncu).';
    }

    $forma_no = null;
    if ($rol === 'oyuncu') {
        $forma_no = tam_sayiya_cevir($no_ham);
        if ($no_ham === '') {
            $hatalar[] = 'Oyuncu için forma numarası boş bırakılamaz.';
        } elseif ($forma_no === null) {
            $hatalar[] = 'Forma numarası tam sayı olmalıdır.';
        } elseif ($forma_no < 0 || $forma_no > 99) {
            $hatalar[] = 'Forma numarası 0 ile 99 arasında olmalıdır; negatif olamaz.';
        }
    }

    if (strlen($parola) < EN_KISA_PAROLA) {
        $hatalar[] = 'Parola en az ' . EN_KISA_PAROLA . ' karakter olmalıdır.';
    } elseif ($parola !== $parola_tekrar) {
        $hatalar[] = 'Parola ve parola tekrarı aynı değil.';
    }

    $temiz = [
        'ad_soyad'      => $ad_soyad,
        'kullanici_adi' => $kullanici_adi,
        'rol'           => $rol,
        'forma_no'      => $forma_no,
        'parola'        => $parola,
    ];
    return [$temiz, $hatalar];
}

function id_dogrula($deger): ?int
{
    $id = tam_sayiya_cevir(metni_temizle($deger));
    return ($id !== null && $id > 0) ? $id : null;
}
