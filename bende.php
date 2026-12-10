<?php

require_once __DIR__ . '/includes/baslat.php';
rol_gerekli('oyuncu');

$benim_id = (int) aktif_kullanici()['id'];
$okuma = ekipmanlari_oku();

$bende = [];
$bildirdiklerim = [];
foreach ($okuma['veri']['ekipmanlar'] ?? [] as $e) {
    if ($e['durum'] === 'zimmette' && (int) $e['zimmet']['oyuncu_id'] === $benim_id) {
        $bende[] = $e;
    }
    if ($e['durum'] === 'arizali' && (int) ($e['ariza']['bildiren_id'] ?? 0) === $benim_id) {
        $bildirdiklerim[] = $e;
    }
}

$eski_ariza = eski_girdiyi_al('ariza');

sayfa_basi('Bende Ne Var');
?>

<section class="karsilama kucuk-karsilama">
    <div class="karsilama-metin">
        <p class="karsilama-ust">Oyuncu paneli</p>
        <h1>Bende ne var?</h1>
        <p>Sana zimmetli ekipmanlar aşağıda. Bir sorun olursa arıza bildir, sonra ekipmanı ekipman sorumlusuna teslim et.</p>
    </div>
    <div class="karsilama-sayi">
        <strong><?= count($bende) ?></strong>
        <span>ekipman sende</span>
    </div>
</section>

<?php if (!$okuma['basarili']): ?>
    <div class="mesaj mesaj-hata"><p><?= h($okuma['hata']) ?></p></div>
<?php else: ?>

<?php if (!$bende): ?>
    <section class="kart">
        <div class="bos-durum">
            <?= ekipman_ikonu('Kask', 'bos-ikon') ?>
            <p>Şu an sana zimmetli bir ekipman yok.</p>
            <a href="envanter.php" class="dugme dugme-cizgi">Tüm envantere bak</a>
        </div>
    </section>
<?php else: ?>
    <section class="ekipman-kartlari">
        <?php foreach ($bende as $e): ?>
            <article class="kart ekipman-karti">
                <div class="ekipman-karti-ust">
                    <span class="ikon-kutu buyuk"><?= ekipman_ikonu($e['kategori']) ?></span>
                    <div>
                        <h2><?= h($e['ad']) ?></h2>
                        <p class="soluk"><?= h($e['kategori']) ?> · Beden <?= h($e['beden']) ?> · #<?= (int) $e['id'] ?></p>
                    </div>
                </div>
                <p class="kucuk">Zimmet tarihi: <strong><?= h($e['zimmet']['tarih']) ?></strong></p>

                <details class="ariza-ac" <?= ($eski_ariza['id'] ?? '') == $e['id'] ? 'open' : '' ?>>
                    <summary>Arıza bildir</summary>
                    <form method="post" action="islem.php" class="form"<?= html_dogrulama_niteligi() ?>>
                        <?= csrf_alani() ?>
                        <input type="hidden" name="islem" value="ariza_bildir">
                        <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                        <input type="hidden" name="donus" value="bende">
                        <textarea name="ariza_aciklamasi" rows="2" required minlength="5" maxlength="300"
                                  placeholder="Ne oldu? örn. Kayış koptu"><?= ($eski_ariza['id'] ?? '') == $e['id'] ? h($eski_ariza['ariza_aciklamasi'] ?? '') : '' ?></textarea>
                        <button class="dugme dugme-tehlike-dolu">Bildir</button>
                    </form>
                </details>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<section class="kart">
    <h2>Bildirdiğim açık arızalar</h2>
    <?php if (!$bildirdiklerim): ?>
        <p class="bos-durum">Açık arıza bildirimin yok.</p>
    <?php else: ?>
        <ul class="gecmis">
            <?php foreach ($bildirdiklerim as $e): ?>
                <li class="gecmis-ariza">
                    <span class="gecmis-tur"><?= h($e['kategori']) ?></span>
                    <span><strong><?= h($e['ad']) ?>:</strong> <?= h($e['ariza']['aciklama']) ?></span>
                    <time class="soluk"><?= h($e['ariza']['tarih']) ?></time>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php endif; ?>
<?php sayfa_sonu(); ?>
