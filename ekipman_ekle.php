<?php

require_once __DIR__ . '/includes/baslat.php';
rol_gerekli('admin');

$eski = eski_girdiyi_al('ekle');
$secili_kategori = $eski['kategori'] ?? 'Kask';

sayfa_basi('Ekipman Ekle');
?>

<a href="envanter.php" class="geri-link">← Envantere dön</a>

<section class="kart form-karti">
    <h1>Yeni ekipman ekle</h1>
    <p class="soluk">Okulun sağladığı ekipmanlardan birini seç ve bilgilerini gir. Yeni ekipman depoda, <strong>Müsait</strong> olarak başlar.</p>

    <form method="post" action="islem.php" class="form" id="ekipman-formu"<?= html_dogrulama_niteligi() ?>>
        <?= csrf_alani() ?>
        <input type="hidden" name="islem" value="ekle">

        <fieldset class="tur-secimi">
            <legend>Ekipman türü *</legend>
            <?php foreach (KATEGORI_BEDENLERI as $kategori => $bedenler): ?>
                <label class="tur-karti">
                    <input type="radio" name="kategori" value="<?= h($kategori) ?>" required
                           data-bedenler="<?= h(json_encode($bedenler)) ?>"
                           <?= $secili_kategori === $kategori ? 'checked' : '' ?>>
                    <span class="tur-ic">
                        <?= ekipman_ikonu($kategori, 'tur-ikon') ?>
                        <span><?= h($kategori) ?></span>
                    </span>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <label>Ekipman adı / modeli *
            <input type="text" name="ad" required minlength="2" maxlength="80"
                   placeholder="örn. Riddell Speedflex Kask" value="<?= h($eski['ad'] ?? '') ?>">
        </label>

        <div class="yan-yana">
            <label>Beden *
                <select name="beden" id="beden-secimi" required data-secili="<?= h($eski['beden'] ?? '') ?>">
                    <?php foreach (KATEGORI_BEDENLERI[$secili_kategori] ?? [] as $beden): ?>
                        <option <?= ($eski['beden'] ?? '') === $beden ? 'selected' : '' ?>><?= h($beden) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Alım yılı *
                <input type="number" name="alim_yili" required min="<?= EN_ESKI_ALIM_YILI ?>" max="<?= date('Y') ?>" step="1"
                       value="<?= h($eski['alim_yili'] ?? date('Y')) ?>">
            </label>
        </div>

        <label>Notlar
            <textarea name="notlar" rows="3" maxlength="500" placeholder="İsteğe bağlı (renk, seri no, tedarikçi…)"><?= h($eski['notlar'] ?? '') ?></textarea>
        </label>

        <div class="form-alt">
            <a href="envanter.php" class="dugme dugme-cizgi">Vazgeç</a>
            <button type="submit" class="dugme dugme-ana">Ekipmanı ekle</button>
        </div>
    </form>
</section>

<?php sayfa_sonu(); ?>
