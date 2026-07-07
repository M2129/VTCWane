<?php

/**
 * Toutes les "donnees" de l'application sont de simples tableaux associatifs
 * en memoire (pas de base de donnees). Ils sont crees au demarrage puis
 * transmis par reference aux controleurs pendant toute la session.
 */

function initialiserChauffeurs()
{
    return [
        ['id' => 1, 'nom' => 'Modou Diop', 'vehicule' => 'Toyota Corolla', 'statut' => 'disponible', 'notes' => [], 'gains' => []],
        ['id' => 2, 'nom' => 'Fatou Sarr', 'vehicule' => 'Hyundai Accent', 'statut' => 'disponible', 'notes' => [], 'gains' => []],
        ['id' => 3, 'nom' => 'Ibrahima Ndiaye', 'vehicule' => 'Kia Rio', 'statut' => 'disponible', 'notes' => [], 'gains' => []],
    ];
}

function initialiserPassagers()
{
    return [
        ['id' => 1, 'nom' => 'Mamadou Fall'],
    ];
}

function initialiserCourses()
{
    return [];
}
