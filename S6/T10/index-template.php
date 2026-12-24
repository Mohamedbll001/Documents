<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Blog</title>
</head>
<body>

    <h1>Mes articles</h1>

    <?php foreach ($articles as $article): ?>

        <h2>
            <?= htmlspecialchars($article['titre']) ?>
        </h2>

    <?php endforeach; ?>

</body>
</html>