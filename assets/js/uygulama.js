const TERCIH_ANAHTARI = 'halcyons_liste_tercihleri';
const VARSAYILAN_TERCIH = { arama: '', durum: 'hepsi', kategori: 'hepsi', siralama: 'yeni' };

function tercihiOku() {
    try {
        const ham = localStorage.getItem(TERCIH_ANAHTARI);
        return ham ? { ...VARSAYILAN_TERCIH, ...JSON.parse(ham) } : { ...VARSAYILAN_TERCIH };
    } catch (hata) {
        return { ...VARSAYILAN_TERCIH };
    }
}

function tercihiKaydet(tercih) {
    try {
        localStorage.setItem(TERCIH_ANAHTARI, JSON.stringify(tercih));
    } catch (hata) {

    }
}

function secenekVarMi(select, deger) {
    return Array.from(select.options).some((secenek) => secenek.value === deger);
}

const kucukHarf = (metin) => (metin || '').toLocaleLowerCase('tr');
const DURUM_SIRASI = { musait: 0, zimmette: 1, arizali: 2 };

document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('form[data-onay]').forEach((form) => {
        form.addEventListener('submit', (olay) => {
            if (!confirm(form.dataset.onay)) olay.preventDefault();
        });
    });

    function bedenleriDoldur(bedenSelect, bedenler) {
        const onceki = bedenSelect.value || bedenSelect.dataset.secili;
        bedenSelect.innerHTML = '';
        bedenler.forEach((beden) => bedenSelect.add(new Option(beden, beden, false, beden === onceki)));
    }

    const bedenSecimi = document.getElementById('beden-secimi');
    document.querySelectorAll('input[name="kategori"][data-bedenler]').forEach((radio) => {
        radio.addEventListener('change', () => bedenleriDoldur(bedenSecimi, JSON.parse(radio.dataset.bedenler)));
    });

    document.querySelectorAll('select.kategori-secimi').forEach((select) => {
        const bedenSelect = select.form.querySelector('select.beden-secimi');
        select.addEventListener('change', () => {
            bedenleriDoldur(bedenSelect, JSON.parse(select.selectedOptions[0].dataset.bedenler));
        });
    });

    const rolSecimi = document.getElementById('rol-secimi');
    if (rolSecimi) {
        const formaAlani = document.getElementById('forma-alani');
        const formaGoster = () => {
            const oyuncuMu = rolSecimi.value === 'oyuncu';
            formaAlani.hidden = !oyuncuMu;
            formaAlani.querySelector('input').required = oyuncuMu;
        };
        rolSecimi.addEventListener('change', formaGoster);
        formaGoster();
    }

    const tablo = document.getElementById('ekipman-tablosu');
    if (!tablo) return;

    const govde = tablo.tBodies[0];
    const satirlar = Array.from(govde.querySelectorAll('tr[data-id]'));
    const bosSatir = document.getElementById('filtre-bos');
    const bilgi = document.getElementById('filtre-bilgi');
    const alanlar = {
        arama: document.getElementById('f-arama'),
        durum: document.getElementById('f-durum'),
        kategori: document.getElementById('f-kategori'),
        siralama: document.getElementById('f-siralama'),
    };

    const kayitli = tercihiOku();
    alanlar.arama.value = kayitli.arama;
    ['durum', 'kategori', 'siralama'].forEach((ad) => {
        alanlar[ad].value = secenekVarMi(alanlar[ad], kayitli[ad]) ? kayitli[ad] : VARSAYILAN_TERCIH[ad];
    });

    function listeyiGuncelle() {
        const tercih = {
            arama: alanlar.arama.value.trim(),
            durum: alanlar.durum.value,
            kategori: alanlar.kategori.value,
            siralama: alanlar.siralama.value,
        };
        tercihiKaydet(tercih);

        const aranan = kucukHarf(tercih.arama);
        let gorunen = 0;

        satirlar.forEach((satir) => {
            const uygun =
                (tercih.durum === 'hepsi' || satir.dataset.durum === tercih.durum) &&
                (tercih.kategori === 'hepsi' || satir.dataset.kategori === tercih.kategori) &&
                (aranan === '' || kucukHarf(satir.dataset.arama).includes(aranan));
            satir.hidden = !uygun;
            if (uygun) gorunen++;
        });

        const sirali = [...satirlar].sort((a, b) => {
            const idFark = Number(a.dataset.id) - Number(b.dataset.id);
            switch (tercih.siralama) {
                case 'eski':  return idFark;
                case 'ad_az': return a.dataset.ad.localeCompare(b.dataset.ad, 'tr');
                case 'ad_za': return b.dataset.ad.localeCompare(a.dataset.ad, 'tr');
                case 'durum': return (DURUM_SIRASI[a.dataset.durum] - DURUM_SIRASI[b.dataset.durum]) || -idFark;
                default:      return -idFark;
            }
        });
        sirali.forEach((satir) => govde.insertBefore(satir, bosSatir));

        bosSatir.hidden = gorunen !== 0;

        const filtreliMi = tercih.arama || tercih.durum !== 'hepsi' || tercih.kategori !== 'hepsi';
        bilgi.textContent = filtreliMi
            ? `${satirlar.length} kayıttan ${gorunen} tanesi gösteriliyor · Tercihin bu tarayıcıda kayıtlı.`
            : 'Filtre ve sıralama tercihin bu tarayıcıda saklanır.';
    }

    alanlar.arama.addEventListener('input', listeyiGuncelle);
    ['durum', 'kategori', 'siralama'].forEach((ad) => alanlar[ad].addEventListener('change', listeyiGuncelle));

    document.getElementById('f-sifirla').addEventListener('click', () => {
        alanlar.arama.value = VARSAYILAN_TERCIH.arama;
        alanlar.durum.value = VARSAYILAN_TERCIH.durum;
        alanlar.kategori.value = VARSAYILAN_TERCIH.kategori;
        alanlar.siralama.value = VARSAYILAN_TERCIH.siralama;
        listeyiGuncelle();
    });

    listeyiGuncelle();
});
