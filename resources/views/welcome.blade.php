<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Alif Rizal | Portfolio</title>
    <link rel="icon" href="assets/img/favicon.ico" />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0a0e14;
            --bg-secondary: #141922;
            --bg-card: #1a1f2e;
            --text-primary: #f0f4f8;
            --text-secondary: #b8c5d0;
            --text-muted: #7a8a99;
            --accent-primary: #ff6b35;
            --accent-glow: rgba(255, 107, 53, 0.25);
            --border-subtle: rgba(255, 255, 255, 0.06);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Aurora Background Effect */
        .aurora-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                #0a0e14 0%, 
                #1a1f2e 20%,
                rgba(255, 107, 53, 0.1) 40%, 
                rgba(79, 172, 254, 0.08) 60%,
                #1a1f2e 80%,
                #0a0e14 100%
            );
            background-size: 400% 400%;
            animation: aurora-animation 20s ease infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes aurora-animation {
            0% { background-position: 0% 50%; }
            25% { background-position: 100% 50%; }
            50% { background-position: 50% 100%; }
            75% { background-position: 0% 50%; }
            100% { background-position: 0% 50%; }
        }

        .aurora-glow {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 15% 20%, rgba(255, 107, 53, 0.15) 0%, transparent 35%),
                radial-gradient(circle at 85% 80%, rgba(79, 172, 254, 0.1) 0%, transparent 35%);
            animation: glow-pulse 15s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        @keyframes glow-pulse {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        /* Noise Texture */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noiseFilter'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noiseFilter)' opacity='0.03'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 1;
        }

        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 32px;
            position: relative;
            z-index: 2;
        }

        /* Header / Hero Section */
        header {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 120px 0 80px;
        }

        .hero-content {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 64px;
            align-items: center;
            width: 100%;
        }

        .hero-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 56px;
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }

        .hero-text h1 span {
            color: var(--accent-primary);
            font-style: italic;
            position: relative;
            display: inline-block;
        }

        .hero-text h1 span::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--accent-primary), transparent);
            opacity: 0.5;
        }

        .hero-text p {
            font-size: 18px;
            color: var(--text-secondary);
            margin-bottom: 36px;
            max-width: 520px;
            line-height: 1.7;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn {
            padding: 14px 32px;
            border-radius: 8px;
            border: none;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn span {
            position: relative;
            z-index: 1;
        }

        .btn.primary {
            background: var(--accent-primary);
            color: var(--bg-primary);
            box-shadow: 0 4px 16px var(--accent-glow);
        }

        .btn.primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px var(--accent-glow);
        }

        .btn.secondary {
            background: transparent;
            border: 1.5px solid var(--border-subtle);
            color: var(--text-primary);
        }

        .btn.secondary:hover {
            border-color: var(--accent-primary);
            background: rgba(255, 107, 53, 0.05);
        }

        .hero-image {
            display: flex;
            justify-content: center;
            position: relative;
        }

        .hero-image::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 320px;
            height: 320px;
            background: radial-gradient(circle, var(--accent-glow), transparent 70%);
            border-radius: 50%;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 0.5; transform: translate(-50%, -50%) scale(1); }
            50% { opacity: 0.8; transform: translate(-50%, -50%) scale(1.1); }
        }

        .hero-image img {
            width: 280px;
            height: 280px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--bg-card);
            position: relative;
            z-index: 1;
            box-shadow: 
                0 0 0 1px var(--border-subtle),
                0 20px 60px rgba(0, 0, 0, 0.4);
        }

        /* Sections */
        section {
            padding: 80px 0;
        }

        section h2 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            font-weight: 700;
            margin-bottom: 48px;
            letter-spacing: -0.01em;
            position: relative;
            display: inline-block;
        }

        section h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--accent-primary);
            border-radius: 2px;
        }

        /* Cards */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            background: var(--bg-card);
            padding: 32px;
            border-radius: 12px;
            border: 1px solid var(--border-subtle);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.05) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.4s;
        }

        .card:hover::before {
            opacity: 1;
        }

        .card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 107, 53, 0.3);
            box-shadow: 
                0 0 0 1px rgba(255, 107, 53, 0.1),
                0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .card p {
            position: relative;
            z-index: 1;
            color: var(--text-secondary);
            line-height: 1.7;
        }

        .card strong {
            color: var(--text-primary);
        }

        /* Skills Grid */
        .skill-card {
            background: var(--bg-card);
            padding: 28px;
            border-radius: 12px;
            border: 1px solid var(--border-subtle);
            text-align: center;
            font-weight: 500;
            font-size: 16px;
            color: var(--text-primary);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .skill-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 107, 53, 0.1), transparent);
            transition: left 0.6s;
        }

        .skill-card:hover::before {
            left: 100%;
        }

        .skill-card:hover {
            transform: translateY(-4px);
            border-color: var(--accent-primary);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.25);
            color: var(--accent-primary);
        }

        /* Project Cards */
        .project-card {
            background: var(--bg-card);
            padding: 36px;
            border-radius: 12px;
            border: 1px solid var(--border-subtle);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .project-card::after {
            content: '→';
            position: absolute;
            right: 24px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 28px;
            color: var(--accent-primary);
            opacity: 0;
            transition: all 0.4s;
        }

        .project-card:hover::after {
            opacity: 1;
            right: 32px;
        }

        .project-card:hover {
            transform: translateY(-4px);
            border-color: rgba(255, 107, 53, 0.4);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.3);
            background: linear-gradient(135deg, var(--bg-card) 0%, rgba(255, 107, 53, 0.03) 100%);
        }

        .project-card h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .project-card p {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Footer */
        footer {
            padding: 64px 0 48px;
            border-top: 1px solid var(--border-subtle);
            margin-top: 80px;
        }

        .footer-content {
            text-align: center;
        }

        footer h3 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 20px;
        }

        footer p {
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        footer a {
            color: var(--accent-primary);
            text-decoration: none;
            transition: color 0.3s;
        }

        footer a:hover {
            color: var(--text-primary);
        }

        .social-icons {
            margin: 32px 0;
            display: flex;
            justify-content: center;
            gap: 12px;
        }

        .social-icons a {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .social-icons a:hover {
            background: var(--accent-primary);
            border-color: var(--accent-primary);
            transform: translateY(-4px);
            box-shadow: 0 8px 20px var(--accent-glow);
        }

        .social-icons img {
            width: 20px;
            height: 20px;
            filter: invert(1);
            transition: filter 0.3s;
        }

        .social-icons a:hover img {
            filter: invert(0);
        }

        .copyright {
            margin-top: 32px;
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Selection Color */
        ::selection {
            background: var(--accent-primary);
            color: var(--bg-primary);
        }

        /* Hide Laravel Debugbar and Development Tools */
        .phpdebugbar,
        .phpdebugbar-openhandler,
        .phpdebugbar-minimized,
        .sf-toolbar {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 48px;
            }

            .hero-text h1 {
                font-size: 42px;
            }

            .hero-text p {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-actions {
                justify-content: center;
            }

            section h2 {
                font-size: 36px;
            }
        }

        @media (max-width: 640px) {
            .container {
                padding: 0 24px;
            }

            header {
                padding: 80px 0 60px;
            }

            .hero-text h1 {
                font-size: 36px;
            }

            .hero-text p {
                font-size: 16px;
            }

            .hero-actions {
                flex-direction: column;
                width: 100%;
            }

            .btn {
                width: 100%;
            }

            section {
                padding: 60px 0;
            }

            section h2 {
                font-size: 28px;
                margin-bottom: 32px;
            }

            .grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .hero-image img {
                width: 220px;
                height: 220px;
            }
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>
    <!-- Aurora Background Layers -->
    <div class="aurora-bg"></div>
    <div class="aurora-glow"></div>

    <header>
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Halo, Saya <span>Alif Rizal</span></h1>
                    <p>Junior Programmer yang fokus pada pengembangan web modern, UI bersih, dan solusi yang efisien.</p>
                    <div class="hero-actions">
                        <button class="btn primary" onclick="window.open('https://www.canva.com/design/DAG52zhTDbU/ElP0JILgBzKbOXR4gxTXPg/edit?utm_content=DAG52zhTDbU&utm_campaign=designshare&utm_medium=link2&utm_source=sharebutton', '_blank')"><span>Download CV</span></button>
                        <button class="btn secondary"><span>Lihat Project</span></button>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="assets/img/profile.jpg" alt="Alif Rizal" />
                </div>
            </div>
        </div>
    </header>

    <section id="about">
        <div class="container">
            <h2>About Me</h2>
            <div class="card">
                <p>Saya adalah <strong>Junior Programmer</strong> yang berfokus pada pengembangan web modern, khususnya front-end dan full-stack ringan. Saya terbiasa menggunakan <strong>HTML, CSS, JavaScript</strong>, serta mulai mendalami <strong>React</strong> dan <strong>Node.js</strong>.<br><br>Saya senang belajar hal baru, menyukai tampilan UI yang bersih dan rapi, serta bersemangat mengembangkan aplikasi yang fungsional dan mudah digunakan.</p>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <h2>Keahlian</h2>
            <div class="grid">
                <div class="skill-card">HTML, CSS, JavaScript</div>
                <div class="skill-card">React & Node.js</div>
                <div class="skill-card">C++ & C#</div>
                <div class="skill-card">UI/UX Dasar</div>
                <div class="skill-card">Git & GitHub</div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <h2>Pengalaman</h2>
            <div class="grid">
                <div class="project-card">
                    <h3>PKL di PT Gusti Global Grup</h3>
                    <p>Praktik Kerja Lapangan sebagai programmer</p>
                </div>
                <div class="project-card">
                    <h3>Sertifikasi Cybersecurity HTB</h3>
                    <p>Program sertifikasi di Hack The Box</p>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <h2>Project</h2>
            <div class="grid">
                <div class="project-card">
                    <h3>Web Rental Motor</h3>
                    <p>Sistem manajemen rental kendaraan</p>
                </div>
                <div class="project-card">
                    <h3>Portfolio Website</h3>
                    <p>Website portfolio personal</p>
                </div>
                <div class="project-card">
                    <h3>Aplikasi Absensi PKL</h3>
                    <p>Sistem absensi untuk praktik kerja</p>
                </div>
                <div class="project-card">
                    <h3>Web LMS Sekolah</h3>
                    <p>Learning Management System (Tugas Sekolah)</p>
                </div>
                <div class="project-card">
                    <h3>Web PLN</h3>
                    <p>Website informasi PLN (Tugas Sekolah)</p>
                </div>
                <div class="project-card">
                    <h3>APK Warung App Sheet</h3>
                    <p>Aplikasi kasir warung dengan App Sheet (Tugas Sekolah)</p>
                </div>
                <div class="project-card">
                    <h3>APK Perhitungan C++</h3>
                    <p>Aplikasi kalkulator menggunakan C++ (Tugas Sekolah)</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <h3>Kontak</h3>
                <p>Ciamis, Jawa Barat, Indonesia</p>
                <p><a href="mailto:alifalifrizal15@gmail.com">alifalifrizal15@gmail.com</a></p>
                <div class="social-icons">
                    <a href="https://www.linkedin.com/in/alif-rizal-hakim-maulana-b1b61a365/" aria-label="LinkedIn"><img src="assets/img/linkedin.png" alt="LinkedIn"></a>
                    <a href="https://github.com/alipjago" aria-label="GitHub"><img src="assets/img/github.png" alt="GitHub"></a>
                    <a href="https://www.instagram.com/alipsukasuka_1/" aria-label="Instagram"><img src="assets/img/instagram.png" alt="Instagram"></a>
                </div>
                <p class="copyright">© 2026 Alif Rizal Hakim Maulana</p>
            </div>
        </div>
    </footer>
</body>
</html>
