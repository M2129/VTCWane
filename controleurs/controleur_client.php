<?php

function lancerEspaceClient(&$courses, &$chauffeurs, $idPassager)
{
    $continuer = true;

    while ($continuer) {
        afficherMenuClient();
        $choix = demanderSaisie("Votre choix : ");

        if ($choix === '1') {
            traiterCommandeCourse($courses, $chauffeurs, $idPassager);
        } elseif ($choix === '2') {
            traiterPaiementCourse($courses);
        } elseif ($choix === '3') {
            traiterEvaluationChauffeur($chauffeurs);
        } elseif ($choix === '4') {
            afficherHistoriqueClient($courses, $idPassager);
        } elseif ($choix === '0') {
            $continuer = false;
        } else {
            afficherMessage("Choix invalide.");
        }
    }
}

// Scenario 1 : Commander une course
function traiterCommandeCourse(&$courses, &$chauffeurs, $idPassager)
{
    $depart = demanderSaisie("Point de depart : ");
    $arrivee = demanderSaisie("Destination : ");

    $distance = calculerDistance($depart, $arrivee);
    $prixEstime = estimerPrix($distance);
    afficherEstimation($distance, $prixEstime);

    $idCourse = creerCourse($courses, $idPassager, $depart, $arrivee, $distance, $prixEstime);
    afficherMessage("Recherche d'un chauffeur disponible...");

    $indexChauffeur = trouverChauffeurDisponible($chauffeurs);
    if ($indexChauffeur === -1) {
        afficherMessage("Aucun chauffeur disponible pour le moment.");
        return;
    }

    $indexCourse = trouverIndexCourseParId($courses, $idCourse);
    affecterChauffeur($chauffeurs, $courses, $indexChauffeur, $indexCourse);
    afficherMessage("Chauffeur trouve : " . $chauffeurs[$indexChauffeur]['nom'] . " (" . $chauffeurs[$indexChauffeur]['vehicule'] . ")");
    afficherMessage("Numero de votre course : " . $idCourse);
}

// Scenario 4 : Payer une course
function traiterPaiementCourse(&$courses)
{
    $idCourse = (int) demanderSaisie("Numero de la course a payer : ");
    $index = trouverIndexCourseParId($courses, $idCourse);

    if ($index === -1) {
        afficherMessage("Course introuvable.");
        return;
    }

    if ($courses[$index]['statut'] !== 'terminee') {
        afficherMessage("Cette course n'est pas encore terminee.");
        return;
    }

    $paiementValide = traiterPaiement($courses[$index]['prix_final']);
    if ($paiementValide) {
        $recu = genererRecu($courses[$index]['id'], $courses[$index]['prix_final']);
        changerStatutCourse($courses, $index, 'payee');
        afficherMessage("Paiement valide. Recu : " . $recu);
        afficherMessage("N'oubliez pas de noter votre chauffeur !");
    } else {
        afficherMessage("Le paiement a echoue.");
    }
}

// Scenario 4 - RG4 : evaluer un chauffeur
function traiterEvaluationChauffeur(&$chauffeurs)
{
    $idChauffeur = (int) demanderSaisie("Identifiant du chauffeur a noter : ");
    $note = (int) demanderSaisie("Note (1 a 5) : ");

    $index = trouverIndexChauffeurParId($chauffeurs, $idChauffeur);
    if ($index === -1) {
        afficherMessage("Chauffeur introuvable.");
        return;
    }

    noterChauffeur($chauffeurs, $index, $note);
    afficherMessage("Merci pour votre evaluation.");
}
