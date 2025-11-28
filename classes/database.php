<?php
    class database{

        //classe de la connexion
        private $bdd = NULL;


        //constructeur
        public function __construct() {

            try {
                $this->bdd = new PDO('mysql:host=localhost;dbname=db_stage','root','VOTRE_MOT_DE_PASSE_COMPLEXE');
            } catch (Exception $e) {
                echo $e;
            }
            
        }

        //constructeur pour retourner la connexion 
        public function getCnx(){
            return $this->bdd;
        }
    }
    