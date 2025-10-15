<style>
    .main-footer {
        background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #4e73df 100%);
        color: white;
        margin-top: auto;
        position: relative;
        overflow: hidden;
        box-shadow: 0 -5px 30px rgba(78, 115, 223, 0.3);
    }
    
    /* Wave Animation */
    .wave-container {
        position: absolute;
        top: -1px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
    }
    
    .wave-container svg {
        position: relative;
        display: block;
        width: calc(100% + 1.3px);
        height: 60px;
    }
    
    .wave-container .shape-fill {
        fill: #f8f9fa;
    }
    
    /* Footer Content */
    .footer-content {
        position: relative;
        z-index: 10;
        padding: 50px 0 30px;
    }
    
    .footer-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 40px;
        margin-bottom: 40px;
    }
    
    .footer-section h3 {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 20px;
        position: relative;
        padding-bottom: 15px;
    }
    
    .footer-section h3::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 3px;
        background: white;
        border-radius: 2px;
    }
    
    .footer-section p {
        font-size: 0.95rem;
        line-height: 1.8;
        opacity: 0.95;
        margin-bottom: 15px;
    }
    
    /* Links */
    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .footer-links li {
        margin-bottom: 12px;
    }
    
    .footer-links a {
        color: white;
        text-decoration: none;
        font-size: 0.95rem;
        opacity: 0.9;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .footer-links a:hover {
        opacity: 1;
        padding-left: 8px;
        transform: translateX(5px);
    }
    
    .footer-links a i {
        font-size: 12px;
        transition: transform 0.3s ease;
    }
    
    .footer-links a:hover i {
        transform: translateX(3px);
    }
    
    /* Contact Info */
    .contact-item {
        display: flex;
        align-items: start;
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .contact-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }
    
    .contact-item:hover .contact-icon {
        background: rgba(255, 255, 255, 0.3);
        transform: scale(1.1) rotate(5deg);
    }
    
    .contact-icon i {
        font-size: 18px;
    }
    
    .contact-info h4 {
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 5px;
        opacity: 0.9;
    }
    
    .contact-info p {
        font-size: 0.95rem;
        margin: 0;
        opacity: 0.95;
    }
    
    /* Social Media */
    .social-links {
        display: flex;
        gap: 15px;
        margin-top: 20px;
    }
    
    .social-link {
        width: 45px;
        height: 45px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.2);
    }
    
    .social-link:hover {
        background: white;
        color: #4e73df;
        transform: translateY(-5px) scale(1.1);
        box-shadow: 0 10px 25px rgba(78, 115, 223, 0.4);
    }
    
    .social-link i {
        font-size: 20px;
    }
    
    /* Footer Bottom */
    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        padding: 25px 0;
        text-align: center;
    }
    
    .footer-bottom-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }
    
    .copyright {
        font-size: 0.95rem;
        opacity: 0.95;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .copyright i {
        color: #ff6b6b;
        animation: heartbeat 1.5s ease-in-out infinite;
    }
    
    @keyframes heartbeat {
        0%, 100% { transform: scale(1); }
        25% { transform: scale(1.2); }
        50% { transform: scale(1); }
    }
    
    .footer-legal {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
    }
    
    .footer-legal a {
        color: white;
        text-decoration: none;
        font-size: 0.9rem;
        opacity: 0.9;
        transition: all 0.3s ease;
    }
    
    .footer-legal a:hover {
        opacity: 1;
        text-decoration: underline;
    }
    
    /* Developer Badge */
    .developer-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.15);
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }
    
    .developer-badge:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: scale(1.05);
    }
    
    .developer-badge i {
        font-size: 16px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .footer-content {
            padding: 40px 0 20px;
        }
        
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }
        
        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
        }
        
        .footer-legal {
            justify-content: center;
        }
    }
    
    /* Floating Particles */
    .footer-particles {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        overflow: hidden;
        z-index: 1;
        opacity: 0.3;
    }
    
    .footer-particles span {
        position: absolute;
        display: block;
        width: 20px;
        height: 20px;
        background: rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        animation: floatParticle 15s linear infinite;
    }
    
    .footer-particles span:nth-child(1) { left: 10%; animation-delay: 0s; }
    .footer-particles span:nth-child(2) { left: 20%; animation-delay: 2s; animation-duration: 12s; }
    .footer-particles span:nth-child(3) { left: 30%; animation-delay: 4s; }
    .footer-particles span:nth-child(4) { left: 40%; animation-delay: 0s; animation-duration: 18s; }
    .footer-particles span:nth-child(5) { left: 50%; animation-delay: 3s; }
    .footer-particles span:nth-child(6) { left: 60%; animation-delay: 5s; }
    .footer-particles span:nth-child(7) { left: 70%; animation-delay: 1s; }
    .footer-particles span:nth-child(8) { left: 80%; animation-delay: 6s; }
    .footer-particles span:nth-child(9) { left: 90%; animation-delay: 2s; }
    .footer-particles span:nth-child(10) { left: 95%; animation-delay: 4s; }
    
    @keyframes floatParticle {
        0% {
            transform: translateY(100vh) scale(0);
            opacity: 0;
        }
        10% {
            opacity: 1;
        }
        90% {
            opacity: 1;
        }
        100% {
            transform: translateY(-100px) scale(1);
            opacity: 0;
        }
    }
</style>

<footer class="main-footer">
    <!-- Wave Effect -->
    <div class="wave-container">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>
    
    <!-- Floating Particles -->
    <div class="footer-particles">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>
    
    <!-- Footer Content -->
    <div class="footer-content">
        <div class="container">
            <div class="footer-grid">
                <!-- About Section -->
                <div class="footer-section">
                    <h3><i class="bi bi-archive-fill me-2"></i>E-arsip OSSMEKGATA 25</h3>
                    <p>
                        Sistem arsip digital modern yang dikembangkan khusus untuk OSIS SMK Negeri 3 Tuban. 
                        Memudahkan pengelolaan surat masuk dan keluar secara efisien dan terorganisir.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="social-link" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="#" class="social-link" title="Twitter">
                            <i class="bi bi-twitter"></i>
                        </a>
                        <a href="#" class="social-link" title="Youtube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-section">
                    <h3>Menu Cepat</h3>
                    <ul class="footer-links">
                        <li>
                            <a href="<?php echo BASE_URL; ?>/pages/<?php echo $_SESSION['user']['role'] === 'admin' ? 'admin' : 'user'; ?>/dashboard.php">
                                <i class="bi bi-chevron-right"></i>
                                Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo BASE_URL; ?>/pages/<?php echo $_SESSION['user']['role'] === 'admin' ? 'admin' : 'user'; ?>/surat-masuk/index.php">
                                <i class="bi bi-chevron-right"></i>
                                Surat Masuk
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo BASE_URL; ?>/pages/<?php echo $_SESSION['user']['role'] === 'admin' ? 'admin' : 'user'; ?>/surat-keluar/index.php">
                                <i class="bi bi-chevron-right"></i>
                                Surat Keluar
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo BASE_URL; ?>/pages/<?php echo $_SESSION['user']['role'] === 'admin' ? 'admin' : 'user'; ?>/laporan/index.php">
                                <i class="bi bi-chevron-right"></i>
                                Laporan
                            </a>
                        </li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="footer-section">
                    <h3>Hubungi Kami</h3>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div class="contact-info">
                            <h4>Alamat</h4>
                            <p>SMK Negeri 3 Tuban<br>Jl. Raya Tuban, Jawa Timur</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="contact-info">
                            <h4>Email</h4>
                            <p>osis@smkn3tuban.sch.id</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="contact-info">
                            <h4>Telepon</h4>
                            <p>(0356) 123456</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <span>© <?php echo date('Y'); ?> OSSMEKGATA 25 - Dibuat dengan</span>
                    <i class="bi bi-heart-fill"></i>
                    <span>untuk OSIS SMK Negeri 3 Tuban</span>
                </div>
                
                <div class="footer-legal">
                    <a href="#">Kebijakan Privasi</a>
                    <a href="#">Syarat & Ketentuan</a>
                    <a href="#">Bantuan</a>
                </div>
                
                <div class="developer-badge">
                    <i class="bi bi-code-slash"></i>
                    <span>Powered by PHP Native</span>
                </div>
            </div>
        </div>
    </div>
</footer>

