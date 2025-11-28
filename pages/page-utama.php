
    <h1 class="main-title">
        <span id="typed-text"></span>
      </h1>
      
      <!-- Tambahkan script typed.js dari CDN -->
      <script src="https://cdn.jsdelivr.net/npm/typed.js@2.0.12"></script>
      
      <script>
        var typed = new Typed('#typed-text', {
          strings: ["Salam kenal, Saya Meldo Doka 👋", "Selamat datang di web saya!", "Saya seorang Web Developer."],
          typeSpeed: 50,
          backSpeed: 30,
          backDelay: 2000,
          loop: true
        });
      </script>
      
 
    <div class="description ">
     <p>
         Selamat datang di ruang digital saya. Di sini, saya berbagi cerita, wawasan, dan dokumentasi perjalanan belajar yang penuh makna. Situs ini dirancang sebagai tempat untuk menggambarkan pengalaman pribadi, berbagi pandangan, serta menghadirkan tulisan-tulisan yang dapat memberikan inspirasi.
     </p>
     <div class="video-wrapper embed-responsive embed-responsive-21by9">
            <iframe class="embed-responsive-item" src="https://youtube.com/embed/jeGQhC6gB6U?si=KQ97MdeUHjUBK6Cu" allowfullscreen></iframe>
          </div>
         
        <p>
             Untuk informasi terbaru, jangan ragu mengikuti saya di Instagram <a href="https://instagram.com/meldodoka"> @meldodoka</a>. Jika Anda ingin berkomunikasi lebih lanjut, silakan kunjungi halaman <a href="/contact">kontak</a> saya.
        </p>
 
    </div>
 
    <a href="/about" class="read-more">Selengkapnya tentang Meldo Doka </a>
 
<!-- components hobi -->
 <?php require "./components/hobi.php"; ?>
 <div class="latest-posts">
    <div class="posts-header">
        <h2>Project Web</h2>
    </div>
    </div>
<!-- components project -->
<?php require "./components/project.php"; ?>
 

 

 <div class="latest-posts">
    <div class="posts-header">
        <h2>Talk to Me?</h2>
    </div>
    </div>
 <?php require "./components/footer.php"; ?>
 
 
 <br>
 <br>
 <div class="data-bawah">
     <small>©meldodoka</small>
 </div>