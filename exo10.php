<?php
// Création du tableau de livres
$livres = [
    ["titre" => "Une si longue lettre", "auteur" => "Mariama Bâ", "disponible" => true],
    ["titre" => "Les Frasques d'Ebinto", "auteur" => "Amadou Koné", "disponible" => false],
    ["titre" => "Le Mandat", "auteur" => "Ousmane Sembène", "disponible" => true]
];

// 1. Afficher tous les livres
echo "Catalogue complet de la bibliothèque :<br>";
foreach ($livres as $livre) {
    echo "- " . $livre["titre"] . " par " . $livre["auteur"] . "<br>";
}
echo "<br>";

// 2. Afficher uniquement les livres disponibles
echo "Livres actuellement disponibles :<br>";
foreach ($livres as $livre) {
    if ($livre["disponible"] === true) {
        echo "- " . $livre["titre"] . "<br>";
    }
}
echo "<br>";

// 3. Compter le nombre total de livres
echo "Nombre total de livres : " . count($livres) . "<br><br>";

// 4. Ajouter un nouveau livre au tableau
$livres[] = [
    "titre" => "L'Aventure ambiguë",
    "auteur" => "Cheikh Hamidou Kane",
    "disponible" => true
];
echo "Nouveau livre ajouté avec succès !<br>";
?>