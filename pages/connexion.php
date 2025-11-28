<?php

// Importation des configurations
include('config.php'); 

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Suivi Prénatal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo '../'.CSS_DIR.'/style.css'?>"> 
</head>
<body class='position-fixed top-0 w-100 vh-100'>

    <main class="vh-100 d-flex justify-content-center align-items-center bg-light m-0">
        <div class="container-fluid">
            <div class="row g-0 justify-content-center min-vh-100">
                
                <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-start align-items-center p-5 rounded-start-4 text-white text-center shadow-lg bg-blue-sky-light"> 
                    
                    <h1 class="display-5 fw-bold mt-5 text-rose">Bienvenue, Professionnel de Santé !</h1>
                    <p class="lead mb-5 text-dark">
                        Connectez-vous pour accéder à votre espace de suivi prénatal et offrir les meilleurs soins.
                    </p>
                    
                    <div class="image-stack mt-4"> 
                        <img src="<?php echo '../'.IMAGES_DIR.'/docteur.png'; ?>" class="image-stack image-doctor" alt="Docteur">
                        <img src="<?php echo '../'.IMAGES_DIR.'/docteur2.png'; ?>" class="image-stack image-pregnant" alt="Femme enceinte">
                    </div>
                    <small class="d-block text-dark mt-5 pt-5"> 
                         <span class="text-blue-sky fw-bold">Un suivi d'équipe</span> pour des grossesses sereines.
                    </small>
                </div>
                
                <div class="col-lg-6 col-md-10 col-sm-12 bg-white d-flex justify-content-center align-items-center p-lg-5 p-md-4 p-3 rounded-4 rounded-start-0 shadow-lg">
                    <div class="card border-0 w-100" style="max-width: 450px;">
                        <div class="card-body p-sm-5 p-3">
                            <h2 class="h3 mb-4 text-center fw-bold text-info">
                                <i class="fas fa-sign-in-alt me-2"></i> Accès à votre Espace
                            </h2>
                            <p class="text-center text-muted mb-4">
                                Veuillez saisir vos informations de connexion.
                            </p>

                            <form action="auth.php" method="POST"> 
                                
                                <div class="mb-4">
                                    <label for="email" class="form-label text-info fw-bold">Email</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light border-end-0 text-info"><i class="fas fa-envelope"></i></span>
                                        <input type="email" class="form-control border-start-0" id="email" name="email" placeholder="votre.email@domaine.com" required>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label for="password" class="form-label text-info fw-bold">Mot de Passe</label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-light border-end-0 text-info"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control border-start-0" id="password" name="password" placeholder="Votre mot de passe" required>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2 mt-5">
                                    <button type="submit" class="text-light btn btn-info btn-lg rounded-pill shadow">
                                        Se Connecter
                                    </button>
                                    <a href="#" class="btn btn-sm mt-3 rounded-pill text-info">Mot de passe oublié ?</a>
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>