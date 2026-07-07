<?php

function lancerEspaceGerant(&$courses, &$chauffeurs)
{
    $idChauffeur = (int) demanderSaisie("Votre identifiant chauffeur : ");
    $continuer = true;

    while ($continuer) {
        afficherMenuGerant();
        $choix = demanderSaisie("Votre choix : ");

        if ($choix === '1') {
            afficherCoursesDisponibles($courses);
        } elseif ($choix === '2') {
            traiterDemarrageCourse($courses, $idChauffeur);
        } elseif ($choix === '3') {
            traiterFinCourse($courses, $chauffeurs, $idChauffeur);
        } elseif ($choix === '4') {
            traiterRecapitulatifGains($chauffeurs, $idChauffeur);
        } elseif ($choix === '0') {
            $continuer = false;
        } else {
            afficherMessage("Choix invalide.");
        }
    }
}

// Scenario 3 - RG1 : demarrer une course
function traiterDemarrageCourse(&$courses, $idChauffeur)
{
    $idCourse = (int) demanderSaisie("Numero de la course a demarrer : ");
    $index = trouverIndexCourseParId($courses, $idCourse);

    if ($index === -1) {
        afficherMessage("Course introuvable.");
        return;
    }

    if ($courses[$index]['id_chauffeur'] !== $idChauffeur) {
        afficherMessage("Cette course ne vous est pas affectee.");
        return;
    }

    changerStatutCourse($courses, $index, 'en_cours');
    afficherMessage("Course demarree. Bon trajet !");
}

// Scenario 3 - RG3/RG4 : terminer une course et declencher la facturation
function traiterFinCourse(&$courses, &$chauffeurs, $idChauffeur)
{
    $idCourse = (int) demanderSaisie("Numero de la course a terminer : ");
    $index = trouverIndexCourseParId($courses, $idCourse);

    if ($index === -1) {
        afficherMessage("Course introuvable.");
        return;
    }

    if ($courses[$index]['id_chauffeur'] !== $idChauffeur) {
        afficherMessage("Cette course ne vous est pas affectee.");
        return;
    }

    $distanceReelle = (float) demanderSaisie("Distance reellement parcourue (km) : ");
    $prixFinal = terminerCourse($courses, $index, $distanceReelle);

    $indexChauffeur = trouverIndexChauffeurParId($chauffeurs, $idChauffeur);
    libererChauffeur($chauffeurs, $indexChauffeur);
    ajouterGainChauffeur($chauffeurs, $indexChauffeur, $prixFinal);

    afficherMessage("Course terminee. Montant definitif : " . $prixFinal . " FCFA");
}

// Espace Gerant : recapitulatif des gains journaliers
function traiterRecapitulatifGains($chauffeurs, $idChauffeur)
{
    $index = trouverIndexChauffeurParId($chauffeurs, $idChauffeur);

    if ($index === -1) {
        afficherMessage("Chauffeur introuvable.");
        return;
    }

    afficherRecapitulatifGains($chauffeurs[$index]);
}
