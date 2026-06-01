<?php
session_start();
// Sécurité : Accès réservé aux utilisateurs connectés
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
    <title>Récupération Électronique | E-DEC Vault</title>
    
    <!-- Fonts & Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <link rel="stylesheet" href="style.css">
    <style>
       
        body { background-color: #f8fafc; font-family: 'Inter', sans-serif; }
        
        .vault-header { background: white; border-bottom: 1px solid #e2e8f0; padding: 40px 0; }
        
        .doc-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 25px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .doc-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,77,0.08);
            border-color: var(--dec-cyan);
        }
        
        .status-badge {
            font-size: 0.65rem;
            font-weight: 800;
            padding: 5px 12px;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-download {
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            font-size: 0.9rem;
            width: 100%;
            transition: 0.3s;
        }
        .btn-download:hover { background: var(--dec-cyan); color: var(--primary-blue); }

        .cert-stamp {
            position: absolute;
            right: -10px;
            bottom: -10px;
            font-size: 5rem;
            color: rgba(0, 212, 255, 0.05);
            transform: rotate(-15deg);
        }

        /* Animation de téléchargement */
        #download-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(5px);
            z-index: 9999;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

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

    <!-- Header -->
    <header class="vault-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="fw-800 tracking-tighter mb-2">Coffre-fort Numérique</h1>
                    <p class="text-muted mb-0">Récupérez vos documents officiels certifiés et signés numériquement.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    
                </div>
            </div>
        </div>
    </header>

    <main class="container py-5">
        <div class="row g-4">
            
            <!-- DOCUMENT 1 : DIPLÔME -->
            <div class="col-lg-4 col-md-6">
                <div class="doc-card shadow-sm">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-4">
                            <i class="bi bi-mortarboard-fill text-primary fs-3"></i>
                        </div>
                        <span class="status-badge bg-success bg-opacity-10 text-success">Prêt au téléchargement</span>
                    </div>
                    <h5 class="fw-bold mb-1">Diplôme du Baccalauréat</h5>
                    <p class="small text-muted mb-4">Session Juillet 2023 • N° 45892-C</p>
                    
                    <div class="border-top pt-3 mb-4">
                        <div class="d-flex align-items-center small text-muted mb-2">
                            <i class="bi bi-patch-check-fill text-cyan me-2"></i> Signé par la DEC
                        </div>
                        <div class="d-flex align-items-center small text-muted">
                            <i class="bi bi-qr-code me-2"></i> Code de vérification inclus
                        </div>
                    </div>
                    
                    <button class="btn-download" onclick="simulateDownload('Diplome_BAC_2023.pdf')">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Télécharger le PDF
                    </button>
                    <i class="bi bi-shield-lock cert-stamp"></i>
                </div>
            </div>

            <!-- DOCUMENT 2 : ATTESTATION -->
            <div class="col-lg-4 col-md-6">
                <div class="doc-card shadow-sm">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="bg-info bg-opacity-10 p-3 rounded-4">
                            <i class="bi bi-file-earmark-check-fill text-info fs-3"></i>
                        </div>
                        <span class="status-badge bg-success bg-opacity-10 text-success">Prêt au téléchargement</span>
                    </div>
                    <h5 class="fw-bold mb-1">Attestation de Réussite</h5>
                    <p class="small text-muted mb-4">Session Juillet 2023 • N° 45892-C</p>
                    
                    <div class="border-top pt-3 mb-4">
                        <div class="d-flex align-items-center small text-muted mb-2">
                            <i class="bi bi-patch-check-fill text-cyan me-2"></i> Signé par la DEC
                        </div>
                        <div class="d-flex align-items-center small text-muted">
                            <i class="bi bi-qr-code me-2"></i> Code de vérification inclus
                        </div>
                    </div>
                    
                    <button class="btn-download" onclick="simulateDownload('Attestation_BAC_2023.pdf')">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Télécharger le PDF
                    </button>
                    <i class="bi bi-shield-lock cert-stamp"></i>
                </div>
            </div>

            <!-- DOCUMENT 3 : EN ATTENTE -->
            <div class="col-lg-4 col-md-6">
                <div class="doc-card shadow-sm opacity-75" style="background: #f1f5f9;">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="bg-secondary bg-opacity-10 p-3 rounded-4">
                            <i class="bi bi-hourglass-split text-secondary fs-3"></i>
                        </div>
                        <span class="status-badge bg-warning bg-opacity-10 text-warning">En cours de traitement</span>
                    </div>
                    <h5 class="fw-bold mb-1">Relevé de Notes</h5>
                    <p class="small text-muted mb-4">Demande effectuée le <?php echo date('d/m/Y'); ?></p>
                    
                    <div class="border-top pt-3 mb-4">
                        <p class="x-small text-muted">Votre document est en cours de signature électronique par les services de la DEC.</p>
                    </div>
                    
                    <button class="btn btn-light w-100 rounded-3 fw-bold disabled" disabled>Indisponible</button>
                </div>
            </div>

        </div>
    </main>

    <!-- Overlay de téléchargement -->
    <div id="download-overlay">
        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
        <h4 class="fw-800">Génération du document sécurisé...</h4>
        <p class="text-muted">Application du sceau numérique et de la signature DEC.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function simulateDownload(fileName) {
            const overlay = document.getElementById('download-overlay');
            overlay.style.display = 'flex';

            // Simulation du temps de génération du PDF certifié
            setTimeout(() => {
                overlay.style.display = 'none';
                alert("Le document " + fileName + " a été généré avec succès et téléchargé sur votre appareil.\n\nCe document contient un QR Code de vérification unique.");
                
                // Ici, dans un vrai projet, on déclencherait le téléchargement réel :
                // window.location.href = 'path/to/generator.php?file=' + fileName;
            }, 3000);
        }
    </script>
</body>
</html>