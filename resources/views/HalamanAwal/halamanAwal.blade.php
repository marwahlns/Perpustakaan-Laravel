@extends('layouts.app_halamanAwal')

@section('title','Halaman Awal')

@section('contents')
<!-- ======= Hero Section ======= -->
<section id="hero" class="hero d-flex align-items-center">
  <div class="container">
    <div class="row gy-4 d-flex justify-content-between">
      <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
        <h2 data-aos="fade-up">Sistem Manajemen Perpustakaan Digital</h2>
        <p data-aos="fade-up" data-aos-delay="100" style="text-align: justify;">
          Digital Perpustakaan adalah sistem manajemen perpustakaan berbasis website yang dirancang untuk mengelola konten buku dan data terkait.
          Sistem ini memungkinkan administrator dan pengguna untuk melakukan berbagai tindakan seperti menambah, memperbarui, menghapus, serta mengunggah file buku dan sampulnya.
          Dengan fitur-fitur seperti filter berdasarkan kategori buku, ekspor data, dan hak akses terbatas, sistem ini bertujuan untuk meningkatkan efisiensi dalam pengelolaan perpustakaan digital,
          sekaligus memberikan pengalaman yang lebih terstruktur dan terorganisir bagi pengguna.</p>

        <div class="row gy-4" data-aos="fade-up" data-aos-delay="400">
          <!-- Stats Item 1 -->
          <div class="col-lg-6 col-6">
            <div class="stats-item text-center w-100 h-100">
              <span data-purecounter-start="0" data-purecounter-end="{{ $totalBooks }}" data-purecounter-duration="1" class="purecounter"></span>
              <p>Buku</p>
            </div>
          </div><!-- End Stats Item -->

          <!-- Stats Item 2 -->
          <div class="col-lg-6 col-6">
            <div class="stats-item text-center w-100 h-100">
              <span data-purecounter-start="0" data-purecounter-end="{{ $totalCategories }}" data-purecounter-duration="1" class="purecounter"></span>
              <p>Kategori</p>
            </div>
          </div><!-- End Stats Item -->
        </div><!-- End Row -->
      </div>

      <div class="col-lg-5 order-1 order-lg-2 hero-img" data-aos="zoom-out">
        <img src="/assetsHalamanAwal/img/hero-img.svg" class="img-fluid mb-3 mb-lg-0" alt="">
      </div>

    </div>
  </div>
</section><!-- End Hero Section -->

<main id="main">
  <!-- ======= Services Section ======= -->
  <section id="service" class="services pt-0">
    <div class="container" data-aos="fade-up">

      <div class="section-header">
        <span>Fitur Aplikasi</span>
        <h2>Fitur Aplikasi</h2>
      </div>

      <div class="row gy-4">

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="card">
            <div class="card-img">
              <img src="/assetsHalamanAwal/img/Buku.jpeg" alt="" class="img-fluid">
            </div>
            <h3><a href="#" class="stretched-link">Manajemen Kategori</a></h3>
            <p>Memudahkan pengelolaan kategori buku, termasuk penambahan, pengeditan, dan penghapusan kategori.</p>
          </div>
        </div><!-- End Card Item -->

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
          <div class="card">
            <div class="card-img">
              <img src="/assetsHalamanAwal/img/Kategori.jpeg" alt="" class="img-fluid">
            </div>
            <h3><a href="#" class="stretched-link">Manajemen Buku</a></h3>
            <p>Pengelolaan data buku termasuk penambahan, pengeditan, dan penghapusan buku secara efisien.</p>
          </div>
        </div><!-- End Card Item -->

        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
          <div class="card">
            <div class="card-img">
              <img src="/assetsHalamanAwal/img/Data.jpeg" alt="" class="img-fluid">
            </div>
            <h3><a href="#" class="stretched-link">Pencatatan Peminjaman & Pengembalian</a></h3>
            <p>Mencatat transaksi peminjaman dan pengembalian buku, termasuk tanggal pinjam, batas waktu, dan status pengembalian.</p>
          </div>
        </div><!-- End Card Item -->

      </div>

    </div>
  </section><!-- End Services Section -->

  <!-- ======= Call To Action Section ======= -->
  <section id="call-to-action" class="call-to-action">
    <div class="container" data-aos="zoom-out">

      <div class="row justify-content-center">
        <div class="col-lg-8 text-center">
          <h3>Manajemen Perpustakaan Digital</h3>
          <p>Manajemen Perpustakaan Digital di Politeknik Astra menawarkan solusi efisien untuk pengelolaan data buku dan kategori. Kami berkomitmen untuk meningkatkan aksesibilitas dan pengelolaan perpustakaan melalui teknologi berbasis website.</p>
        </div>
      </div>

    </div>
  </section><!-- End Call To Action Section -->

</main><!-- End #main -->

<!-- ======= Footer ======= -->
<footer id="footer" class="footer">

  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-5 col-md-12 footer-info">
        <a href="index.html" class="logo d-flex align-items-center">
          <span>Politeknik Astra</span>
        </a>
        <p>Politeknik Astra menyediakan layanan Digital Perpustakaan untuk memudahkan pengelolaan dan akses data buku. Temukan lebih lanjut tentang layanan kami dan ikuti perkembangan kami di media sosial.</p>
        <div class="social-links d-flex mt-4">
          <a href="https://www.instagram.com/astrapolytechnic?utm_source=ig_web_button_share_sheet&igshid=OGQ5ZDc2ODk2ZA==" class="instagram"><i class="bi bi-instagram" title="Astra Polytechnic"></i></a>
          <a href="https://www.instagram.com/bem.astratech?utm_source=ig_web_button_share_sheet&igsh=OGQ5ZDc2ODk2ZA==" class="instagram"><i class="bi bi-instagram" title="BEM"></i></a>
          <a href="https://www.instagram.com/mpmpoliteknikastra?utm_source=ig_web_button_share_sheet&igsh=OGQ5ZDc2ODk2ZA==" class="instagram"><i class="bi bi-instagram" title="MPM"></i></a>
        </div>
      </div>

      <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
        <h4>Alamat</h4>
        <p>
          KAMPUS CIKARANG <br>
          Jl. Gaharu Blok F3 Delta Silicon II <br>
          Cibatu, Cikarang Selatan, Kabupaten Bekasi, Jawa Barat 17530 <br><br>
          <strong>Phone:</strong> +62 1234 5678 90<br>
          <strong>Email:</strong> info@politeknikastra.ac.id<br>
        </p>
      </div>
    </div>
  </div>

  <div class="container mt-4">
    <div class="copyright">
      &copy; Copyright <strong><span>Digital Perpustakaan</span></strong>. All Rights Reserved
    </div>
  </div>

</footer><!-- End Footer -->

@endsection