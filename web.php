<?php
session_start();
if (!isset($_SESSION["username"])) {
  header("Location:index.php");
  echo "<script>
        alert('Silahkan login terlebih dahulu');
        </script>";
  exit();
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sya Coffee</title>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link rel="stylesheet" href="web.css">
</head>

<body>
  <!-- Navbar -->
  <nav>
    <div class="logo"><i class="fas fa-mug-hot"></i><span>Sya Coffee</span></div>
    <div class="nav-links">
      <a href="#home">Beranda</a>
      <a href="#about">Tentang</a>
      <a href="#menu">Menu</a>
      <a href="contact.php">Kontak</a>
      <a href="pesanan.php">pesanan saya</a>
      <a href="logout.php">Logout</a>
    </div>
  </nav>

  <!-- Header -->
  <header id="home">
    <video class="video-background" autoplay muted loop playsinline>
      <source src="coffe.mp4" type="video/mp4">Browser Anda tidak mendukung tag video.
    </video>
    <div class="overlay"></div>
    <div class="hero-text" data-aos="fade-right">
      <h1>Sya Coffee</h1>
      <div class="subtitle">Dibuat dari biji kopi Indonesia pilihan</div>
      <p>Nikmati pengalaman minum kopi terbaik setiap hari dengan racikan spesial dari para barista kami</p>
      <div class="cta-buttons">
        <a href="#menu" class="btn btn-primary">Lihat Menu</a>
        <a href="#about" class="btn btn-secondary">Tentang Kami</a>
      </div>
    </div>
  </header>

  <section id="about">
    <div class="about-container">
      <div class="about-img" data-aos="fade-right">
        <img
          src="faya.png"
          alt="Tentang Kami">
      </div>
      <div class="about-text" data-aos="fade-left">
        <h2>Tentang Sya Coffee</h2>
        <p>Sejak 2015, Sya Coffee telah menghadirkan pengalaman kopi terbaik dengan menggunakan biji kopi pilihan dari
          berbagai daerah di Indonesia.</p>
        <p>Dengan komitmen pada kualitas dan keberlanjutan, kami bekerja langsung dengan petani kopi lokal untuk
          memastikan Anda mendapatkan rasa terbaik.</p>
      </div>
    </div>
  </section>

  <section id="menu">
    <h2 data-aos="fade-down">Menu Kopi Lengkap</h2>

    <div class="search-container" data-aos="fade-down" data-aos-delay="100">
      <div class="search-box">
        <i class="fas fa-search"></i>
        <input type="text" class="search-input" id="searchInput" placeholder="Cari nama kopi...">
      </div>
      <div class="search-info" id="searchInfo">Ketikan nama kopi untuk mencari</div>
    </div>

    <div class="category-filter" data-aos="fade-down" data-aos-delay="150">
      <button class="category-btn active" data-category="all">Semua</button>
      <button class="category-btn" data-category="hot">Kopi Panas</button>
      <button class="category-btn" data-category="cold">Kopi Dingin</button>
    </div>

    <div class="no-results" id="noResults">
      <i class="fas fa-coffee" style="font-size: 3rem; margin-bottom: 15px;"></i>
      <p>Maaf, kopi yang Anda cari tidak ditemukan.</p>
    </div>

    <div class="menu-section">
      <button class="scroll-btn scroll-left" id="scrollLeft"><i class="fas fa-chevron-left"></i></button>
      <button class="scroll-btn scroll-right" id="scrollRight"><i class="fas fa-chevron-right"></i></button>

      <div class="menu-container" id="menuContainer">
        <!-- Hot Coffees -->
        <div class="menu-item" data-category="hot" onclick="window.open('americano.php','_self')">
          <div class="popular-badge">Terlaris</div>
          <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=500" alt="Americano">
          <div class="menu-item-content">
            <h3>Americano</h3>
            <p>Kopi hitam klasik dengan rasa yang kuat dan aroma yang khas</p>
            <span class="price">Rp 28.000</span>
            <a class="btn btn-primary">Pesan Sekarang</a>
          </div>
        </div>

        <div class="menu-item" data-category="hot" onclick="window.open('cappucino.php','_self')">
          <div class="popular-badge">Favorit</div>
          <img src="cappuccino.png" alt="Cappuccino">
          <div class="menu-item-content">
            <h3>Cappuccino</h3>
            <p>Perpaduan sempurna espresso, susu steamed, dan busa susu</p>
            <span class="price">Rp 30.000</span>
            <a class="btn btn-primary">Pesan Sekarang</a>
          </div>
        </div>

        <div class="menu-item" data-category="hot" onclick="window.open('latteart.php','_self')">
          <img src="latteart.png" alt="Latte Art">
          <div class="menu-item-content">
            <h3>Latte Art</h3>
            <p>Espresso dengan susu steamed dan seni latte yang indah</p>
            <span class="price">Rp 33.000</span>
            <a class="btn btn-primary">Pesan Sekarang</a>
          </div>
        </div>

        <div class="menu-item" data-category="hot" onclick="window.open('blackcoffe.php','_self')">
          <img src="blackcoffe.png" alt="Black Coffee">
          <div class="menu-item-content">
            <h3>Black Coffee</h3>
            <p>Kopi murni dengan konsentrasi tinggi dan rasa yang intens</p>
            <span class="price">Rp 25.000</span>
            <a class="btn btn-primary">Pesan Sekarang</a>
          </div>
        </div>

        <div class="menu-item" data-category="cold" onclick="window.open('matcha.php','_self')">
          <img src="matcha.png" alt="Matcha Latte">
          <div class="menu-item-content">
            <h3>Matcha Iced</h3>
            <p>Paduan Creamy Matcha khas Coffee, susu segar, dengan es.</p>
            <span class="price">Rp 27.000</span>
            <a class="btn btn-primary">Pesan Sekarang</a>
          </div>
        </div>

        <div class="menu-item" data-category="cold" onclick="window.open('aren.php','_self')">
          <img src="aren.png" alt="Iced Aren Latte">
          <div class="menu-item-content">
            <h3>Iced Aren Latte</h3>
            <p>Espresso dengan susu dingin dan es batu, segar sempurna</p>
            <span class="price">Rp 31.000</span>
            <a class="btn btn-primary">Pesan Sekarang</a>
          </div>
        </div>


  </section>

  <footer>
    <div class="footer-content">
      <div class="footer-column">
        <h3>Sya Coffee</h3>
        <p>Menghadirkan kopi berkualitas premium dengan cita rasa khas Indonesia sejak 2015.</p>
        <div class="social-icons">
          <a href="https://www.instagram.com/rasyaanggoro_/"><i class="fab fa-instagram"></i></a>
          <a href="https://api.whatsapp.com/send/?phone=6281232378185&text&type=phone_number&app_absent=0"><i
              class="fab fa-whatsapp"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
      <div class="footer-column">
        <h3>Kontak Kami</h3>
        <p><i class="fas fa-map-marker-alt"></i> Jl. Kopi Indah No. 123, Surabaya</p>
        <p><i class="fas fa-phone"></i> (62) 812-3237-8285</p>
        <p><i class="fas fa-envelope"></i> info@syacoffee.com</p>
      </div>
      <div class="footer-column">
        <h3>Jam Operasional</h3>
        <p>Senin - Jumat: 07:00 - 22:00</p>
        <p>Sabtu - Minggu: 08:00 - 23:00</p>
      </div>
    </div>
    <div class="copyright">
      <p>© 2025 Sya Coffee | Crafted with ❤️ and Coffee</p>
    </div>
  </footer>

  <script>
   
    AOS.init({ duration: 1000, once: true });

    document.addEventListener('DOMContentLoaded', function () {
      const video = document.querySelector('.video-background');
      video.play().catch(() => {
        document.querySelector('header').style.background = "url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&auto=format&fit=crop&w=1170&q=80') center/cover no-repeat";
      });

      initFeatures();
    });

    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        const target = document.querySelector(targetId);
        if (target) {
          const navbarHeight = document.querySelector('nav').offsetHeight;
          const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navbarHeight;
          window.scrollTo({ top: targetPosition, behavior: 'smooth' });
        }
      });
    });

    function initFeatures() {
      // Search function
      const searchInput = document.getElementById('searchInput');
      const menuItems = document.querySelectorAll('.menu-item');
      const noResults = document.getElementById('noResults');
      const searchInfo = document.getElementById('searchInfo');

      searchInput.addEventListener('input', function () {
        const term = this.value.toLowerCase().trim();
        let found = 0;

        if (term === '') {
          menuItems.forEach(item => item.style.display = 'flex');
          noResults.style.display = 'none';
          searchInfo.textContent = 'Ketikan nama kopi untuk mencari';
          return;
        }

        menuItems.forEach(item => {
          const name = item.querySelector('h3').textContent.toLowerCase();
          const desc = item.querySelector('p').textContent.toLowerCase();

          if (name.includes(term) || desc.includes(term)) {
            item.style.display = 'flex';
            found++;
          } else {
            item.style.display = 'none';
          }
        });

        if (found === 0) {
          noResults.style.display = 'block';
          searchInfo.textContent = `Tidak ditemukan hasil untuk "${term}"`;
        } else {
          noResults.style.display = 'none';
          searchInfo.textContent = `Ditemukan ${found} hasil untuk "${term}"`;
        }
      });

      const scrollLeft = document.getElementById('scrollLeft');
      const scrollRight = document.getElementById('scrollRight');
      const menuContainer = document.querySelector('.menu-container');

      scrollLeft.addEventListener('click', () => menuContainer.scrollBy({ left: -300, behavior: 'smooth' }));
      scrollRight.addEventListener('click', () => menuContainer.scrollBy({ left: 300, behavior: 'smooth' }));

      menuContainer.addEventListener('scroll', () => {
        const scrollLeftVisible = menuContainer.scrollLeft > 0;
        const scrollRightVisible = menuContainer.scrollLeft < (menuContainer.scrollWidth - menuContainer.clientWidth - 10);
        scrollLeft.style.opacity = scrollLeftVisible ? '0.8' : '0.3';
        scrollRight.style.opacity = scrollRightVisible ? '0.8' : '0.3';
      });
      menuContainer.dispatchEvent(new Event('scroll'));

      // Category filter
      const categoryBtns = document.querySelectorAll('.category-btn');

      categoryBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          categoryBtns.forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          const category = btn.getAttribute('data-category');

          menuItems.forEach(item => {
            if (category === 'all' || item.getAttribute('data-category') === category) {
              item.style.display = 'flex';
            } else {
              item.style.display = 'none';
            }
          });

          searchInfo.textContent = `Menampilkan ${category === 'all' ? 'semua' : category} kopi`;
        });
      });
    }
  </script>
</body>

</html>