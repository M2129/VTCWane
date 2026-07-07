<?php

function afficherMessage($texte)
{
    echo $texte . "\n";
}

function demanderSaisie($libelle)
{
    echo $libelle;
    return trim(fgets(STDIN));
}

function afficherMenuClient()
{
    echo "\n--- Espace Client ---\n";
    echo "1. Commander une course\n";
    echo "2. Payer une course\n";
    echo "3. Noter un chauffeur\n";
    echo "4. Consulter l'historique des trajets\n";
    echo "0. Retour au menu principal\n";
}

function afficherEstimation($distance, $prix)
{
    afficherMessage("Distance estimee : " . $distance . " km");
    afficherMessage("Prix estime : " . $prix . " FCFA");
}

function afficherHistoriqueClient($courses, $idPassager)
{
    afficherMessage("\n--- Historique des trajets ---");
    $aucune = true;
    $i = 0;
    while ($i < count($courses)) {
        if ($courses[$i]['id_passager'] === $idPassager) {
            $aucune = false;
            afficherMessage(
                "Course #" . $courses[$i]['id'] .
                " | " . $courses[$i]['depart'] . " -> " . $courses[$i]['arrivee'] .
                " | statut : " . $courses[$i]['statut'] .
                " | prix final : " . $courses[$i]['prix_final'] . " FCFA"
            );
        }
        $i++;
    }
    if ($aucune) {
        afficherMessage("Aucun trajet pour le moment.");
    }
}
