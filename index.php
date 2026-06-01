<?php
session_start();
// Simulation de l'état de connexion
$is_logged = isset($_SESSION['user_id']);
$user_name = $_SESSION['user_name'] ?? "Utilisateur";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-DEC | Portail National de Digitalisation</title>
    
    <!-- Bootstrap 5 & Google Fonts (Inter) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Style personnalisé style "Génie du Code" -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- NAVBAR MODERNE -->
    <nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <div class="logo-circle me-2">E</div>
                <span class="fw-bold tracking-tighter fs-4 text-dark">E-DEC</span>
            </a>
            
            <div class="ms-auto d-flex align-items-center gap-3">
                <?php if($is_logged): ?>
                    <div class="dropdown">
                        <button class="btn btn-portal dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2"></i>Mon Espace
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3">
                            <li><a class="dropdown-item py-2 text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <button class="btn btn-login" data-bs-toggle="modal" data-bs-target="#authModal">Connexion Portail</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <header class="hero-section py-5 text-center">
        <div class="container py-lg-5">
          <!--  <div class="badge-new mb-3">Plateforme Officielle - République du Congo</div> -->
            <h1 class="hero-title mx-auto mb-3">Simplifier, Sécuriser et Digitaliser les Diplômes Nationaux</h1>
            <p class="hero-subtitle mx-auto mb-5">
                Accédez à la solution moderne pour la gestion, la délivrance et la légalisation numérique de vos diplômes scolaires.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="#services" class="btn btn-primary-custom px-4 py-2 shadow">Découvrir les services</a>
                <a href="#impact" class="btn btn-outline-custom px-4 py-2">Consulter l'impact</a>
            </div>
        </div>
    </header>

    <!-- GRILLE DE SERVICES (LES 8 FONCTIONNALITÉS DU PDF) -->
    <section id="services" class="py-5 bg-light-gray">
        <div class="container">
            <div class="row g-4">
                <?php
                $services = [
                    ['Demande En Ligne', 'Soumission des demandes d\'attestations via la plateforme.', 'cloud-arrow-up', 'demande'],
                    ['Suivi Transparent', 'Traçabilité complète du traitement de la demande.', 'eye', 'suivi'],
                    ['Vérification Instantanée', 'Contrôle intelligent grâce au QR code.', 'qr-code-scan', 'verif'],
                    ['Légalisation Numérique', 'Sceau électronique officiel de la DEC 100% en ligne.', 'shield-check', 'legalisation'],
                    ['Récupération Électronique', 'Génération sécurisée des documents certifiés PDF.', 'file-earmark-arrow-down', 'recup'],
                    ['Résultats des examens', 'Mise en ligne officielle et sécurisée des résultats.', 'megaphone', 'resultats'],
                    ['Codes et Centres', 'Consultation et contrôle des centres d\'examens.', 'geo-alt', 'centres']
                ];

                foreach($services as $s): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="service-card" onclick="handleSecureClick('<?= $s[3] ?>')">
                        <div class="service-icon">
                            <i class="bi bi-<?= $s[2] ?>"></i>
                        </div>
                        <h3 class="service-name"><?= $s[0] ?></h3>
                        <p class="service-desc"><?= $s[1] ?></p>
                        <div class="service-footer">
                            Continuer <i class="bi bi-chevron-right ms-1"></i>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- SECTION IMPACT (SLIDE 8 DU PDF) -->
    <section id="impact" class="py-5">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <h2 class="section-title mb-4 text-center text-lg-start">Objectifs & Impacts Socio-Économiques</h2>
                    <p class="text-muted text-center text-lg-start mb-5">Une transformation durable pour renforcer la crédibilité de notre système éducatif au niveau national et international.</p>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="impact-card">
                                <div class="impact-val text-primary">80%</div>
                                <div class="impact-label text-uppercase">Réduction Délais</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="impact-card">
                                <div class="impact-val text-info">95%</div>
                                <div class="impact-label text-uppercase">Satisfaction</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="impact-card">
                                <div class="impact-val text-dark">100%</div>
                                <div class="impact-label text-uppercase">Traçabilité</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="impact-card">
                                <div class="impact-val text-success">60%</div>
                                <div class="impact-label text-uppercase">Économies</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-5 border-top bg-white">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 fw-bold">E-DEC </p>
                    <p class="small text-muted mb-0">Partenaire technologique de la Direction des Examens et Concours.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-4 mt-md-0">
                    <p class="small text-muted">&copy; <?php echo date('Y'); ?> E-DEC, Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

   <!-- MODAL D'AUTHENTIFICATION UNIQUE (CONNEXION & INSCRIPTION) -->
<div class="modal fade shadow-lg" id="authModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-2xl rounded-4 overflow-hidden">
            
            <!-- En-tête avec onglets -->
            <div class="auth-tabs bg-light border-bottom">
                <ul class="nav nav-justified" id="authTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active py-3 fw-bold text-uppercase small" id="login-tab" data-bs-toggle="tab" data-bs-target="#login-panel" type="button" role="tab">Connexion</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link py-3 fw-bold text-uppercase small" id="register-tab" data-bs-toggle="tab" data-bs-target="#register-panel" type="button" role="tab">Créer un compte</button>
                    </li>
                </ul>
            </div>

            <div class="modal-body p-4 p-md-5">
                <div class="tab-content" id="authTabContent">
                    
                    <!-- PANNEAU CONNEXION -->
                    <div class="tab-pane fade show active" id="login-panel" role="tabpanel" aria-labelledby="login-tab">
                        <div class="text-center mb-4">
                            <h4 class="fw-800">Bon retour parmi nous</h4>
                            <p class="text-muted small">Accédez à votre espace sécurisé E-DEC</p>
                        </div>
                        <form action="auth_controller.php?action=login" method="POST">
                           <input type="hidden" name="redirect_to" class="redirect-input" value="index.php">
                            <div class="mb-3">
                                
                                <label class="form-label small fw-bold">Email ou Identifiant</label>
                                <input type="text" name="login" class="form-control py-2 border-2" placeholder="votre@email.com" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Mot de passe</label>
                                <input type="password" name="password" class="form-control py-2 border-2" required>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 py-2 shadow-sm">Se connecter</button>
                        </form>
                    </div>

                    <!-- PANNEAU INSCRIPTION -->
                    <div class="tab-pane fade" id="register-panel" role="tabpanel" aria-labelledby="register-tab">
                        <div class="text-center mb-4">
                            <h4 class="fw-800">Rejoindre la plateforme</h4>
                            <p class="text-muted small">Créez votre profil numérique en quelques secondes</p>
                        </div>
                        <form action="auth_controller.php?action=register" method="POST">
                             <input type="hidden" name="redirect_to" class="redirect-input" value="index.php">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Type de profil (Rôle)</label>
                                <select class="form-select border-2" name="role" required>
                                    <option value="candidat">Candidat (Élève / Étudiant)</option>
                                    <option value="partenaire">Établissement</option>
                        
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    
                                    <label class="form-label small fw-bold">Prénom</label>
                                    <input type="text" name="firstname" class="form-control border-2" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small fw-bold">Nom</label>
                                    <input type="text" name="lastname" class="form-control border-2" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Adresse Email</label>
                                <input type="email" name="email" class="form-control border-2" placeholder="exemple@mail.com" required>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Définir un mot de passe</label>
                                <input type="password" name="password" class="form-control border-2" required>
                            </div>
                            <button type="submit" class="btn btn-primary-custom w-100 py-2 shadow-sm fw-bold">Finaliser l'inscription</button>
                        </form>
                    </div>

                </div>
            </div>
            
            <div class="modal-footer bg-light border-0 justify-content-center p-3">
                <p class="x-small text-muted mb-0"><i class="bi bi-shield-lock me-1"></i> Vos données sont chiffrées et protégées par la DEC</p>
            </div>
        </div>
    </div>
</div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
     
    // On récupère l'état de connexion PHP
    const isLoggedIn = <?php echo json_encode($is_logged); ?>;

    function handleSecureClick(target) {
        // Cible la page .php correspondante (ex: demande-en-ligne.php)
        const targetPage = target + ".php"; 

        if (!isLoggedIn) {
            // Mise à jour des champs cachés dans le modal (pour login et register)
            const inputs = document.querySelectorAll('.redirect-input');
            inputs.forEach(input => {
                input.value = targetPage;
            });

            // Ouverture du modal via l'API Bootstrap 5
            var myModal = new bootstrap.Modal(document.getElementById('authModal'));
            myModal.show();
        } else {
            // Si déjà connecté, on redirige immédiatement
            window.location.href = targetPage;
        }
    }

    </script>
</body>
</html>