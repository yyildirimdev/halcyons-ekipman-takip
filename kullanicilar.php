<?php

require_once __DIR__ . '/includes/baslat.php';
rol_gerekli('admin');

$okuma = kullanicilari_oku();
$kullanicilar = $okuma['basarili'] ? $okuma['veri']['kullanicilar'] : [];

$zimmet_sayilari = [];
$ekipman_okuma = ekipmanlari_oku();
if ($ekipman_okuma['basarili']) {
    foreach ($ekipman_okuma['veri']['ekipmanlar'] as $e) {
        if ($e['durum'] === 'zimmette') {
            $oid = (int) $e['zimmet']['oyuncu_id'];
            $zimmet_sayilari[$oid] = ($zimmet_sayilari[$oid] ?? 0) + 1;
        }
    }
}

usort($kullanicilar, function ($a, $b) {
    $sira = array_flip(array_keys(ROLLER));
    return [$sira[$a['rol']], $a['ad_soyad']] <=> [$sira[$b['rol']], $b['ad_soyad']];
});

$eski = eski_girdiyi_al('kullanici');

sayfa_basi('Kullanıcılar');
?>

<section class="sayfa-baslik">
    <div>
        <h1>Kullanıcılar</h1>
        <p class="soluk">Oyuncu ve koç hesaplarını buradan açarsın. Koçlar envanteri görür; oyuncular kendi ekipmanlarını görür ve arıza bildirir.</p>
    </div>
</section>

<?php if (!$okuma['basarili']): ?>
    <div class="mesaj mesaj-hata"><p><?= h($okuma['hata']) ?></p></div>
<?php else: ?>

<div class="iki-sutun genis-sol">
    <section class="kart">
        <h2>Hesaplar <span class="soluk">(<?= count($kullanicilar) ?>)</span></h2>
        <?php if (!$kullanicilar): ?>
            <p class="bos-durum">Henüz kayıt eklenmedi.</p>
        <?php else: ?>
            <div class="tablo-kap">
                <table class="tablo">
                    <thead><tr><th>Ad soyad</th><th>Kullanıcı adı</th><th>Rol</th><th>Forma</th><th class="sag">İşlem</th></tr></thead>
                    <tbody>
                    <?php foreach ($kullanicilar as $k): ?>
                        <tr>
                            <td><strong><?= h($k['ad_soyad']) ?></strong>
                                <?php if ($k['rol'] === 'oyuncu' && !empty($zimmet_sayilari[$k['id']])): ?>
                                    <small class="soluk"><?= $zimmet_sayilari[$k['id']] ?> ekipman zimmetli</small>
                                <?php endif; ?>
                            </td>
                            <td><code><?= h($k['kullanici_adi']) ?></code></td>
                            <td><?= rol_rozeti($k['rol']) ?></td>
                            <td><?= $k['forma_no'] !== null ? '#' . h($k['forma_no']) : '<span class="soluk">—</span>' ?></td>
                            <td class="sag">
                                <?php if ((int) $k['id'] === (int) aktif_kullanici()['id']): ?>
                                    <span class="soluk kucuk">Sensin</span>
                                <?php else: ?>
                                    <form method="post" action="kullanici_islem.php" data-onay="<?= h($k['ad_soyad']) ?> hesabı silinsin mi? Bu kişi artık giriş yapamaz.">
                                        <?= csrf_alani() ?>
                                        <input type="hidden" name="islem" value="sil">
                                        <input type="hidden" name="id" value="<?= (int) $k['id'] ?>">
                                        <button class="dugme dugme-kucuk dugme-tehlike">Sil</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="kart vurgulu" id="yeni-hesap">
        <h2>Yeni hesap aç</h2>
        <form method="post" action="kullanici_islem.php" class="form"<?= html_dogrulama_niteligi() ?>>
            <?= csrf_alani() ?>
            <input type="hidden" name="islem" value="ekle">

            <label>Ad soyad *
                <input type="text" name="ad_soyad" required minlength="3" maxlength="60" value="<?= h($eski['ad_soyad'] ?? '') ?>">
            </label>
            <label>Kullanıcı adı *
                <input type="text" name="kullanici_adi" required pattern="[a-z0-9._]{3,20}" maxlength="20"
                       placeholder="örn. mehmet.k" value="<?= h($eski['kullanici_adi'] ?? '') ?>">
            </label>
            <div class="yan-yana">
                <label>Rol *
                    <select name="rol" id="rol-secimi" required>
                        <?php foreach (ROLLER as $anahtar => $etiket): ?>
                            <option value="<?= h($anahtar) ?>" <?= ($eski['rol'] ?? 'oyuncu') === $anahtar ? 'selected' : '' ?>><?= h($etiket) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label id="forma-alani">Forma no *
                    <input type="number" name="forma_no" min="0" max="99" step="1" value="<?= h($eski['forma_no'] ?? '') ?>">
                </label>
            </div>
            <label>Parola * <small class="soluk">(en az <?= EN_KISA_PAROLA ?> karakter)</small>
                <input type="password" name="parola" required minlength="<?= EN_KISA_PAROLA ?>" autocomplete="new-password">
            </label>
            <label>Parola tekrar *
                <input type="password" name="parola_tekrar" required minlength="<?= EN_KISA_PAROLA ?>" autocomplete="new-password">
            </label>
            <button class="dugme dugme-ana tam-genislik">Hesabı oluştur</button>
            <p class="ipucu">Parola JSON dosyasına düz metin olarak değil, <code>password_hash()</code> ile hash'lenerek kaydedilir.</p>
        </form>
    </section>
</div>

<?php endif; ?>
<?php sayfa_sonu(); ?>
