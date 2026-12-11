<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inscription étudiant</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <nav>
        <div class="logo">Campus · Inscriptions</div>

        <div>
            <a href="index.php">Inscription</a>
            <a href="recherche.php">Recherche</a>
        </div>
    </nav>

    <main class="container">

        <h1>Inscription étudiant</h1>

        <p class="subtitle">
            Enregistrer un nouvel étudiant dans la plateforme.
        </p>

        <form action="traitement.php" method="POST" class="registration-form">

            <div class="field"><label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" placeholder="Saisir le nom" required>

            </div><div class="field"><label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" placeholder="Saisir le prénom" required>

            </div><div class="field"><label for="age">Âge</label>
            <input type="number" name="age" id="age" placeholder="Saisir l'âge" min="17" max="60" required>

            </div><div class="field"><label for="mail">Adresse email</label>
            <input type="email" name="mail" id="mail" placeholder="exemple@email.com" required>

            </div><div class="field"><label for="filiere">Filière</label>

            <select name="filiere" id="filiere" required>

                <option value="">Choisir une filière</option>
                <option value="GI">GI</option>
                <option value="IDIA">IDIA</option>
                <option value="GTR">GTR</option>

            </select></div>

            <div class="actions"><button type="submit">Inscrire l'étudiant</button>

            <button type="reset">Réinitialiser</button></div>

        </form>

    </main>

</body>

</html>