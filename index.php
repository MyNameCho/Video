<?php
// Start session at the very beginning
session_start();

// Set session variables if not already set
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 'guest_' . uniqid();
    $_SESSION['visit_time'] = date('Y-m-d H:i:s');
    $_SESSION['page_views'] = 1;
} else {
    $_SESSION['page_views']++;
}

// Optional: Set session timeout (24 hours)
if (!isset($_SESSION['last_activity'])) {
    $_SESSION['last_activity'] = time();
} else {
    // Check if session has expired (24 hours = 86400 seconds)
    if (time() - $_SESSION['last_activity'] > 86400) {
        session_unset();
        session_destroy();
        session_start();
        $_SESSION['user_id'] = 'guest_' . uniqid();
        $_SESSION['visit_time'] = date('Y-m-d H:i:s');
        $_SESSION['page_views'] = 1;
    }
    $_SESSION['last_activity'] = time();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TikTok Comment Scraper - AI Sentiment Analysis</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ff0050 0%, #000000 30%, #00f2ea 100%);
            min-height: 100vh;
            color: white;
            overflow-x: hidden;
        }

        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px;
        }

        .floating-elements {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            pointer-events: none;
            z-index: 1;
        }

        .floating-icon {
            position: absolute;
            font-size: 2rem;
            animation: float 6s ease-in-out infinite;
            opacity: 0.6;
        }

        .floating-icon:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-icon:nth-child(2) {
            top: 60%;
            right: 15%;
            animation-delay: 1s;
        }

        .floating-icon:nth-child(3) {
            bottom: 20%;
            left: 20%;
            animation-delay: 2s;
        }

        .floating-icon:nth-child(4) {
            top: 30%;
            right: 25%;
            animation-delay: 3s;
        }

        .floating-icon:nth-child(5) {
            bottom: 40%;
            right: 10%;
            animation-delay: 4s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(180deg);
            }
        }

        .hero-content {
            text-align: center;
            max-width: 800px;
            z-index: 2;
            position: relative;
        }

        .logo {
            font-size: 4rem;
            margin-bottom: 20px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(45deg, #ffffff, #00f2ea, #ff0050);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: slideInUp 1s ease-out;
        }

        .hero-subtitle {
            font-size: 1.4rem;
            margin-bottom: 30px;
            opacity: 0.9;
            line-height: 1.6;
            animation: slideInUp 1s ease-out 0.2s both;
        }

        .hero-description {
            font-size: 1.1rem;
            margin-bottom: 40px;
            opacity: 0.8;
            line-height: 1.8;
            animation: slideInUp 1s ease-out 0.4s both;
        }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cta-button {
            display: inline-block;
            padding: 18px 40px;
            background: linear-gradient(45deg, #ff0050, #ff4081);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 600;
            transition: all 0.3s ease;
            animation: slideInUp 1s ease-out 0.6s both;
            box-shadow: 0 10px 30px rgba(255, 0, 80, 0.3);
        }

        .cta-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(255, 0, 80, 0.5);
            background: linear-gradient(45deg, #ff4081, #ff0050);
        }

        .features-section {
            padding: 100px 20px;
            background: rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 60px;
            background: linear-gradient(45deg, #ffffff, #00f2ea);
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-bottom: 80px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.15);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            display: block;
        }

        .feature-title {
            font-size: 1.4rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #00f2ea;
        }

        .feature-description {
            opacity: 0.9;
            line-height: 1.6;
        }

        .stats-section {
            background: linear-gradient(135deg, rgba(255, 0, 80, 0.1), rgba(0, 242, 234, 0.1));
            padding: 80px 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            color: #ff0050;
            display: block;
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.8;
        }

        .how-it-works {
            padding: 100px 20px;
            background: rgba(0, 0, 0, 0.05);
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-top: 60px;
        }

        .step-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            position: relative;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .step-card:hover {
            border-color: rgba(255, 0, 80, 0.3);
            transform: scale(1.02);
        }

        .step-number {
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 40px;
            background: linear-gradient(45deg, #ff0050, #00f2ea);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .step-title {
            margin: 20px 0 15px;
            font-size: 1.3rem;
            font-weight: 600;
            color: #00f2ea;
        }

        .step-description {
            opacity: 0.9;
            line-height: 1.5;
        }

        .footer {
            background: rgba(0, 0, 0, 0.3);
            padding: 40px 20px;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .footer-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .footer-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #00f2ea;
        }

        .footer-text {
            opacity: 0.8;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .scroll-indicator {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            animation: bounce 2s infinite;
            font-size: 2rem;
            opacity: 0.7;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateX(-50%) translateY(0);
            }
            40% {
                transform: translateX(-50%) translateY(-10px);
            }
            60% {
                transform: translateX(-50%) translateY(-5px);
            }
        }

        .tech-stack {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .tech-item {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px 25px;
            border-radius: 25px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .tech-item:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .hero-description {
                font-size: 1rem;
            }
            
            .floating-icon {
                font-size: 1.5rem;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .steps-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="floating-elements">
            <div class="floating-icon">💬</div>
            <div class="floating-icon">📊</div>
            <div class="floating-icon">🤖</div>
            <div class="floating-icon">📱</div>
            <div class="floating-icon">⚡</div>
        </div>
        
        <div class="hero-content">
            <div class="logo">🚀</div>
            <h1 class="hero-title">TikTok Comment Scraper</h1>
            <p class="hero-subtitle">Analisis Sentimen AI untuk Komentar TikTok</p>
            <p class="hero-description">
                Ekstrak dan analisis komentar TikTok dengan teknologi AI terdepan. 
                Dapatkan insights mendalam tentang sentimen audiens, deteksi emosi, 
                dan rekomendasi strategis untuk konten Anda.
            </p>
            <a href="login.php" class="cta-button">Mulai Analisis Sekarang</a>
        </div>

        <div class="scroll-indicator">⬇️</div>
    </div>

    <div class="features-section">
        <div class="container">
            <h2 class="sectixcon-title">Fitur Unggulan</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon">🎯</span>
                    <h3 class="feature-title">Scraping Otomatis</h3>
                    <p class="feature-description">
                        Ekstrak komentar TikTok secara otomatis dengan API Apify. 
                        Mendukung video dari creator manapun dengan rate limiting yang aman.
                    </p>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">🧠</span>
                    <h3 class="feature-title">AI Sentiment Analysis</h3>
                    <p class="feature-description">
                        Analisis sentimen real-time dengan dukungan bahasa Indonesia dan Inggris. 
                        Klasifikasi positif, negatif, dan netral dengan akurasi tinggi.
                    </p>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">😊</span>
                    <h3 class="feature-title">Deteksi Emosi</h3>
                    <p class="feature-description">
                        Identifikasi emosi spesifik seperti kebahagiaan, kemarahan, kesedihan, 
                        kejutan, dan cinta dari setiap komentar.
                    </p>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">📈</span>
                    <h3 class="feature-title">Machine Learning Models</h3>
                    <p class="feature-description">
                        Implementasi SVM dan GBM classifier untuk prediksi sentimen 
                        dengan visualisasi performa model yang komprehensif.
                    </p>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">📊</span>
                    <h3 class="feature-title">Visualisasi Interaktif</h3>
                    <p class="feature-description">
                        Dashboard dengan chart dan grafik interaktif menggunakan Chart.js. 
                        Analisis keyword dan tren emosi yang mudah dipahami.
                    </p>
                </div>
                
                <div class="feature-card">
                    <span class="feature-icon">💡</span>
                    <h3 class="feature-title">Smart Recommendations</h3>
                    <p class="feature-description">
                        Dapatkan rekomendasi strategis berdasarkan analisis sentimen 
                        untuk meningkatkan engagement dan reach konten Anda.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="stats-section">
        <div class="container">
            <h2 class="section-title">Mengapa Pilih Kami?</h2>
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">92%</span>
                    <span class="stat-label">Akurasi Model GBM</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">87%</span>
                    <span class="stat-label">Akurasi Model SVM</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100+</span>
                    <span class="stat-label">Komentar per Analisis</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">5</span>
                    <span class="stat-label">Jenis Emosi Terdeteksi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="how-it-works">
        <div class="container">
            <h2 class="section-title">Cara Kerja</h2>
            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3 class="step-title">Input URL & Token</h3>
                    <p class="step-description">
                        Masukkan API token Apify dan URL video TikTok yang ingin dianalisis.
                    </p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3 class="step-title">Scraping Otomatis</h3>
                    <p class="step-description">
                        Sistem akan mengekstrak komentar secara otomatis dengan multiple fallback strategies.
                    </p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3 class="step-title">AI Analysis</h3>
                    <p class="step-description">
                        AI menganalisis sentimen, emosi, dan keyword dari setiap komentar yang terkumpul.
                    </p>
                </div>
                
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h3 class="step-title">Visualisasi & Export</h3>
                    <p class="step-description">
                        Lihat hasil dalam dashboard interaktif dan export data dalam format JSON/CSV.
                    </p>
                </div>
            </div>

            <div class="tech-stack">
                <div class="tech-item">JavaScript ES6+</div>
                <div class="tech-item">Chart.js</div>
                <div class="tech-item">Apify API</div>
                <div class="tech-item">Machine Learning</div>
                <div class="tech-item">Sentiment Analysis</div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-content">
            <h3 class="footer-title">Siap Memulai Analisis?</h3>
            <p class="footer-text">
                Dapatkan insights mendalam tentang reaksi audiens terhadap konten TikTok Anda. 
                Tingkatkan engagement dan buat konten yang lebih resonan dengan AI-powered analysis.
            </p>
            <a href="login.php" class="cta-button">Launch Scraper Tool</a>
        </div>
    </div>

    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        // Hide scroll indicator when scrolling
        window.addEventListener('scroll', () => {
            const scrollIndicator = document.querySelector('.scroll-indicator');
            if (window.scrollY > 100) {
                scrollIndicator.style.opacity = '0';
            } else {
                scrollIndicator.style.opacity = '0.7';
            }
        });

        // Animate stats numbers on scroll
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumber = entry.target.querySelector('.stat-number');
                    const finalNumber = statNumber.textContent;
                    const isPercentage = finalNumber.includes('%');
                    const number = parseInt(finalNumber.replace(/[^\d]/g, ''));
                    
                    let current = 0;
                    const increment = number / 50;
                    const timer = setInterval(() => {
                        current += increment;
                        if (current >= number) {
                            current = number;
                            clearInterval(timer);
                        }
                        statNumber.textContent = Math.floor(current) + (isPercentage ? '%' : '+');
                    }, 30);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.stat-item').forEach(item => {
            observer.observe(item);
        });

        // Add loading animation to CTA button
        document.querySelectorAll('.cta-button').forEach(button => {
            button.addEventListener('click', function(e) {
                if (this.href && this.href.includes('scraper.html')) {
                    this.innerHTML = '<div style="display: inline-block; width: 20px; height: 20px; border: 2px solid #ffffff; border-top: 2px solid transparent; border-radius: 50%; animation: spin 1s linear infinite; margin-right: 10px;"></div>Loading...';
                }
            });
        });
    </script>
</body>
</html>