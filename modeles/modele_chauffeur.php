<?php

function trouverIndexChauffeurParId($chauffeurs, $idChauffeur)
{
    for ($i = 0; $i < count($chauffeurs); $i++) {
        if ($chauffeurs[$i]['id'] === $idChauffeur) {
            return $i;
        }
    }
    return -1;
}

/**
 * Scenario 1 - RG3 : trouve le premier chauffeur disponible.
 */
function trouverChauffeurDisponible($chauffeurs)
{
    for ($i = 0; $i < count($chauffeurs); $i++) {
        if ($chauffeurs[$i]['statut'] === 'disponible') {
            return $i;
        }
    }
    return -1;
}

/**
 * Scenario 2 - RG3 : associe le chauffeur a la course et notifie (affichage) le passager.
 */
function affecterChauffeur(&$chauffeurs, &$courses, $indexChauffeur, $indexCourse)
{
    $chauffeurs[$indexChauffeur]['statut'] = 'en_course';
    $courses[$indexCourse]['id_chauffeur'] = $chauffeurs[$indexChauffeur]['id'];
    $courses[$indexCourse]['statut'] = 'chauffeur_en_route';
}

function libererChauffeur(&$chauffeurs, $indexChauffeur)
{
    $chauffeurs[$indexChauffeur]['statut'] = 'disponible';
}

function ajouterGainChauffeur(&$chauffeurs, $indexChauffeur, $montant)
{
    $chauffeurs[$indexChauffeur]['gains'][] = $montant;
}

function calculerTotalGains($gains)
{
    $total = 0;
    for ($i = 0; $i < count($gains); $i++) {
        $total += $gains[$i];
    }
    return $total;
}

/**
 * Scenario 4 - RG4 : ajoute une note du passager au chauffeur.
 */
function noterChauffeur(&$chauffeurs, $indexChauffeur, $note)
{
    $chauffeurs[$indexChauffeur]['notes'][] = $note;
}

function calculerNoteMoyenne($notes)
{
    if (count($notes) === 0) {
        return 0;
    }
    $somme = 0;
    for ($i = 0; $i < count($notes); $i++) {
        $somme += $notes[$i];
    }
    return round($somme / count($notes), 1);
}
