<?php
/**
 * Index / Home Page
 * 
 * Landing page with login/register options
 */

require_once '../config/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Banque en ligne sécurisée pour gérer vos finances facilement">
    <title><?php echo APP_NAME; ?> - Accueil</title>
    
    <!-- Preload des polices critiques -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/fonts/bootstrap-icons.woff2" as="font" type="font/woff2" crossorigin>
    
    <!-- CSS critiques en ligne -->
    <style>
        /* Critical CSS */
        .navbar, .hero-section, .features-section, .services-section, footer {
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }
        @keyframes fadeIn { to { opacity: 1; } }
    </style>
    
    <!-- Chargement différé des CSS non critiques -->
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"></noscript>
    
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"></noscript>
    
    <link rel="preload" href="css/style.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="css/style.css"></noscript>
    
    <link rel="preload" href="css/animations.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="css/animations.css"></noscript>
</head>
<body class="landing-page">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-bank2"></i> <?php echo APP_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">S'inscrire</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center text-white d-flex align-items-center optimize-rendering">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto animate-slide-left">
                    <h1 class="display-3 fw-bold mb-4 animate-delay-1">Bienvenue sur la Banque Virtuelle</h1>
                    <p class="lead mb-5">Découvrez une banque en ligne sécurisée, rapide et fiable. Gérez vos finances à tout moment, où que vous soyez.</p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center animate-delay-2">
                        <a href="register.php" class="btn btn-light btn-lg px-5">Commencer</a>
                        <a href="login.php" class="btn btn-outline-light btn-lg px-5">Connexion</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section py-5 bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col animate-fade-in">
                    <h2 class="fw-bold">Pourquoi nous choisir ?</h2>
                    <p class="text-muted">Faites confiance à des milliers de clients dans le monde entier</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4 mb-4">
                    <div class="feature-card card h-100 border-0 shadow-sm optimize-rendering" style="opacity: 0;">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-shield-check text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h4 class="card-title">Sécurisé et Sûr</h4>
                            <p class="card-text">Sécurité bancaire avec chiffrement et authentification à deux facteurs pour protéger votre argent.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card card h-100 border-0 shadow-sm optimize-rendering" style="opacity: 0;">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-lightning-charge text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h4 class="card-title">Virements Instantanés</h4>
                            <p class="card-text">Effectuez des virements instantanés vers n'importe quel compte avec un traitement en temps réel.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-card card h-100 border-0 shadow-sm optimize-rendering" style="opacity: 0;">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon mb-3">
                                <i class="bi bi-phone text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h4 class="card-title">Accès 24/7</h4>
                            <p class="card-text">Accédez à votre compte et gérez vos finances à tout moment, depuis n'importe quel appareil.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section py-5 bg-light overflow-hidden">
        <div class="container">
            <div class="text-center mt-5 animate-fade-in" style="animation-delay: 0.3s">
                <h3 class="mb-4">Prêt à commencer ?</h3>
                <p class="lead mb-4">Rejoignez des milliers de clients satisfaits dès aujourd'hui.</p>
                <a href="register.php" class="btn btn-primary btn-lg px-5">Créer un compte gratuit</a>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="service-item text-center p-3 optimize-rendering" style="opacity: 0;">
                        <i class="bi bi-wallet2 text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h5>Dépôts</h5>
                        <p class="text-muted small">Ajoutez des fonds à votre compte en toute sécurité</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="service-item text-center p-3 optimize-rendering" style="opacity: 0;">
                        <i class="bi bi-cash-coin text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h5>Retraits</h5>
                        <p class="text-muted small">Retirez votre argent facilement</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="service-item text-center p-3 optimize-rendering" style="opacity: 0;">
                        <i class="bi bi-arrow-left-right text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h5>Virements</h5>
                        <p class="text-muted small">Envoyez de l'argent à qui vous voulez, où que vous soyez</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="service-item text-center p-3 optimize-rendering" style="opacity: 0;">
                        <i class="bi bi-clock-history text-primary mb-3" style="font-size: 2.5rem;"></i>
                        <h5>Historique</h5>
                        <p class="text-muted small">Suivez toutes vos transactions</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer bg-dark text-white py-4 animate-fade-in" style="animation-delay: 0.4s">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-bank2"></i> <?php echo APP_NAME; ?></h5>
                    <p class="small">Votre partenaire de confiance en banque numérique.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small mb-0">&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Tous droits réservés.</p>
                    <p class="small">Version <?php echo APP_VERSION; ?></p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Chargement différé des scripts non critiques -->
    <script>
        // Chargement différé des scripts
        function loadScript(src, callback) {
            var script = document.createElement('script');
            script.src = src;
            script.async = true;
            script.onload = function() {
                if (typeof callback === 'function') callback();
            };
            document.body.appendChild(script);
        }

        // Animation au défilement
        document.addEventListener('DOMContentLoaded', function() {
            // Charger Bootstrap
            loadScript('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js', function() {
                console.log('Bootstrap chargé avec succès');
            });

            // Animation des éléments au défilement
            const animateOnScroll = function() {
                const elements = document.querySelectorAll('.feature-card, .service-item');
                elements.forEach((element, index) => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;
                    
                    if (elementPosition < windowHeight - 100) {
                        element.style.animationDelay = (index * 0.1) + 's';
                        element.classList.add('animate-fade-in');
                    }
                });
            };

            // Détection de l'intersection pour le lazy loading
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.add('loaded');
                            observer.unobserve(img);
                        }
                    });
                });

                document.querySelectorAll('img.lazy-load').forEach(img => {
                    imageObserver.observe(img);
                });
            }

            // Écouteur de défilement pour les animations
            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll(); // Exécuter une première fois au chargement
        });
    </script>
</body>
</html>
