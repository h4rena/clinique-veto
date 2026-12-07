<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    
<h2>Créer un compte</h2>

<form action="/inscription" method="POST">

    <div>
        <label for="nom">Nom</label>
        <input
            type="text"
            id="nom"
            name="nom"
            required
        >
    </div>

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

    <div>
        <label for="confirmation">Confirmer le mot de passe</label>
        <input
            type="password"
            id="confirmation"
            name="confirmation"
            required
        >
    </div>

    <button type="submit">S'inscrire</button>

</form>

<p>
    Déjà un compte ?
    <a href="/connexion">Se connecter</a>
</p>
</body>
</html>