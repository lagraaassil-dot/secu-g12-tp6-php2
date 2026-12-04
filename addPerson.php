<?php
// Début du script PHP (slide 58)

// Démarrage de la session pour accéder au tableau des personnes (slide 125)
session_start();

// Ajout seulement si les trois champs ont été reçus : condition if (slide 67), array_key_exists (slide 65), opérateur && (slide 66), données reçues par $_POST (slides 91 et 92)
if (array_key_exists('nom', $_POST) && array_key_exists('prenom', $_POST) && array_key_exists('points', $_POST)) {

    // Nouvelle personne : tableau associatif (slide 64), conversion de points en entier avec un cast (slide 62)
    $newPerson = array(
        "nom" => $_POST['nom'],
        "prenom" => $_POST['prenom'],
        "points" => (int) $_POST['points']
    );

    // Ajout à la fin du tableau stocké dans la session (slides 63 et 125)
    $_SESSION['persons'][] = $newPerson;
}

// Redirection vers la page principale avec header (énoncé du TP, slide 8)
header('Location: index.php');