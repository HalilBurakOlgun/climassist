<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'Admin';
$userDisplayName = 'Kullanıcı';

if (!empty($_SESSION['user_name']) || !empty($_SESSION['user_surname'])) {
    $userDisplayName = trim(
        (isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '') . ' ' .
        (isset($_SESSION['user_surname']) ? $_SESSION['user_surname'] : '')
    );
    if ($userDisplayName === '') {
        $userDisplayName = 'Kullanıcı';
    }
}

$userDisplayName = htmlspecialchars($userDisplayName, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Climassist | Yedek Parça, Montaj, Bakım</title>
  <meta name="description" content="Samsung VRF ve diğer ticari/bireysel klima ürünleri için yedek parça, montaj ve bakım hizmeti ihtiyaçlarınız için iletişime geçebilirsiniz. Türkiye geneli sevk ve servis operasyonu için dijital talep yönetimi.">
  <link href="img/favicon.png" rel="icon">
  <link href="img/apple-touch-icon.png" rel="apple-touch-icon">
  <link rel="stylesheet" href="templatemo-glossy-touch.css">
</head>
<body>
  <div class="bg-shapes">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
  </div>

  <header>
    <div class="container">
      <nav class="glass">
        <div class="logo" onclick="showPage('home')">
          <div class="logo-icon">
            <img src="img/new_logo.png" alt="Climassist" />
          </div>
          <span>Climassist</span>
        </div>
        <div class="nav-links primary">
          <a href="#home" data-page="home" onclick="showPage('home')" class="active">Ana Sayfa</a>
          <a href="#about" data-page="about" onclick="showPage('about')">Hakkımızda</a>
          <a href="#services" data-page="services" onclick="showPage('services')">Hizmetler</a>
          <a href="#contact" data-page="contact" onclick="showPage('contact')">İletişim</a>
        </div>
        <div class="nav-links actions">
          <!-- <div class="cta-pair">
            <a href="request_form.php" class="cta-link">Talep Oluştur</a>
            <a href="code_track.php" class="ghost-button">Kod ile Takip</a>
          </div> -->
          <div class="auth-links">
            <?php if ($isLoggedIn): ?>
              <span class="user-pill">Merhaba, <?php echo $userDisplayName; ?></span>
              <a href="show_request.php">Taleplerim</a>
              <a href="reset_password.php">Şifre Yenile</a>
              <?php if ($isAdmin): ?>
                <a href="add_user.php">Kullanıcı Ekle</a>
              <?php endif; ?>
              <a href="logout.php" class="ghost-button">Çıkış Yap</a>
            <?php else: ?>
              <a href="login.php" class="ghost-button login-btn">Giriş Yap</a>
              <a href="register.php" class="ghost-button">Kayıt Ol</a>
            <?php endif; ?>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <div id="home" class="page active">
    <div class="container">
      <div class="content-wrapper">
        <section class="hero glass">
          <div class="hero-image">
            <img src="hero_img.png" alt="Climassist dijital servis platformu" />
          </div>
          <div class="hero-content">
            <h1>Samsung VRF için Dijital Servis Deneyimi</h1>
            <p>Climassist, Türkiye genelindeki ticari VRF sistemlerine yedek parça, montaj, devreye alma ve bakım hizmetlerini aynı platformdan yönetir. Dijital talep yönetimi sayesinde servis kayıtlarını güvenle takip edebilirsiniz.</p>
            <div class="cta-group">
              <a href="request_form.php" class="cta-button">Bakım Teklifi Al</a>
              <a href="code_track.php" class="ghost-button">Takip Kodum Var</a>
            </div>
          </div>
        </section>

        <section class="features">
          <div class="feature-card glass">
            <div class="feature-icon">🛠️</div>
            <h3>Bakım & Onarım</h3>
            <p>VRF sistemleriniz için periyodik bakım planları, detaylı raporlar ve yerinde müdahaleler.</p>
          </div>
          <div class="feature-card glass">
            <div class="feature-icon">⚙️</div>
            <h3>Orijinal Yedek Parça</h3>
            <p>Komprasör, elektronik kart, sensör ve daha fazlası için stok ve sevkiyat yönetimi.</p>
          </div>
          <div class="feature-card glass">
            <div class="feature-icon">📍</div>
            <h3>Türkiye Genelinde Servis</h3>
            <p>Merkezi planlama ile tüm şehirlerde saha ekiplerini aynı sistemden görevlendiriyoruz.</p>
          </div>
          <div class="feature-card glass">
            <div class="feature-icon">📊</div>
            <h3>Şeffaf İzleme</h3>
            <p>Talep adımlarını gerçek zamanlı izleyin, servis notlarına ve dokümanlara tek panelden ulaşın.</p>
          </div>
          <div class="feature-card glass">
            <div class="feature-icon">🚚</div>
            <h3>Hızlı Lojistik</h3>
            <p>Depomuzdan sahaya aynı gün sevkiyat ile duruş sürelerini minimuma indiriyoruz.</p>
          </div>
          <div class="feature-card glass">
            <div class="feature-icon">🤝</div>
            <h3>Partner Destek</h3>
            <p>Kurumsal müşteri ekipleriyle ortak planlama, SLA yönetimi ve raporlama desteği.</p>
          </div>
        </section>
      </div>
    </div>
  </div>

  <div id="about" class="page">
    <div class="container">
      <div class="content-wrapper">
        <section class="about-content">
          <div class="about-text glass">
            <h2>Climassist Hakkında</h2>
            <p>Samsung sistem klimalar için saha operasyonu, lojistik ve teknik dokümantasyonu tek platformda buluşturuyoruz. Dijital süreç tasarımlarımız sayesinde ekipleriniz talep açma, planlama ve raporlama adımlarında destek alır.</p>
            <p>2015'ten bu yana yüzlerce projede müşteri tesislerini koruyor, enerji verimliliğini artıran çözümler sunuyoruz. Deneyimli mühendislik ekibimiz hassas veri güvenliği ve SLA beklentilerini merkeze alır.</p>
            <p>Yedek parça yönetimi, garanti süreçleri, performans analitiği ve teknik eğitimlerle operasyonel verimliliğinizi sürekli iyileştiriyoruz.</p>
          </div>
          <div class="stats">
            <div class="stat-card glass">
              <div class="stat-number">1200+</div>
              <div class="stat-label">Tamamlanan Talep</div>
            </div>
            <div class="stat-card glass">
              <div class="stat-number">250+</div>
              <div class="stat-label">Aktif Müşteri</div>
            </div>
            <div class="stat-card glass">
              <div class="stat-number">15</div>
              <div class="stat-label">Yıllık Deneyim</div>
            </div>
            <div class="stat-card glass">
              <div class="stat-number">24/7</div>
              <div class="stat-label">Destek</div>
            </div>
          </div>
        </section>

        <section class="team-section">
          <h2>Uzman Ekip</h2>
          <div class="team-grid">
            <div class="team-member glass">
              <div class="team-avatar">👷‍♂️</div>
              <h3>Servis Koordinatörü</h3>
              <p class="role">Saha operasyonları</p>
              <p class="bio">Türkiye genelindeki ekipleri planlayan, iş güvenliği ve SLA takibini yöneten uzman.</p>
            </div>
            <div class="team-member glass">
              <div class="team-avatar">🛠️</div>
              <h3>Teknik Lider</h3>
              <p class="role">VRF uzmanı</p>
              <p class="bio">Kompleks arızalara müdahale eden, root-cause analizleriyle sistemi optimize eden mühendis.</p>
            </div>
            <div class="team-member glass">
              <div class="team-avatar">📦</div>
              <h3>Lojistik Sorumlusu</h3>
              <p class="role">Yedek parça</p>
              <p class="bio">Depo stoklarını gerçek zamanlı izleyip sevkiyat zincirini hızlı yöneten ekip lideri.</p>
            </div>
            <div class="team-member glass">
              <div class="team-avatar">💻</div>
              <h3>Dijital Operasyon</h3>
              <p class="role">Platform geliştirme</p>
              <p class="bio">Climassist platformunu geliştiren, raporlama ve müşteri entegrasyonlarını yöneten yazılım ekibi.</p>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>

  <div id="services" class="page">
    <div class="container">
      <div class="content-wrapper">
        <section class="hero glass">
          <h1>Hizmet Paketlerimiz</h1>
          <p>Talep yönetiminden montaja kadar uçtan uca çözümler</p>
        </section>

        <section class="services-grid">
          <div class="service-card glass">
            <div class="service-header">
              <div class="service-icon">🧰</div>
              <h3>Periyodik Bakım</h3>
            </div>
            <p>VRF ve split sistemlerde performans takibi, filtre değişimi ve kapsamlı raporlama.</p>
            <ul class="service-features">
              <li>Planlı saha ziyaretleri</li>
              <li>Enerji verimliliği ölçümü</li>
              <li>Risk raporları</li>
              <li>Bakım sonrası takip</li>
            </ul>
          </div>

          <div class="service-card glass">
            <div class="service-header">
              <div class="service-icon">🏗️</div>
              <h3>Montaj & Devreye Alma</h3>
            </div>
            <p>Yeni projeleriniz için keşif, montaj, basınç testleri ve kullanıcı eğitimleri.</p>
            <ul class="service-features">
              <li>Proje mühendisliği</li>
              <li>Kalite kontrol checklist</li>
              <li>Dokümantasyon</li>
              <li>Eğitim oturumları</li>
            </ul>
          </div>

          <div class="service-card glass">
            <div class="service-header">
              <div class="service-icon">🔄</div>
              <h3>Yedek Parça Yönetimi</h3>
            </div>
            <p>Orijinal Samsung parçaları için stok, sevk ve garanti süreci yönetimi.</p>
            <ul class="service-features">
              <li>Gerçek zamanlı stok</li>
              <li>Hızlı sevkiyat</li>
              <li>Garanti desteği</li>
              <li>Koşullu stok anlaşmaları</li>
            </ul>
          </div>

          <div class="service-card glass">
            <div class="service-header">
              <div class="service-icon">📡</div>
              <h3>Uzaktan İzleme</h3>
            </div>
            <p>IoT sensörlerinden gelen verileri analiz ederek arızaları önceden tespit ediyoruz.</p>
            <ul class="service-features">
              <li>Alarm yönetimi</li>
              <li>Trend analizi</li>
              <li>SMS/E-posta bildirimleri</li>
              <li>Merkezi dashboard</li>
            </ul>
          </div>

          <div class="service-card glass">
            <div class="service-header">
              <div class="service-icon">📑</div>
              <h3>Talep Yönetimi</h3>
            </div>
            <p>Kurumsal müşteriler için SLA bazlı takip, onay akışları ve detaylı raporlama.</p>
            <ul class="service-features">
              <li>Çok seviyeli onay</li>
              <li>Rol bazlı erişim</li>
              <li>Özel rapor setleri</li>
              <li>ERP entegrasyonları</li>
            </ul>
          </div>

          <div class="service-card glass">
            <div class="service-header">
              <div class="service-icon">🎓</div>
              <h3>Teknik Eğitimler</h3>
            </div>
            <p>Saha ekipleri ve müşteriler için VRF sistemleri üzerine atölye ve sertifikasyon programları.</p>
            <ul class="service-features">
              <li>Yerinde eğitim</li>
              <li>Online modüller</li>
              <li>Uygulamalı senaryolar</li>
              <li>Performans ölçümü</li>
            </ul>
          </div>
        </section>
      </div>
    </div>
  </div>

  <div id="contact" class="page">
    <div class="container">
      <div class="content-wrapper">
        <section class="contact-grid">
          <div class="contact-form glass">
            <h2>Bizimle İletişime Geçin</h2>
            <form class="contact-form-inner">
              <div class="form-group">
                <label for="name">Ad Soyad</label>
                <input type="text" id="name" name="name" placeholder="Adınızı ve soyadınızı girin" required>
              </div>
              <div class="form-group">
                <label for="email">E-posta</label>
                <input type="email" id="email" name="email" placeholder="ornek@climassist.com" required>
              </div>
              <div class="form-group">
                <label for="subject">Konu</label>
                <input type="text" id="subject" name="subject" placeholder="Talep veya proje detayı">
              </div>
              <div class="form-group">
                <label for="message">Mesaj</label>
                <textarea id="message" name="message" placeholder="Bizimle paylaşmak istediğiniz bilgileri yazın" required></textarea>
              </div>
              <button type="submit" class="cta-button">Mesaj Gönder</button>
            </form>
            <p class="form-helper">Detaylı bakım talebi açmak için <a href="request_form.php">Talep Formu</a>'nu kullanabilirsiniz.</p>
          </div>

          <div class="contact-info glass">
            <h2>İletişim Bilgileri</h2>
            <div class="contact-item">
              <div class="contact-item-icon">📧</div>
              <div class="contact-item-text">
                <h4>E-posta</h4>
                <p>info@climassist.com</p>
              </div>
            </div>
            <div class="contact-item">
              <div class="contact-item-icon">📞</div>
              <div class="contact-item-text">
                <h4>Telefon</h4>
                <p>+90 212 699 99 95</p>
              </div>
            </div>
            <div class="contact-item">
              <div class="contact-item-icon">📍</div>
              <div class="contact-item-text">
                <h4>Adres</h4>
                <p>Oruçreis Mah. Giyimkent 8. Sokak<br>No:45A Esenler / İstanbul</p>
              </div>
            </div>
            <div class="contact-item">
              <div class="contact-item-icon">🕒</div>
              <div class="contact-item-text">
                <h4>Çalışma Saatleri</h4>
                <p>Hafta içi 09:00 - 18:00<br>Cumartesi 10:00 - 16:00</p>
              </div>
            </div>
          </div>
        </section>

        <section class="contact-map-section">
          <div class="contact-map glass">
            <h2>Merkez Lokasyon</h2>
            <div class="map-container">
              <div class="map-placeholder">
                <div class="map-placeholder-icon">🗺️</div>
                <p><strong>Oruçreis Mah. Giyimkent 8. Sokak</strong></p>
                <p>No:45A Esenler / İstanbul</p>
                <p style="margin-top: 15px; font-size: 12px; opacity: 0.7;">
                  Google Maps veya başka bir servis entegrasyonu bu alana eklenebilir.
                </p>
              </div>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>

  <div id="footer">
    <div class="container">
      <footer class="glass">
        <div class="footer-content">
          <div class="footer-links">
            <a href="#about" onclick="showPage('about')">Hakkımızda</a>
            <a href="request_form.php">Talep Formu</a>
            <a href="track_code.php">Kod ile Takip</a>
            <a href="show_request.php">Taleplerim</a>
            <a href="#contact" onclick="showPage('contact')">İletişim</a>
          </div>
          <div class="copyright">
            &copy; <?php echo date('Y'); ?> Climassist. Tüm hakları saklıdır. Tasarım <a rel="nofollow" href="https://templatemo.com" target="_blank">TemplateMo</a> katkısı ile geliştirildi.
          </div>
        </div>
      </footer>
    </div>
  </div>
  <script src="templatemo-glossy-touch.js"></script>
</body>
</html>
