<?php
if (!isset($context)) $context = 'readonly';
function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
// Sécurité anti-warning
$totalClients = $totalClients ?? 0;
?>
<div class="page-wrapper">
    <header class="header">
        <h1>Liste des clients</h1>
        <form method="get" class="search-form">
            <input type="text" name="q" placeholder="Rechercher un nom, prénom, email..." value="<?= e($_GET['q'] ?? '') ?>">
            <button type="submit">Rechercher</button>
        </form>
    </header>

    <!-- Messages flash -->
     
    <!-- Affichage du nombre de résultats -->

    <?php if (!empty($keyword)): ?>
        <p class="result-info">
            Résultats pour <strong>"<?= htmlspecialchars($keyword) ?>"</strong>
            — <?= $totalClients ?> client<?= $totalClients > 1 ? 's' : '' ?> trouvé<?= $totalClients > 1 ? 's' : '' ?>.
        </p>
    <?php else: ?>
        <p class="result-info">
            <?= $totalClients ?> client<?= $totalClients > 1 ? 's' : '' ?> au total.
        </p>
    <?php endif; ?>

    <!-- Fin des messages flash -->

    <?php if (!empty($flash ?? null)): ?>
        <div class="flash"><?= e($flash) ?></div>
    <?php endif; ?>

    <section class="table-container">
        <?php if (empty($clients)): ?>
            <p>Aucun client trouvé.</p>
        <?php else: ?>
            <table class="table-clients">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Société</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($clients as $client):
                    $id = $client->getId();
                    $nom = $client->getNom();
                    $prenom = $client->getPrenom();
                    $email = $client->getEmail();
                    $tel = $client->getTelephone();
                    $societe = $client->getAdresse()['ville'] ?? ''; // exemple champ substitut
                ?>
                    <tr>
                        <td><?= e($id) ?></td>
                        <td><?= e($nom) ?></td>
                        <td><?= e($prenom) ?></td>
                        <td><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></td>
                        <td><?= e($tel) ?></td>
                        <td><?= e($societe) ?></td>
                        <td class="actions">
                            <a href="/clients/fiche/<?= urlencode($id) ?>" class="btn btn-view">Voir</a>
                            <?php if ($context === 'admin'): ?>
                                <a href="/clients/edit.php?id=<?= urlencode($id) ?>" class="btn btn-edit">Modifier</a>
                                <form action="/clients/delete.php" method="post" class="inline-form" onsubmit="return confirm('Supprimer ce client ?');">
                                    <input type="hidden" name="id" value="<?= e($id) ?>">
                                    <button type="submit" class="btn btn-delete">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <!-- Pagination -->
     <?php if (isset($totalPages) && $totalPages > 1): ?>
    <div class="pagination">
        <?php
        $start = max(0, $page - 2);
        $end = min($totalPages - 1, $page + 2);

        // Bouton précédent
        if ($page > 0): ?>
            <a href="?page=<?= $page - 1 ?>&q=<?= urlencode($_GET['q'] ?? '') ?>" class="page-link">&laquo;</a>
        <?php endif; ?>

        <?php if ($start > 0): ?>
            <a href="?page=0&q=<?= urlencode($_GET['q'] ?? '') ?>" class="page-link">1</a>
            <?php if ($start > 1): ?><span class="dots">...</span><?php endif; ?>
        <?php endif; ?>

        <?php for ($i = $start; $i <= $end; $i++): ?>
            <a href="?page=<?= $i ?>&q=<?= urlencode($_GET['q'] ?? '') ?>"
               class="page-link <?= $i === $page ? 'active' : '' ?>">
               <?= $i + 1 ?>
            </a>
        <?php endfor; ?>

        <?php if ($end < $totalPages - 1): ?>
            <?php if ($end < $totalPages - 2): ?><span class="dots">...</span><?php endif; ?>
            <a href="?page=<?= $totalPages - 1 ?>&q=<?= urlencode($_GET['q'] ?? '') ?>" class="page-link"><?= $totalPages ?></a>
        <?php endif; ?>

        <?php if ($page < $totalPages - 1): ?>
            <a href="?page=<?= $page + 1 ?>&q=<?= urlencode($_GET['q'] ?? '') ?>" class="page-link">&raquo;</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>


    <!-- Fin de la page -->

</div>

<style>
/* === Layout général === */
body {
    font-family: "Segoe UI", Roboto, Arial, sans-serif;
    background: #f9fafb;
    color: #222;
    margin: 0;
    padding: 0;
}

.page-wrapper {
    width: 90%;
    max-width: 1100px;
    margin: 40px auto;
    background: #fff;
    padding: 20px 30px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

/* === En-tête === */
.header {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 20px;
}
.header h1 {
    font-size: 1.8em;
    color: #333;
    margin: 0;
}
.search-form {
    display: flex;
    gap: 10px;
}
.search-form input {
    flex: 1;
    padding: 8px;
    border-radius: 5px;
    border: 1px solid #ccc;
}
.search-form button {
    padding: 8px 14px;
    border: none;
    background-color: #0078d7;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}
.search-form button:hover {
    background-color: #005ea8;
}

/* === Table === */
.table-container {
    overflow-x: auto;
}
.table-clients {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
    font-size: 0.95em;
}
.table-clients th, .table-clients td {
    padding: 10px 12px;
    border-bottom: 1px solid #e1e1e1;
    text-align: left;
}
.table-clients th {
    background: #f3f4f6;
    font-weight: 600;
}
.table-clients tr:nth-child(even) {
    background: #f9fafb;
}
.table-clients tr:hover {
    background: #eef5ff;
}

/* === Boutons === */
.btn {
    text-decoration: none;
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 0.85em;
    color: white;
}
.btn-view { background: #0078d7; }
.btn-edit { background: #f6b93b; }
.btn-delete { background: #e55039; border: none; cursor: pointer; }
.btn:hover { opacity: 0.9; }

.inline-form { display: inline; margin: 0; }

.flash {
    background: #e6ffed;
    border: 1px solid #b3f0c2;
    padding: 8px;
    margin-bottom: 10px;
    border-radius: 6px;
}

/* === Pagination === */
/* === Pagination stylée et centrée === */
.pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    margin-top: 25px;
    gap: 6px;
}

.page-link {
    display: inline-block;
    padding: 8px 12px;
    min-width: 32px;
    text-align: center;
    background: #f8f9fa;
    color: #0078d7;
    border: 1px solid #d0d7de;
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.2s ease-in-out;
    font-size: 0.9em;
    font-weight: 500;
}

.page-link:hover {
    background: #0078d7;
    color: #fff;
}

.page-link.active {
    background: #0078d7;
    color: #fff;
    border-color: #005ea8;
    font-weight: bold;
}

.dots {
    padding: 0 4px;
    color: #666;
}
/* FIN DE LA PAGE */

.result-info {
    font-size: 0.95em;
    color: #333;
    margin: 10px 0 15px 0;
    font-style: italic;
}
.result-info strong {
    color: #0078d7;
}

</style>
