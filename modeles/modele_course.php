<?php

/**
 * Simule le calcul de distance entre deux adresses (pas d'API GPS reelle ici).
 */
function calculerDistance($depart, $arrivee)
{
    return rand(2, 20);
}

/**
 * Scenario 1 - RG2 : estime le prix a partir de la distance.
 */
function estimerPrix($distance)
{
    $tarifParKm = 300;
    return $distance * $tarifParKm;
}

/**
 * Scenario 1 - RG3/RG4 : cree une course au statut "en_recherche".
 */
function creerCourse(&$courses, $idPassager, $depart, $arrivee, $distance, $prixEstime)
{
    $idCourse = count($courses) + 1;

    $courses[] = [
        'id' => $idCourse,
        'id_passager' => $idPassager,
        'depart' => $depart,
        'arrivee' => $arrivee,
        'distance' => $distance,
        'prix_estime' => $prixEstime,
        'prix_final' => 0,
        'statut' => 'en_recherche',
        'id_chauffeur' => null,
    ];

    return $idCourse;
}

/**
 * Recherche l'index d'une course a partir de son identifiant.
 * Utilise une boucle for (pas de foreach) pour rester simple et explicite.
 */
function trouverIndexCourseParId($courses, $idCourse)
{
    for ($i = 0; $i < count($courses); $i++) {
        if ($courses[$i]['id'] === $idCourse) {
            return $i;
        }
    }
    return -1;
}

function changerStatutCourse(&$courses, $index, $statut)
{
    $courses[$index]['statut'] = $statut;
}

/**
 * Scenario 3 - RG3/RG4 : termine la course et calcule le montant definitif.
 */
function terminerCourse(&$courses, $index, $distanceReelle)
{
    $prixFinal = estimerPrix($distanceReelle);
    $courses[$index]['prix_final'] = $prixFinal;
    $courses[$index]['statut'] = 'terminee';
    return $prixFinal;
}
