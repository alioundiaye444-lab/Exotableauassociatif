<?php
// Création du tableau contenant les informations de 5 étudiants
$classe = [
    ["nom" => "Ndiaye", "note" => 14],
    ["nom" => "Diop", "note" => 8],
    ["nom" => "Sow", "note" => 16],
    ["nom" => "Faye", "note" => 11],
    ["nom" => "Cissé", "note" => 9]
];

// 1. Afficher tous les étudiants et leurs notes
echo "Notes des étudiants :<br>";
foreach ($classe as $etudiant) {
    echo "- " . $etudiant["nom"] . " : " . $etudiant["note"] . "/20<br>";
}
echo "<br>";

// 2. Calculer la moyenne de la classe
$sommeNotes = 0;
foreach ($classe as $etudiant) {
    $sommeNotes += $etudiant["note"];
}
$moyenneClasse = $sommeNotes / count($classe);
echo "Moyenne de la classe : " . $moyenneClasse . "/20<br><br>";

// 3. Trouver l'étudiant ayant la meilleure note
$meilleurEtudiant = $classe[0];
foreach ($classe as $etudiant) {
    if ($etudiant["note"] > $meilleurEtudiant["note"]) {
        $meilleurEtudiant = $etudiant;
    }
}
echo "Meilleur(e) étudiant(e) : " . $meilleurEtudiant["nom"] . " avec un " . $meilleurEtudiant["note"] . "/20<br><br>";

// 4. Afficher les étudiants ayant une note supérieure ou égale à 10
echo "Étudiants ayant la moyenne (>= 10) :<br>";
foreach ($classe as $etudiant) {
    if ($etudiant["note"] >= 10) {
        echo "- " . $etudiant["nom"] . " (" . $etudiant["note"] . ")<br>";
    }
}
?>
