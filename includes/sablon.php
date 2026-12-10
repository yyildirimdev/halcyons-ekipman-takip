<?php

function h($metin): string
{
    return htmlspecialchars((string) $metin, ENT_QUOTES, 'UTF-8');
}

function logo_html(string $sinif = ''): string
{
    if (file_exists(KOK_DIZIN . '/' . LOGO_YOLU)) {
        return '<img class="logo-resim ' . h($sinif) . '" src="' . LOGO_YOLU . '" alt="Halcyons logosu">';
    }
    return '<span class="logo-isaret ' . h($sinif) . '">H</span>';
}

function ekipman_ikonu(string $kategori, string $sinif = 'ikon'): string
{
    $dosya = KATEGORI_IKONLARI[$kategori] ?? 'kask.svg';
    return '<img class="' . h($sinif) . '" src="assets/img/ikonlar/' . $dosya . '" alt="' . h($kategori) . '">';
}

function durum_rozeti(string $durum): string
{
    $etiket = DURUMLAR[$durum] ?? 'Bilinmiyor';
    return '<span class="rozet rozet-' . h($durum) . '">' . h($etiket) . '</span>';
}

function rol_rozeti(string $rol): string
{
    return '<span class="rol rol-' . h($rol) . '">' . h(ROLLER[$rol] ?? $rol) . '</span>';
}

function mesajlari_goster(): void
{
    foreach (mesajlari_al() as $mesaj) {
        echo '<div class="mesaj mesaj-' . h($mesaj['tur']) . '" role="alert">';
        echo '<p>' . h($mesaj['metin']) . '</p>';
        if ($mesaj['detaylar']) {
            echo '<ul>';
            foreach ($mesaj['detaylar'] as $detay) {
                echo '<li>' . h($detay) . '</li>';
            }
            echo '</ul>';
        }
        echo '</div>';
    }
}

function html_dogrulama_niteligi(): string
{
    return isset($_GET['sunucu_testi']) ? ' novalidate' : '';
}

function menu_baglantilari(): array
{
    $menu = ['envanter.php' => 'Envanter'];
    if (rol_mu('oyuncu')) {
        $menu['bende.php'] = 'Bende Ne Var';
    }
    if (rol_mu('admin')) {
        $menu['ekipman_ekle.php'] = 'Ekipman Ekle';
        $menu['kullanicilar.php'] = 'Kullanıcılar';
    }
    return $menu;
}

function sayfa_basi(string $baslik, string $govde_sinifi = ''): void
{
    $aktif_sayfa = basename($_SERVER['SCRIPT_NAME']);
    ?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($baslik) ?> · Halcyons Ekipman Takip</title>
    <link rel="icon" href="<?= file_exists(KOK_DIZIN . '/' . LOGO_YOLU) ? LOGO_YOLU : 'assets/img/ikonlar/kask.svg' ?>">
    <link rel="stylesheet" href="assets/css/stil.css">
</head>
<body class="<?= h($govde_sinifi) ?>">
<?php if (giris_yapildi_mi()): ?>
<header class="ust-bar">
    <div class="kapsayici ust-bar-ic">
        <a class="logo" href="envanter.php">
            <?= logo_html() ?>
            <span>Halcyons <small>Ekipman Takip</small></span>
        </a>
        <nav class="ana-menu">
            <?php foreach (menu_baglantilari() as $adres => $etiket): ?>
                <a href="<?= $adres ?>" class="<?= $aktif_sayfa === $adres ? 'aktif' : '' ?>"><?= h($etiket) ?></a>
            <?php endforeach; ?>
        </nav>
        <div class="ust-kullanici">
            <span class="kullanici-adi">
                <?= h(aktif_kullanici()['ad_soyad']) ?>
                <?php
                if (aktif_kullanici()['ad_soyad'] !== (ROLLER[aktif_kullanici()['rol']] ?? '')) echo rol_rozeti(aktif_kullanici()['rol']); ?>
            </span>
            <a class="dugme dugme-saydam dugme-kucuk" href="cikis.php">Çıkış</a>
        </div>
    </div>
</header>
<?php endif; ?>
<main class="kapsayici">
    <?php mesajlari_goster(); ?>
    <?php
}

function sayfa_sonu(): void
{
    ?>
</main>
<footer class="alt-bilgi kapsayici">
    İzmir Ekonomi Üniversitesi · İnternet Programcılığı II · Halcyons Ekipman Takip Sistemi
</footer>
<script src="assets/js/uygulama.js"></script>
</body>
</html>
    <?php
}
