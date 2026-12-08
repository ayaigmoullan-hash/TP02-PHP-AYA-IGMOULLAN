<?php
$messageErreur = "";
$donneesValides = false;
$nom = "";
$prenom = "";
$groupe = "";

// Vérifie si la requête est bien en POST et contient des données
if ($_SERVER["REQUEST_METHOD"] === "POST" && (isset($_POST["nom"]) || isset($_POST["prenom"]) || isset($_POST["groupe"]))) {
    $nom = isset($_POST["nom"]) ? trim($_POST["nom"]) : "";
    $prenom = isset($_POST["prenom"]) ? trim($_POST["prenom"]) : "";
    $groupe = isset($_POST["groupe"]) ? trim($_POST["groupe"]) : "";

    if ($nom === "" || $prenom === "" || $groupe === "") {
        $messageErreur = "Veuillez remplir tous les champs (nom, prénom et groupe) sans laisser d'espaces vides.";
    } else {
        $donneesValides = true;
    }
} else {
    $messageErreur = "Aucune donnée POST reçue. Veuillez passer par le formulaire ex10_post.html pour soumettre vos informations.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat POST - Exercice 10</title>
</head>
<body>
    <h1>Traitement POST</h1>

    <?php if ($donneesValides): ?>
        <p>
            Bienvenue <strong><?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></strong>, vous êtes inscrit dans le groupe <strong><?= htmlspecialchars($groupe, ENT_QUOTES, 'UTF-8') ?></strong>.
        </p>
    <?php else: ?>
        <p><?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p><a href="ex10_post.html">Retour au formulaire POST</a></p>
</body>
</html>