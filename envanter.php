<?php

require_once __DIR__ . '/includes/baslat.php';
giris_zorunlu();

$admin_mi   = rol_mu('admin');
$okuma      = ekipmanlari_oku();
$veri_hazir = $okuma['basarili'];
$ekipmanlar = $veri_hazir ? $okuma['veri']['ekipmanlar'] : [];

$sayilar = ['musait' => 0, 'zimmette' => 0, 'arizali' => 0];
$tur_sayilari = array_fill_keys(array_keys(KATEGORI_BEDENLERI), 0);
foreach ($ekipmanlar as $e) {
    if (isset($sayilar[$e['durum']])) {
        $sayilar[$e['durum']]++;
    }
    if (isset($tur_sayilari[$e['kategori']])) {
        $tur_sayilari[$e['kategori']]++;
    }
}

sayfa_basi('Envanter');
?>

<section class="karsilama">
    <div class="karsilama-metin">
        <p class="karsilama-ust">İzmir Ekonomi Halcyons</p>
        <h1>Ekipman Envanteri</h1>
        <p>Merhaba <?= h(aktif_kullanici()['ad_soyad']) ?>.
            <?= $admin_mi ? 'Ekipmanları buradan yönetebilirsin.' : 'Takımın ekipman durumunu buradan takip edebilirsin.' ?></p>
    </div>
    <div class="karsilama-turler">
        <?php foreach ($tur_sayilari as $kategori => $adet): ?>
            <div class="tur-sayac">
                <?= ekipman_ikonu($kategori, 'tur-sayac-ikon') ?>
                <strong><?= $adet ?></strong>
                <span><?= h($kategori) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php if (!$veri_hazir): ?>
    <div class="mesaj mesaj-hata">
        <p><strong>Veri dosyası okunamadı.</strong> <?= h($okuma['hata']) ?></p>
    </div>
<?php else: ?>

<section class="ozet">
    <div class="ozet-kart"><span><?= count($ekipmanlar) ?></span>Toplam ekipman</div>
    <div class="ozet-kart musait"><span><?= $sayilar['musait'] ?></span>Müsait</div>
    <div class="ozet-kart zimmette"><span><?= $sayilar['zimmette'] ?></span>Zimmette</div>
    <div class="ozet-kart arizali"><span><?= $sayilar['arizali'] ?></span>Arızalı</div>
</section>

<section class="kart">
    <div class="kart-baslik">
        <h2>Tüm ekipmanlar</h2>
        <?php if ($admin_mi): ?>
            <a href="ekipman_ekle.php" class="dugme dugme-ana">+ Yeni ekipman</a>
        <?php else: ?>
            <span class="rozet rozet-bilgi">Salt okuma</span>
        <?php endif; ?>
    </div>

    <?php if (count($ekipmanlar) === 0): ?>
        <div class="bos-durum">
            <?= ekipman_ikonu('Kask', 'bos-ikon') ?>
            <p>Henüz kayıt eklenmedi.</p>
            <?php if ($admin_mi): ?><a href="ekipman_ekle.php" class="dugme dugme-ana">İlk ekipmanı ekle</a><?php endif; ?>
        </div>
    <?php else: ?>

        <div class="filtreler" id="filtreler">
            <input type="search" id="f-arama" placeholder="Ekipman veya oyuncu ara…" aria-label="Ara">
            <select id="f-durum" aria-label="Durum">
                <option value="hepsi">Tüm durumlar</option>
                <?php foreach (DURUMLAR as $anahtar => $etiket): ?>
                    <option value="<?= h($anahtar) ?>"><?= h($etiket) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="f-kategori" aria-label="Tür">
                <option value="hepsi">Tüm türler</option>
                <?php foreach (array_keys(KATEGORI_BEDENLERI) as $kategori): ?>
                    <option value="<?= h($kategori) ?>"><?= h($kategori) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="f-siralama" aria-label="Sıralama">
                <option value="yeni">En yeni eklenen</option>
                <option value="eski">En eski eklenen</option>
                <option value="ad_az">Ada göre (A→Z)</option>
                <option value="ad_za">Ada göre (Z→A)</option>
                <option value="durum">Duruma göre</option>
            </select>
            <button type="button" id="f-sifirla" class="dugme dugme-cizgi">Sıfırla</button>
        </div>
        <p class="ipucu" id="filtre-bilgi">Filtre ve sıralama tercihin bu tarayıcıda saklanır.</p>

        <div class="tablo-kap">
            <table class="tablo" id="ekipman-tablosu">
                <thead>
                <tr>
                    <th>Ekipman</th><th>Tür</th><th>Beden</th><th>Durum</th><th>Kimde / Not</th>
                    <th class="sag"><?= $admin_mi ? 'İşlemler' : '' ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($ekipmanlar as $e): ?>
                    <tr data-id="<?= (int) $e['id'] ?>"
                        data-ad="<?= h($e['ad']) ?>"
                        data-durum="<?= h($e['durum']) ?>"
                        data-kategori="<?= h($e['kategori']) ?>"
                        data-arama="<?= h($e['ad'] . ' ' . $e['kategori'] . ' ' . $e['beden'] . ' ' . ($e['zimmet']['oyuncu_adi'] ?? '')) ?>">
                        <td>
                            <a class="ekipman-hucre" href="ekipman.php?id=<?= (int) $e['id'] ?>">
                                <span class="ikon-kutu"><?= ekipman_ikonu($e['kategori']) ?></span>
                                <span>
                                    <strong><?= h($e['ad']) ?></strong>
                                    <small class="soluk">#<?= (int) $e['id'] ?> · Alım <?= h($e['alim_yili']) ?></small>
                                </span>
                            </a>
                        </td>
                        <td><?= h($e['kategori']) ?></td>
                        <td><?= h($e['beden']) ?></td>
                        <td><?= durum_rozeti($e['durum']) ?></td>
                        <td>
                            <?php if ($e['durum'] === 'zimmette'): ?>
                                <?= h($e['zimmet']['oyuncu_adi']) ?> <span class="soluk">#<?= h($e['zimmet']['forma_no']) ?></span>
                            <?php elseif ($e['durum'] === 'arizali'): ?>
                                <span class="ariza-notu"><?= h($e['ariza']['aciklama']) ?></span>
                            <?php else: ?>
                                <span class="soluk">Depoda</span>
                            <?php endif; ?>
                        </td>
                        <td class="sag islemler">
                            <a class="dugme dugme-kucuk dugme-cizgi" href="ekipman.php?id=<?= (int) $e['id'] ?>"><?= $admin_mi ? 'Yönet' : 'Detay' ?></a>
                            <?php if ($admin_mi && $e['durum'] === 'zimmette'): ?>
                                <form method="post" action="islem.php">
                                    <?= csrf_alani() ?>
                                    <input type="hidden" name="islem" value="iade">
                                    <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                                    <button class="dugme dugme-kucuk dugme-ana">İade al</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($admin_mi): ?>
                                <form method="post" action="islem.php" data-onay="&quot;<?= h($e['ad']) ?>&quot; (#<?= (int) $e['id'] ?>) silinsin mi? Bu işlem geri alınamaz.">
                                    <?= csrf_alani() ?>
                                    <input type="hidden" name="islem" value="sil">
                                    <input type="hidden" name="id" value="<?= (int) $e['id'] ?>">
                                    <button class="dugme dugme-kucuk dugme-tehlike">Sil</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr id="filtre-bos" hidden>
                    <td colspan="6" class="bos-durum">Uygun kayıt bulunamadı. Filtreleri değiştir veya "Sıfırla"ya bas.</td>
                </tr>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php endif; ?>

<?php sayfa_sonu(); ?>
