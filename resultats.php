<?php
session_start();
// Les résultats peuvent être consultés par tous, mais nous traçons l'accès si connecté
$is_logged = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats Officiels | E-DEC Portal</title>
    
    <!-- Fonts & Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="style.css">
    <style>
       
        
        .search-container {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,77,0.03);
            margin-top: -50px;
        }

        .hero-results {
            background: var(--primary-blue);
            color: white;
            padding: 100px 0 120px;
            text-align: center;
        }

        .result-display { display: none; margin-top: 30px; }

        /* Bulletin Style */
        .bulletin-card {
            background: white;
            border: 2px solid var(--primary-blue);
            border-radius: 20px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }
        .bulletin-header { border-bottom: 2px solid #f1f5f9; padding-bottom: 20px; margin-bottom: 20px; }
        
        .status-banner {
            font-family: 'Plus Jakarta Sans';
            font-weight: 800;
            font-size: 1.5rem;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
            text-transform: uppercase;
        }
        .status-admis { background: rgba(16, 185, 129, 0.1); color: var(--success-green); }
        
        .btn-search {
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px 30px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-search:hover { background: var(--dec-cyan); color: var(--primary-blue); transform: translateY(-2px); }

        #loader-search { display: none; }
    </style>
</head>
<body class="app-container">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <div class="logo-box me-2" style="background:var(--primary-blue); color:white; width:32px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:8px; font-weight:800;">E</div>
                <span style="font-family:'Plus Jakarta Sans'; font-weight:800; font-size:1.4rem; color:#333;">E-DEC</span>
            </a>
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-dark btn-sm rounded-pill px-4">Quitter</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-results">
        <div class="container">
            <h1 class="fw-800 tracking-tighter display-5 mb-3">Consultation des Résultats</h1>
            <p class="opacity-75 mx-auto" style="max-width: 600px;">Accédez instantanément aux décisions officielles du jury pour les sessions nationales.</p>
        </div>
    </header>

    <main class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <!-- Formulaire de recherche -->
                <div class="search-container">
                    <form id="searchForm" onsubmit="return false;">
                        <div class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label small fw-bold text-uppercase">Examen</label>
                                <select class="form-select border-2 py-2" id="exam_select">
                                    <option value="BAC">Baccalauréat</option>
                                    <option value="BEPC">BEPC</option>
                                    <option value="CEPE">CEPE</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label small fw-bold text-uppercase">Etablissement</label>
                                <select class="form-select border-2 py-2" id="school_select">
                                    <option value="BAC">CSV school</option>
                                    <option value="BEPC">BC school</option>
                                    <option value="CEPE">CEE school</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-bold text-uppercase">Matricule</label>
                                <input type="text" class="form-control border-2 py-2" id="table_num" placeholder="Ex: CV45892" required>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button class="btn-search w-100 p-2" onclick="searchResult()">RECHERCHER</button>
                            </div>
                        </div>
                    </form>

                    <!-- Loader -->
                    <div id="loader-search" class="text-center py-5">
                        <div class="spinner-border text-primary mb-3" role="status"></div>
                        <p class="text-muted fw-bold">Interrogation des bases de données DEC...</p>
                    </div>

                    <!-- Affichage du Résultat -->
                    <div id="result-display" class="result-display">
                        <div class="bulletin-card shadow-lg">
                            <div class="bulletin-header text-center">
                                <h6 class="fw-800 mb-1">RÉPUBLIQUE DU CONGO</h6>
                                <p class="small text-muted mb-0">Direction des Examens et Concours</p>
                            </div>

                            <div class="row mb-4">
                                <div class="col-sm-6">
                                    <label class="x-small text-muted text-uppercase">Candidat</label>
                                    <h5 class="fw-bold" id="res_name">MOUKALA Jean-Pierre</h5>
                                </div>
                                <div class="col-sm-6 text-sm-end">
                                    <label class="x-small text-muted text-uppercase">Session</label>
                                    <h5 class="fw-bold">Juillet 2023</h5>
                                </div>
                            </div>

                            <div class="status-banner status-admis mb-4">
                                <i class="bi bi-check-circle-fill me-2"></i> ADMIS(E)
                            </div>

                            <div class="row g-3 text-center">
                                <div class="col-4">
                                    <div class="p-3 bg-light rounded-3">
                                        <span class="d-block x-small text-muted">MOYENNE</span>
                                        <span class="fw-bold fs-5">13.45</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 bg-light rounded-3">
                                        <span class="d-block x-small text-muted">MENTION</span>
                                        <span class="fw-bold fs-5">Assez Bien</span>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="p-3 bg-light rounded-3">
                                        <span class="d-block x-small text-muted">ETABLISSEMENT</span>
                                        <span class="fw-bold fs-5">Complexe scolaire</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 d-flex flex-column flex-md-row gap-2">
                                <a href="demande.php" class="btn btn-primary flex-grow-1 py-2 fw-bold" style="background: var(--primary-blue); border:none;">DEMANDER L'ATTESTATION</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5 text-center">
                    <p class="small text-muted">
                        <i class="bi bi-info-circle me-1"></i> Les résultats affichés ici sont extraits des procès-verbaux officiels. 
                        En cas de litige, seul le relevé de notes physique fait foi.
                    </p>
                </div>

            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function searchResult() {
            const tableNum = document.getElementById('table_num').value;
            if(!tableNum) return;

            // UI Reset
            document.getElementById('searchForm').style.display = 'none';
            document.getElementById('loader-search').style.display = 'block';
            document.getElementById('result-display').style.display = 'none';

            // Simulation de recherche
            setTimeout(() => {
                document.getElementById('loader-search').style.display = 'none';
                document.getElementById('result-display').style.display = 'block';
                document.getElementById('searchForm').style.display = 'block';
                
                // On peut changer le nom dynamiquement pour le fun
                if(tableNum === "007") {
                    document.getElementById('res_name').innerText = "BOND James";
                }
            }, 2000);
        }
    </script>
</body>
</html>