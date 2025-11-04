<?php
if (!isset($client)) {
    echo "<p>Client introuvable.</p>";
    exit;
}

function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
?>

<div class="fiche-wrapper">
    <div class="fiche-card">
        <h2>Détails du client</h2>

        <div class="fiche-content">
            <p><strong>ID :</strong> <?= e($client['id']) ?></p>
            <p><strong>Nom :</strong> <?= e($client['nom']) ?></p>
            <p><strong>Prénom :</strong> <?= e($client['prenom']) ?></p>
            <p><strong>Email :</strong> <a href="mailto:<?= e($client['email']) ?>"><?= e($client['email']) ?></a></p>
            <p><strong>Téléphone :</strong> <?= e($client['telephone']) ?></p>
        </div>

        <div class="fiche-actions">
            <a href="/" class="btn btn-return">← Retour à la liste</a>
        </div>
    </div>
</div>

<style>
body {
    background: #f9fafb;
    font-family: "Segoe UI", Roboto, sans-serif;
    color: #333;
}

.fiche-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 80vh;
}

.fiche-card {
    background: #fff;
    border-radius: 10px;
    padding: 30px 40px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    width: 500px;
    max-width: 90%;
}

.fiche-card h2 {
    margin-bottom: 20px;
    color: #0078d7;
    border-bottom: 2px solid #0078d7;
    padding-bottom: 8px;
}

.fiche-content p {
    margin: 10px 0;
    font-size: 1rem;
}

.fiche-content strong {
    display: inline-block;
    width: 130px;
}

.fiche-actions {
    margin-top: 25px;
    text-align: right;
}

.btn-return {
    display: inline-block;
    background: #0078d7;
    color: #fff;
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 6px;
    transition: background 0.2s ease-in-out;
}

.btn-return:hover {
    background: #005ea8;
}
</style>
