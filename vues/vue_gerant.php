<?php

function afficherMenuGerant()
{
    echo "\n--- Espace Gerant (Chauffeur) ---\n";
    echo "1. Voir les courses disponibles\n";
    echo "2. Demarrer une course\n";
    echo "3. Terminer une course\n";
    echo "4. Consulter le recapitulatif des gains\n";
    echo "0. Retour au menu principal\n";
}

function afficherCoursesDisponibles($courses)
{
    afficherMessage("\n--- Courses disponibles ---");
    $aucune = true;
    $i = 0;
    while ($i < count($courses)) {
        if ($courses[$i]['statut'] === 'en_recherche') {
            $aucune = false;
            afficherMessage(
                "Course #" . $courses[$i]['id'] .
                " | " . $courses[$i]['depart'] . " -> " . $courses[$i]['arrivee'] .
                " | prix estime : " . $courses[$i]['prix_estime'] . " FCFA"
            );
        }
        $i++;
    }
    if ($aucune) {
        afficherMessage("Aucune course disponible pour le moment.");
    }
}

function afficherRecapitulatifGains($chauffeur)
{
    $total = calculerTotalGains($chauffeur['gains']);
    $noteMoyenne = calculerNoteMoyenne($chauffeur['notes']);

    afficherMessage("\n--- Recapitulatif de " . $chauffeur['nom'] . " ---");
    afficherMessage("Nombre de courses payees : " . count($chauffeur['gains']));
    afficherMessage("Gains totaux : " . $total . " FCFA");
    afficherMessage("Note moyenne : " . $noteMoyenne . " / 5");
}
