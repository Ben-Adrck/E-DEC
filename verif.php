<?php
session_start();
$is_logged = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification Document | E-DEC Trust Engine</title>
    
    <!-- Fonts & Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="style.css">
    <style>
        :root { --primary-blue: #00004d; --dec-cyan: #00d4ff; --trust-green: #10b981; }
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        
        /* Zone de Téléversement Style Figma/Lovable */
        .upload-zone {
            border: 2px dashed #cbd5e1;
            background: white;
            border-radius: 24px;
            padding: 60px 40px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }
        .upload-zone:hover, .upload-zone.dragover {
            border-color: var(--dec-cyan);
            background: #f0f9ff;
        }
        .upload-icon {
            width: 80px; height: 80px;
            background: #f1f5f9;
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem; color: var(--primary-blue);
            transition: 0.3s;
        }
        .upload-zone:hover .upload-icon {
            background: var(--primary-blue);
            color: white;
            transform: scale(1.1);
        }

        /* Animation de Scan */
        #processing-area { display: none; }
        .scan-window {
            position: relative;
            width: 100%; max-width: 300px;
            height: 400px; margin: 0 auto;
            background: #e2e8f0; border-radius: 15px;
            overflow: hidden;
        }
        .scan-line {
            position: absolute;
            width: 100%; height: 4px;
            background: var(--dec-cyan);
            box-shadow: 0 0 15px var(--dec-cyan);
            top: 0;
            animation: scanning 2s infinite linear;
        }
        @keyframes scanning {
            0% { top: 0; }
            100% { top: 100%; }
        }

        /* Result Card */
        #result-area { display: none; }
        .result-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
        }
        .result-header {
            background: var(--trust-green);
            color: white;
            padding: 20px;
            text-align: center;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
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
            <div class="ms-auto">
                <a href="index.php" class="btn btn-outline-dark btn-sm rounded-pill px-4">Quitter</a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                
                <!-- ÉTAPE 1 : UPLOAD -->
                <div id="upload-view">
                    <div class="text-center mb-5">
                        <h1 class="fw-800 tracking-tighter display-5 mb-3">Vérification de Document</h1>
                        <p class="text-muted">Téléversez un diplôme ou une attestation E-DEC pour vérifier son authenticité et sa signature numérique.</p>
                    </div>

                    <div class="upload-zone shadow-sm" id="drop-zone" onclick="document.getElementById('file-input').click()">
                        <input type="file" id="file-input" class="d-none" accept=".pdf,image/*" onchange="startAnalysis()">
                        <div class="upload-icon">
                            <i class="bi bi-file-earmark-arrow-up"></i>
                        </div>
                        <h4 class="fw-bold">Glissez-déposez le fichier ici</h4>
                        <p class="text-muted mb-0">Format PDF ou Image (Max 5 Mo)</p>
                        <button class="btn btn-primary-custom mt-4 px-4 py-2" style="background:var(--primary-blue); border:none; border-radius:10px; color:white; font-weight:700;">Parcourir les fichiers</button>
                    </div>
                </div>

                <!-- ÉTAPE 2 : ANALYSE (LOADER) -->
                <div id="processing-area" class="text-center py-5">
                    <div class="scan-window mb-4 shadow-sm">
                        <div class="scan-line"></div>
                        <div class="d-flex align-items-center justify-content-center h-100">
                            <i class="bi bi-file-earmark-text fs-1 text-muted opacity-25"></i>
                        </div>
                    </div>
                    <h4 class="fw-800">Analyse du document en cours...</h4>
                    <p class="text-muted">Extraction des métadonnées et vérification du sceau DEC.</p>
                    <div class="progress mx-auto" style="width: 200px; height: 6px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 100%"></div>
                    </div>
                </div>

                <!-- ÉTAPE 3 : RÉSULTAT -->
                <div id="result-area">
                    <div class="result-card">
                        <div class="result-header">
                            <i class="bi bi-patch-check-fill me-2"></i> Document Authentifié
                        </div>
                        <div class="p-4 p-md-5">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="small text-muted text-uppercase fw-bold">Type de document</label>
                                    <p class="fw-bold fs-5 mb-0">Diplôme du Baccalauréat</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted text-uppercase fw-bold">Statut Signature</label>
                                    <p class="text-success fw-bold fs-5 mb-0"><i class="bi bi-shield-fill-check me-1"></i> Valide & Officielle</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted text-uppercase fw-bold">Titulaire</label>
                                    <p class="fw-bold mb-0">MOUKALA Jean-Pierre</p>
                                </div>
                                <div class="col-md-6">
                                    <label class="small text-muted text-uppercase fw-bold">Session</label>
                                    <p class="fw-bold mb-0">Juillet 2023</p>
                                </div>
                                <div class="col-md-12">
                                    <div class="p-3 bg-light rounded-3 border">
                                        <label class="x-small text-muted text-uppercase d-block mb-1">Empreinte Numérique (Hash)</label>
                                        <code class="text-dark small">sha256: 8f3e2a...99b2c1e4f7d8a0b</code>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-5 d-flex gap-2">
                                <button class="btn btn-dark flex-grow-1 py-3 fw-bold rounded-3" onclick="location.reload()">Vérifier un autre document</button>
                            </div>
                        </div>
                    </div>
                    <p class="text-center mt-4 small text-muted">
                        <i class="bi bi-info-circle me-1"></i> Cette vérification est basée sur le registre national E-DEC. 
                        Toute modification du fichier original invalide l'authenticité.
                    </p>
                </div>

            </div>
        </div>
    </main>

    <script>
        function startAnalysis() {
            const fileInput = document.getElementById('file-input');
            if (fileInput.files.length === 0) return;

            // UI Switch
            document.getElementById('upload-view').style.display = 'none';
            document.getElementById('processing-area').style.display = 'block';

            // Simulation du processus OCR / Blockchain
            setTimeout(() => {
                document.getElementById('processing-area').style.display = 'none';
                document.getElementById('result-area').style.display = 'block';
            }, 3500);
        }

        // Drag & Drop support
        const dropZone = document.getElementById('drop-zone');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropZone.addEventListener(eventName, e => {
                e.preventDefault();
                e.stopPropagation();
            }, false);
        });

        dropZone.addEventListener('dragover', () => dropZone.classList.add('dragover'));
        dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
        dropZone.addEventListener('drop', () => {
            dropZone.classList.remove('dragover');
            startAnalysis();
        });
    </script>
</body>
</html>