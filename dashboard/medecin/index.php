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
        ['date' => '2025-06-01', 'sa' => '12 SA', 'poids' => '66.5 kg', 'ta' => '120/70', 'notes' => 'Première visite, bonne vitalité fœtale.']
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
    <link rel="shortcut icon"  href="../../assets/images/logo.png" type="image/png">
</head>
<body>

    <div class="d-flex">
        
        <?php include('../../includes/side_bar_medecin.php'); ?>

        <main class="col-12 col-md-8 col-lg-10 p-4 ms-md-auto"> 
            
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h4 class="h4 fw-light">
                    <i class="fas fa-heartbeat me-2"></i> Suivi Prénatal: <?php echo $gestante['nom_complet']; ?>
                </h4>
                <a href="crud_gestantes.php" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour à la Liste
                </a>
            </div>

            <div class="card shadow-sm border-0 mb-1">
                <div style="color:dodgerblue" class="card-header bg-rose fw-bold">
                    <i style="color:dodgerblue" class="fas fa-info-circle me-2"></i> Informations de Base 
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <p class="mb-1"><strong>Date de Naissance :</strong> <?php echo $gestante['date_naissance']; ?></p>
                        </div>
                        <div class="col-md-2">
                            <p class="mb-1"><strong>Etat civil :</strong> <?php echo $gestante['profession']; ?></p>
                        </div>
                        <div class="col-md-2">   
                            <p class="mb-1"><strong>Profession :</strong> <?php echo $gestante['poids_initial']; ?></p>
                        </div>
                        <div class="col-md-2">   
                            <p class="mb-1"><strong>Poids :</strong> <?php echo $gestante['poids_initial']; ?></p>
                        </div>
                        <div class="col-md-3">
                            <p class="mb-1"><strong>Téléphone :</strong> <?php echo $gestante['telephone']; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <h3 style="color:dodgerblue" class="mt-3 mb-3 h5 fw-light border-bottom pb-2">
                <i style="color:dodgerblue" class="fas fa-history me-2"></i> <b>Signes vitaux</b>
            </h3>
            <div class="card shadow-sm border-0 mb-5">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Température</th>
                                    <th>Fréquence respiratoire (kg)</th>
                                    <th>Fréquence cardiaque</th>
                                    <th>Tension Artérielle (TA)</th>
                                    <th>Saturation en O<sub>2</sub></th>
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

            <h3  class="mt-5 mb-4  fw-light border-bottom pb-2">
                <i class="fas fa-plus-circle me-2"></i> Consultation basique
            </h3>
            <div class="card shadow-lg border-0">
                <div class="card-header bg-rose text-dark fw-bold">
                    Enregistrement des Données de la Visite du jour
                </div>
                <div class="card-body p-4">
                    <form action="sauvegarder_suivi.php" method="POST">
                        <input type="hidden" name="gestante_id" value="<?php echo $gestante['id']; ?>">
                        <div class="row g-3 mb-4">
                            <div class="col-md-12">
                                <label for="notes" class="form-label">plaintes</label>
                                <textarea class="form-control" id="notes" name="notes" autocomplete='off' rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="hauteur_uterine" class="form-label">Diagnostic</label>
                                <input type="text" name="" id="" class="form-control" autocomplete='off'>
                            </div>
                            <form class="col-md-6 d-flex">
                                <div class="col-md-3">
                                    <label for="hauteur_uterine" class="form-label">Examen</label>
                                    <select name="examen" id="1" readonly class="form-control" required>
                                        <option value="">choisir...</option>
                                        <option value="">option1</option>
                                        <option value="">option2</option>
                                    </select>   
                                </div>
                                <div class="col-md-3 mt-5">
                                    <button type="submit" style='border:none'><i style='color:dodgerblue;' class='fas fa-plus-circle mt-3 '></i>Ajouter</button>                
                                </div>
                            </form>
                            <div class="col-md-12">
                                <label for="hauteur_uterine" class="form-label">But de l'examen</label>
                                <input type="text" name="" id="" class="form-control">
                            </div>
                        </div>

                        <div class="col-lg-12 d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <button style="background-color:dodgerblue;" type="submit" class="btn text-light btn-lg">
                                <i class="fas fa-save me-2"></i> Sauvegarder la Consultation et imprimer le bon d'examen
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>