<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AttendSmart</title>

<link rel="stylesheet" href="style.css">

<link rel="icon" type="image/png" href="../../public/img/favicon.png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        <img src="../../public/img/favicon.png" alt="">
        AttendSmart</span>
    </div>

    <ul class="nav-menu">

        <li><a href="#home">Home</a></li>
        <li><a href="#fitur">Fitur</a></li>
        <li><a href="#dashboard">Dashboard</a></li>
        <li><a href="#tentang">Tentang</a></li>
        <li><a href="#developer">Developer</a></li>
        <li><a href="#kontak">Kontak</a></li>

    </ul>

    <a href="index.html" class="btn-login">
        Login
    </a>

</nav>

<!-- HERO -->

<section class="hero" id="home">

    <div class="hero-center reveal">

        <span class="badge-title">
            SMART ATTENDANCE, BETTER MANAGEMENT
        </span>

        <h1>
            Presensi RFID Cerdas Untuk Sekolah Digital
        </h1>

        <p>
            AttendSmart membantu sekolah mencatat kehadiran siswa secara real-time,
            otomatis, dan modern menggunakan teknologi RFID yang terintegrasi dengan dashboard website.
        </p>

        <div class="hero-button">
            <a href="index.html" class="btn-primary">Mulai Sekarang</a>
            <a href="#cara-kerja" class="btn-secondary">Lihat Cara Kerja</a>
        </div>

    </div>

    <div class="hero-showcase reveal">

        <div class="hero-glow"></div>

        <div class="floating-card card-1">
            <i class="bi bi-credit-card-2-front-fill"></i>
            RFID Scan Active
        </div>

        <div class="floating-card card-2">
            <i class="bi bi-bar-chart-fill"></i>
            Dashboard Real-Time
        </div>

        <div class="floating-card card-3">
            <i class="bi bi-shield-check"></i>
            Secure Database
        </div>

        <img src="../../public/img/product.png" alt="AttendSmart">

    </div>

</section>

<!-- STATS -->

<section class="stats">

    <div class="stats-card reveal">
        <h2><span class="counter" data-target="98">0</span>%</h2>
        <p>Efisiensi Presensi</p>
    </div>

    <div class="stats-card reveal">
        <h2><span class="counter" data-target="100">0</span>%</h2>
        <p>Realtime Monitoring</p>
    </div>

    <div class="stats-card reveal">
        <h2><span class="counter" data-target="85">0</span>%</h2>
        <p>Lebih Cepat Direkap</p>
    </div>

    <div class="stats-card reveal">
        <h2><span class="counter" data-target="24">0</span>/7</h2>
        <p>Akses Dashboard</p>
    </div>

</section>

<!-- FITUR -->

<section class="fitur" id="fitur">

    <div class="section-title reveal">

        <span>FEATURES</span>

        <h2>
            Fitur Unggulan AttendSmart
        </h2>

        <p>
            Dirancang untuk mendukung digitalisasi presensi sekolah modern
        </p>

    </div>

    <div class="fitur-grid">

        <div class="fitur-card reveal">

            <i class="bi bi-broadcast"></i>

            <h3>Realtime Attendance</h3>

            <p>
                Data presensi langsung masuk ke sistem setelah kartu RFID di-scan.
            </p>

        </div>

        <div class="fitur-card reveal">

            <i class="bi bi-bar-chart-fill"></i>

            <h3>Interactive Dashboard</h3>

            <p>
                Monitoring data siswa dengan tampilan visual yang modern dan informatif.
            </p>

        </div>

        <div class="fitur-card reveal">

            <i class="bi bi-file-earmark-text-fill"></i>

            <h3>Automatic Report</h3>

            <p>
                Generate laporan presensi harian hingga bulanan secara otomatis.
            </p>

        </div>

        <div class="fitur-card reveal">

            <i class="bi bi-cloud-check-fill"></i>

            <h3>Database Integration</h3>

            <p>
                Data tersimpan aman dan mudah diakses melalui website.
            </p>

        </div>

        <div class="fitur-card reveal">

            <i class="bi bi-phone-fill"></i>

            <h3>Responsive Design</h3>

            <p>
                Tampilan tetap optimal di laptop, tablet, maupun smartphone.
            </p>

        </div>

        <div class="fitur-card reveal">

            <i class="bi bi-shield-lock-fill"></i>

            <h3>Secure System</h3>

            <p>
                Sistem login admin dan guru dengan autentikasi yang aman.
            </p>

        </div>

    </div>

</section>

<section class="cara-kerja" id="cara-kerja">

    <div class="section-title reveal">
        <span>HOW IT WORKS</span>
        <h2>Cara Kerja AttendSmart</h2>
        <p>Alur presensi dibuat sederhana, cepat, dan mudah dipahami.</p>
    </div>

    <div class="workflow">

        <div class="work-card reveal">
            <div class="work-number">01</div>
            <i class="bi bi-person-vcard-fill"></i>
            <h3>Siswa Tap Kartu</h3>
            <p>Siswa menempelkan kartu RFID pada reader AttendSmart.</p>
        </div>

        <div class="work-card reveal">
            <div class="work-number">02</div>
            <i class="bi bi-wifi"></i>
            <h3>Data Terkirim</h3>
            <p>UID kartu diproses dan dikirim ke sistem presensi.</p>
        </div>

        <div class="work-card reveal">
            <div class="work-number">03</div>
            <i class="bi bi-database-check"></i>
            <h3>Database Update</h3>
            <p>Sistem mencatat status hadir, waktu masuk, dan data siswa.</p>
        </div>

        <div class="work-card reveal">
            <div class="work-number">04</div>
            <i class="bi bi-speedometer2"></i>
            <h3>Dashboard Tampil</h3>
            <p>Admin dan guru dapat memantau data secara real-time.</p>
        </div>

    </div>

</section>


<!-- DASHBOARD -->

<section class="dashboard-preview" id="dashboard">

    <div class="dashboard-text reveal">

        <span>DASHBOARD</span>

        <h2>
            Dashboard Interaktif dan Modern
        </h2>

        <p>
            AttendSmart menghadirkan dashboard visual yang memudahkan monitoring 
            data kehadiran siswa secara cepat, real-time, dan efisien.
        </p>

        <ul>

            <li>
                <i class="bi bi-check-circle-fill"></i>
                Monitoring data presensi real-time
            </li>

            <li>
                <i class="bi bi-check-circle-fill"></i>
                Rekap laporan otomatis
            </li>

            <li>
                <i class="bi bi-check-circle-fill"></i>
                Tampilan modern dan mudah dipahami
            </li>

        </ul>

    </div>

    <div class="dashboard-image reveal">

        <img src="../../public/img/dashboard.png" alt="Dashboard">

    </div>

</section>

<!-- ABOUT -->

<section class="tentang" id="tentang">

    <div class="section-title reveal">

        <span>ABOUT SYSTEM</span>

        <h2>
            Tentang AttendSmart
        </h2>

    </div>

    <div class="tentang-box reveal">

        <p>
            AttendSmart merupakan sistem presensi berbasis RFID yang dibuat untuk membantu sekolah 
            dalam proses digitalisasi absensi agar lebih cepat, modern, dan efisien.
        </p>

        <p>
            Sistem ini mendukung monitoring kehadiran secara real-time, pengelolaan data siswa, 
            integrasi database, serta laporan otomatis berbasis website.
        </p>

    </div>

</section>

<!-- DEVELOPER -->

<section class="developer" id="developer">

    <div class="section-title reveal">

        <span>DEVELOPER TEAM</span>

        <h2>
            Meet Our Team
        </h2>

    </div>

    <div class="developer-grid">

        <div class="developer-card reveal">

            <i class="bi bi-cpu-fill"></i>

            <h3>Novan Harvian</h3>

            <span>IoT Developer</span>

        </div>

        <div class="developer-card reveal">

            <i class="bi bi-server"></i>

            <h3>Rifa Almaqhvira</h3>

            <span>Backend Developer</span>

        </div>

        <div class="developer-card reveal">

            <i class="bi bi-palette-fill"></i>

            <h3>Salma Rahayu Nisa</h3>

            <span>Front End Developer</span>

        </div>

    </div>

</section>

<!-- CTA -->

<section class="cta reveal">

    <h2>
        Ready To Experience Smart Attendance?
    </h2>

    <p>
        Digitalisasi sistem presensi sekolah dengan teknologi RFID modern.
    </p>

    <a href="index.html">
        Mulai Sekarang
    </a>

</section>

<!-- FOOTER -->

<footer id="kontak">

    <div class="footer-content">

        <div>

            <h3>AttendSmart</h3>

            <p>
                Smart Attendance, Better Management
            </p>

        </div>

        <div class="footer-menu">

            <a href="#home">Home</a>
            <a href="#fitur">Fitur</a>
            <a href="#developer">Developer</a>

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            AttendSmart Version 1.0
        </p>

        <p>
            SMKN 1 Cimahi Open House 2026
        </p>

    </div>

</footer>

<script>
const reveals = document.querySelectorAll(".reveal");

function revealOnScroll(){
    reveals.forEach((el) => {
        const windowHeight = window.innerHeight;
        const elementTop = el.getBoundingClientRect().top;

        if(elementTop < windowHeight - 100){
            el.classList.add("active");
        }
    });
}

window.addEventListener("scroll", revealOnScroll);
window.addEventListener("load", revealOnScroll);

const counters = document.querySelectorAll(".counter");
let counterStarted = false;

function startCounters(){
    if(counterStarted) return;

    const statsSection = document.querySelector(".stats");
    const sectionTop = statsSection.getBoundingClientRect().top;

    if(sectionTop < window.innerHeight - 80){
        counterStarted = true;

        counters.forEach(counter => {
            const target = +counter.dataset.target;
            let current = 0;
            const speed = 28;

            const updateCounter = () => {
                const increment = Math.ceil(target / 45);

                if(current < target){
                    current += increment;
                    counter.innerText = current > target ? target : current;
                    setTimeout(updateCounter, speed);
                }else{
                    counter.innerText = target;
                }
            };

            updateCounter();
        });
    }
}

window.addEventListener("scroll", startCounters);
window.addEventListener("load", startCounters);
</script>

</body>
</html>