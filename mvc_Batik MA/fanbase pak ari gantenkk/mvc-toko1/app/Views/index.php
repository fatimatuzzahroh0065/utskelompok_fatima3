<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Toko Batik MA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" 
  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      background: aliceblue;
    }

    .home-container {
      text-align: center;
      margin-top: 40px;
      margin-bottom: 60px;
    }

    .logo-home {
      width: 200px;       /* sesuaikan */
      height: 200px;      /* wajib sama agar benar-benar bundar */
      object-fit: cover;  /* supaya gambar tidak gepeng */
      border-radius: 50%; /* ini yang membuat bundar */
    }

    .welcome-title {
      font-size: 32px;
      font-weight: 700;
      color: #333;
      margin-bottom: 10px;
    }

    .subtitle {
      font-size: 18px;
      color: #777;
      margin-bottom: 40px;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
      padding: 0 40px;
    }

    .product-card {
      background: white;
      border-radius: 12px;
      padding: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: 0.3s;
    }

    .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.2);
    }

    .product-image {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 10px;
    }

    .product-name {
      font-size: 16px;
      font-weight: 600;
      color: #333;
    }

    /* FOOTER MODERN */
.footer {
background: #111;
padding: 25px;
text-align: center;
color: #eee;
margin-top: 60px;
}

.footer p {
margin: 0;
font-size: 14px;
}

   /* BACKGROUND SLIDESHOW */
.background-slideshow {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  z-index: -1;
  background-size: cover;
  background-position: center;
  transition: opacity 1s ease-in-out;
}

   .social-icons {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 25px; /* jarak antar ikon */
    margin-bottom: 20px;
}

.social-icons a {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 60px;
    height: 60px;
    border: 3px solid #fff;
    border-radius: 50%;
    text-align: center;
    transition: 0.3s;
}

.social-icons a i {
    font-size: 28px;
    color: white;
}

.social-icons a:hover {
    background: white;
    border-color: white;
}

.social-icons a:hover i {
    color: black;
}


</style>
  </style>
</head>


<body>

   <div id="bg" class="background-slideshow"></div>
   <div class="container">
    <nav class="navbar navbar-expand-lg bg-body-transparent">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.php?action=index">Home</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="index.php?action=produk">Produk</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php?action=pelanggan">Pelanggan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php?action=supplier">Supplier</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php?action=transaksi">Transaksi</a>
            </li>
          </ul>

          <a href="index.php?action=login&subaction=logout" class="btn btn-danger">Logout</a>
        </div>
      </div>
    </nav>

    <hr>
    <!-- BAGIAN HOME BARU -->
    <div class="home-container">

      <!-- Logo -->
     <img src="img/logobatik.jpeg" class="logo-home" alt="Logo Toko">

      <!-- Judul -->
      <div class="welcome-title">Selamat Datang di Toko Batik MA</div>
      <div class="subtitle">Temukan koleksi batik terbaik kami</div>

      <!-- Grid Produk -->
       
      <div class="product-grid">

        <div class="product-card">
          <img src="img/fotobatikanak2.jpg" class="product-image">
          <div class="product-name">Setelan Batik Anak-anak</div>
        </div>

        <div class="product-card">
          <img src="img/fotodasterbatik.jpg" class="product-image">
          <div class="product-name">Daster Batik</div>
        </div>

        <div class="product-card">
          <img src="img/fotosarungbatik.jpg" class="product-image">
          <div class="product-name">Sarung Batik</div>
        </div>

         <div class="product-card">
          <img src="img/setelanbatikdewasa.jpg" class="product-image">
          <div class="product-name">Setelan Batik Dewasa</div>
        </div>

         <div class="product-card">
          <img src="img/bajucowokbatik.jpg" class="product-image">
          <div class="product-name">Atasan Batik Cowok</div>
        </div>

         <div class="product-card">
          <img src="img/atasanbatikcewe.jpg" class="product-image">
          <div class="product-name">Atasan Batik Cewek</div>
        </div>

        <div class="product-card">
          <img src="img/dasterbatik2.jpeg" class="product-image">
          <div class="product-name">Daster Batik Remaja</div>
        </div>

        <div class="product-card">
          <img src="img/dasterbatik3.jpeg" class="product-image">
          <div class="product-name">Daster Batik Remaja</div>
        </div>

      </div>
       <!-- FOOTER -->
<footer class="footer" style="background:#000; color:#fff; padding:40px 0;">
<div class="container text-center">


<h3 class="fw-bold mb-4">Toko Batik MA</h3>


<!-- Social Icons -->
<div class="social-icons">
<a href="https://www.facebook.com/share/1aKc63HEZL/"><i class="bi bi-facebook"></i></a>
<a href="https://www.instagram.com/batikma_10?igsh=MTVob3Q2bXFrOWNvZQ=="><i class="bi bi-instagram"></i></a>
<a href="https://wa.me/6281578991660"><i class="bi bi-whatsapp"></i></a>
</div>

<hr style="border-color:#444;">


<!-- Menu Links -->
<div class="mt-3 mb-3" style="font-size:14px; letter-spacing:1px;">
<a href="#" class="text-white text-decoration-none mx-2">ABOUT US</a> |
<a href="#" class="text-white text-decoration-none mx-2">CONTACT</a> |
<a href="#" class="text-white text-decoration-none mx-2">PRODUCTS</a> |
<a href="#" class="text-white text-decoration-none mx-2">TERM OF SERVICE</a> |
<a href="#" class="text-white text-decoration-none mx-2">PRIVACY POLICY</a>
</div>


<p class="mt-3 mb-0" style="font-size:13px; color:#bbb;">© 2025 Toko Batik MA — All Rights Reserved</p>


</div>
</footer>
    </div>
    <hr class="border-secondary">
    <p class="text-center text-white-50 mb-0">© 2025 Batik MA • All Rights Reserved</p>
  </div>

  <script>
  const images = [
    "img/bckbatik1.jpg",
    "img/bckbatik2.jpg",
    "img/bckbatik3.jpg"
  ];

  let index = 0;
  const bg = document.getElementById("bg");

  function changeBg() {
    bg.style.opacity = 0;
    setTimeout(() => {
      bg.style.backgroundImage = `url(${images[index]})`;
      bg.style.opacity = 1;
      index = (index + 1) % images.length;
    }, 1000);
  }

  // Set gambar pertama
  bg.style.backgroundImage = `url(${images[0]})`;

  // Ganti setiap 5 detik
  setInterval(changeBg, 5000);
</script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
