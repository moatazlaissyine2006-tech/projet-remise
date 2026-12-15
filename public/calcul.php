<?php
$montant = isset($_POST['montant']) ? (float) $_POST['montant'] : 0;
$resultat = $montant * 0.10;
echo "La remise de 10% est de : " . $resultat;
