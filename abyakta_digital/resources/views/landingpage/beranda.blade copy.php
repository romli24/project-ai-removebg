@extends('landingpage.layouts.app')

@section('content')

<!-- HERO -->
<section class="hero">
  <div class="hero-content">
    <div class="hero-badge">Didukung Teknologi AI</div>
    <h1>Hapus Background<em>Dalam Hitungan Detik</em></h1>
    <p class="hero-sub">Teknologi AI kami memproses gambarmu secara instan — tidak perlu skill desain. Hasilkan foto profesional dengan background bersih langsung dari browser.</p>
    <div class="hero-btns">
      <a href="#" class="btn-primary">🚀 Coba Sekarang — Gratis</a>
      <a href="#features" class="btn-secondary">Lihat Semua Fitur ↓</a>
    </div>
  </div>
  <div class="hero-visual">
    <div class="upload-card">
      <div class="upload-zone" id="uploadZone">
        <input type="file" id="fileInput" name="image" hidden accept="image/*">
        <div class="upload-icon">🖼</div>
        <p><strong>Seret & Lepas gambarmu di sini</strong><br>atau klik untuk memilih file</p>
        <div class="upload-formats">
          <span class="fmt-tag">PNG</span>
          <span class="fmt-tag">JPG</span>
          <span class="fmt-tag">WEBP</span>
          <span class="fmt-tag">HEIC</span>
        </div>
      </div>
    <a id="downloadBtn" download>Download Hasil</a>
        <div class="stat-item">
          <div class="stat-num">10M+</div>
          <div class="stat-lbl">Gambar diproses</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">0.3s</div>
          <div class="stat-lbl">Rata-rata waktu</div>
        </div>
        <div class="stat-item">
          <div class="stat-num">99%</div>
          <div class="stat-lbl">Akurasi AI</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="features-section" id="features">
  <div class="section-label">Fitur Unggulan</div>
  <h2 class="section-title">Semua Kebutuhanmu<br>Dalam Satu Platform</h2>
  <p class="section-desc">Dari penghapusan background hingga peningkatan kualitas gambar — semua alat yang kamu butuhkan tersedia di sini.</p>
  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-icon">✂</div>
      <h3>Remove Background</h3>
      <p>Hapus background gambar secara otomatis dengan presisi tinggi. Cocok untuk foto produk, potret, dan objek apa pun.</p>
      <span class="feature-tag">Unggulan</span>
    </div>
    <div class="feature-card">
      <div class="feature-icon">✨</div>
      <h3>Perbaiki Kualitas Foto</h3>
      <p>Tingkatkan resolusi dan kejernihan gambar menggunakan AI upscaling hingga 4×. Ubah foto buram menjadi tajam dan detail.</p>
      <span class="feature-tag">AI Powered</span>
    </div>
    <div class="feature-card">
      <div class="feature-icon">🎨</div>
      <h3>Ganti Background</h3>
      <p>Pilih dari ratusan template background atau unggah sendiri. Sesuaikan dengan brand atau keperluan kreatifmu.</p>
      <span class="feature-tag">Kreatif</span>
    </div>
    <div class="feature-card">
      <div class="feature-icon">📦</div>
      <h3>Proses Massal</h3>
      <p>Upload hingga 500 gambar sekaligus dan proses semua dalam sekejap. Hemat waktu untuk keperluan bisnis dan e-commerce.</p>
      <span class="feature-tag">Bisnis</span>
    </div>
    <div class="feature-card">
      <div class="feature-icon">🔗</div>
      <h3>API Integrasi</h3>
      <p>Hubungkan langsung ke aplikasimu melalui REST API. Dokumentasi lengkap dan SDK tersedia untuk berbagai bahasa pemrograman.</p>
      <span class="feature-tag">Developer</span>
    </div>
    <div class="feature-card">
      <div class="feature-icon">🖌</div>
      <h3>Editor Gambar Lanjutan</h3>
      <p>Crop, resize, tambah watermark, dan sesuaikan warna — editor built-in yang intuitif untuk finishing sempurna tanpa software tambahan.</p>
      <span class="feature-tag">Pro</span>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="how-section" id="how">
  <div class="section-label">Cara Kerja</div>
  <h2 class="section-title">Mudah, Cepat, dan Akurat</h2>
  <p class="section-desc">Cukup tiga langkah sederhana untuk mendapatkan hasil yang profesional.</p>
  <div class="steps-row">
    <div class="step">
      <div class="step-num">1</div>
      <h4>Upload Gambar</h4>
      <p>Seret & lepas foto atau pilih dari perangkatmu. Mendukung PNG, JPG, WEBP, dan HEIC hingga 50MB.</p>
    </div>
    <div class="step">
      <div class="step-num">2</div>
      <h4>AI Memproses</h4>
      <p>Algoritma deep learning kami mendeteksi dan memisahkan objek dari background secara otomatis dalam milidetik.</p>
    </div>
    <div class="step">
      <div class="step-num">3</div>
      <h4>Download Hasil</h4>
      <p>Unduh gambar dengan background transparan (PNG) atau dengan background baru sesuai pilihanmu.</p>
    </div>
  </div>
</section>

<!-- PRICING -->
<section class="pricing-section" id="pricing">
  <div class="section-label">Harga</div>
  <h2 class="section-title">Pilih Paket yang Tepat</h2>
  <p class="section-desc">Mulai gratis, upgrade kapan saja. Tidak ada biaya tersembunyi.</p>
  <div class="pricing-grid">
    <div class="price-card">
      <div class="plan-name">Gratis</div>
      <div class="plan-price"><sup>Rp</sup>0</div>
      <div class="plan-period">selamanya gratis</div>
      <ul class="plan-features">
        <li>30 gambar per bulan</li>
        <li>Resolusi hingga 1MP</li>
        <li>Format PNG & JPG</li>
        <li>Watermark Abyakta Digital</li>
      </ul>
      <a href="#" class="btn-plan">Mulai Gratis</a>
    </div>
    <div class="price-card featured">
      <div class="popular-badge">Paling Populer</div>
      <div class="plan-name">Pro</div>
      <div class="plan-price"><sup>Rp</sup>89K</div>
      <div class="plan-period">per bulan, tagih tahunan</div>
      <ul class="plan-features">
        <li>500 gambar per bulan</li>
        <li>Resolusi hingga 25MP</li>
        <li>Semua format didukung</li>
        <li>Tanpa watermark</li>
        <li>AI Upscaling 4×</li>
        <li>Ganti background premium</li>
      </ul>
      <a href="#" class="btn-plan">Pilih Pro</a>
    </div>
    <div class="price-card">
      <div class="plan-name">Bisnis</div>
      <div class="plan-price"><sup>Rp</sup>299K</div>
      <div class="plan-period">per bulan, tagih tahunan</div>
      <ul class="plan-features">
        <li>Gambar tak terbatas</li>
        <li>Resolusi full 50MP</li>
        <li>Proses massal 500 file</li>
        <li>API akses penuh</li>
        <li>Dukungan prioritas</li>
        <li>Dashboard tim & analitik</li>
      </ul>
      <a href="#" class="btn-plan">Pilih Bisnis</a>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="testimonials-section">
  <div class="section-label">Testimoni</div>
  <h2 class="section-title">Dipercaya Ribuan Pengguna</h2>
  <div class="testi-grid">
    <div class="testi-card">
      <div class="quote-mark">"</div>
      <div class="stars">★★★★★</div>
      <p class="testi-text">Abyakta Digital mengubah alur kerja toko online saya sepenuhnya. Ratusan foto produk selesai dalam hitungan menit, hasilnya bersih dan profesional.</p>
      <div class="testi-author">
        <div class="avatar">DW</div>
        <div>
          <div class="author-name">Dewi Wulandari</div>
          <div class="author-role">Owner, Butik Serasi</div>
        </div>
      </div>
    </div>
    <div class="testi-card">
      <div class="quote-mark">"</div>
      <div class="stars">★★★★★</div>
      <p class="testi-text">Sebagai fotografer freelance, saya butuh alat yang cepat dan akurat. Abyakta Digital jauh lebih baik dari tools lain yang pernah saya coba — detailnya luar biasa.</p>
      <div class="testi-author">
        <div class="avatar">RP</div>
        <div>
          <div class="author-name">Rizky Pratama</div>
          <div class="author-role">Fotografer Profesional</div>
        </div>
      </div>
    </div>
    <div class="testi-card">
      <div class="quote-mark">"</div>
      <div class="stars">★★★★★</div>
      <p class="testi-text">API-nya sangat mudah diintegrasikan ke platform kami. Tim support responsif dan dokumentasinya lengkap. Sangat recommended untuk developer!</p>
      <div class="testi-author">
        <div class="avatar">AS</div>
        <div>
          <div class="author-name">Andi Saputra</div>
          <div class="author-role">CTO, Toko Digital ID</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA BANNER -->
<section class="cta-section">
  <h2>Siap Mulai Sekarang?</h2>
  <p>Bergabung dengan lebih dari 200.000 pengguna yang sudah merasakan manfaatnya.<br>Gratis selamanya, tanpa kartu kredit.</p>
  <a href="#" class="btn-primary" style="display:inline-flex; position:relative;">🚀 Mulai Gratis Sekarang</a>
</section>

@endsection

<script>
document.addEventListener("DOMContentLoaded", function () {

    const uploadZone = document.getElementById('uploadZone');
    const fileInput = document.getElementById('fileInput');
    const preview = document.getElementById('preview');
    const loadingText = document.getElementById('loading');
    const downloadBtn = document.getElementById('downloadBtn');

    if (!uploadZone) {
        console.error("uploadZone tidak ditemukan");
        return;
    }

    // klik → buka file
    uploadZone.addEventListener('click', () => {
        fileInput.click();
    });

    // drag over
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.style.border = "2px dashed #00c853";
    });

    // drag leave
    uploadZone.addEventListener('dragleave', () => {
        uploadZone.style.border = "";
    });

    // drop file
    uploadZone.addEventListener('drop', (e) => {
        e.preventDefault();
        uploadZone.style.border = "";

        const file = e.dataTransfer.files[0];
        handleFile(file);
    });

    // pilih file manual
    fileInput.addEventListener('change', () => {
        handleFile(fileInput.files[0]);
    });

    async function handleFile(file) {
        if (!file) return;

        // preview awal
        preview.src = URL.createObjectURL(file);
        preview.style.display = "block";

        loadingText.innerText = "Processing AI...";
        downloadBtn.style.display = "none";

        let formData = new FormData();
        formData.append('image', file);

        try {
            let response = await fetch('/remove-bg', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            let data = await response.json();

            preview.src = data.image;
            loadingText.innerText = "Selesai ✅";

            downloadBtn.href = data.image;
            downloadBtn.style.display = "inline-block";

        } catch (error) {
            console.error(error);
            loadingText.innerText = "Gagal memproses ❌";
        }
    }

});
</script>
<script>
    uploadZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        uploadZone.classList.add('dragover');
    });

    uploadZone.addEventListener('dragleave', () => {
        uploadZone.classList.remove('dragover');
    });
</script>
