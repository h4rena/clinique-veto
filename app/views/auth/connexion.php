<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    
<h2>Connexion</h2>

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
    Pas encore de compte ?
    <a href="/inscription">Créer un compte</a>
</p>
</body>
</html>