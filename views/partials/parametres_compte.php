<?php
// Bloc réutilisable Paramètres (lecture par défaut + activation de l'édition au clic)
$ouvrirProfil = ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['param_action'] ?? '') === 'profil'
    && ($messageFeedback['type'] ?? '') === 'danger');

$ouvrirMdp = ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['param_action'] ?? '') === 'mot_de_passe'
    && ($messageFeedback['type'] ?? '') === 'danger');

$formAction = $formAction ?? '';
?>

<h1 class="admin-title">Paramètres du compte</h1>
<p class="admin-subtitle">Consultez vos informations ou activez la modification lorsque nécessaire.</p>

<?php if (!empty($messageFeedback)): ?>
    <div class="<?= $messageFeedback['type'] === 'danger' ? 'alert-danger' : 'alert-success' ?>">
        <?= htmlspecialchars($messageFeedback['texte']) ?>
    </div>
<?php endif; ?>

<div class="params-grid">
    <!-- Carte 1 : Coordonnées du compte -->
    <section class="param-card">
        <h2>Mes coordonnées</h2>
        <p class="param-hint" id="profil-hint">
            <?= $ouvrirProfil ? 'Modifiez vos champs puis validez.' : 'Informations en lecture seule. Cliquez sur « Modifier mes informations » pour éditer.' ?>
        </p>

        <form method="POST" action="<?= htmlspecialchars($formAction) ?>" id="form-profil">
            <input type="hidden" name="param_action" value="profil">

            <div class="fields-stack">
                <div class="field">
                    <label for="prenom">Prénom *</label>
                    <input type="text" id="prenom" name="prenom" required
                        data-initial="<?= htmlspecialchars((string) ($utilisateur['prenom'] ?? '')) ?>"
                        value="<?= htmlspecialchars((string) ($utilisateur['prenom'] ?? '')) ?>"
                        <?= $ouvrirProfil ? '' : 'readonly' ?>>
                </div>
                <div class="field">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" required
                        data-initial="<?= htmlspecialchars((string) ($utilisateur['nom'] ?? '')) ?>"
                        value="<?= htmlspecialchars((string) ($utilisateur['nom'] ?? '')) ?>"
                        <?= $ouvrirProfil ? '' : 'readonly' ?>>
                </div>
                <div class="field">
                    <label for="email">Adresse e-mail *</label>
                    <input type="email" id="email" name="email" required
                        data-initial="<?= htmlspecialchars((string) ($utilisateur['email'] ?? '')) ?>"
                        value="<?= htmlspecialchars((string) ($utilisateur['email'] ?? '')) ?>"
                        <?= $ouvrirProfil ? '' : 'readonly' ?>>
                </div>
                <div class="field">
                    <label for="tel">Téléphone</label>
                    <input type="text" id="tel" name="tel"
                        data-initial="<?= htmlspecialchars((string) ($utilisateur['tel'] ?? '')) ?>"
                        value="<?= htmlspecialchars((string) ($utilisateur['tel'] ?? '')) ?>"
                        <?= $ouvrirProfil ? '' : 'readonly' ?>>
                </div>
            </div>

            <div class="actions-row">
                <button type="button" id="btn-activer-profil" class="btn-primary"
                    style="<?= $ouvrirProfil ? 'display:none;' : '' ?>"
                    onclick="activerEditionProfil(true)">
                    Modifier mes informations
                </button>

                <button type="submit" id="btn-sauver-profil" class="btn-primary"
                    style="<?= $ouvrirProfil ? '' : 'display:none;' ?>">
                    Enregistrer les modifications
                </button>

                <button type="button" id="btn-annuler-profil" class="btn-secondary"
                    style="<?= $ouvrirProfil ? '' : 'display:none;' ?>"
                    onclick="activerEditionProfil(false)">
                    Annuler
                </button>
            </div>
        </form>
    </section>

    <!-- Carte 2 : Sécurité et mot de passe -->
    <section class="param-card">
        <h2>Sécurité et mot de passe</h2>
        <p class="param-hint">Protégez l'accès à votre compte avec un mot de passe personnel.</p>

        <div id="zone-bouton-mdp" style="<?= $ouvrirMdp ? 'display:none;' : '' ?>">
            <button type="button" class="btn-primary" onclick="afficherFormMdp(true)">
                Modifier mon mot de passe
            </button>
        </div>

        <form method="POST" action="<?= htmlspecialchars($formAction) ?>" id="form-mdp"
            style="<?= $ouvrirMdp ? '' : 'display:none;' ?>">
            <input type="hidden" name="param_action" value="mot_de_passe">

            <div class="fields-stack">
                <div class="field">
                    <label for="mdp_actuel">Mot de passe actuel *</label>
                    <input type="password" id="mdp_actuel" name="mdp_actuel" required>
                </div>
                <div class="field">
                    <label for="mdp_nouveau">Nouveau mot de passe (6 caractères min.) *</label>
                    <input type="password" id="mdp_nouveau" name="mdp_nouveau" minlength="6" required>
                </div>
                <div class="field">
                    <label for="mdp_confirmation">Confirmer le nouveau mot de passe *</label>
                    <input type="password" id="mdp_confirmation" name="mdp_confirmation" minlength="6" required>
                </div>
            </div>

            <div class="actions-row">
                <button type="submit" class="btn-primary">Enregistrer le mot de passe</button>
                <button type="button" class="btn-secondary" onclick="afficherFormMdp(false)">Annuler</button>
            </div>
        </form>
    </section>
</div>

<script>
    function activerEditionProfil(editer) {
        const champs = document.querySelectorAll('#form-profil input[type="text"], #form-profil input[type="email"]');
        champs.forEach((input) => {
            if (editer) {
                input.removeAttribute('readonly');
            } else {
                input.value = input.getAttribute('data-initial') || '';
                input.setAttribute('readonly', 'readonly');
            }
        });

        document.getElementById('btn-activer-profil').style.display = editer ? 'none' : '';
        document.getElementById('btn-sauver-profil').style.display = editer ? '' : 'none';
        document.getElementById('btn-annuler-profil').style.display = editer ? '' : 'none';
        document.getElementById('profil-hint').textContent = editer ?
            'Modifiez vos champs puis validez.' :
            'Informations en lecture seule. Cliquez sur « Modifier mes informations » pour éditer.';

        if (editer && champs.length > 0) {
            champs[0].focus();
        }
    }

    function afficherFormMdp(afficher) {
        const form = document.getElementById('form-mdp');
        document.getElementById('zone-bouton-mdp').style.display = afficher ? 'none' : '';
        form.style.display = afficher ? '' : 'none';
        if (!afficher) {
            form.reset();
        } else {
            document.getElementById('mdp_actuel').focus();
        }
    }
</script>