<?php

// Importation des configurations
require_once '../../pages/config.php'; 

// NOTE: Assurez-vous que CSS_DIR est bien défini et pointe vers votre style.css

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?php echo CSS_DIR.'/style.css'?>"> 
</head>
<body>

    <main class="col-md-12 col-lg-12 p-5 ms-md-auto"> 
            
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h1 class="h2 text-info fw-light m-auto">
                    <i class="fas fa-user-plus me-2 "></i> Enregistrement d'un Nouvel Utilisateur
                </h1>
            </div>

            <div class="card shadow-lg border-0" style="max-width: 600px; margin: 0 auto;">
                <div class="card-header bg-rose text-dark fw-bold">
                    <i class="fas fa-user-circle me-2"></i> Création de Compte
                </div>
                <div class="card-body p-4">
                    
                    <form action="traitement_inscription.php" method="POST">
                        
                        <div class="mb-4">
                            <label for="identifiant" class="form-label text-blue-sky fw-bold">Identifiant (Nom d'utilisateur ou Email)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-blue-sky"><i class="fas fa-user"></i></span>
                                <input type="text" class="form-control" id="identifiant" name="identifiant" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="mot_de_passe" class="form-label text-blue-sky fw-bold">Mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-blue-sky"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn bg-info  text-white btn-lg fw-bold">
                                <i class="fas fa-check-circle me-2"></i> Créer le Compte
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        <div class="text-center mt-4">
                    <a href="choix.php" class="text-dark text-decoration-none">
                        <i class="bi bi-arrow-left me-2"></i>
                        Retour au choix d'inscription
                    </a>
                </div>
        </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>