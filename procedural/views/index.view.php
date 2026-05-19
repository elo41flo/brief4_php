<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Médiathèque interne</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<main>
    <h1>Médiathèque interne</h1>

    <?php if ($flash): ?>
        <div class="flash <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
    <?php endif; ?>

    <p><a href="create.php">Ajouter une ressource</a></p>

    <?php if (!$resources): ?>
        <p>Aucune ressource pour le moment.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr>
                <th>Titre</th>
                <th>Type</th>
                <th>Statut</th>
                <th>Emprunteur</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($resources as $resource): ?>
                <tr>
                    <td><?= h($resource->getTitle()) ?></td>
                    <td><?= h($resource->getType()) ?></td>
                    <td><?= h($resource->getStatus()) ?></td>
                    <td><?= h($resource->getBorrower() ?: '-') ?></td>
                    <td class="actions">
                        <a href="edit.php?id=<?= (int) $resource->getId() ?>">Modifier</a>
                        <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cette ressource ?')">
                            <input type="hidden" name="id" value="<?= (int) $resource->getId() ?>">
                            <button type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>
</body>
</html>