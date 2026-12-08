<?php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
</head>
<body>

<h2>Connexion</h2>

<?php if ($flash !== null): ?>
    <p class="flash flash-<?= htmlspecialchars($flash['type']) ?>">
        <?= htmlspecialchars($flash['message']) ?>
        <?php if (!empty($flash['link'])): ?>
            <br><a href="<?= htmlspecialchars($flash['link']) ?>">Réinitialiser mon mot de passe</a>
        <?php endif; ?>
    </p>
<?php endif; ?>

<?php if (isset($_GET['deconnecte'])): ?>
    <p class="flash flash-success">Vous êtes déconnecté.</p>
<?php endif; ?>

<form action="/connexion" method="POST">

    <div>
        <label for="email">Adresse e-mail</label>
        <input
            type="email"
            id="email"
            name="email"
            required
        >
    </div>

    <div>
        <label for="mot_de_passe">Mot de passe</label>
        <input
            type="password"
            id="mot_de_passe"
            name="mot_de_passe"
            required
        >
    </div>

    <button type="submit">Se connecter</button>

</form>

<p>
    <a href="/mot-de-passe-oublie">Mot de passe oublié ?</a>
</p>

<p>
    Pas encore de compte ?
    <a href="/inscription">Créer un compte</a>
</p>
</body>
</html>
