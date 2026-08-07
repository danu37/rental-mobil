<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>RentalMobil — Teman di Setiap Perjalanan</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>

<!-- ═══════════════════════════ NAVBAR ═══════════════════════════ -->
<nav id="navbar">
  <a href="{{ route('home') }}" class="nav-logo">
    <div class="nav-logo-icon"><i class="fa-solid fa-car-side"></i></div>
    <div class="nav-logo-text">Rental<em>Mobil</em></div>
  </a>

  <div class="nav-links">
    <a href="#cara-kerja">Cara Kerja</a>
    <a href="#armada">Armada</a>
    <a href="#keunggulan">Keunggulan</a>
    <a href="#testimoni">Testimoni</a>
  </div>

  <div class="nav-cta">
    <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
    <a href="{{ url('/register') }}" class="btn-gold">Mulai Sewa</a>
  </div>

  <div class="hamburger">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- ═══════════════════════════ HERO ═══════════════════════════ -->
<section class="hero">
  <div class="hero-bg">
    <div class="hero-bg-color"></div>
    <div class="hero-bg-img"></div>
    <div class="hero-bg-grad"></div>
  </div>
  <div class="hero-orb hero-orb-1"></div>
  <div class="hero-orb hero-orb-2"></div>

  <div class="hero-content">
    <div class="hero-tag">
      <div class="hero-tag-dot"></div>
      Platform Rental Terpercaya #1
    </div>
    <h1 class="hero-h1">Sewa Mobil,<br><em>Bebas</em> Kemana<br>Saja.</h1>
    <p class="hero-sub">Armada premium, harga transparan, proses mudah. Dari kota ke pegunungan — kami siap menemani setiap perjalanan Anda.</p>
    <div class="hero-actions">
      <a href="{{ url('/daftar') }}" class="btn-hero-primary">
        <i class="fa-solid fa-key"></i> Sewa Sekarang
      </a>
      <a href="#armada" class="btn-hero-outline">
        <i class="fa-solid fa-car"></i> Lihat Armada
      </a>
    </div>
  </div>

  <div class="hero-stats">
    <div class="stat-pill">
      <div class="stat-pill-num">{{ $totalMobil ?? '50' }}+</div>
      <div class="stat-pill-label">Unit Armada</div>
    </div>
    <div class="stat-pill">
      <div class="stat-pill-num">{{ $totalPenyewa ?? '2K' }}+</div>
      <div class="stat-pill-label">Penyewa Aktif</div>
    </div>
    <div class="stat-pill">
      <div class="stat-pill-num">{{ $totalTransaksi ?? '8K' }}+</div>
      <div class="stat-pill-label">Transaksi</div>
    </div>
    <div class="stat-pill">
      <div class="stat-pill-num">4.9</div>
      <div class="stat-pill-label">Rating ⭐</div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ MARQUEE ═══════════════════════════ -->
<div class="marquee-wrap">
  <div class="marquee-track">
    @foreach(array_fill(0, 2, null) as $_)
      <div class="marquee-item"><i class="fa-solid fa-car-side"></i> Toyota Avanza</div>
      <div class="marquee-item"><i class="fa-solid fa-star"></i> Proses Cepat &amp; Mudah</div>
      <div class="marquee-item"><i class="fa-solid fa-car-side"></i> Honda CR-V</div>
      <div class="marquee-item"><i class="fa-solid fa-shield-halved"></i> Armada Terjamin</div>
      <div class="marquee-item"><i class="fa-solid fa-car-side"></i> Mitsubishi Xpander</div>
      <div class="marquee-item"><i class="fa-solid fa-headset"></i> Dukungan 24/7</div>
      <div class="marquee-item"><i class="fa-solid fa-car-side"></i> Daihatsu Terios</div>
      <div class="marquee-item"><i class="fa-solid fa-tag"></i> Harga Transparan</div>
    @endforeach
  </div>
</div>

<!-- ═══════════════════════════ HOW IT WORKS ═══════════════════════════ -->
<section class="how" id="cara-kerja">
  <div class="how-inner">
    <div class="how-header reveal">
      <div class="section-eyebrow">Cara Kerja</div>
      <h2 class="section-h2">Sewa dalam <span style="color:var(--gold)">4 Langkah</span> Mudah</h2>
      <p class="section-sub" style="margin:16px auto 0;">
        Dari pilih mobil hingga berkendara — semua selesai dalam hitungan menit.
      </p>
    </div>
    <div class="how-grid reveal">
      <div class="how-step">
        <div class="how-num">01</div>
        <div class="how-icon"><i class="fa-solid fa-user-plus"></i></div>
        <div class="how-title">Daftar Akun</div>
        <div class="how-desc">Buat akun penyewa gratis dalam 30 detik. Tidak perlu kartu kredit.</div>
      </div>
      <div class="how-step">
        <div class="how-num">02</div>
        <div class="how-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
        <div class="how-title">Pilih Kendaraan</div>
        <div class="how-desc">Jelajahi armada kami berdasarkan tipe, kapasitas, dan harga.</div>
      </div>
      <div class="how-step">
        <div class="how-num">03</div>
        <div class="how-icon"><i class="fa-solid fa-calendar-check"></i></div>
        <div class="how-title">Tentukan Jadwal</div>
        <div class="how-desc">Pilih tanggal sewa dan kembali. Estimasi biaya dihitung otomatis.</div>
      </div>
      <div class="how-step">
        <div class="how-num">04</div>
        <div class="how-icon"><i class="fa-solid fa-road"></i></div>
        <div class="how-title">Nikmati Perjalanan</div>
        <div class="how-desc">Konfirmasi &amp; langsung berkendara. Kembalikan tepat waktu.</div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════ FLEET ═══════════════════════════ -->
<section class="fleet" id="armada">
  <div class="fleet-inner">
    <div class="fleet-header reveal">
      <div>
        <div class="section-eyebrow">Armada Kami</div>
        <h2 class="section-h2">Kendaraan <span style="color:var(--gold)">Pilihan</span></h2>
      </div>
      <div>
        <p class="section-sub">Terawat, bersih, dan siap antar Anda ke tujuan.</p>
        <a href="{{ route('login') }}" class="btn-book"
           style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:9px;margin-top:14px;">
          Lihat Semua <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
    </div>

    <div class="fleet-grid reveal">

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?auto=format&fit=crop&w=600&q=80" alt="Toyota Avanza">
          <div class="car-img-overlay"></div>
          <div class="car-badge">Tersedia</div>
        </div>
        <div class="car-body">
          <div class="car-name">Toyota Avanza</div>
          <div class="car-brand">Toyota · MPV</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 7 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Manual</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 350.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=600&q=80" alt="Honda CR-V">
          <div class="car-img-overlay"></div>
          <div class="car-badge">Tersedia</div>
        </div>
        <div class="car-body">
          <div class="car-name">Honda CR-V</div>
          <div class="car-brand">Honda · SUV</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 5 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Otomatis</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 550.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=600&q=80" alt="BMW 3 Series">
          <div class="car-img-overlay"></div>
          <div class="car-badge-premium">Premium</div>
        </div>
        <div class="car-body">
          <div class="car-name">BMW 3 Series</div>
          <div class="car-brand">BMW · Sedan</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 5 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Otomatis</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 1.200.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=600&q=80" alt="Daihatsu Terios">
          <div class="car-img-overlay"></div>
          <div class="car-badge">Tersedia</div>
        </div>
        <div class="car-body">
          <div class="car-name">Daihatsu Terios</div>
          <div class="car-brand">Daihatsu · SUV</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 7 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Manual</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 420.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <div class="car-card">
        <div class="car-img">
          <img src="https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&w=600&q=80" alt="Mitsubishi Xpander">
          <div class="car-img-overlay"></div>
          <div class="car-badge">Tersedia</div>
        </div>
        <div class="car-body">
          <div class="car-name">Mitsubishi Xpander</div>
          <div class="car-brand">Mitsubishi · MPV</div>
          <div class="car-specs">
            <div class="car-spec"><i class="fa-solid fa-users"></i> 7 Kursi</div>
            <div class="car-spec"><i class="fa-solid fa-gas-pump"></i> Bensin</div>
            <div class="car-spec"><i class="fa-solid fa-gear"></i> Otomatis</div>
          </div>
          <div class="car-footer">
            <div class="car-price">Rp 480.000 <span>/ hari</span></div>
            <a href="{{ route('login') }}" class="btn-book">Sewa</a>
          </div>
        </div>
      </div>

      <!-- Card CTA -->
      <div class="car-card" style="display:flex;flex-direction:column;align-items:center;justify-content:center;
           padding:40px;text-align:center;min-height:300px;
           background:linear-gradient(135deg,rgba(245,166,35,.1) 0%,rgba(245,166,35,.03) 100%);
           border-color:rgba(245,166,35,.18);">
        <div style="width:62px;height:62px;border-radius:50%;background:rgba(245,166,35,.14);
             display:flex;align-items:center;justify-content:center;
             font-size:24px;color:var(--gold);margin-bottom:18px;
             animation:float 3s ease-in-out infinite;">
          <i class="fa-solid fa-car-burst"></i>
        </div>
        <div style="font-family:var(--ff-head);font-size:19px;font-weight:800;margin-bottom:10px;">
          +{{ $totalMobil ?? '40' }} Unit Lainnya
        </div>
        <div style="font-size:13px;color:rgba(255,255,255,.45);margin-bottom:22px;line-height:1.6;">
          Daftar &amp; temukan armada lengkap untuk kebutuhan Anda.
        </div>
        <a href="{{ url('/daftar') }}" class="btn-gold"
           style="display:inline-flex;align-items:center;gap:8px;padding:11px 22px;border-radius:10px;font-size:13px;">
          <i class="fa-solid fa-arrow-right"></i> Jelajahi Semua
        </a>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════ WHY US ═══════════════════════════ -->
<section class="why" id="keunggulan">
  <div class="why-inner">

    <div class="why-img-wrap reveal">
      <div class="why-img-main">
        <img src="https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=800&q=80" alt="Keunggulan" style="height:100%;">
      </div>
      <div class="why-img-float">
        <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=400&q=80" alt="Berkendara" style="height:130px;">
      </div>
      <div class="why-score">
        <div class="why-score-num">4.9★</div>
        <div class="why-score-label">Rating Pengguna</div>
      </div>
    </div>

    <div class="reveal">
      <div class="section-eyebrow">Kenapa Kami</div>
      <h2 class="section-h2">Platform Yang Bisa<br>Anda <span style="color:var(--gold)">Percaya</span></h2>
      <p class="section-sub" style="margin-top:14px;">
        Sistem yang jujur, transparan, dan ramah pengguna — untuk penyewa maupun pengelola armada.
      </p>
      <div class="why-list">
        <div class="why-item">
          <div class="why-item-icon"><i class="fa-solid fa-shield-halved"></i></div>
          <div>
            <div class="why-item-title">Armada Terverifikasi</div>
            <div class="why-item-desc">Setiap kendaraan melewati pemeriksaan berkala. Laik jalan, bersih, dan siap pakai.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-item-icon"><i class="fa-solid fa-receipt"></i></div>
          <div>
            <div class="why-item-title">Harga Transparan</div>
            <div class="why-item-desc">Tidak ada biaya tersembunyi. Harga yang Anda lihat adalah yang Anda bayar.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-item-icon"><i class="fa-solid fa-bolt"></i></div>
          <div>
            <div class="why-item-title">Stok Real-Time</div>
            <div class="why-item-desc">Ketersediaan unit diperbarui otomatis setiap transaksi. Tidak ada double booking.</div>
          </div>
        </div>
        <div class="why-item">
          <div class="why-item-icon"><i class="fa-solid fa-headset"></i></div>
          <div>
            <div class="why-item-title">Dukungan Penuh</div>
            <div class="why-item-desc">Tim kami siap membantu kapan saja melalui berbagai saluran komunikasi.</div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ═══════════════════════════ TESTIMONIALS ═══════════════════════════ -->
<section class="testi" id="testimoni">
  <div class="testi-inner">
    <div class="testi-header reveal">
      <div class="section-eyebrow" style="justify-content:center;">Testimoni</div>
      <h2 class="section-h2">Kata Mereka yang Sudah <span style="color:var(--gold)">Merasakan</span></h2>
    </div>
    <div class="testi-grid reveal">

      <div class="testi-card">
        <div class="testi-stars">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
        </div>
        <p class="testi-text">"Prosesnya gampang banget! Dari daftar sampai dapat kunci mobil cuma butuh beberapa menit. Mobilnya bersih dan terawat. Pasti balik lagi."</p>
        <div class="testi-author">
          <div class="testi-avatar">
            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80" alt="Budi">
          </div>
          <div>
            <div class="testi-name">Budi Santoso</div>
            <div class="testi-loc">Surabaya, Jawa Timur</div>
          </div>
        </div>
      </div>

      <div class="testi-card testi-card-featured">
        <div class="testi-stars">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
        </div>
        <p class="testi-text">"Sering sewa buat perjalanan keluarga. Armadanya lengkap, harganya masuk akal. Yang paling suka, kalkulasi biayanya jelas di awal."</p>
        <div class="testi-author">
          <div class="testi-avatar">
            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b606?auto=format&fit=crop&w=100&q=80" alt="Sari">
          </div>
          <div>
            <div class="testi-name">Sari Dewi</div>
            <div class="testi-loc">Malang, Jawa Timur</div>
          </div>
        </div>
      </div>

      <div class="testi-card">
        <div class="testi-stars">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i><i class="fa-regular fa-star"></i>
        </div>
        <p class="testi-text">"Pertama kali coba dan langsung terkesan. Tidak ribet, tidak ada kejutan biaya. Platform yang saya rekomendasikan untuk bisnis sewa mobil."</p>
        <div class="testi-author">
          <div class="testi-avatar">
            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=100&q=80" alt="Andi">
          </div>
          <div>
            <div class="testi-name">Andi Prasetyo</div>
            <div class="testi-loc">Ponorogo, Jawa Timur</div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══════════════════════════ CTA ═══════════════════════════ -->
<div class="cta-strip reveal">
  <div class="cta-strip-bg"></div>
  <div class="cta-strip-overlay"></div>
  <div class="cta-content">
    <div>
      <h2 class="cta-title">Siap Memulai<br>Perjalanan Anda?</h2>
      <p class="cta-sub">Daftar gratis sekarang dan sewa mobil pertama Anda hari ini.</p>
    </div>
    <a href="{{ url('/daftar') }}" class="btn-cta">
      <i class="fa-solid fa-rocket"></i> Daftar Gratis Sekarang
    </a>
  </div>
</div>

<!-- ═══════════════════════════ FOOTER ═══════════════════════════ -->
<footer>
  <div class="footer-inner">
    <div class="footer-grid">

      <div class="footer-brand">
        <a href="{{ route('home') }}" class="nav-logo" style="margin-bottom:4px;">
          <div class="nav-logo-icon"><i class="fa-solid fa-car-side"></i></div>
          <div class="nav-logo-text">Rental<em>Mobil</em></div>
        </a>
        <p>Platform manajemen armada dan sewa kendaraan terpercaya. Solusi lengkap untuk pengelola dan penyewa.</p>
        <div class="footer-social">
          <a href="#" class="social-btn"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-whatsapp"></i></a>
          <a href="#" class="social-btn"><i class="fa-brands fa-tiktok"></i></a>
        </div>
      </div>

      <div>
        <div class="footer-col-title">Navigasi</div>
        <div class="footer-links">
          <a href="#cara-kerja">Cara Kerja</a>
          <a href="#armada">Armada</a>
          <a href="#keunggulan">Keunggulan</a>
          <a href="#testimoni">Testimoni</a>
        </div>
      </div>

      <div>
        <div class="footer-col-title">Akun</div>
        <div class="footer-links">
          <a href="{{ route('login') }}">Masuk</a>
          <a href="{{ url('/daftar') }}">Daftar</a>
          <a href="{{ route('profil') }}">Profil Saya</a>
          <a href="{{ route('penyewa.riwayat') }}">Riwayat Sewa</a>
        </div>
      </div>

      <div>
        <div class="footer-col-title">Kontak</div>
        <div class="footer-links">
          <a href="#"><i class="fa-solid fa-phone"></i> +62 812 3456 7890</a>
          <a href="#"><i class="fa-solid fa-envelope"></i> hello@rentalmobil.id</a>
          <a href="#"><i class="fa-solid fa-location-dot"></i> Ponorogo, Jawa Timur</a>
        </div>
      </div>

    </div>
    <div class="footer-bottom">
      <div class="footer-copy">© {{ date('Y') }} RentalMobil. Semua hak dilindungi.</div>
      <div class="footer-badge">Dibangun dengan <span>♥</span> untuk kemudahan berkendara</div>
    </div>
  </div>
</footer>

<!-- ═══════════════════════════ SCRIPTS ═══════════════════════════ -->
<script>
// Navbar scroll effect
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 40);
});

// Scroll reveal
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 100);
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.08 });

document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});
</script>
</body>
</html>
