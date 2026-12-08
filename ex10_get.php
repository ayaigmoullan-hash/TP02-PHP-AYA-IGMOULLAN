<?php
$messageErreur = "";
$donneesValides = false;
$nom = "";
$prenom = "";
$groupe = "";

// Vérifie si le formulaire a été soumis (au moins un champ présent dans $_GET)
if (isset($_GET["nom"]) || isset($_GET["prenom"]) || isset($_GET["groupe"])) {
    $nom = isset($_GET["nom"]) ? trim($_GET["nom"]) : "";
    $prenom = isset($_GET["prenom"]) ? trim($_GET["prenom"]) : "";
    $groupe = isset($_GET["groupe"]) ? trim($_GET["groupe"]) : "";

    if ($nom === "" || $prenom === "" || $groupe === "") {
        $messageErreur = "Veuillez remplir tous les champs (nom, prénom et groupe) sans laisser d'espaces vides.";
    } else {
        $donneesValides = true;
    }
} else {
    $messageErreur = "Aucune donnée reçue. Veuillez passer par le formulaire ex10_get.html pour soumettre vos informations.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat GET - Exercice 10</title>
</head>
<body>
    <h1>Traitement GET</h1>

    <?php if ($donneesValides): ?>
        <p>
            Bienvenue <strong><?= htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8') ?> <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?></strong>, vous êtes inscrit dans le groupe <strong><?= htmlspecialchars($groupe, ENT_QUOTES, 'UTF-8') ?></strong>.
        </p>
    <?php else: ?>
        <p><?= htmlspecialchars($messageErreur, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <p><a href="ex10_get.html">Retour au formulaire GET</a></p>
</body>
</html>