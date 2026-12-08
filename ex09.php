<?php
$notes = [
    "Amine" => 12,
    "Sara" => 16,
    "Youssef" => 8,
    "Lina" => 14,
    "Adam" => 10
];
$somme=0;
$nbrvalider=0;
$meilleurnote=null;
$meilleuretudiant="";
foreach($notes as $etudiant => $note){
    $somme+=$note;

    if ($note >=  10 ){
        $nbrvalider++;
    }

if ($meilleurnote ===null || $note > $meilleurnote){
    $meilleurnote=$note;
    $meilleuretudiant = $etudiant;
}
}
$moyenne = count($notes) > 0 ? $somme / count($notes) : 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 9 - Notes des étudiants</title>
    <style>
        table { border-collapse: collapse; width: 50%; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>1 & 2. Liste des notes et validation</h2>
    <table>
        <thead>
            <tr>
                <th>Étudiant</th>
                <th>Note</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($notes as $etudiant => $note): ?>
                <?php $statut = ($note >= 10) ? "Validé" : "Non validé"; ?>
                <tr>
                    <td><?= htmlspecialchars($etudiant) ?></td>
                    <td><?= htmlspecialchars($note) ?></td>
                    <td><?= $statut ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>3, 4 & 5. Statistiques de la classe</h2>
    <ul>
        <li><strong>Somme des notes :</strong> <?= $somme ?></li>
        <li><strong>Moyenne de la classe :</strong> <?= $moyenne ?></li>
        <li><strong>Nombre d'étudiants ayant validé :</strong> <?= $nbrvalider ?></li>
        <li><strong>Meilleure note :</strong> <?= $meilleurnote ?> (<?= htmlspecialchars($meilleuretudiant) ?>)</li>
    </ul>

</body>
</html>