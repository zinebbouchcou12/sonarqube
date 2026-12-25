<?php
// Exemple simple de projet PHP pour le TP CI/CD.
function saluer(string $nom): string
{
    return "Bonjour " . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . " !";
}

$nom = $_GET['nom'] ?? 'Etudiant';
echo "<h1>" . saluer($nom) . "</h1>";
echo "<p>TP sonarCloud</p>";