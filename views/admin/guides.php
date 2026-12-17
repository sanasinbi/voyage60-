<?php
// Vue Admin : Gestion dédiée des comptes Guides (création par l'admin, modification, suppression)
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'guides';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';
$utilisateurEdition = $utilisateurEdition ?? [];
$enEdition = !empty($utilisateurEdition);

?>

<h1 class="admin-title">Gestion des guides accompagnateurs</h1>
<p class="admin-subtitle">Les comptes guides sont créés et administrés exclusivement par l'agence.</p>

<?php if (!empty($messageFeedback)): ?>
    <div class="<?= $messageFeedback['type'] === 'danger' ? 'alert-danger' : 'alert-success' ?>">
        <?= htmlspecialchars($messageFeedback['texte']) ?>
    </div>
<?php endif; ?>

<!-- Formulaire création / modification d'un guide -->
<section class="form-card">
    <h2><?= $enEdition ? 'Modifier le compte guide' : 'Créer un compte guide' ?></h2>
    <p class="form-hint">Communiquez ensuite l'e-mail et le mot de passe provisoire au guide pour sa première connexion.</p>

    <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=guides">
        <input type="hidden" name="crud_action" value="<?= $enEdition ? 'modifier' : 'ajouter' ?>">
        <?php if ($enEdition): ?>
            <input type="hidden" name="id_utilisateur" value="<?= (int) $utilisateurEdition['id_utilisateur'] ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="field">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" required
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['prenom'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" required
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['nom'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="email">E-mail professionnel *</label>
                <input type="email" id="email" name="email" required
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['email'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="tel">Téléphone d'astreinte</label>
                <input type="text" id="tel" name="tel"
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['tel'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="mot_de_passe">
                    <?= $enEdition ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe de connexion *' ?>
                </label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" <?= $enEdition ? '' : 'required' ?>>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                <?= $enEdition ? 'Enregistrer les modifications' : 'Créer le compte guide' ?>
            </button>
            <?php if ($enEdition): ?>
                <a class="btn-cancel" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=guides">Annuler</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<!-- Tableau des guides -->
<div class="table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Guide</th>
                <th>Téléphone</th>
                <th>Voyages encadrés</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($utilisateurs)): ?>
                <tr>
                    <td colspan="4">Aucun guide enregistré.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></strong>
                            <span class="sub-info"><?= htmlspecialchars($u['email']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($u['tel'] ?? '—') ?></td>
                        <td><?= (int) $u['nb_elements'] ?> groupe(s)</td>
                        <td>
                            <div class="actions-cell">
                                <a class="btn-edit"
                                    href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=guides&amp;edit=<?= (int) $u['id_utilisateur'] ?>">
                                    Modifier
                                </a>
                                <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=guides"
                                    onsubmit="return confirm('Supprimer ce compte guide ?');">
                                    <input type="hidden" name="crud_action" value="supprimer">
                                    <input type="hidden" name="id_utilisateur" value="<?= (int) $u['id_utilisateur'] ?>">
                                    <button type="submit" class="btn-delete">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</main>
</div>

<?php require BASE_PATH . '/views/partials/footer.php'; ?>