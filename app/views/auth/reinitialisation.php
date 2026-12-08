<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe</title>
</head>
<body>

<h2>Nouveau mot de passe</h2>

<?php if ($flash !== null): ?>
    <p class="flash flash-<?= htmlspecialchars($flash['type']) ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </p>
<?php endif; ?>

<form action="/reinitialisation" method="POST">

    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

    <div>
        <label for="mot_de_passe">Nouveau mot de passe</label>
        <input
            type="password"
            id="mot_de_passe"
            name="mot_de_passe"
            required
            minlength="8"
        >
    </div>

    <div>
        <label for="confirmation">Confirmer le mot de passe</label>
        <input
            type="password"
            id="confirmation"
            name="confirmation"
            required
            minlength="8"
        >
    </div>

    <button type="submit">Modifier le mot de passe</button>

</form>

<p>
    <a href="/connexion">Retour à la connexion</a>
</p>
</body>
</html>
