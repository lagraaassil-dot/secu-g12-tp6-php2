<?php
// Début du script PHP, placé avant le HTML (slide 58)

// Démarrage de la session, avant toute balise HTML (slide 125)
session_start();

// Récupération du tableau des personnes : condition if/else (slide 67), array_key_exists (slide 65), $_SESSION (slide 125)
if (array_key_exists('persons', $_SESSION)) {
    $persons = $_SESSION['persons'];
} else {
    // Tableau vide si la session n'existe pas encore (slides 63 et 65)
    $persons = array();
}

// Nombre de lignes : fonction native count (slide 65)
$lignes = count($persons);

// Total des points : boucle foreach (slide 69) et opérateur += (slide 66)
$points = 0;
foreach ($persons as $person) {
    $points += $person['points'];
}

// Tableau associatif regroupant les 3 variables $persons, $lignes et $points (slide 64)
$data = array(
    "data" => $persons,
    "lignes" => $lignes,
    "points" => $points
);

// Encodage du tableau en JSON avec json_encode (slides 131 et 132)
$json = json_encode($data);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Console Tableau</title>
</head>
<body style="background-color: #f2f2f2; font-family: Calibri, Arial, sans-serif; font-size: 14px; color: #333;">

    <!-- Conteneur du JSON -->
    <div style="width: 60%; margin: 40px auto; padding: 20px; background-color: #fff; border: 1px solid #ddd; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.25);">

        <!-- Affichage du JSON avec echo, PHP mélangé avec du HTML (slides 25 et 27) -->
        <p style="margin: 0 0 20px 0; word-wrap: break-word;"><?php echo $json; ?></p>

        <!-- Bouton Retour : lien vers index.php (slide 10 de l'énoncé du TP) -->
        <div style="display: flex; justify-content: flex-end;">
            <a href="index.php" style="background-color: #007bbd; color: white; padding: 8px 20px; text-decoration: none; font-weight: bold; font-size: 13.33px;">Retour</a>
        </div>

    </div>

</body>
</html>