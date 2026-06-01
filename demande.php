<?php
session_start();
// Sécurité : Redirection si non connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?auth=required");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle Demande | E-DEC Digital Portal</title>
    
    <!-- Fonts & Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    
    <style>
       
    </style>
</head>
<body class="app-container">

    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <div class="logo-box me-2" style="background:var(--primary-blue); color:white; width:32px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:8px; font-weight:800;">E</div>
                <span style="font-family:'Plus Jakarta Sans'; font-weight:800; font-size:1.4rem; color:#333;">E-DEC</span>
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="index.php" class="btn btn-outline-dark btn-sm rounded-pill px-4">Quitter</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="mb-5 text-center" id="module-header">
                    <h2 class="fw-800 tracking-tighter display-6 mb-2">Nouvelle demande de document</h2>
                    <p class="text-muted">Suivez les étapes pour obtenir votre document certifié.</p>
                </div>

                <div class="step-indicator" id="stepper">
                    <div class="step-item active" id="s1">
                        <div class="step-number">1</div>
                        <div class="step-label">Identification</div>
                    </div>
                    <div class="step-item" id="s2">
                        <div class="step-number">2</div>
                        <div class="step-label">Aperçu</div>
                    </div>
                    <div class="step-item" id="s3">
                        <div class="step-number">3</div>
                        <div class="step-label">Paiement</div>
                    </div>
                    <div class="step-item" id="s4">
                        <div class="step-number">4</div>
                        <div class="step-label">Confirmation</div>
                    </div>
                </div>

                <div class="form-card shadow-sm">
                    <form id="requestForm">
                        
                        <!-- ÉTAPE 1 : IDENTIFICATION -->
                        <div class="step-content" id="step1">
                            <h5 class="fw-bold mb-4"><i class="bi bi-search me-2 text-primary"></i> Informations d'examen</h5>
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-uppercase">Type d'examen</label>
                                    <select class="form-select border-2 py-2" id="exam_type" required>
                                        <option value="BAC">Baccalauréat (Général/Technique)</option>
                                        <option value="BEPC">BEPC</option>
                                        <option value="BEPC">BT</option>
                                        <option value="BEPC">BET</option>
                                        <option value="BEPC">CEPE</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-uppercase">Année de session</label>
                                    <input type="number" id="exam_year" class="form-control border-2" placeholder="2023" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-uppercase">Matricule</label>
                                    <input type="text" id="exam_table" class="form-control border-2" placeholder="XC12345" required>
                                </div>
                            </div>
                            <div class="mt-5 d-flex justify-content-end">
                                <button type="button" class="btn btn-dark px-5 py-2 fw-bold" onclick="nextStep(2)">Vérifier <i class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <!-- ÉTAPE 2 : CHOIX & APERÇU -->
                        <div class="step-content d-none" id="step2">
                            <h5 class="fw-bold mb-4"><i class="bi bi-file-earmark-text me-2 text-primary"></i> Sélection du document</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="card p-3 border-2 h-100 selection-card" id="card-diplome" onclick="selectDoc('diplome', 5000)">
                                        <div class="d-flex justify-content-between">
                                            <i class="bi bi-mortarboard fs-3 text-primary"></i>
                                            <span class="badge bg-outline-primary text-primary">5.000 FCFA</span>
                                        </div>
                                        <h6 class="fw-bold mt-2">Diplôme National</h6>
                                        <p class="x-small text-muted mb-0">Original certifié par la DEC.</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card p-3 border-2 h-100 selection-card" id="card-attest" onclick="selectDoc('attestation', 2500)">
                                        <div class="d-flex justify-content-between">
                                            <i class="bi bi-file-check fs-3 text-info"></i>
                                            <span class="badge bg-outline-info text-info">2.500 FCFA</span>
                                        </div>
                                        <h6 class="fw-bold mt-2">Attestation & Notes</h6>
                                        <p class="x-small text-muted mb-0">Relevé de notes officiel.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- APERÇU SPECIMEN -->
                            <div class="preview-pane" id="preview-box">
                                <div class="watermark">SPECIMEN</div>
                                <div id="preview-content" class="small">
                                    <!-- Rempli par JS -->
                                </div>
                            </div>
                            <!-- APERÇU SPECIMEN -->
                            <div class="preview-pane" id="preview-box2">
                                <div class="watermark">SPECIMEN</div>
                                <div id="preview-content2" class="small">
                                    <!-- Rempli par JS -->
                                </div>
                            </div>

                            <div class="mt-5 d-flex justify-content-between">
                                <button type="button" class="btn btn-link text-dark fw-bold" onclick="prevStep(1)">Retour</button>
                                <button type="button" class="btn btn-dark px-5 py-2 fw-bold d-none" id="btn-to-step3" onclick="nextStep(3)">Continuer <i class="bi bi-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <!-- ÉTAPE 3 : PAIEMENT -->
                        <div class="step-content d-none" id="step3">
                            <h5 class="fw-bold mb-4"><i class="bi bi-wallet2 me-2 text-primary"></i> Règlement Sécurisé</h5>
                            <div class="bg-dark text-white p-4 rounded-4 mb-4 text-center">
                                <p class="small opacity-50 mb-1">MONTANT À RÉGLER</p>
                                <h2 class="fw-800 mb-0" id="display-price">0 FCFA</h2>
                            </div>
                            <div class="mb-4">
                            <label class="form-label small fw-bold">
                                Numéro de téléphone (MTN / Airtel)
                            </label>

                        <input type="tel" id="phoneNumber"
                          
                         class="form-control border-2 py-3"
                          placeholder="06xxxxxxx"
                           oninput="verifyPhone()"
                         required
                        >    
                        <div id="phoneMessage" class="mt-2"></div>
                          </div>
                            <div class="mt-5 d-flex justify-content-between">
                                <button type="button" class="btn btn-link text-dark fw-bold" onclick="prevStep(2)">Retour</button>
                                <button type="button" class="btn btn-success px-5 py-2 fw-bold shadow" onclick="startFakePayment()">Confirmer le paiement</button>
                            </div>
                        </div>

                        <!-- LOADER DE PAIEMENT -->
                        <div id="payment-loader">
                            <div class="spinner-border text-primary mb-3" role="status"></div>
                            <h5 class="fw-bold">Traitement de la transaction...</h5>
                            <p class="text-muted small">Veuillez valider l'opération sur votre mobile.</p>
                        </div>

                        <!-- ÉTAPE 4 : CONFIRMATION -->
                        <div class="step-content d-none text-center py-4" id="step4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                            <h2 class="fw-800 mt-3">Demande enregistrée !</h2>
                            <p class="text-muted mx-auto mb-4" style="max-width: 500px;">
                                Votre paiement a été confirmé avec succès. Votre demande est actuellement en cours de traitement par les services de la DEC.
                            </p>
                            <div class="alert alert-info border-0 rounded-4 d-inline-block px-5">
                                <span class="small d-block">Référence de suivi :</span>
                                <strong class="fs-5">EDEC-<?php echo date('Y'); ?>-<?php echo rand(10000, 99999); ?></strong>
                            </div>
                            <div class="mt-5">
                                <a href="index.php" class="btn btn-dark px-5 py-2 fw-bold">Retour à l'accueil</a>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        let selectedPrice = 0;

        function nextStep(step) {
            document.querySelectorAll('.step-content').forEach(el => el.classList.add('d-none'));
            document.getElementById('step' + step).classList.remove('d-none');
            
            document.getElementById('s' + step).classList.add('active');
            if(step > 1) document.getElementById('s' + (step-1)).classList.add('completed');
        }

        function prevStep(step) {
            document.querySelectorAll('.step-content').forEach(el => el.classList.add('d-none'));
            document.getElementById('step' + step).classList.remove('d-none');
            document.getElementById('s' + (step+1)).classList.remove('active');
            document.getElementById('s' + step).classList.remove('completed');
        }

        function selectDoc(type, price) {
            selectedPrice = price;
            // UI Update
            document.querySelectorAll('.selection-card').forEach(c => c.classList.remove('selected'));
            document.getElementById('card-' + (type === 'diplome' ? 'diplome' : 'attest')).classList.add('selected');
            
            // Preview Content
            const exam = document.getElementById('exam_type').value;
            const year = document.getElementById('exam_year').value;
            const table = document.getElementById('exam_table').value;
            
            let content = "";
            let content2 = "";
            if(type === 'diplome') {
                content = `<div class="text-center"><strong>RÉPUBLIQUE DU CONGO</strong><br>DIPLÔME D'ÉTAT : ${exam}<br>Session ${year}<br><br>Délivré au titulaire du N° de Table : ${table}</div>`;
                content2 = `<div class="text-center"><strong>Ministère de l'Éducation Nationale</strong></div>`;
            } else {
                content = `<strong>Attestation de réussite : ${exam}</strong><br>Session : ${year}<br>Candidat : ${table}<hr>moyenne : ADMIS</strong>`;
                content2 = `<strong>RELEVÉ DE NOTES : ${exam}</strong><br>Session : ${year}<br>Candidat : ${table}<hr>Maths: 14/20 <br> Français: 12/20 <br> Anglais: 15/20<br><strong>RÉSULTAT : ADMIS</strong>`;
            }

            document.getElementById('preview-content').innerHTML = content;
            document.getElementById('preview-content2').innerHTML = content2;
            document.getElementById('preview-box').style.display = "block";
            document.getElementById('preview-box2').style.display = "block";
            document.getElementById('btn-to-step3').classList.remove('d-none');
            document.getElementById('display-price').innerText = price.toLocaleString() + " FCFA";
        }
          function verifyPhone() {

    const numero =
        document.getElementById('phoneNumber').value;

    const regex =
        /^(05|06)[0-9]{7}$/;

    const message =
        document.getElementById('phoneMessage');

    if(numero.length === 0){

        message.innerHTML = "";
        return;
    }

    if(regex.test(numero)){

        message.innerHTML =
            '<span class="text-success fw-bold">✅ Numéro valide</span>';

    }else{

        message.innerHTML =
            '<span class="text-danger fw-bold">❌ Numéro invalide</span>';
    }
}

        function startFakePayment() {
            document.getElementById('step3').classList.add('d-none');
            document.getElementById('payment-loader').style.display = "block";

            setTimeout(() => {
                document.getElementById('payment-loader').style.display = "none";
                nextStep(4);
                // Masquer le stepper et le header pour le message final
                document.getElementById('stepper').style.display = "none";
                document.getElementById('module-header').style.display = "none";
            }, 3000);
        }
    </script>
</body>
</html>