<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Légalisation Numérique | E-DEC Official Seal</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="style.css">
    <style>
        :root { --primary-blue: #00004d; --dec-cyan: #00d4ff; --gold: #d4af37; }
        body { background-color: #fafbfc; font-family: 'Inter', sans-serif; }

        .legal-card { background: white; border: 1px solid #e2e8f0; border-radius: 24px; padding: 40px; min-height: 450px; }
        
        /* Stepper */
        .step-dot { width: 10px; height: 10px; background: #e2e8f0; border-radius: 50%; display: inline-block; margin: 0 5px; transition: 0.3s; }
        .step-dot.active { background: var(--dec-cyan); width: 30px; border-radius: 10px; }

        /* Seal Animation */
        .seal-container {
            position: relative; width: 100%; max-width: 280px; margin: 0 auto;
            border: 1px solid #eee; padding: 20px; background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .official-seal {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) scale(3);
            opacity: 0; color: rgba(212, 175, 55, 0.7); transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .seal-active .official-seal { opacity: 1; transform: translate(-50%, -50%) scale(1); }

        .btn-primary-custom { background: var(--primary-blue); color: white; border: none; border-radius: 12px; padding: 15px; font-weight: 700; width: 100%; }
        
        #payment-loader { display: none; text-align: center; padding: 40px; }
    </style>
</head>
<body class="app-container">

    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <div class="logo-box me-2" style="background:var(--primary-blue); color:white; width:32px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:8px; font-weight:800;">E</div>
                <span style="font-family:'Plus Jakarta Sans'; font-weight:800; font-size:1.4rem; color:#333;">E-DEC</span>
            </a>
            <div class="ms-auto"><a href="index.php" class="btn btn-outline-dark btn-sm rounded-pill px-4">Quitter</a></div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="text-center mb-5" id="header-area">
                    <h1 class="fw-800 tracking-tighter display-6 mb-2">Légalisation Numérique</h1>
                    <p class="text-muted">Certification officielle par apposition du sceau de la DEC.</p>
                    <div class="mt-3">
                        <span class="step-dot active" id="dot1"></span>
                        <span class="step-dot" id="dot2"></span>
                        <span class="step-dot" id="dot3"></span>
                        <span class="step-dot" id="dot4"></span>
                    </div>
                </div>

                <div class="legal-card shadow-sm">
                    
                    <!-- ÉTAPE 1 : SÉLECTION -->
                    <div id="step-1">
                        <h5 class="fw-bold mb-4">1. Sélectionnez le document</h5>
                        <div class="list-group mb-4">
                            <label class="list-group-item d-flex align-items-center py-3 border rounded-4 mb-2 shadow-sm" style="cursor:pointer">
                                <input class="form-check-input me-3" type="radio" name="doc" checked>
                                <div>
                                    <h6 class="mb-0 fw-bold">Diplôme du Baccalauréat 2023</h6>
                                    <small class="text-muted">ID: EDEC-45892-C</small>
                                </div>
                            </label>
                            <label class="list-group-item d-flex align-items-center py-3 border rounded-4 mb-2 shadow-sm" style="cursor:pointer">
                                <input class="form-check-input me-3" type="radio" name="doc" checked>
                                <div>
                                    <h6 class="mb-0 fw-bold">Diplôme du BEPC 2019</h6>
                                    <small class="text-muted">ID: EDEC-45892-C</small>
                                </div>
                            </label>
                            <label class="list-group-item d-flex align-items-center py-3 border rounded-4 mb-2 shadow-sm" style="cursor:pointer">
                                <input class="form-check-input me-3" type="radio" name="doc" checked>
                                <div>
                                    <h6 class="mb-0 fw-bold">Diplôme du CEPE 2012</h6>
                                    <small class="text-muted">ID: EDEC-45892-C</small>
                                </div>
                            </label>
                        </div>
                        <button class="btn-primary-custom" onclick="goToStep(2)">CONTINUER VERS L'APERÇU</button>
                    </div>

                    <!-- ÉTAPE 2 : APERÇU & SCEAU -->
                    <div id="step-2" style="display:none;">
                        <h5 class="fw-bold mb-4 text-center">2. Aperçu de la certification</h5>
                        <div class="seal-container mb-4" id="preview-doc">
                            <div class="official-seal text-center"><i class="bi bi-shield-check" style="font-size: 4rem;"></i><br><span class="fw-bold small">SCEAU OFFICIEL</span></div>
                            <div class="text-center opacity-25 py-5">
                                <h6 class="fw-bold">DIPLÔME D'ÉTAT</h6>
                                <p class="x-small">DOCUMENT EN ATTENTE DE SCEAU</p>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-dark w-100 py-3 fw-bold" onclick="goToStep(1)">RETOUR</button>
                            <button class="btn btn-dark w-100 py-3 fw-bold" onclick="goToStep(3)">PASSER AU PAIEMENT</button>
                        </div>
                    </div>

                    <!-- ÉTAPE 3 : PAIEMENT (COMME SUR LA PAGE DEMANDE) -->
                    <div id="step-3" style="display:none;">
                        <h5 class="fw-bold mb-4"><i class="bi bi-wallet2 me-2 text-primary"></i> Règlement des frais</h5>
                        <div class="bg-light p-4 rounded-4 mb-4 text-center">
                            <span class="small text-muted text-uppercase">Total Légalisation</span>
                            <h2 class="fw-800 text-primary mb-0">1.500 FCFA</h2>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Opérateur Mobile Money</label>
                            <div class="row g-2">
                                <div class="col-6"><button class="btn btn-outline-warning w-100 fw-bold py-2">MTN MoMo</button></div>
                                <div class="col-6"><button class="btn btn-outline-danger w-100 fw-bold py-2">Airtel Money</button></div>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold">Numéro de téléphone</label>
                            <input type="tel" class="form-control border-2 py-3" placeholder="06 xxx xx xx" id="phone-input">
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-link text-dark fw-bold" onclick="goToStep(2)">Retour</button>
                            <button class="btn btn-success flex-grow-1 py-3 fw-bold shadow" onclick="processLegalPayment()">VALIDER LE PAIEMENT</button>
                        </div>
                    </div>

                    <!-- LOADER -->
                    <div id="payment-loader">
                        <div class="spinner-border text-primary mb-3" role="status"></div>
                        <h5 class="fw-bold">Traitement de la légalisation...</h5>
                        <p class="text-muted small">Signature cryptographique en cours.</p>
                    </div>

                    <!-- ÉTAPE 4 : SUCCÈS -->
                    <div id="step-4" style="display:none;" class="text-center py-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                        <h2 class="fw-800 mt-3">Légalisation Réussie</h2>
                        <p class="text-muted mb-5">Le sceau numérique a été apposé. Votre document est prêt.</p>
                        <button class="btn-primary-custom mb-3"><i class="bi bi-download me-2"></i> TÉLÉCHARGER LE PDF LÉGALISÉ</button>
                        <br><a href="index.php" class="text-muted small text-decoration-none">Retour au portail</a>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function goToStep(step) {
            // Masquer tout
            for(let i=1; i<=4; i++) {
                if(document.getElementById('step-'+i)) document.getElementById('step-'+i).style.display = 'none';
                document.getElementById('dot'+i).classList.remove('active');
            }
            // Afficher cible
            document.getElementById('step-'+step).style.display = 'block';
            document.getElementById('dot'+step).classList.add('active');

            if(step === 2) {
                setTimeout(() => { document.getElementById('preview-doc').classList.add('seal-active'); }, 400);
            }
        }

        function processLegalPayment() {
            document.getElementById('step-3').style.display = 'none';
            document.getElementById('payment-loader').style.display = 'block';
            
            setTimeout(() => {
                document.getElementById('payment-loader').style.display = 'none';
                document.getElementById('header-area').style.display = 'none';
                goToStep(4);
            }, 3000);
        }
    </script>
</body>
</html>