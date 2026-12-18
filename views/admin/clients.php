<?php
// Vue Admin : Gestion des comptes Clients (ajouter, modifier, supprimer)
$baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '/voyage60-';
$activeMenu = 'clients';
require BASE_PATH . '/views/partials/header.php';
require BASE_PATH . '/views/partials/sidebar_admin.php';
$utilisateurEdition = $utilisateurEdition ?? [];
$enEdition = !empty($utilisateurEdition);
?>

<h1 class="admin-title">Gestion des clients</h1>
<p class="admin-subtitle">Consultez, ajoutez, modifiez ou supprimez les comptes voyageurs de l'agence.</p>

<?php if (!empty($messageFeedback)): ?>
    <div class="<?= $messageFeedback['type'] === 'danger' ? 'alert-danger' : 'alert-success' ?>">
        <?= htmlspecialchars($messageFeedback['texte']) ?>
    </div>
<?php endif; ?>

<!-- Formulaire ajout ou modification d'un client -->
<section class="form-card">
    <h2><?= $enEdition ? 'Modifier le client' : 'Ajouter un nouveau client' ?></h2>

    <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=clients">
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
                <label for="email">Adresse e-mail *</label>
                <input type="email" id="email" name="email" required
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['email'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="tel">Téléphone</label>
                <input type="text" id="tel" name="tel"
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['tel'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="date_naissance">Date de naissance</label>
                <input type="date" id="date_naissance" name="date_naissance"
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['date_naissance'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="contact_urgence_nom">Contact d'urgence (nom)</label>
                <input type="text" id="contact_urgence_nom" name="contact_urgence_nom"
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['contact_urgence_nom'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="contact_urgence_tel">Contact d'urgence (tél.)</label>
                <input type="text" id="contact_urgence_tel" name="contact_urgence_tel"
                    value="<?= htmlspecialchars((string) ($utilisateurEdition['contact_urgence_tel'] ?? '')) ?>">
            </div>
            <div class="field">
                <label for="mot_de_passe">
                    <?= $enEdition ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe provisoire *' ?>
                </label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" <?= $enEdition ? '' : 'required' ?>>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">
                <?= $enEdition ? 'Enregistrer les modifications' : 'Ajouter le client' ?>
            </button>
            <?php if ($enEdition): ?>
                <a class="btn-cancel" href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=clients">Annuler</a>
            <?php endif; ?>
        </div>
    </form>
</section>

<!-- Tableau des clients -->
<div class="table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Client</th>
                <th>Téléphone</th>
                <th>Contact d'urgence</th>
                <th>Réservations</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($utilisateurs)): ?>
                <tr>
                    <td colspan="5">Aucun client enregistré.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($utilisateurs as $u): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></strong>
                            <span class="sub-info"><?= htmlspecialchars($u['email']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($u['tel'] ?? '—') ?></td>
                        <td>
                            <?= htmlspecialchars($u['contact_urgence_nom'] ?? '—') ?>
                            <?php if (!empty($u['contact_urgence_tel'])): ?>
                                <span class="sub-info"><?= htmlspecialchars($u['contact_urgence_tel']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= (int) $u['nb_elements'] ?></td>
                        <td>
                            <div class="actions-cell">
                                <a class="btn-edit"
                                    href="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=clients&amp;edit=<?= (int) $u['id_utilisateur'] ?>">
                                    Modifier
                                </a>
                                <form method="POST" action="<?= htmlspecialchars($baseUrl) ?>/index.php?page=admin&amp;action=clients"
                                    onsubmit="return confirm('Supprimer ce compte client ?');">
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