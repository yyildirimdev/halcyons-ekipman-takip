<?php

if (session_status() === PHP_SESSION_NONE) {
    session_name('HALCYONS_OTURUM');
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function giris_yapildi_mi(): bool
{
    return isset($_SESSION['kullanici']);
}

function aktif_kullanici(): array
{
    return $_SESSION['kullanici'] ?? [];
}

function rol_mu(string ...$roller): bool
{
    return in_array(aktif_kullanici()['rol'] ?? '', $roller, true);
}

function giris_zorunlu(): void
{
    if (!giris_yapildi_mi()) {
        mesaj_ekle('hata', 'Bu işlem için önce giriş yapmalısınız.');
        yonlendir('giris.php');
    }

    $okuma = kullanicilari_oku();
    if ($okuma['basarili']) {
        $index = kullanici_indexini_bul($okuma['veri']['kullanicilar'], (int) aktif_kullanici()['id']);
        if ($index === -1) {
            $_SESSION = [];
            mesaj_ekle('hata', 'Hesabınız artık mevcut değil. Ekipman sorumlusuyla görüşün.');
            yonlendir('giris.php');
        }
        $guncel = $okuma['veri']['kullanicilar'][$index];
        $_SESSION['kullanici']['rol'] = $guncel['rol'];
        $_SESSION['kullanici']['ad_soyad'] = $guncel['ad_soyad'];
    }

    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Pragma: no-cache');
}

function rol_gerekli(string ...$roller): void
{
    giris_zorunlu();
    if (!rol_mu(...$roller)) {
        mesaj_ekle('hata', 'Bu işlem için yetkiniz yok. Sadece şu roller yapabilir: '
            . implode(', ', array_map(fn($r) => ROLLER[$r], $roller)) . '.');
        yonlendir('envanter.php');
    }
}

function yonlendir(string $adres): void
{
    header('Location: ' . $adres);
    exit;
}

function csrf_anahtari(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_alani(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_anahtari() . '">';
}

function csrf_gecerli_mi(): bool
{
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string) $_POST['csrf']);
}

function mesaj_ekle(string $tur, string $metin, array $detaylar = []): void
{
    $_SESSION['mesajlar'][] = ['tur' => $tur, 'metin' => $metin, 'detaylar' => $detaylar];
}

function mesajlari_al(): array
{
    $mesajlar = $_SESSION['mesajlar'] ?? [];
    unset($_SESSION['mesajlar']);
    return $mesajlar;
}

function eski_girdiyi_kaydet(string $form, array $girdi): void
{
    unset($girdi['csrf'], $girdi['parola'], $girdi['parola_tekrar']);
    $_SESSION['eski_girdi'][$form] = $girdi;
}

function eski_girdiyi_al(string $form): array
{
    $girdi = $_SESSION['eski_girdi'][$form] ?? [];
    unset($_SESSION['eski_girdi'][$form]);
    return $girdi;
}
