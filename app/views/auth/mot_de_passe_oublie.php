<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié</title>
</head>
<body>

<h2>Mot de passe oublié</h2>

<?php if ($flash !== null): ?>
    <p class="flash flash-<?= htmlspecialchars($flash['type']) ?>">
        <?= htmlspecialchars($flash['message']) ?>
        <?php if (!empty($flash['link'])): ?>
            <br><a href="<?= htmlspecialchars($flash['link']) ?>">Réinitialiser mon mot de passe</a>
        <?php endif; ?>
    </p>
<?php endif; ?>

<form action="/mot-de-passe-oublie" method="POST">

    <div>
        <label for="email">Adresse e-mail</label>
        <input
            type="email"
            id="email"
            name="email"
            required
        >
    </div>

    <button type="submit">Recevoir un lien</button>

</form>

<p>
    <a href="/connexion">Retour à la connexion</a>
</p>
</body>
</html>
