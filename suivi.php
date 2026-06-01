<?php
session_start();
// Le suivi peut être consulté via un numéro de dossier (public) 
// ou via l'espace personnel (connecté).
$is_logged = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi de Dossier | E-DEC Transparency</title>
    
    <!-- Fonts & Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="style.css">
    <style>
        :root { --primary-blue: #00004d; --dec-cyan: #00d4ff; --bg-gray: #f8fafc; }
        body { background-color: var(--bg-gray); font-family: 'Inter', sans-serif; }

        .search-header { background: white; border-bottom: 1px solid #e2e8f0; padding: 60px 0; }
        
        /* Timeline Style */
        .timeline { position: relative; padding: 20px 0; list-style: none; }
        .timeline:before {
            content: ""; position: absolute; top: 0; bottom: 0; left: 40px;
            width: 2px; background: #e2e8f0;
        }
        .timeline-item { position: relative; margin-bottom: 40px; padding-left: 80px; }
        .timeline-marker {
            position: absolute; left: 25px; width: 32px; height: 32px;
            border-radius: 50%; background: white; border: 3px solid #cbd5e1;
            display: flex; align-items: center; justify-content: center; z-index: 2;
        }
        .timeline-item.completed .timeline-marker { background: #10b981; border-color: #10b981; color: white; }
        .timeline-item.active .timeline-marker { 
            background: var(--primary-blue); border-color: var(--primary-blue); color: white;
            box-shadow: 0 0 0 5px rgba(0, 0, 77, 0.1);
        }
        .timeline-content { background: white; padding: 20px; border-radius: 16px; border: 1px solid #e2e8f0; }
        
        .status-pulse {
            display: inline-block; width: 8px; height: 8px; background: var(--dec-cyan);
            border-radius: 50%; margin-right: 8px;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 212, 255, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(0, 212, 255, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 212, 255, 0); }
        }

        #tracking-result { display: none; }
    </style>
</head>
<body>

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

    <header class="search-header">
        <div class="container text-center">
            <h1 class="fw-800 tracking-tighter mb-3">Suivi de Dossier</h1>
            <p class="text-muted mb-5">Entrez votre numéro de référence pour connaître l'état d'avancement de votre demande.</p>
            
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="input-group input-group-lg shadow-sm rounded-4 overflow-hidden border">
                        <span class="input-group-text bg-white border-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" id="ref-input" class="form-control border-0 fs-6" placeholder="Ex: EDEC-2024-8842">
                        <button class="btn btn-dark px-4 fw-bold" onclick="trackDossier()">SUIVRE</button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                
                <!-- Zone de résultat -->
                <div id="tracking-result">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-800 mb-0">Dossier : <span class="text-primary" id="display-ref">EDEC-2024-8842</span></h4>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">En cours de traitement</span>
                    </div>

                    <div class="timeline">
                        
                        <!-- Étape 1 -->
                        <div class="timeline-item completed">
                            <div class="timeline-marker"><i class="bi bi-check-lg"></i></div>
                            <div class="timeline-content shadow-sm">
                                <div class="d-flex justify-content-between mb-1">
                                    <h6 class="fw-bold mb-0">Demande soumise</h6>
                                    <small class="text-muted">12 Oct 2023</small>
                                </div>
                                <p class="small text-muted mb-0">Votre demande de diplôme a été enregistrée avec succès sur le portail.</p>
                            </div>
                        </div>

                        <!-- Étape 2 -->
                        <div class="timeline-item completed">
                            <div class="timeline-marker"><i class="bi bi-check-lg"></i></div>
                            <div class="timeline-content shadow-sm">
                                <div class="d-flex justify-content-between mb-1">
                                    <h6 class="fw-bold mb-0">Paiement confirmé</h6>
                                    <small class="text-muted">12 Oct 2023</small>
                                </div>
                                <p class="small text-muted mb-0">Le règlement de 5.000 FCFA via MTN MoMo a été validé.</p>
                            </div>
                        </div>

                        <!-- Étape 3 -->
                        <div class="timeline-item active">
                            <div class="timeline-marker"><i class="bi bi-gear-fill"></i></div>
                            <div class="timeline-content shadow-sm border-primary">
                                <div class="d-flex justify-content-between mb-1">
                                    <h6 class="fw-bold mb-0 text-primary"><span class="status-pulse"></span>Vérification DEC</h6>
                                    <small class="text-muted">En cours</small>
                                </div>
                                <p class="small text-muted mb-0">Les agents de la Direction des Examens et Concours vérifient la conformité de vos notes en archives.</p>
                            </div>
                        </div>

                        <!-- Étape 4 -->
                        <div class="timeline-item">
                            <div class="timeline-marker"><i class="bi bi-pen"></i></div>
                            <div class="timeline-content shadow-sm opacity-50">
                                <h6 class="fw-bold mb-1">Signature électronique</h6>
                                <p class="small text-muted mb-0">Apposition du sceau numérique et de la signature du Directeur.</p>
                            </div>
                        </div>

                        <!-- Étape 5 -->
                        <div class="timeline-item">
                            <div class="timeline-marker"><i class="bi bi-cloud-arrow-down"></i></div>
                            <div class="timeline-content shadow-sm opacity-50">
                                <h6 class="fw-bold mb-1">Mise à disposition</h6>
                                <p class="small text-muted mb-0">Le document sera disponible dans votre coffre-fort numérique.</p>
                            </div>
                        </div>

                    </div>

                    <div class="alert alert-info border-0 rounded-4 p-4 mt-5">
                        <div class="d-flex">
                            <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                            <div>
                                <h6 class="fw-bold">Besoin d'aide ?</h6>
                                <p class="small mb-0">Si votre dossier n'évolue pas après 48h, vous pouvez contacter le support technique muni de votre numéro de référence.</p>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Loader simulation -->
                <div id="loader-tracking" class="text-center py-5" style="display:none;">
                    <div class="spinner-border text-primary mb-3" role="status"></div>
                    <p class="text-muted fw-bold">Recherche de votre dossier...</p>
                </div>

            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function trackDossier() {
            const ref = document.getElementById('ref-input').value;
            if(!ref) return;

            document.getElementById('loader-tracking').style.display = 'block';
            document.getElementById('tracking-result').style.display = 'none';

            setTimeout(() => {
                document.getElementById('loader-tracking').style.display = 'none';
                document.getElementById('tracking-result').style.display = 'block';
                document.getElementById('display-ref').innerText = ref.toUpperCase();
            }, 1500);
        }
    </script>
</body>
</html>