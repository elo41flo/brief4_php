<!-- Fichier : views/create.view.php -->
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Ajouter une ressource</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main>
    <h1>Ajouter une ressource</h1>

    <!-- Si la classe Validator retourne des erreurs, on les affiche ici -->
    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Le formulaire pointe sur create.php lui-même -->
    <form action="create.php" method="post">
        <div>
            <label产生 for="title">Titre :</label>
            <input type="text" id="title" name="title" value="<?= h($fields['title'] ?? '') ?>">
        </div>

        <div>
            <label for="type">Type :</label>
            <input type="text" id="type" name="type" value="<?= h($fields['type'] ?? '') ?>">
        </div>

        <div>
            <label for="status">Statut :</label>
            <input type="text" id="status" name="status" value="<?= h($fields['status'] ?? '') ?>">
        </div>

        <div>
            <label for="borrower">Emprunteur (facultatif) :</label>
            <input type="text" id="borrower" name="borrower" value="<?= h($fields['borrower'] ?? '') ?>">
        </div>

        <button type="submit">Enregistrer</button>
    </form>

    <p><a href="index.php">Retour à la liste</a></p>
</main>
</body>
</html>