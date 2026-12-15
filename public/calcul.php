<?php
require_once __DIR__ . '/../src/Remise.php';

$montant = isset($_POST['montant']) ? (float) $_POST['montant'] : 0;
$objRemise = new Remise();
$resultat = $objRemise->calcul($montant);

echo "La remise de 10% est de : " . $resultat;
