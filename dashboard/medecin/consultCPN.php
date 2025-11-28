<?php

    // Importation des configurations
    require_once '../../pages/config.php'; 

    // Simulation de récupération des données de la gestante par son ID (exemple)
    $gestante = [
        'id' => 1001,
        'nom_complet' => 'Alice Dubois',
        'date_naissance' => '15/05/1990',
        'poids_initial' => '65 kg',
        'telephone' => '+243 81 234 5678',
        'profession' => 'Enseignante',
        'tension_initiale' => '120/80',
        'temperature_initiale' => '37.0°C',
    ];

    // Simulation de l'historique des visites (à remplacer par une requête BDD)
    $historique_visites = [
        ['date' => '2025-06-01', 'sa' => '12 SA', 'poids' => '66.5 kg', 'ta' => '120/70', 'notes' => 'Première visite, bonne vitalité fœtale.'],
        ['date' => '2025-07-05', 'sa' => '17 SA', 'poids' => '68.0 kg', 'ta' => '125/75', 'notes' => 'Examen OK. Quelques nausées matinales.'],
    ];

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suivi Prénatal - <?php echo $gestante['nom_complet']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href='../../assets/css/style.css'>
    
    <style>
        .step-content {
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
            display: none; 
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
        
        #multi-step-form {
            height: auto !important; 
        }
        /* Style spécifique pour le bouton d'ajout d'examen */
        .add-examen-btn {
            background: none;
            border: none;
            color: dodgerblue;
            cursor: pointer;
            font-size: 1rem; /* Assure que le texte est lisible */
            padding-left: 0;
        }
        .add-examen-btn i {
            margin-right: 5px;
        }
    </style> 
</head>
<body>

    <div class="d-flex">
        
        <?php include('../../includes/side_bar_medecin.php'); ?>

        <main class="col-12 col-md-8 col-lg-10 p-4 ms-md-auto"> 
            
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h4 class="h4 fw-light text-primary">
                    <i class="fas h4 fa-heartbeat me-2"></i> Suivi Prénatal: **<?php echo $gestante['nom_complet']; ?>**
                </h4>
                <a href="crud_gestantes.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour à la Liste
                </a>
            </div>

            <div class="card shadow-sm border-0 mb-5">
                <div class="card-header bg-light text-primary fw-bold">
                    <i class="fas fa-info-circle me-2"></i> Informations de Base (Réceptionniste)
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p class="mb-1"><strong>Date de Naissance :</strong> <?php echo $gestante['date_naissance']; ?></p>
                        </div>
                        <div class="col-md-2">
                            <p class="mb-1"><strong>Profession :</strong> <?php echo $gestante['profession']; ?></p>
                        </div>
                        <div class="col-md-2">    
                            <p class="mb-1"><strong>Poids Initial :</strong> <?php echo $gestante['poids_initial']; ?></p>
                        </div>
                        <div class="col-md-2">    
                            <p class="mb-1"><strong>Tension Initiale :</strong> <?php echo $gestante['tension_initiale']; ?></p>
                        </div>
                        <div class="col-md-3">
                            <p class="mb-1"><strong>Téléphone :</strong> <?php echo $gestante['telephone']; ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <h3 class="h6 mt-5 mb-4 text-primary fw-light border-bottom pb-2">
                <i class="fas fa-history me-2"></i> Historique des Consultations
            </h3>
            
            <form class='card p-3 mb-4 d-flex flex-row gap-3'>
                
                <div class="col-md-3">
                    <label for="selection" class="form-label">Voir consultation du</label>
                    <select name="date" id="selection" class="form-select">
                        <option value="">Choisir...</option>
                        <option value="">12/12/2025</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Rechercher</button>
                </div>

            </form>
            
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Semaines d'Aménorrhée (SA)</th>
                                    <th>Poids (kg)</th>
                                    <th>Tension Artérielle (TA)</th>
                                    <th>Remarques</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($historique_visites as $visite): ?>
                                <tr>
                                    <td><?php echo $visite['date']; ?></td>
                                    <td><?php echo $visite['sa']; ?></td>
                                    <td><?php echo $visite['poids']; ?></td>
                                    <td><?php echo $visite['ta']; ?></td>
                                    <td><?php echo $visite['notes']; ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <h3 class="mt-5 mb-4 text-info fw-light border-bottom pb-2">
                <i class="fas fa-plus-circle me-2"></i> Nouvelle Consultation prénatale
            </h3>
            
            <div class="card shadow-lg border-0">
                <div class="card-header bg-info-subtle text-dark fw-bold">
                    Enregistrement des Données de la Visite du jour
                </div>
                <div class="card-body p-4">
                    <form action="sauvegarder_suivi.php" method="POST" id="multi-step-form">

                        <div id="step-indicators" class="mb-4 text-center">
                            <span class="step active">1</span>
                            <span class="step">2</span>
                            <span class="step">3</span>
                        </div>

                        <input type="hidden" name="gestante_id" value="<?php echo $gestante['id']; ?>">

                        <div class="step-content active" data-step="1">
                            <h5 class="mt-4 mb-3 text-primary">Étape 1 : Signes et Mensurations</h5>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="tension" class="form-label">Hauteur utérine</label>
                                    <input type="text" class="form-control" id="tension" name="HU" placeholder="Ex: 25 cm">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="temp" class="form-label">Périmètre brachial </label>
                                    <input type="number" step="0.1" class="form-control" id="temp" name="PermBrach">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="cecinoct" class="form-label">Cécité nocturne (0=Non/1=Oui)</label>
                                    <input type="number" class="form-control" id="cecinoct" name="cecinoct" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="fr" class="form-label">Fréquence Respiratoire (FR)</label>
                                    <input type="number" class="form-control" id="fr" name="frequence_respiratoire">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="dysurie" class="form-label">Dysurie (0/1)</label>
                                    <input type="number" class="form-control" id="dysurie" name="Dysurie" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="perte_vaginale" class="form-label">Perte vaginale (0/1)</label>
                                    <input type="number" class="form-control" id="perte_vaginale" name="perte_vaginale" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="proteunirie" class="form-label">Protéinurie (0/1)</label>
                                    <input type="number" class="form-control" id="proteunirie" name="Proteunirie" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="oedeme" class="form-label">Œdème (0/1)</label>
                                    <input type="number" class="form-control" id="oedeme" name="oedeme" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="paleur_conjonctive" class="form-label">Pâleur conjonctive (0/1)</label>
                                    <input type="number" class="form-control" id="paleur_conjonctive" name="paleur_conjonctive" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="etat_seins" class="form-label">État Seins (0/1)</label>
                                    <input type="number" class="form-control" id="etat_seins" name="etat_seins" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="presence_masse" class="form-label">Présence Masse (0/1)</label>
                                    <input type="number" class="form-control" id="presence_masse" name="Presence_masse" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="sa" class="form-label">Nombre de semaines d'aménorrhée (SA)</label>
                                    <input type="number" class="form-control" id="sa" name="SA">
                                </div>
                            </div>
                            
                            <div class="d-grid mt-4 gap-2 d-md-flex justify-content-md-end mb-5">
                                <button type="button" class="btn btn-primary next-btn">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
                            </div>
                        </div>  

                        <div class="step-content" data-step="2">
                            
                            <h5 class="mt-4 mb-3 text-primary">Étape 2 : Foetus et Signes Vitaux</h5>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-12 col-md-6 col-lg-2">
                                    <label for="mouv_foetus" class="form-label">Mouvement fœtus (0/1)</label>
                                    <input type="number" step="1" class="form-control" id="mouv_foetus" name="mouv_foetus" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="bruits_du_coeur" class="form-label">Bruits du Cœur Fœtal (BCF)</label>
                                    <input type="text" class="form-control" id="bruits_du_coeur" name="bruits_du_coeur" placeholder="Ex: 140 bpm, régulier">
                                </div>
                                <div class="col-12 col-md-6 col-lg-2">
                                    <label for="Pres_foetus" class="form-label">Présentation Fœtus</label>
                                    <input type="text" class="form-control" id="Pres_foetus" name="Pres_foetus" placeholder="Ex: Céphalique, Siège">
                                </div>
                                <div class="col-12 col-md-6 col-lg-5">
                                    <label for="transversale" class="form-label">Présentation transversale à la 36è SA (0/1)</label>
                                    <input type="number" class="form-control" id="transversale" name="transversale" min="0" max="1">
                                </div>

                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="Evoule_vaginal" class="form-label">Écoulement vaginal (0/1)</label>
                                    <input type="number" class="form-control" id="Evoule_vaginal" name="Evoule_vaginal" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="Etat_col" class="form-label">État col (0/1)</label>
                                    <input type="number" class="form-control" id="Etat_col" name="Etat_col" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="ta_sys" class="form-label">TA systolique > 140 (0/1)</label>
                                    <input type="number" class="form-control" id="ta_sys" name="ta_sys" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="ta_dia" class="form-label">TA Diastolique > 90 (0/1)</label>
                                    <input type="number" class="form-control" id="ta_dia" name="ta_dia" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="Fistule" class="form-label">Fistule (0/1)</label>
                                    <input type="number" class="form-control" id="Fistule" name="Fistule" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="disconcordance" class="form-label">Disconcordance HU et SA (0/1)</label>
                                    <input type="number" class="form-control" id="disconcordance" name="disconcordance" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="goitre" class="form-label">Goitre (0/1)</label>
                                    <input type="number" class="form-control" id="goitre" name="goitre" min="0" max="1">
                                </div>
                                <div class="col-12 col-md-6 col-lg-3">
                                    <label for="etat_general" class="form-label">État général </label>
                                    <select class="form-control" id="etat_general" name="etat_general" >
                                        <option value="1">Bon</option>
                                        <option value="0">Mauvais</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-between mt-4">
                                <button type="button" class = "btn btn-secondary prev-btn"><i class="fas fa-arrow-left me-2"></i> Précédent</button>
                                <button type="button" class="btn btn-primary next-btn">Suivant <i class="fas fa-arrow-right ms-2"></i></button>
                            </div>
                        </div>

                        <div class="step-content" data-step="3">
                            
                            <h5 class="mt-4 mb-3 text-primary">Étape 3 : Notes et Conduite</h5>
                            
                            <div class="row g-3 mb-4">
                                <div class="col-12">
                                    <label for="notes" class="form-label">Plaintes</label>
                                    <textarea class="form-control" id="notes" name="notes" rows="4"></textarea>
                                </div>
                                
                                <div class="col-12 col-md-6">
                                    <label for="examen_select" class="form-label">Examen à ajouter</label>
                                    <div class="input-group">
                                        <select name="examen" id="examen_select" class="form-control" required>
                                            <option value="">Choisir...</option>
                                            <option value="">Hémogramme</option>
                                            <option value="">Groupe Sanguin</option>
                                        </select>
                                        <button type="button" class="btn btn-outline-primary" id="add-examen-btn">
                                            <i class="fas fa-plus-circle"></i> Ajouter
                                        </button>
                                    </div>
                                </div>
                                
                                <div class="col-12 col-md-6">
                                    <label for="conduite" class="form-label">Conduite à tenir</label>
                                    <textarea class="form-control" id="conduite" name="conduite" rows="2"></textarea>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-between mt-4">
                                <button type="button" class = "btn btn-secondary prev-btn"><i class="fas fa-arrow-left me-2"></i> Précédent</button>
                                <button type="submit" class="btn text-light btn-lg" style="background-color:dodgerblue">
                                    <i class="fas fa-save me-2"></i> Sauvegarder la Consultation et imprimer le bon d'examen
                                </button>
                            </div>
                        </div>

                        
                    </form>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/script.js"></script>
</body>
</html>