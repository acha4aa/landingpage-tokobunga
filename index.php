<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Toko Bunga</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

  <!-- CSS -->
  <link rel="stylesheet" href="/asset/css/style.css">
</head>
<body>

<!-- ================= HEADER ================= -->
<header class="navbar">
  <div class="logo">
    <span class="logo-big">KA<br>DO</span>
    <span class="logo-small">FLOWERS</span>
  </div>

  <nav>
    <a href="#">Home</a>
    <a href="#about">About</a>
    <a href="#flowers">Flowers</a>
    <a href="#categories">categories</a>
    <a href="#product">Product</a>
    <a href="#testimoni">Testimoni</a>
    <a href="#contact">Contact</a>
  </nav>
</header>

<!-- ================= HERO ================= -->
<section class="hero">
  <div class="hero-box">

    <div class="hero-text">
      <small>WHAT WE DO</small>
      <h1>
        Flowers for<br>
        weddings, events,<br>
        fashion, styling<br>
        and installations
      </h1>

      <p>
        Rangkaian bunga dengan palet warna alami dan sentuhan artistik
        untuk setiap momen spesial Anda.
      </p>

      <a href="#" class="btn-primary">Explore Flowers</a>
    </div>

    <div class="hero-image">
      <img src="asset/images/image1.png" alt="Flower">
    </div>

  </div>
</section>

<!-- ================= ABOUT (DIPANGGIL) ================= -->
<?php include 'about.php'; ?>

<!-- ================= LAYANAN KAMI ================= -->
<section class="services" id="services">
  <div class="services-container">

    <!-- KIRI -->
    <div class="services-col left">
      <div class="service-item">
        <h3>Wedding Flowers</h3>
        <p>
          Rangkaian bunga eksklusif untuk hari pernikahan,
          dirancang selaras dengan tema dan suasana sakral.
        </p>
      </div>

      <div class="service-item">
        <h3>Event Decoration</h3>
        <p>
          Dekorasi floral untuk acara formal maupun kasual
          dengan sentuhan estetika yang berkelas.
        </p>
      </div>
    </div>

    <!-- TENGAH -->
    <div class="services-title">
      <small>OUR SERVICES</small>
      <h2>Layanan Kami</h2>
      <p>
        Kami menghadirkan rangkaian bunga yang
        dirancang dengan rasa, makna, dan keindahan alami.
      </p>
    </div>

    <!-- KANAN -->
    <div class="services-col right">
      <div class="service-item">
        <h3>Custom Bouquets</h3>
        <p>
          Buket bunga custom sesuai keinginan,
          warna, dan pesan personal Anda.
        </p>
      </div>

      <div class="service-item">
        <h3>Installation & Styling</h3>
        <p>
          Floral installation untuk ruang, brand,
          dan kebutuhan visual artistik.
        </p>
      </div>
    </div>

  </div>
</section>

<!-- ================= KATEGORI ================= -->
 <?php include 'categories.php'; ?>

<!-- ================= FLOWERS ================= -->
<?php include 'flowers.php'; ?>

<!-- ================= PRODUK ================= -->
<?php include 'product.php'; ?>

<!-- ================= TESTIMONI ================= -->
<?php include 'testimoni.php'; ?>

<!-- ================= CONTACT ================= -->
<?php include 'contact.php'; ?>


<!-- ================= FOOTER ================= -->
<footer class="footer">
  <div class="footer-bg-circle"></div>

  <div class="footer-container">

    <!-- TOP CONTENT -->
    <div class="footer-top">

      <!-- LEFT -->
      <div class="footer-col">
        <small>Contact</small>
        <p class="footer-bold">floriststudio.com</p>
        <p>+62 812 3456 7890</p>
      </div>

      <!-- CENTER -->
      <div class="footer-center">
        <h3>Got a project? Want to collaborate?</h3>
        <a href="#product" class="footer-btn">Lihat produk kami →</a>
      </div>

      <!-- RIGHT -->
      <div class="footer-col right">
        <small>Indonesia</small>
        <p>
          Jln. Bambu No. 375<br>
          Samarinda, Kalimantan Timur
        </p>

        <small class="mt">Branch</small>
        <p>
          Hong Kong<br>
          60 Yu Fung Sung<br>
          San Tsuen, 75129
        </p>
      </div>

    </div>

    <!-- BIG TEXT -->
    <div class="footer-big-text">
      LET'S FLOWERS SPEAK FOR YOU
    </div>

    <!-- BOTTOM -->
    <div class="footer-bottom">
      <p>© Copyright 2026 Florist Studio. All rights reserved.</p>
      <div class="footer-social">
        <a href="#">IG</a>
        <a href="#">FB</a>
        <a href="#">IN</a>
      </div>
    </div>

  </div>
</footer>

</body>
</html>
