<?php

// Importation des configurations
include('../../pages/config.php'); 

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Gestantes (CRUD)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <style>
        .step-content {
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            /* height:250px; */
        }
        #multi-step-form{
            height:575px;
        }

        .step-content.active {
            opacity: 1; 
            display: block; 
        }

        .step {
            display: inline-block;
            width: 30px;
            height: 30px;
            line-height: 30px;
            border-radius: 50%;
            background-color: #ccc;
            color: white;
            text-align: center;
            margin: 0 5px;
            font-weight: bold;
        }

        .step.active {
            background-color: #007bff;
        }
    </style>
</head>
<body>

    <div class="d-flex">
        
        <?php include('../../includes/side_bar_reception.php'); ?>

        <main class="col-md-10 col-lg-10 p-4 ms-md-auto"> 
            
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h1 class="h2 text-blue-sky fw-light">
                    <i class="fas fa-user-plus me-2"></i> Suivi360  
                </h1>
                <span><span class="badge bg-success rounded-pill p-2">Alice</span><span>connecté(e)</span></span>
            </div>
            <div class="card shadow-lg border-0 mb-5">
                <div class="card-header bg-blue-sky-light text-blue-sky fw-bold">
                    <i class="fas fa-edit me-2"></i> Fiche de création de consultation basique
                </div>
                
                <div class="card-body p-4">
                    
                    <form action="sauvegarder_gestante.php" method="POST" id="multi-step-form">
                        
                        <div id="step-indicators" class="mb-4 text-center">
                            <span class="step active">1</span>
                            <span class="step">2</span>
                        </div>
                        
                        <div class="step-content active" data-step="1">
                            <h4 class="mb-4 text-blue-sky border-bottom pb-2">1. Identité et Coordonnées</h4>
                                <div class="col-md-4"><label for="num_fiche" class="form-label">Numéro fiche</label><input value='<?php  echo 'G' ;   ?>' type="text" class="form-control mb-2" id="num_fiche" name="num_fiche" autocomplete='off' disabled required></div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-4"><label for="nom" class="form-label">Nom</label><input type="text" class="form-control" id="nom" name="nom" autocomplete='off' required></div>
                                <div class="col-md-4"><label for="postnom" class="form-label">Post-nom</label><input type="text" class="form-control" id="postnom" name="postnom"></div>
                                <div class="col-md-4"><label for="prenom" class="form-label">Prénom</label><input type="text" class="form-control" id="prenom" name="prenom"></div>

                                <div class="col-md-4"><label for="naissance" class="form-label">Date de Naissance</label><input type="date" class="form-control" id="naissance" name="date_naissance" required></div>
                                <div class="col-md-4">
                                    <label for="etatcivil" class="form-label">État Civil</label>
                                    <select id="etatcivil" name="etat_civil" class="form-select">
                                        <option value="">Choisir...</option>
                                        <option>Mariée</option>
                                        <option>Célibataire</option>
                                        <option>Divorcée</option>
                                        <option>Veuve</option>
                                    </select>
                                </div>
                                <div class="col-md-4"><label for="poids" class="form-label">Poids (kg)</label><input type="number" step="0.1" class="form-control" id="poids" name="poids"></div>
                                <div class="col-md-6"><label for="profession" class="form-label">Profession</label><input type="text" class="form-control" id="profession" name="profession"></div>
                                
                                <div class="col-md-6"><label for="telephone" class="form-label">Téléphone</label><input type="tel" class="form-control" id="telephone" name="telephone" required></div>
                                <div class="col-12"><label for="adresse" class="form-label">Adresse Complète</label><input type="text" class="form-control" id="adresse" name="adresse"></div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-5">
                                <button type="button" class="btn btn-primary next-btn">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
                            </div>
                        </div>
                        
                        <div class="step-content" data-step="2">
                            <h4 class="mb-4 text-blue-sky border-bottom pb-2">2. Signes Vitaux à l'Admission</h4>
                            <div class="row g-3 mb-5">
                                <div class="col-md-4">
                                    <label for="temp" class="form-label">Température (°C)</label>
                                    <input type="number" step="0.1" class="form-control" id="temp" name="temperature">
                                </div>
                                <div class="col-md-4">
                                    <label for="tension" class="form-label">Tension Artérielle (TA) (ex: 120/80)</label>
                                    <input type="text" class="form-control" id="tension" name="tension">
                                </div>
                                <div class="col-md-4">
                                    <label for="fc" class="form-label">Fréquence Cardiaque (FC) (bpm)</label>
                                    <input type="number" class="form-control" id="fc" name="frequence_cardiaque">
                                </div>
                                <div class="col-md-4">
                                    <label for="fr" class="form-label">Fréquence Respiratoire (FR) (rpm)</label>
                                    <input type="number" class="form-control" id="fr" name="frequence_respiratoire">
                                </div>
                                <div class="col-md-4">
                                    <label for="sao2" class="form-label">Saturation en O₂ (SaO₂)(%)</label>
                                    <input type="number" step="0.1" class="form-control" id="sao2" name="saturation_oxygene">
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                                <button type="button"  class="btn btn-dark prev-btn"><i class="fas fa-arrow-left me-2"></i> Précédent</button>
                                <button type="submit" style='background-color:dodgerblue' class="btn btn-info btn-lg  shadow">
                                    <i class="fas fa-save me-2"></i> Enregistrer la Consultation
                                </button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
            
            <h3 class="mt-5 mb-4 text-blue-sky fw-light border-bottom pb-2">
                <i class="fas fa-list me-2"></i> Liste des Gestantes Consultées
            </h3>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-blue-sky-light text-blue-sky fw-bold d-flex justify-content-between align-items-center">
                    Rechercher
                    <div class="input-group w-50">
                        <span class="input-group-text bg-white border-end-0 text-blue-sky"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control border-start-0" id="filtreNom" placeholder="Filtrer par nom...">
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>#ID</th>
                                    <th>Nom Complet</th>
                                    <th>Date Naiss.</th>
                                    <th>Téléphone</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1001</td>
                                    <td>Alice Dubois</td>
                                    <td>15/05/1990</td>
                                    <td>+243 81 234 5678</td>
                                    <td>
                                        <form action="">
                                            <input type="hidden" name="id_gestante">
                                            <button class="btn btn-sm btn-outline-secondary me-2 text-rose border-rose">
                                            <i class="fas fa-edit"></i> Modifier
                                            </button>
                                            <button class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </button>
                                        </form> 
                                    </td>
                                </tr>
                                <tr>
                                    <td>1002</td>
                                    <td>Béatrice Leroy</td>
                                    <td>01/11/1995</td>
                                    <td>+243 81 987 6543</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-secondary me-2 text-rose border-rose">
                                            <i class="fas fa-edit"></i> Modifier
                                        </button>
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Supprimer
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/script.js"></script>

</body>
</html>