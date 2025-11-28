<?php

// Importation des configurations
include('pages/config.php'); 

?>
<!DOCTYPE html>
<html lang="fr">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Suivi Prénatal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo CSS_DIR.'/style.css'?>">

</head>
<body>

    <div id="first_page" class="vw-100 vh-100 bg-white d-flex justify-content-center align-items-center">
        <div class="container">
            <div class="row align-items-center">
                
                <div class="col-lg-6 col-md-12 text-center mb-5 mb-lg-0">
                    <div class="image-stack">
                        <img src="assets/images/gestante1.png" alt="Femme Enceinte" class="image-pregnant">
                        
                        <img src="assets/images/docteur.png" alt="Docteur" class="image-doctor">
                    </div>
                </div>

                <div class="col-lg-6 col-md-12 text-center text-lg-start">
                    
                    <div class="mb-5">
                        <p class="fs-4 text-dark fw-light"><span class="text-info">Suivi360  </span>Votre allié pour un</p>
                        <h1 class="text-rose fw-bold" style="font-size: 3.5rem;">SUIVI PRÉNATAL Serein</h1>
                        <p>
                            Le <?php echo RS; ?> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Nostrum blanditiis asperiores est. Neque incidunt, maxime, qui consectetur velit blanditiis vero 
                            sunt, a obcaecati labore minima voluptate sit hic perspiciatis veniam?
                            <p>
                                <small>Adresse: <?php echo ADRESSE; ?></small>
                            </p>
                        </p>
                        <p class="lead text-muted mt-3">Des soins attentifs pour une grossesse en toute confiance.</p>
                    </div>

                    <a id="continueButton" href='pages/connexion.php' class="btn btn-info btn-lg rounded-pill text-light shadow-lg">
                        Continuer <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

  
</body>
</html>