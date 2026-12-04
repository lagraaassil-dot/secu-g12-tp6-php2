<?php
// Début du script PHP (slide 58)

// Démarrage de la session pour accéder au tableau des personnes (slide 125)
session_start();

// Suppression seulement si l'id a été reçu : condition if (slide 67), array_key_exists (slide 65), données reçues par $_POST (slides 91 et 92)
if (array_key_exists('id', $_POST)) {

    // Le numéro affiché commence à 1 et l'indice du tableau à 0 : cast en entier (slide 62) et opérateur - (slide 66)
    $index = (int) $_POST['id'] - 1;

    // Suppression seulement si la ligne existe : condition if (slide 67), array_key_exists (slide 65), opérateur && (slide 66), tableau indexé (slide 63)
    if (array_key_exists('persons', $_SESSION) && array_key_exists($index, $_SESSION['persons'])) {
        // Suppression de la ligne et réindexation du tableau de la session avec array_splice (slides 65 et 125)
        array_splice($_SESSION['persons'], $index, 1);
    }
}

// Redirection vers la page principale avec header (énoncé du TP, slide 9)
header('Location: index.php');