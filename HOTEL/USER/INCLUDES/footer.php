<footer class="footer mt-5">
    <div class="footer-main">
        <div class="batik-overlay"></div>
        <div class="container py-5">
            <div class="row g-4">
                <!-- Logo & About -->
                <div class="col-lg-6">
                    <h3 class="text-white mb-4">
                        <i class="fas fa-hotel me-2 text-gold"></i>Hotel Suite
                    </h3>
                    <p class="text-white-50 pe-lg-5">Memberikan pengalaman menginap terbaik dengan standar layanan premium dan fasilitas modern dalam nuansa budaya Jawa yang elegan.</p>
                    <div class="social-links mt-4">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="col-lg-6">
                    <h5 class="text-gold mb-4">Informasi Kontak</h5>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Jl. Dr. Rajiman No. 123, Laweyan, Surakarta</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>+62 812-3456-7890</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@hotelgajahsuite.com</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <div class="container">
            <p class="text-center mb-0">© 2024 Hotel Gajah Suite. All rights reserved</p>
        </div>
    </div>
</footer>

<style>
:root {
    --primary: #2C3639;
    --gold: #C8A951;
}

.footer {
    position: relative;
    background: var(--primary);
}

.footer-main {
    position: relative;
    overflow: hidden;
}

.batik-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23C8A951' fill-opacity='0.1'%3E%3Cpath d='M50 25c10 0 10 10 20 10s10-10 20-10s10 10 20 10s10-10 20-10v50c-10 0-10 10-20 10s-10-10-20-10s-10 10-20 10s-10-10-20-10V25z'/%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.15;
}

.text-gold {
    color: var(--gold) !important;
}

.social-links {
    display: flex;
    gap: 15px;
}

.social-link {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(200, 169, 81, 0.1);
    color: var(--gold);
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    background: var(--gold);
    color: white;
    transform: translateY(-3px);
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 15px;
    color: rgba(255, 255, 255, 0.75);
}

.contact-item i {
    color: var(--gold);
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
}

.footer-bottom {
    background: rgba(0, 0, 0, 0.2);
    padding: 20px 0;
    color: rgba(255, 255, 255, 0.5);
    border-top: 1px solid rgba(200, 169, 81, 0.1);
}

@media (max-width: 768px) {
    .footer-main {
        text-align: center;
    }
    
    .social-links {
        justify-content: center;
        margin-bottom: 2rem;
    }
    
    .contact-info {
        align-items: center;
    }
    
    .contact-item {
        justify-content: center;
    }
}
</style>



