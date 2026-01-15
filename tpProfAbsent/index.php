<?php
require_once 'processAnimal.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des animaux</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>🐾 Liste des animaux</h1>
    <table>
        <tr>
            <th>Nom</th>
            <th>Âge</th>
            <th>Sexe</th>
            <th>Type</th>
            <th>Images</th>
        </tr>
        <?php foreach ($animaux as $animal): ?>
            <tr>
                <td><?= htmlspecialchars($animal->getNom()) ?></td>
                <td><?= $animal->getAge() ?> ans</td>
                <td><?= $animal->getSexe() === 'F' ? 'Femelle' : 'Mâle' ?></td>
                <td><?= htmlspecialchars($animal->getType()) ?></td>
                <td class="images">
                    <?php foreach ($animal->getImages() as $url): ?>
                        <img src="<?= htmlspecialchars($url) ?>" alt="Image de <?= htmlspecialchars($animal->getNom()) ?>">
                    <?php endforeach; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
