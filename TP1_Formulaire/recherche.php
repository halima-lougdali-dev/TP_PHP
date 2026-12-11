<?php

require_once "connexion.php";

$erreurs = [];
$etudiants = [];

$nom = (is_string($_GET["nom"] ?? null) ? trim($_GET["nom"]) : "");
$prenom = (is_string($_GET["prenom"] ?? null) ? trim($_GET["prenom"]) : "");
$filiere = is_string($_GET["filiere"] ?? null) ? $_GET["filiere"] : "";

$rechercheEffectuee = isset($_GET["nom"]);

$filieres = ["GI", "IDIA", "GTR"];

if ($rechercheEffectuee) {

    if ($nom === "" && $prenom === "" && $filiere === "") {
        $erreurs[] = "Renseignez au moins un critère.";
    }
    if ($filiere !== "" && !in_array($filiere, $filieres, true)) {
        $erreurs[] = "Filière invalide.";
    }

    if (empty($erreurs)) {
        try {
            $conditions = [];
            $params = [];
            foreach (["nom" => $nom, "prenom" => $prenom, "filiere" => $filiere] as $champ => $valeur) {
                if ($valeur !== "") {
                    $conditions[] = $champ . " = ?";
                    $params[] = $valeur;
                }
            }
            $sql = "SELECT * FROM etudiants WHERE " . implode(" AND ", $conditions)
                . " ORDER BY nom, prenom, id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {

            $erreurs[] = "Une erreur est survenue lors de la recherche.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Recherche étudiant</title>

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

        <h1>Rechercher un étudiant</h1>

        <p class="subtitle">
            Renseignez un ou plusieurs critères pour retrouver les étudiants.
        </p>

        <form method="GET" action="recherche.php">

            <label for="nom">Nom</label>

            <input type="text" name="nom" id="nom" placeholder="Saisir le nom" value="<?= htmlspecialchars($nom) ?>"
                >

            <label for="prenom">Prénom</label>

            <input type="text" name="prenom" id="prenom" placeholder="Saisir le prénom"
                value="<?= htmlspecialchars($prenom) ?>" >

            <label for="filiere">Filière</label>

            <select name="filiere" id="filiere" >

                <option value="">Toutes les filières</option>

                <?php foreach ($filieres as $item): ?>

                <option value="<?= $item ?>" <?= $filiere === $item ? "selected" : "" ?>>
                    <?= $item ?>
                </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">
                Rechercher
            </button>

            <a href="recherche.php" class="btn btn-secondary">
                Réinitialiser
            </a>

        </form>

        <?php if ($rechercheEffectuee): ?>

        <hr>

        <?php if (!empty($erreurs)): ?>

        <div class="error">

            <h2>Recherche échouée</h2>

            <?php foreach ($erreurs as $erreur): ?>

            <p>• <?= htmlspecialchars($erreur) ?></p>

            <?php endforeach; ?>

        </div>

        <?php elseif (empty($etudiants)): ?>

        <div class="error">

            <h2>Aucun étudiant trouvé</h2>

            <p>Veuillez vérifier les informations saisies.</p>

        </div>

        <?php else: ?>

        <div class="success">

            <strong>
                <?= count($etudiants) ?> étudiant(s) trouvé(s).
            </strong>

        </div>

        <?php foreach ($etudiants as $etudiant): ?>

        <div class="result">

            <h2>
                <?= htmlspecialchars($etudiant["prenom"]) ?>
                <?= htmlspecialchars($etudiant["nom"]) ?>
            </h2>

            <hr>

            <p>
                <strong>Identifiant :</strong>
                <?= htmlspecialchars($etudiant["id"]) ?>
            </p>

            <p>
                <strong>Âge :</strong>
                <?= htmlspecialchars($etudiant["age"]) ?> ans
            </p>

            <p>
                <strong>Email :</strong>
                <?= htmlspecialchars($etudiant["mail"]) ?>
            </p>

            <p>
                <strong>Filière :</strong>
                <span class="badge">
                    <?= htmlspecialchars($etudiant["filiere"]) ?>
                </span>
            </p>

        </div>

        <?php endforeach; ?>

        <?php endif; ?>

        <?php endif; ?>

    </main>

</body>

</html>