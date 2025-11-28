<?php

    // Importation des configurations
    include('../../pages/config.php'); 

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="favicon.png" href="../assets/images/logo.PNG">
    <link href="../../assets/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="../../assets/css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <title>Choix d'Inscription</title>
</head>
<body class="bg-light align-items-center justify-content-center vh-100">
        <h2 class="text-center mb-5 text-dark fw-bold pb-5 pt-5">CHOIX D'INSCRIPTION</h2>
        <hr style='border:1px solid white'>
    <section class="container-fluid pt-5">
        <div class="row justify-content-center">
            
            <div class="col-md-12 col-lg-8">
                                
                <div class="row g-4">
                    
                    
                    <div class="col-sm-3">
                        <div class="card shadow-sm p-4 text-center h-100">
                            <img src="../../assets/images/docteur2.png" style='margin-top:-200px;height:350px;width:200px' class='decalage' alt="">
                            <h3 class="card-title text-dark">Médecin</h3>
                            <small class="card-text text-secondary">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Libero, aliquam. 
                            </small>
                            <a href="inscription.php" class="btn btn-info btn-lg text-light shadow-lg mt-5">
                                Inscrire 
                            </a>
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="card shadow-sm p-4 text-center h-100">
                            <img src="../../assets/images/gestante1.png" style='margin-top:-200px;height:350px;width:200px' class='taille' alt="">
                            <h3 class="card-title text-dark">Laborentin</h3>
                            <small class="card-text text-secondary">
                                Lorem ipsum dolor sit amet consectetur, adipisicing elit. Natus, minus.
                            </small>
                            <a href="inscription.php?" class="mt-5 btn btn-info btn-lg text-light shadow-lg">
                                Inscrire
                            </a>
                        </div>
                    </div>
                     <div class="col-sm-3">
                        <div class="card shadow-sm p-4 text-center h-100">
                            <img src="../../assets/images/docteur.png" style='margin-top:-200px;height:350px;width:200px' class='taille' alt="">
                            <h3 class="card-title text-dark">Sage femme</h3>
                            <small class="card-text text-secondary">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolorum, temporibus.
                            </small>
                            <a href="inscription.php?" class="mt-5 btn btn-info btn-lg text-light shadow-lg">
                                Inscrire
                            </a>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="card shadow-sm p-4 text-center h-100">
                            <img src="../../assets/images/tirellire.png" style='margin-top:-150px;height:300px;width:200px' class='taille' alt="">    
                            <h3 class="card-title text-dark">Caissier</h3>
                            <small class="card-text text-secondary">
                                Lorem ipsum dolor sit amet consectetur adipisicing elit. Hic, laudantium!
                            </small>
                            <a href="inscription.php?" class="mt-5 btn btn-info btn-lg text-light shadow-lg">
                                Inscrire
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="../../" class="text-dark text-decoration-none">
                        <i class="bi bi-arrow-left me-2"></i>
                        Quitter
                    </a>
                </div>

            </div>
        </div>
    </section>
</body>
</html>