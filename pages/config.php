<?php

    //Définition des constantes pour mes ficiers statiques
    define('ROOT_DIR',dirname('index.php') );


    define('ASSETS_DIR', ROOT_DIR . '/assets');


    define('BOOTSTRAP', ROOT_DIR . '/assets/bootstrap');

    define('IMAGES_DIR', ASSETS_DIR . '/images'); 

    define('CSS_DIR', ASSETS_DIR . '/css');


    define('INCLUDE_DIR', ROOT_DIR . '/css');


    //information de l'organisation
    define('Apk_name','suivi360' );

    define('RS','Centre de Santé et Maternité MAMA UMBA' );

    define('ADRESSE', 'av. de l\'institut N°9133 Salongo Sud/Lemba');

    //fonction pour rediriger
    function redirection($url){
        header('location:'.$url);
    }

    //fonction pour vérifier l'égalité de 2 mots de passe
    function CherckerMdp($mot_de_passe_1, $mot_de_passe2){
        if($mot_de_passe_1 == $mot_de_passe2){
            return TRUE;
        }else{
            return FALSE;
        }
    } 
    
    //définition d'un autoload
    function autoload(){
            spl_autoload_register(function($className){
            require_once __DIR__."/classes/".$className.".php";
        });
    }

    //enlever les espaces vides et les injections 
    function nettoyerPost(){
        foreach ($_POST as $key => $value) {
            $_POST[$key] = htmlspecialchars(trim($value));
        }
    }

    //détecter les pages actives  pour changer le css 
    function isActive($page_path) {
            $current_file = $_SERVER['PHP_SELF'];
            if (strpos($current_file, $page_path) !== false) {
                return ' active';
            }
            return '';
    }






    


    