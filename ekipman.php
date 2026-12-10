<?php

require_once __DIR__ . '/includes/baslat.php';
giris_zorunlu();

$admin_mi = rol_mu('admin');

$id = id_dogrula($_GET['id'] ?? '');
if ($id === null) {
    mesaj_ekle('hata', 'Geçersiz ekipman kimliği.');
    yonlendir('envanter.php');
}

$okuma = ekipmanlari_oku();
if (!$okuma['basarili']) {
    mesaj_ekle('hata', $okuma['hata']);
    yonlendir('envanter.php');
}

$index = ekipman_indexini_bul($okuma['veri']['ekipmanlar'], $id);
if ($index === -1) {
    mesaj_ekle('hata', '#' . $id . ' numaralı ekipman bulunamadı (silinmiş olabilir).');
    yonlendir('envanter.php');
}
$e = $okuma['veri']['ekipmanlar'][$index];

$bana_zimmetli = rol_mu('oyuncu') && $e['durum'] === 'zimmette'
    && (int) $e['zimmet']['oyuncu_id'] === (int) aktif_kullanici()['id'];

$oyuncular = [];
if ($admin_mi) {
    $k_okuma = kullanicilari_oku();
    foreach ($k_okuma['veri']['kullanicilar'] ?? [] as $k) {
        if ($k['rol'] === 'oyuncu') {
            $oyuncular[] = $k;
        }
    }
    usort($oyuncular, fn($a, $b) => $a['forma_no'] <=> $b['forma_no']);
}

$eski_guncelle = eski_girdiyi_al('guncelle');
$eski_zimmet   = eski_girdiyi_al('zimmet');
$eski_ariza    = eski_girdiyi_al('ariza');

$deger = fn(string $alan) => $eski_guncelle[$alan] ?? $e[$alan];
$duzenle_kategori = $deger('kategori');

$gecmis_etiketleri = [
    'ekleme' => 'Eklendi', 'guncelleme' => 'Güncellendi', 'zimmet' => 'Zimmet',
    'iade' => 'İade', 'ariza' => 'Arıza', 'onarim' => 'Onarım',
];

sayfa_basi($e['ad']);
$nv = html_dogrulama_niteligi();
?>

<a href="<?= rol_mu('oyuncu') ? 'bende.php' : 'envanter.php' ?>" class="geri-link">← Geri dön</a>

<section class="kart ekipman-ust">
    <div class="ekipman-ust-ikon"><?= ekipman_ikonu($e['kategori'], 'buyuk-ikon') ?></div>
    <div class="ekipman-ust-bilgi">
        <p class="soluk">#<?= (int) $e['id'] ?> · <?= h($e['kategori']) ?> · Beden <?= h($e['beden']) ?> · Alım <?= h($e['alim_yili']) ?></p>
        <h1><?= h($e['ad']) ?></h1>
        <?php if ($e['notlar'] !== ''): ?><p><?= nl2br(h($e['notlar'])) ?></p><?php endif; ?>
        <p class="soluk kucuk">Eklendi: <?= h($e['eklenme_tarihi']) ?> · Son güncelleme: <?= h($e['guncellenme_tarihi']) ?></p>
    </div>
    <div><?= durum_rozeti($e['durum']) ?></div>
</section>

<?php if ($admin_mi): ?>
<div class="iki-sutun">
    <section class="kart" id="zimmet">
        <h2>Zimmet</h2>
        <?php if ($e['durum'] === 'zimmette'): ?>
            <p><strong><?= h($e['zimmet']['oyuncu_adi']) ?></strong> (#<?= h($e['zimmet']['forma_no']) ?>)
                · <?= h($e['zimmet']['tarih']) ?> tarihinden beri</p>
            <form method="post" action="islem.php">
                <?= csrf_alani() ?>
                <input type="hidden" name="islem" value="iade">
                <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                <input type="hidden" name="donus" value="detay">
                <button class="dugme dugme-ana">İade al, depoya çek</button>
            </form>
        <?php elseif ($e['durum'] === 'arizali'): ?>
            <p class="uyari-metin">Arızalı ekipman zimmetlenemez. Önce arızayı kapatın.</p>
        <?php elseif (!$oyuncular): ?>
            <p class="soluk">Zimmetlemek için önce <a href="kullanicilar.php">Kullanıcılar</a> sayfasından oyuncu hesabı açın.</p>
        <?php else: ?>
            <form method="post" action="islem.php" class="form"<?= $nv ?>>
                <?= csrf_alani() ?>
                <input type="hidden" name="islem" value="zimmetle">
                <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                <input type="hidden" name="donus" value="detay">
                <label>Oyuncu *
                    <select name="oyuncu_id" required>
                        <option value="">Oyuncu seçin…</option>
                        <?php foreach ($oyuncular as $o): ?>
                            <option value="<?= (int) $o['id'] ?>" <?= ($eski_zimmet['oyuncu_id'] ?? '') == $o['id'] ? 'selected' : '' ?>>
                                #<?= h($o['forma_no']) ?> — <?= h($o['ad_soyad']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>Zimmet tarihi *
                    <input type="date" name="zimmet_tarihi" required max="<?= date('Y-m-d') ?>" value="<?= h($eski_zimmet['zimmet_tarihi'] ?? date('Y-m-d')) ?>">
                </label>
                <button class="dugme dugme-ana">Zimmetle</button>
            </form>
        <?php endif; ?>
    </section>

    <section class="kart" id="ariza">
        <h2>Arıza</h2>
        <?php if ($e['durum'] === 'arizali'): ?>
            <div class="ariza-kutu">
                <p><strong>Açık arıza:</strong> <?= h($e['ariza']['aciklama']) ?></p>
                <p class="soluk kucuk">Bildiren: <?= h($e['ariza']['bildiren']) ?> · <?= h($e['ariza']['tarih']) ?></p>
            </div>
            <form method="post" action="islem.php" class="form"<?= $nv ?>>
                <?= csrf_alani() ?>
                <input type="hidden" name="islem" value="onarildi">
                <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                <input type="hidden" name="donus" value="detay">
                <label>Onarım notu
                    <input type="text" name="onarim_notu" maxlength="300" placeholder="İsteğe bağlı (örn. vizör değiştirildi)">
                </label>
                <button class="dugme dugme-ana">Onarıldı, müsait yap</button>
            </form>
        <?php else: ?>
            <form method="post" action="islem.php" class="form"<?= $nv ?>>
                <?= csrf_alani() ?>
                <input type="hidden" name="islem" value="ariza_bildir">
                <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                <input type="hidden" name="donus" value="detay">
                <label>Arıza açıklaması *
                    <textarea name="ariza_aciklamasi" rows="2" required minlength="5" maxlength="300" placeholder="örn. Yüz maskesi çatlak"><?= h($eski_ariza['ariza_aciklamasi'] ?? '') ?></textarea>
                </label>
                <label>Bildiren
                    <input type="text" name="bildiren" maxlength="60"
                           placeholder="<?= h($e['zimmet']['oyuncu_adi'] ?? 'Boş bırakılırsa senin adın yazılır') ?>"
                           value="<?= h($eski_ariza['bildiren'] ?? '') ?>">
                </label>
                <?php if ($e['durum'] === 'zimmette'): ?>
                    <p class="ipucu">Arıza açılınca zimmet otomatik sona erer, ekipman depoya alınır.</p>
                <?php endif; ?>
                <button class="dugme dugme-tehlike-dolu">Arıza kaydı aç</button>
            </form>
        <?php endif; ?>
    </section>
</div>

<section class="kart" id="duzenle">
    <h2>Bilgileri düzenle</h2>
    <form method="post" action="islem.php" class="form izgara"<?= $nv ?>>
        <?= csrf_alani() ?>
        <input type="hidden" name="islem" value="guncelle">
        <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">

        <label class="genis">Ekipman adı *
            <input type="text" name="ad" required minlength="2" maxlength="80" value="<?= h($deger('ad')) ?>">
        </label>
        <label>Tür *
            <select name="kategori" required class="kategori-secimi">
                <?php foreach (KATEGORI_BEDENLERI as $kategori => $bedenler): ?>
                    <option data-bedenler="<?= h(json_encode($bedenler)) ?>" <?= $duzenle_kategori === $kategori ? 'selected' : '' ?>><?= h($kategori) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Beden *
            <select name="beden" required class="beden-secimi" data-secili="<?= h($deger('beden')) ?>">
                <?php foreach (KATEGORI_BEDENLERI[$duzenle_kategori] ?? [] as $beden): ?>
                    <option <?= $deger('beden') === $beden ? 'selected' : '' ?>><?= h($beden) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Alım yılı *
            <input type="number" name="alim_yili" required min="<?= EN_ESKI_ALIM_YILI ?>" max="<?= date('Y') ?>" step="1" value="<?= h($deger('alim_yili')) ?>">
        </label>
        <label class="genis">Notlar
            <textarea name="notlar" rows="2" maxlength="500"><?= h($deger('notlar')) ?></textarea>
        </label>
        <div class="genis">
            <button class="dugme dugme-ana">Değişiklikleri kaydet</button>
        </div>
    </form>
</section>

<?php else: ?>
<section class="kart">
    <h2>Durum</h2>
    <?php if ($e['durum'] === 'zimmette'): ?>
        <p><?= $bana_zimmetli ? '<strong>Bu ekipman sende.</strong>' : 'Zimmetli: <strong>' . h($e['zimmet']['oyuncu_adi']) . '</strong> (#' . h($e['zimmet']['forma_no']) . ')' ?>
            · <?= h($e['zimmet']['tarih']) ?> tarihinden beri</p>
    <?php elseif ($e['durum'] === 'arizali'): ?>
        <div class="ariza-kutu">
            <p><strong>Açık arıza:</strong> <?= h($e['ariza']['aciklama']) ?></p>
            <p class="soluk kucuk">Bildiren: <?= h($e['ariza']['bildiren']) ?> · <?= h($e['ariza']['tarih']) ?></p>
        </div>
    <?php else: ?>
        <p>Ekipman depoda ve müsait.</p>
    <?php endif; ?>

    <?php if ($bana_zimmetli): ?>
        <form method="post" action="islem.php" class="form"<?= $nv ?>>
            <?= csrf_alani() ?>
            <input type="hidden" name="islem" value="ariza_bildir">
            <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
            <input type="hidden" name="donus" value="bende">
            <label>Arıza bildir — ne oldu? *
                <textarea name="ariza_aciklamasi" rows="2" required minlength="5" maxlength="300" placeholder="örn. Kaskın çene kayışı koptu"><?= h($eski_ariza['ariza_aciklamasi'] ?? '') ?></textarea>
            </label>
            <button class="dugme dugme-tehlike-dolu">Arıza bildir</button>
        </form>
    <?php endif; ?>
</section>
<?php endif; ?>

<section class="kart">
    <h2>Geçmiş</h2>
    <?php if (empty($e['gecmis'])): ?>
        <p class="bos-durum">Henüz kayıt eklenmedi.</p>
    <?php else: ?>
        <ul class="gecmis">
            <?php foreach (array_reverse($e['gecmis']) as $satir): ?>
                <li class="gecmis-<?= h($satir['tur']) ?>">
                    <span class="gecmis-tur"><?= h($gecmis_etiketleri[$satir['tur']] ?? $satir['tur']) ?></span>
                    <span><?= h($satir['aciklama']) ?></span>
                    <time class="soluk"><?= h($satir['tarih']) ?></time>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php if ($admin_mi): ?>
<section class="kart tehlike-alani">
    <div>
        <h2>Ekipmanı sil</h2>
        <p class="soluk">Kayıt kalıcı olarak silinir. Zimmetteki ekipman silinemez.</p>
    </div>
    <form method="post" action="islem.php" data-onay="&quot;<?= h($e['ad']) ?>&quot; (#<?= (int) $e['id'] ?>) silinsin mi? Bu işlem geri alınamaz.">
        <?= csrf_alani() ?>
        <input type="hidden" name="islem" value="sil">
        <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
        <input type="hidden" name="donus" value="detay">
        <button class="dugme dugme-tehlike-dolu">Sil</button>
    </form>
</section>
<?php endif; ?>

<?php sayfa_sonu(); ?>
