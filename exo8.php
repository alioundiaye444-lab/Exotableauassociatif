<?php
$produits = ["Ordinateur", "Téléphone", "Imprimante"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $recherche = trim($_POST['recherche']);
    
    // in_array() est sensible à la casse. 
    // On peut utiliser array_search ou une boucle pour ignorer la casse si besoin.
    if (in_array(ucfirst(strtolower($recherche)), $produits)) {
        echo "<p style='color:green; font-weight:bold;'>Produit trouvé</p>";
    } else {
        echo "<p style='color:red; font-weight:bold;'>Produit introuvable</p>";
    }
}
?>