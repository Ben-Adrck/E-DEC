<?php
session_start();
// Ce module peut être public pour faciliter l'orientation des candidats
$is_logged = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Codes & Centres | E-DEC Locator</title>
    
    <!-- Fonts & Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="style.css">
    <style>
       

        .hero-search { background: var(--primary-blue); color: white; padding: 80px 0; border-bottom: 5px solid var(--dec-cyan); }
        
        .nav-pills-custom .nav-link {
            color: #64748b; border-radius: 12px; padding: 12px 25px; font-weight: 600; transition: 0.3s;
        }
        .nav-pills-custom .nav-link.active {
            background: var(--primary-blue); color: white; box-shadow: 0 10px 20px rgba(0,0,77,0.1);
        }

        .center-card {
            background: white; border: 1px solid #e2e8f0; border-radius: 20px;
            padding: 25px; transition: 0.3s; height: 100%;
        }
        .center-card:hover { transform: translateY(-5px); border-color: var(--dec-cyan); }
        
        .status-indicator { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 8px; }
        .status-active { background: #10b981; box-shadow: 0 0 10px #10b981; }

        .search-box {
            background: white; border-radius: 15px; padding: 10px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05); margin-top: -40px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <div class="logo-box me-2" style="background:var(--primary-blue); color:white; width:32px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:8px; font-weight:800;">E</div>
                <span style="font-family:'Plus Jakarta Sans'; font-weight:800; font-size:1.4rem; color:#333;">E-DEC</span>
            </a>
            <div class="ms-auto"><a href="index.php" class="btn btn-outline-dark btn-sm rounded-pill px-4">Quitter</a></div>
        </div>
    </nav>

    <header class="hero-search text-center">
        <div class="container">
            <h1 class="fw-800 tracking-tighter display-5 mb-2">Codes & Centres d'Examens</h1>
            <p class="opacity-75">Localisez votre centre et vérifiez la validité de votre code candidat.</p>
        </div>
    </header>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <!-- Barre de recherche -->
                <div class="search-box mb-5">
                    <div class="row g-2">
                        <div class="col-md-9">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-0"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control border-0" placeholder="Rechercher un centre, une ville ou un code..." id="searchQuery">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <button class="btn  w-100 p-2 rounded-3 fw-bold" style="background: var(--primary-blue); color: white;" onclick="simulateSearch()">RECHERCHER</button>
                        </div>
                    </div>
                </div>

                <!-- Onglets -->
                <ul class="nav nav-pills nav-pills-custom mb-5 justify-content-center" id="pills-tab" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pills-centres">Liste des Centres</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-codes">Vérifier mon Code</button>
                    </li>
                </ul>

                <div class="tab-content" id="pills-tabContent">
                    
                    <!-- ONGLET 1 : LISTE DES CENTRES -->
                    <div class="tab-pane fade show active" id="pills-centres">
                        <div class="row g-4" id="results-grid">
                            <!-- Centre 1 -->
                            <div class="col-md-6 col-lg-4">
                                <div class="center-card shadow-sm">
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="badge bg-light text-dark border">ID: 242-Brazza-01</span>
                                        <span class="small fw-bold text-success"><span class="status-indicator status-active"></span>Ouvert</span>
                                    </div>
                                    <h5 class="fw-bold mb-1">Lycée de la Révolution</h5>
                                    <p class="small text-muted mb-3"><i class="bi bi-geo-alt me-1"></i> Brazzaville, Ouenzé</p>
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <span class="small text-muted">Capacité : <strong>850 places</strong></span>
                                        <button class="btn btn-sm btn-outline-primary rounded-pill">Voir Plan</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Centre 2 -->
                            <div class="col-md-6 col-lg-4">
                                <div class="center-card shadow-sm">
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="badge bg-light text-dark border">ID: 242-PN-05</span>
                                        <span class="small fw-bold text-success"><span class="status-indicator status-active"></span>Ouvert</span>
                                    </div>
                                    <h5 class="fw-bold mb-1">Lycée Victor Augagneur</h5>
                                    <p class="small text-muted mb-3"><i class="bi bi-geo-alt me-1"></i> Pointe-Noire, Centre-ville</p>
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <span class="small text-muted">Capacité : <strong>1200 places</strong></span>
                                        <button class="btn btn-sm btn-outline-primary rounded-pill">Voir Plan</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Centre 3 -->
                            <div class="col-md-6 col-lg-4">
                                <div class="center-card shadow-sm">
                                    <div class="d-flex justify-content-between mb-3">
                                        <span class="badge bg-light text-dark border">ID: 242-Dolisie-02</span>
                                        <span class="small fw-bold text-success"><span class="status-indicator status-active"></span>Ouvert</span>
                                    </div>
                                    <h5 class="fw-bold mb-1">Lycée de Dolisie</h5>
                                    <p class="small text-muted mb-3"><i class="bi bi-geo-alt me-1"></i> Dolisie, Niari</p>
                                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                                        <span class="small text-muted">Capacité : <strong>600 places</strong></span>
                                        <button class="btn btn-sm btn-outline-primary rounded-pill">Voir Plan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ONGLET 2 : VÉRIFIER MON CODE -->
                    <div class="tab-pane fade" id="pills-codes">
                        <div class="row justify-content-center">
                            <div class="col-md-8">
                                <div class="bg-white p-5 rounded-4 border shadow-sm text-center">
                                    <i class="bi bi-person-vcard text-primary display-4 mb-4"></i>
                                    <h4 class="fw-bold mb-3">Où vais-je composer ?</h4>
                                    <p class="text-muted mb-4">Saisissez votre code candidat pour connaître votre centre d'examen et votre numéro de salle.</p>
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control py-3 border-2" id="candidateCode" placeholder="Ex: BAC-2024-8852">
                                        <button class="btn btn-dark px-4" onclick="checkCode()">VÉRIFIER</button>
                                    </div>
                                    <div id="code-result" class="mt-4 d-none">
                                        <div class="alert alert-success border-0 rounded-4 p-4">
                                            <h6 class="fw-bold mb-2">Convocation Trouvée !</h6>
                                            <p class="mb-0">Candidat : <strong>MOUKALA Jean-Pierre</strong></p>
                                            <p class="mb-0">Centre : <strong>Lycée de la Révolution</strong></p>
                                            <p class="mb-0">Salle : <strong>B-12</strong> | Place : <strong>45</strong></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </main>

    <footer class="py-5 bg-white border-top mt-5">
        <div class="container text-center">
            <p class="small text-muted mb-0">Données officielles fournies par la Direction des Examens et Concours (DEC).</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function simulateSearch() {
            const grid = document.getElementById('results-grid');
            grid.style.opacity = '0.5';
            setTimeout(() => { grid.style.opacity = '1'; }, 500);
        }

        function checkCode() {
            const res = document.getElementById('code-result');
            res.classList.remove('d-none');
            res.classList.add('animate__animated', 'animate__fadeIn');
        }
    </script>
</body>
</html>