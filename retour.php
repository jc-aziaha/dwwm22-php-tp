<?php
    var_dump($_GET);
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Retour</title>
    </head>
    <body>
        <p>Merci <strong><?= htmlspecialchars($_GET['firstName']); ?> <?= htmlspecialchars($_GET['lastName']); ?></strong> pour votre commande.</p>

        <p>Conformément à votre commande, nous vous enverrons prochainement : </p>
        <ul>
            <?php foreach ($_GET['articles'] as $article) : ?>
                <li><strong><?= htmlspecialchars($article); ?></strong></li>
            <?php endforeach ?>
        </ul>

        <p>Nous n'oublierons pas votre cadeau: <strong><?= $_GET['gift']; ?></strong></p>

        <p>A bientôt sur notre site.</p>
    </body>
</html>