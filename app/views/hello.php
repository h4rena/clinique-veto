<?php
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
</head>
<body>
    <h1>Hello</h1>

    <?php if ($user !== null): ?>
        <p>
            Connecté en tant que
            <strong><?= htmlspecialchars($user['nom']) ?></strong>
            (<?= htmlspecialchars($user['email']) ?>)
        </p>

        <form action="/deconnexion" method="POST">
            <button type="submit">Se déconnecter</button>
        </form>
    <?php else: ?>
        <p>
            <a href="/connexion">Se connecter</a>
            ·
            <a href="/inscription">Créer un compte</a>
        </p>
    <?php endif; ?>
</body>
</html>
