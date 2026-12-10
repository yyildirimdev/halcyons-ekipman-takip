# Halcyons Ekipman Takip Sistemi

İzmir Ekonomi Üniversitesi · Meslek Yüksekokulu · **İnternet Programcılığı II (MBP281)** dönem projesi
Öğrenci: Yunus Emre Yıldırım

## Projenin amacı

İzmir Ekonomi Halcyons Amerikan futbolu takımının ekipman sorumlusu sisteme giriş yapar; okulun sağladığı kask, omuzluk, top ve chin pad'leri kaydeder, oyunculara zimmetler, iade alır ve arızaları takip eder. Koçlar envanteri görüntüler; oyuncular kendilerindeki ekipmanları görür ve arıza bildirir. Bugün kâğıtta veya akılda dağınık yapılan bu iş tek bir yerden, düzenli şekilde takip edilir.

## Roller

| Rol | Yapabildikleri |
|---|---|
| **Ekipman Sorumlusu (admin)** | Her şey: ekipman ekleme/düzenleme/silme, zimmet, iade, arıza, onarım, hesap açma ve silme |
| **Koç** | Tüm envanteri ve ekipman geçmişini görür (salt okuma) |
| **Oyuncu** | Tüm envanteri görür, "Bende Ne Var" sayfasında kendine zimmetli ekipmanları görür, **sadece kendindeki** ekipman için arıza bildirir |

Hesapları yalnızca admin açar (Kullanıcılar sayfası); ayrı bir üyelik ekranı yoktur. Yetki kontrolü sadece menüde değil, **sunucuda** da yapılır: koç veya oyuncu bir işlem isteğini elle gönderse bile `islem.php` "yetkiniz yok" der ve veri değişmez.

## Çalışan özellikler

| Özellik | Açıklama |
|---|---|
| **Envanter yönetimi (CRUD)** | Ekipman ekleme (ayrı sayfa, ikonlu tür seçimi), listeleme, güncelleme ve silme. Her kaydın benzersiz ve değişmeyen bir `id` değeri vardır (liste sırası kimlik olarak kullanılmaz; silinen id tekrar verilmez). |
| **Ekipman türleri** | Kask, Omuzluk (S–XXL), Top, Chin Pad (Standart). Tür–beden uyumu PHP'de kontrol edilir. |
| **Zimmet ve iade** | Müsait ekipman, kayıtlı oyunculardan biri seçilerek ve tarih girilerek zimmetlenir. İade alınınca tekrar müsait olur. |
| **Bende Ne Var** | Oyuncu kendine zimmetli ekipmanları ve açtığı arızaları görür. |
| **Hesap yönetimi** | Admin oyuncu/koç hesabı açar ve siler. Kullanıcı adı benzersiz, oyuncu forma numarası çakışmaz. |
| **Arıza takibi** | Arıza kaydı açılan ekipman “Arızalı” olur ve zimmetlenemez. Zimmetteyken arıza açılırsa zimmet otomatik biter. “Onarıldı” ile tekrar müsait olur. |
| **Geçmiş** | Her ekipmanın ekleme, güncelleme, zimmet, iade, arıza ve onarım kayıtları tarihli olarak tutulur. |
| **Giriş ve oturum** | `password_hash` ile saklanan parola, `password_verify` ile doğrulama, PHP `session` ile oturum ve çıkış. |
| **localStorage tercihi** | Listedeki arama, durum filtresi, kategori filtresi ve sıralama tercihi saklanır; sayfa açılınca otomatik uygulanır. |
| **Doğrulama ve mesajlar** | PHP tarafında zorunlu alan, veri tipi ve iş kuralı kontrolleri; başarı, hata ve boş durum mesajları. |

## Kurulum (XAMPP / MAMP)

1. Proje klasörünü (`halcyons-ekipman-takip`) web klasörüne kopyalayın:
   - **XAMPP (Windows):** `C:\xampp\htdocs\halcyons-ekipman-takip`
   - **MAMP (macOS):** `/Applications/MAMP/htdocs/halcyons-ekipman-takip`
2. XAMPP/MAMP kontrol panelinden **Apache**'yi başlatın (MySQL gerekmez).
3. Tarayıcıda açın:
   - XAMPP: <http://localhost/halcyons-ekipman-takip/>
   - MAMP (varsayılan port 8888): <http://localhost:8888/halcyons-ekipman-takip/>
4. Demo hesapla giriş yapın.

> PHP 7.4 veya üzeri gerekir (XAMPP/MAMP'ın güncel sürümleri PHP 8 ile gelir).
> macOS'ta kayıt yapılamıyorsa `data` klasörüne yazma izni verin: `chmod -R 775 data`

## Demo giriş bilgileri

| Rol | Kullanıcı adı | Parola |
|---|---|---|
| Ekipman Sorumlusu | `admin` | `Halcyons2026!` |
| Koç | `koc` | `Koc2026!` |
| Oyuncu (#55) | `oyuncu55` | `Oyuncu2026!` |
| Oyuncu (#91) | `oyuncu91` | `Oyuncu2026!` |

Bu hesaplar yalnızca bu projeye aittir; isimler sentetik deneme verisidir. Parola `data/kullanicilar.json` içinde düz metin olarak değil, **hash** olarak saklanır. Yeni parola hash'i üretmek için:

```bash
php araclar/parola_hash_olustur.php YeniParola123
```

## Klasör yapısı

```
halcyons-ekipman-takip/
├── index.php              → Giriş durumuna göre yönlendirir
├── giris.php              → Giriş formu, password_verify
├── cikis.php              → Oturumu kapatır
├── envanter.php           → Ana ekran (tüm roller): özet, filtre, liste
├── ekipman_ekle.php       → Yeni ekipman formu (admin)
├── ekipman.php            → Tek ekipman: zimmet, arıza, düzenleme, geçmiş, silme (role göre)
├── bende.php              → "Bende Ne Var" (oyuncu)
├── kullanicilar.php       → Hesap listesi ve yeni hesap formu (admin)
├── islem.php              → Ekipman verisini değiştiren TÜM işlemler (POST) + yetki tablosu
├── kullanici_islem.php    → Hesap ekleme/silme (POST, admin)
├── includes/              → (.htaccess ile webe kapalı)
│   ├── baslat.php         → Diğer include dosyalarını yükler
│   ├── ayarlar.php        → Dosya yolları, türler ve bedenleri, durumlar, roller
│   ├── json_islemleri.php → JSON okuma/yazma, yedekleme, id ile kayıt bulma
│   ├── oturum.php         → Session, giriş ve rol kontrolü, CSRF, mesajlar
│   ├── dogrulama.php      → Sunucu tarafı form doğrulama
│   └── sablon.php         → Sayfa üstü/altı, role göre menü, logo, ikonlar
├── data/                  → (.htaccess ile webe kapalı)
│   ├── ekipmanlar.json    → Ekipman kayıtları
│   └── kullanicilar.json  → Kullanıcı ve parola hash'i
├── assets/
│   ├── img/ikonlar/       → Kask, omuzluk, top, chin pad SVG ikonları
│   ├── img/logo.png       → Takım logosu (şeffaf PNG; silinirse "H" amblemi görünür)
│   ├── img/takim.jpg      → Giriş ekranı ve karşılama bandının arka plan fotoğrafı
│   ├── css/stil.css       → Turuncu tema
│   └── js/uygulama.js     → localStorage tercihi, filtre/sıralama, silme onayı
└── araclar/
    └── parola_hash_olustur.php → Komut satırı hash aracı
```

## JSON dosyaları ve veri modeli

Veriler **`data/`** klasöründedir. Okuma/yazmayı yalnızca PHP (`includes/json_islemleri.php`) yapar.

`data/ekipmanlar.json`:

```json
{
  "son_id": 5,
  "ekipmanlar": [
    {
      "id": 2,
      "ad": "Riddell Speedflex Kask",
      "kategori": "Kask",
      "beden": "M",
      "alim_yili": 2024,
      "notlar": "",
      "durum": "zimmette",
      "zimmet": { "oyuncu_id": 3, "oyuncu_adi": "Deneme Oyuncu A", "forma_no": 55, "tarih": "2026-12-08" },
      "ariza": null,
      "gecmis": [ { "tarih": "2026-12-08 19:30", "tur": "zimmet", "aciklama": "..." } ],
      "eklenme_tarihi": "2026-11-15 10:05",
      "guncellenme_tarihi": "2026-12-08 19:30"
    }
  ]
}
```

- `son_id`: Son verilen id. Yeni kayıtta 1 artar; silinen kaydın id'si tekrar kullanılmaz.
- `durum`: `musait`, `zimmette` veya `arizali`.
- `zimmet`: Sadece `zimmette` iken dolu, diğer durumlarda `null`. `oyuncu_id` kullanıcı kaydına bağlanır ("Bende Ne Var" bununla eşleşir).
- `ariza`: Sadece `arizali` iken dolu (`aciklama`, `bildiren`, `bildiren_id`, `tarih`). Eski arızalar `gecmis` içinde kalır.

`data/kullanicilar.json`:

```json
{
  "son_id": 4,
  "kullanicilar": [
    { "id": 3, "kullanici_adi": "oyuncu55", "ad_soyad": "Deneme Oyuncu A", "rol": "oyuncu",
      "forma_no": 55, "parola_hash": "$2y$10$...", "olusturma_tarihi": "2026-11-10 09:10" }
  ]
}
```

`rol`: `admin`, `koc` veya `oyuncu`. `forma_no` sadece oyuncularda dolu, diğerlerinde `null`.

### Bozuk veya eksik JSON koruması

- Dosya **bozuksa** (geçersiz JSON veya boş): hata mesajı gösterilir, hiçbir yazma işlemi yapılmaz, veri boş diziyle ezilmez.
- Dosya **silinmişse** ama `.bak` yedeği varsa: boş dosya oluşturulmaz, yedeğin nasıl geri yükleneceği söylenir.
- Her yazmadan önce son sağlam dosya `ekipmanlar.json.bak` olarak yedeklenir. Yazma önce geçici dosyaya yapılır, sonra tek adımda yerine taşınır.
- Dosya ve yedek hiç yoksa (ilk kurulum) boş yapıyla oluşturulur.

## Veri akışı (sunum özeti)

1. **Nereden gelir?** HTML formu → `POST` → `islem.php`
2. **Nerede kontrol edilir?**
   - `giris_zorunlu()`: giriş yoksa işlem yapılmaz; hesap silinmişse oturum kapanır (`includes/oturum.php`)
   - `rol_gerekli()` + `islem.php`'deki `$yetkiler` tablosu: bu rol bu işlemi yapabilir mi?
   - `csrf_gecerli_mi()`: form bu siteden mi geldi?
   - `ekipman_formunu_dogrula()` vb.: alan, tip ve aralık kontrolü (`includes/dogrulama.php`)
   - İş kuralları: arızalı zimmetlenemez, zimmetteki silinemez, olmayan id değiştirilemez, oyuncu sadece kendi ekipmanına arıza açar (`islem.php`)
3. **Nereye kaydedilir?** `ekipmanlari_kaydet()` → `data/ekipmanlar.json`, `kullanicilari_kaydet()` → `data/kullanicilar.json`
4. Mesaj oturuma yazılır ve kullanıcı sayfaya yönlendirilir (Post/Redirect/Get: yenileyince form tekrar gönderilmez).

## Güvenlik

- Parola yalnızca hash olarak saklanır (`password_hash` / `password_verify`). Yeni hesap açılırken de parola hash'lenerek kaydedilir.
- Rol bilgisi oturumdadır ve her istekte `kullanicilar.json`'dan tekrar doğrulanır; silinen hesap anında dışarı atılır.
- `data/`, `includes/` ve `araclar/` klasörleri `.htaccess` ile webden erişime kapalıdır. Test: <http://localhost/halcyons-ekipman-takip/data/kullanicilar.json> → **403 Forbidden**.
- Hem sayfalar hem `islem.php` sunucuda oturum kontrolü yapar. Çıkıştan sonra korunan sayfalar ve işlemler giriş sayfasına yönlendirir.
- Girişte `session_regenerate_id()` kullanılır; oturum çerezi `HttpOnly`.
- Formlarda CSRF anahtarı, ekrana basılan verilerde `htmlspecialchars` kullanılır.
- localStorage'da parola, hash veya oturum bilgisi **saklanmaz**.

## localStorage tercihi

- **Anahtar:** `halcyons_liste_tercihleri`
- **Değer örneği:** `{"arama":"","durum":"musait","kategori":"Kask","siralama":"ad_az"}`
- **Ne yapar:** Envanter listesindeki arama metni, durum filtresi, kategori filtresi ve sıralama seçimi her değişiklikte kaydedilir. Sayfa yenilendiğinde veya tarayıcı kapatılıp açıldığında okunur ve liste otomatik olarak aynı şekilde filtrelenip sıralanır.
- **Kontrol:** Tarayıcıda F12 → Application → Local Storage.

## Doğrulama ve mesajlar nasıl test edilir?

Tarayıcıdaki HTML kontrolleri (`required`, `min`, `max`) boş formu zaten engeller. PHP tarafındaki kontrolleri göstermek için adresin sonuna **`?sunucu_testi=1`** ekleyin. Örnek: `envanter.php?sunucu_testi=1`. Bu, formlardaki tarayıcı kontrolünü kapatır ve PHP hata mesajları görünür.

| Deneme | Beklenen mesaj |
|---|---|
| Ekipman adına sadece boşluk yazmak | Ekipman adı boş bırakılamaz. |
| Alım yılı `-5` veya `abc` | Alım yılı … arasında olmalıdır / tam sayı olmalıdır |
| Top için beden `L` | Top için geçerli bedenler: Standart. |
| Yeni hesapta forma no `-4` | Forma numarası 0 ile 99 arasında olmalıdır; negatif olamaz. |
| Var olan kullanıcı adı / forma no | … zaten kullanılıyor / … numaralı forma … oyuncuda kayıtlı. |
| Parola 8 karakterden kısa / tekrar farklı | Parola en az 8 karakter olmalıdır / … aynı değil. |
| Koç bir ekipmanı silmeye çalışır | Bu işlem için yetkiniz yok. |
| Oyuncu başkasının ekipmanına arıza açar | Sadece sana zimmetli ekipmanlar için arıza bildirebilirsin. |
| Zimmetli oyuncuyu silmek / kendi hesabını silmek | … zimmetli ekipman var / kendi hesabını silemezsin. |
| İleri tarihli zimmet | Zimmet tarihi bugünden ileri bir tarih olamaz. |
| Arızalı ekipmanı zimmetlemek | Arızalı ekipman zimmetlenemez. |
| Zimmetteki ekipmanı silmek | … oyuncuda. Silmeden önce iade alın. |
| Olmayan id (`ekipman.php?id=999`) | #999 numaralı ekipman bulunamadı. |
| Liste boş | Henüz kayıt eklenmedi |
| Filtre sonucu boş | Uygun kayıt bulunamadı |

**Aynı ad testi:** Örnek veride aynı adlı iki kask vardır (#1 ve #2). #2 düzenlendiğinde yalnızca #2 değişir, #1 korunur.

## Bilinen eksikler / sınırlar

- Tek kullanıcılı demo için tasarlandı; aynı anda çok kişinin yazması için dosya kilidi yalnızca yazma sırasında vardır.
- Herkese açık üyelik ekranı yoktur; hesapları admin açar. Hesap düzenleme ve parola sıfırlama ekranı yoktur (hesap silinip yeniden açılabilir).
- Oyuncunun adı sonradan değişirse eski zimmet kayıtlarında zimmet anındaki ad görünür.
- Her kayıt tek bir fiziksel ekipmanı temsil eder (adet/stok sayısı tutulmaz), çünkü zimmet ve arıza tek parça üzerinden takip edilir.
- Ekipman görselleri çizilmiş tür ikonlarıdır; ekipman başına fotoğraf yükleme yoktur.
- Logo koyu zemin için hazırlanmıştır (başı beyaz); açık renkli zeminde kullanılmaz.
- Filtreleme tarayıcıda (JavaScript) yapılır; JavaScript kapalıysa tüm liste gösterilir.
- `.htaccess` Apache içindir. PHP'nin dahili sunucusunda (`php -S`) bu koruma çalışmaz; sunumda XAMPP/MAMP kullanın.
