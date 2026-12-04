<?php
// Début du script PHP, placé avant le HTML (slide 58)

// Démarrage de la session, avant toute balise HTML (slide 125)
session_start();

// Initialisation du tableau des personnes, une seule fois : condition if (slide 67) et array_key_exists (slide 65)
if (!array_key_exists('persons', $_SESSION)) {
    // Tableau associatif stocké dans la session pour le partager entre les pages (slides 64 et 125)
    $_SESSION['persons'] = array(
        array("nom" => "nom1", "prenom" => "prenom1", "points" => 5),
        array("nom" => "nom2", "prenom" => "prenom2", "points" => 10),
        array("nom" => "nom3", "prenom" => "prenom3", "points" => 15)
    );
}

// Récupération du tableau des personnes dans la variable $persons : affectation (slide 59), $_SESSION (slide 125)
$persons = $_SESSION['persons'];

// Nombre de lignes : fonction native count (slide 65)
$lignes = count($persons);

// Total des points : boucle foreach (slide 69) et opérateur += (slide 66)
$points = 0;
foreach ($persons as $person) {
    $points += $person['points'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>CRUD-Persons - Etape 3</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Conteneur principal de la page -->
    <div id="table_container">

        <!-- Tableau : les lignes sont générées par PHP (slides 16 à 19) -->
        <table>
            <tr>
                <th class="col_number">N°</th>
                <th class="col_text">Nom</th>
                <th class="col_text">Prénom</th>
                <th class="col_number">Points</th>
                <!-- Pas de colonne Select : elle n'apparaît pas dans les captures de l'énoncé du TP -->
            </tr>

            <?php
            // PHP mélangé avec du HTML (slides 27 et 28)

            // Compteur pour le numéro de chaque ligne (slide 59)
            $i = 1;

            // Une ligne par personne : boucle foreach (slide 69)
            foreach ($persons as $person) {
                // Affichage du HTML avec echo (slide 25), concaténation avec l'opérateur . (slide 66)
                echo "<tr class='row'>";
                echo "<td class='col_number'>" . $i . "</td>";
                // Accès aux valeurs du tableau associatif par leur clé (slide 64)
                echo "<td class='col_text'>" . $person['nom'] . "</td>";
                echo "<td class='col_text'>" . $person['prenom'] . "</td>";
                echo "<td class='col_number'>" . $person['points'] . "</td>";
                echo "</tr>";
                // Incrémentation du compteur (slide 66)
                $i++;
            }
            ?>

        </table>

        <!-- Résumé : nombre de lignes et total des points (affichage des variables avec echo, slide 25) -->
        <div id="container_summary">
            <p id="p1"><?php echo $lignes; ?> ligne(s)</p>
            <p id="p2"></p>
            <p id="p3">Total point(s)= <?php echo $points; ?></p>
        </div>

        <!-- Boutons de navigation : formulaires HTML (slides 5 et 6) avec action (slide 83) et méthode POST (slide 91) -->
        <div id="container_btn">

            <!-- Vers dataJson.php -->
            <form action="dataJson.php" method="post">
                <button type="submit" class="btn-consol">Console Tableau</button>
            </form>

            <!-- Vers formDelete.php -->
            <form action="formDelete.php" method="post">
                <button type="submit" class="btn-del">Supprimer</button>
            </form>

            <!-- Vers formAdd.php -->
            <form action="formAdd.php" method="post">
                <button type="submit" class="btn-add">Ajouter</button>
            </form>

        </div>

    </div>

</body>
</html>