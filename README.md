<div align="center">

  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" alt="Eken Logo" width="200" />

  # EKEN Portal
  
  ### 🚀 Kişisel Finans & Yaşam Yönetim Sistemi

  [![PHP Version](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)
  [![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
  [![Filament](https://img.shields.io/badge/Filament-3-F28D1E?style=for-the-badge&logo=filament&logoColor=white)](https://filamentphp.com)
  [![License](https://img.shields.io/badge/license-MIT-green?style=for-the-badge)](LICENSE)

  <p>
    <b>Eken</b>, kişisel finansal hedeflerinizi, günlük planlarınızı ve borç-alacak durumunuzu tek bir yerden yönetmenizi sağlayan<br>
    modern, estetik ve güçlü bir web portalıdır.
  </p>

</div>

---

## 🔥 Özellikler

### 💰 Finansal Yönetim
- **Gelir & Gider Takibi:** Harcamalarınızı kategorize edin, nakit akışınızı kontrol altında tutun.
- **Detaylı Analiz:** Dashboard üzerindeki grafikler ve özet kartlar ile finansal sağlığınızı anlık görüntüleyin.

### 💳 Borç & Taksit Takibi
- **Borç/Alacak Yönetimi:** Kimde ne kadar alacağınız var veya kime ne kadar borcunuz var, hepsini kaydedin.
- **Taksit Sihirbazı:** Taksitli alışverişlerinizi girin, kalan borcunuzu ve ödeme planınızı otomatik takip edin.

### 📅 Planlama & Hatırlatıcılar
- **Verimlilik Odaklı Planlar:** Hedeflerinizi belirleyin, durumlarını güncelleyin (Bekliyor, Devam Ediyor, Tamamlandı).
- **Akıllı Hatırlatıcılar:** Önemli tarihleri asla kaçırmayın.

---

## 🛠️ Teknolojiler

Bu proje, modern web geliştirme standartlarına uygun olarak en güncel teknolojilerle geliştirilmiştir:

- **Back-End:** [Laravel 11](https://laravel.com)
- **Admin Panel & UI:** [Filament 3](https://filamentphp.com)
- **Veritabanı:** SQLite / MySQL uyumlu

---

## 📸 Ekran Görüntüleri

| Dashboard | Gelir/Gider |
|-----------|-------------|
| ![Dashboard](https://placehold.co/600x400/1a1a1a/FFF?text=Dashboard+Preview) | ![Transactions](https://placehold.co/600x400/1a1a1a/FFF?text=Transactions+Preview) |

---

## 🚀 Kurulum

Projeyi yerel makinenizde çalıştırmak için aşağıdaki adımları izleyin:

1. **Repoyu Klonlayın**
   ```bash
   git clone https://github.com/seken59/Eken.git
   cd Eken
   ```

2. **Bağımlılıkları Yükleyin**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Çevresel Değişkenleri Ayarlayın**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Veritabanını Hazırlayın**
   ```bash
   touch database/database.sqlite
   php artisan migrate --seed
   ```

5. **Kullanıcı Oluşturun**
   ```bash
   php artisan make:filament-user
   ```

6. **Sunucuyu Başlatın**
   ```bash
   php artisan serve
   ```

---

## 🤝 Katkıda Bulunma

1. Bu repoyu fork'layın.
2. Yeni bir branch oluşturun (`git checkout -b feature/YeniOzellik`).
3. Değişikliklerinizi commit'leyin (`git commit -m 'Yeni özellik eklendi'`).
4. Branch'inizi push'layın (`git push origin feature/YeniOzellik`).
5. Bir Pull Request oluşturun.

---

<div align="center">

  Made with ❤️ by <b>Eken Dev Team</b>

</div>
