<?php

/**
 * Scenario 4 - RG1/RG2 : simule la demande de prelevement aupres de la banque.
 * (pas de vraie passerelle bancaire : simulation simple)
 */
function traiterPaiement($montant)
{
    return $montant > 0;
}

/**
 * Scenario 4 - RG3 : genere un recu numerique.
 */
function genererRecu($idCourse, $montant)
{
    return 'RECU-' . $idCourse . '-' . rand(1000, 9999);
}
