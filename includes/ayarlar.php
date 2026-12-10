<?php

date_default_timezone_set('Europe/Istanbul');

define('KOK_DIZIN', dirname(__DIR__));

define('VERI_DIZINI', KOK_DIZIN . '/data');
define('EKIPMAN_DOSYASI', VERI_DIZINI . '/ekipmanlar.json');
define('KULLANICI_DOSYASI', VERI_DIZINI . '/kullanicilar.json');

define('LOGO_YOLU', 'assets/img/logo.png');

const KATEGORI_BEDENLERI = [
    'Kask'     => ['S', 'M', 'L', 'XL', 'XXL'],
    'Omuzluk'  => ['S', 'M', 'L', 'XL', 'XXL'],
    'Top'      => ['Standart'],
    'Chin Pad' => ['Standart'],
];

const KATEGORI_IKONLARI = [
    'Kask'     => 'kask.svg',
    'Omuzluk'  => 'omuzluk.svg',
    'Top'      => 'top.svg',
    'Chin Pad' => 'chin-pad.svg',
];

const DURUMLAR = [
    'musait'   => 'Müsait',
    'zimmette' => 'Zimmette',
    'arizali'  => 'Arızalı',
];

const ROLLER = [
    'admin'  => 'Ekipman Sorumlusu',
    'koc'    => 'Koç',
    'oyuncu' => 'Oyuncu',
];

const EN_ESKI_ALIM_YILI = 2000;

const EN_KISA_PAROLA = 8;
