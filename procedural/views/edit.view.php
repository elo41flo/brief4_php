<!-- Fichier : views/edit.view.php -->
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Modifier une ressource</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main>
    <h1>Modifier la ressource</h1>

    <!-- Affichage du bloc d'erreurs si le formulaire soumis est invalide -->
    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= h($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Le formulaire conserve l'ID de la ressource dans l'action de l'URL -->
    <form action="edit.php?id=<?= (int)$resource->getId() ?>" method="post">
        <div>
            <label for="title">Titre :</label>
            <!-- Remplissage automatique du champ avec la valeur actuelle de l'objet -->
            <input type="text" id="title" name="title" value="<?= h($resource->getTitle()) ?>">
        </div>

        <div>
            <label for="type">Type :</label>
            <input type="text" id="type" name="type" value="<?= h($resource->getType()) ?>">
        </div>

        <div>
            <label for="status">Statut :</label>
            <input type="text" id="status" name="status" value="<?= h($resource->getStatus()) ?>">
        </div>

        <div>
            <label for="borrower">Emprunteur (facultatif) :</label>
            <!-- Si l'emprunteur est nul en base, on affiche une chaîne vide pour la saisie -->
            <input type="text" id="borrower" name="borrower" value="<?= h($resource->getBorrower() ?: '') ?>">
        </div>

        <button type="submit">Mettre à jour</button>
    </form>

    <p><a href="index.php">Retour à la liste</a></p>
</main>
</body>
</html>