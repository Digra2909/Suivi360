<?php

// Définition des chemins de fichiers
$consultation_basique_path = '/index.php';
$consultation_prenatale_path = '/consultCPN.php';

// Vérification de l'actif par défaut (pour le fichier actuel si c'est crud_gestantes.php
$is_basique_active = isActive($consultation_basique_path);
$is_cpn_active = isActive($consultation_prenatale_path);
?>

<nav id="sidebar" style="background-color: dodgerblue;" class="col-lg-2 col-md-3 d-flex flex-column p-4 shadow-lg h-100 position-fixed top-0 start-0 text-dark">
            
    <h3 class="text-white mb-5 border-bottom pb-3 border-white border-opacity-50">
        <i class="fas fa-user-tag me-2"></i> Espace Réceptionniste
    </h3>
    
    <ul class="nav flex-column mb-auto">
        <li class="nav-item mb-2">
            <a href="crud_gestantes.php" class="nav-link text-light fw-bold rounded-3 p-1 ">
                <i class="fas fa-users me-2"></i> Gestion des Gestantes 
            </a>
        </li>
        <hr class="text-white my-2">
        <li class="nav-item mb-2">
            <a href="index.php" class="nav-link<?php echo $is_basique_active; ?> fw-bold rounded-3 p-1 
                <?php echo $is_basique_active ? 'bg-white text-primary border border-primary' : 'text-white'; ?>">
                <i class="fas fa-users me-2"></i> Consultation basique
            </a>
        </li>
        <li class="nav-item mb-2">
            <a href="consultCPN.php" class="nav-link<?php echo $is_cpn_active; ?> fw-bold rounded-3 p-1 
                <?php echo $is_cpn_active ? 'bg-white text-primary border border-primary' : 'text-white'; ?>">
                <i class="fas fa-users me-2"></i> Consultation prénatale
            </a>
        </li>
    </ul>

    <div class="mt-auto pt-3 border-top border-white border-opacity-25">
        <a href="../../deconnexion.php" class="btn btn-dark text-white btn-sm w-100 fw-bold"> 
            <i class="fas fa-sign-out-alt me-2"></i> Déconnexion
        </a>
    </div>
</nav>