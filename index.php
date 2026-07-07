<?php

require_once __DIR__ . '/modeles/modele_donnees.php';
require_once __DIR__ . '/modeles/modele_course.php';
require_once __DIR__ . '/modeles/modele_chauffeur.php';
require_once __DIR__ . '/modeles/modele_paiement.php';

require_once __DIR__ . '/vues/vue_client.php';
require_once __DIR__ . '/vues/vue_gerant.php';

require_once __DIR__ . '/controleurs/controleur_client.php';
require_once __DIR__ . '/controleurs/controleur_gerant.php';

function afficherMenuPrincipal()
{
    echo "\n=====================================\n";
    echo "        VTC DAKAR - Menu Principal\n";
    echo "=====================================\n";
    echo "1. Espace Client (Passager)\n";
    echo "2. Espace Gerant (Chauffeur)\n";
    echo "0. Quitter\n";
}

function demarrerApplication()
{
    $chauffeurs = initialiserChauffeurs();
    $passagers = initialiserPassagers();
    $courses = initialiserCourses();

    // Passager unique pour cette simulation console (pas de systeme de connexion)
    $idPassagerConnecte = $passagers[0]['id'];

    $continuer = true;
    while ($continuer) {
        afficherMenuPrincipal();
        $choix = demanderSaisie("Votre choix : ");

        if ($choix === '1') {
            lancerEspaceClient($courses, $chauffeurs, $idPassagerConnecte);
        } elseif ($choix === '2') {
            lancerEspaceGerant($courses, $chauffeurs);
        } elseif ($choix === '0') {
            $continuer = false;
            afficherMessage("Au revoir !");
        } else {
            afficherMessage("Choix invalide.");
        }
    }
}

demarrerApplication();
