<?php

require_once __DIR__ . '/includes/baslat.php';

if (giris_yapildi_mi()) {
    yonlendir(rol_mu('oyuncu') ? 'bende.php' : 'envanter.php');
}

$kullanici_adi = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kullanici_adi = metni_temizle($_POST['kullanici_adi'] ?? '');
    $parola        = is_string($_POST['parola'] ?? null) ? $_POST['parola'] : '';

    if (!csrf_gecerli_mi()) {
        mesaj_ekle('hata', 'Oturum süresi dolmuş olabilir. Sayfayı yenileyip tekrar deneyin.');
    } elseif ($kullanici_adi === '' || $parola === '') {
        mesaj_ekle('hata', 'Kullanıcı adı ve parola boş bırakılamaz.');
    } else {
        $okuma = kullanicilari_oku();
        if (!$okuma['basarili']) {
            mesaj_ekle('hata', $okuma['hata']);
        } else {
            $bulunan = null;
            foreach ($okuma['veri']['kullanicilar'] ?? [] as $kullanici) {
                if ($kullanici['kullanici_adi'] === $kullanici_adi) {
                    $bulunan = $kullanici;
                    break;
                }
            }

            if ($bulunan && password_verify($parola, $bulunan['parola_hash'])) {
                session_regenerate_id(true);

                $_SESSION['kullanici'] = [
                    'id'            => $bulunan['id'],
                    'kullanici_adi' => $bulunan['kullanici_adi'],
                    'ad_soyad'      => $bulunan['ad_soyad'],
                    'rol'           => $bulunan['rol'],
                ];
                mesaj_ekle('basari', 'Hoş geldin, ' . $bulunan['ad_soyad'] . '!');

                yonlendir($bulunan['rol'] === 'oyuncu' ? 'bende.php' : 'envanter.php');
            }

            mesaj_ekle('hata', 'Kullanıcı adı veya parola hatalı.');
        }
    }
}

sayfa_basi('Giriş', 'giris-sayfasi');
?>
<section class="giris-duzen">
    <div class="giris-panel">
        <?= logo_html('buyuk') ?>
        <h1>Halcyons<br>Ekipman Takip</h1>
        <p>İzmir Ekonomi Üniversitesi Amerikan Futbolu Takımı</p>
        <div class="giris-ikonlar">
            <?php foreach (array_keys(KATEGORI_BEDENLERI) as $kategori): ?>
                <?= ekipman_ikonu($kategori, 'giris-ikon') ?>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="giris-form-alani">
        <h2>Giriş yap</h2>
        <p class="soluk">Hesabın yoksa ekipman sorumlusundan iste.</p>
        <form method="post" action="giris.php" class="form"<?= html_dogrulama_niteligi() ?>>
            <?= csrf_alani() ?>
            <label>Kullanıcı adı
                <input type="text" name="kullanici_adi" value="<?= h($kullanici_adi) ?>" required autofocus autocomplete="username">
            </label>
            <label>Parola
                <input type="password" name="parola" required autocomplete="current-password">
            </label>
            <button type="submit" class="dugme dugme-ana tam-genislik">Giriş yap</button>
        </form>

        <details class="demo-hesaplar">
            <summary>Demo hesaplar</summary>
            <table>
                <tr><td>Ekipman sorumlusu</td><td><code>admin</code></td><td><code>Halcyons2026!</code></td></tr>
                <tr><td>Koç</td><td><code>koc</code></td><td><code>Koc2026!</code></td></tr>
                <tr><td>Oyuncu</td><td><code>oyuncu55</code></td><td><code>Oyuncu2026!</code></td></tr>
            </table>
        </details>
    </div>
</section>
<?php sayfa_sonu(); ?>
