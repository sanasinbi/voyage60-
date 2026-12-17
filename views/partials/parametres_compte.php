<?php
// Bloc réutilisable Paramètres (lecture par défaut + activation de l'édition au clic)
$ouvrirProfil = ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['param_action'] ?? '') === 'profil'
    && ($messageFeedback['type'] ?? '') === 'danger');

$ouvrirMdp = ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['param_action'] ?? '') === 'mot_de_passe'
    && ($messageFeedback['type'] ?? '') === 'danger');
?>

<style>
    .admin-title { margin: 0 0 0.25rem; color: #800020; font-size: 1.8rem; }
    .admin-subtitle { margin: 0 0 1.4rem; color: #4A5568; font-size: 0.95rem; }

    .alert-success {
        background-color: #ECFDF5; border: 1px solid #10B981; color: #065F46;
        padding: 0.85rem 1.15rem; border-radius: 10px; margin-bottom: 1.25rem; font-weight: 600;
    }
    .alert-danger {
        background-color: #FEF2F2; border: 1px solid #EF4444; color: #991B1B;
        padding: 0.85rem 1.15rem; border-radius: 10px; margin-bottom: 1.25rem; font-weight: 600;
    }

    .params-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 1.25rem;
        align-items: start;
    }

    .param-card {
        background-color: #FFFFFF; border: 1px solid #E2DDD5;
        border-radius: 12px; padding: 1.35rem;
    }
    .param-card h2 {
        margin: 0 0 0.3rem; font-size: 1.15rem; color: #800020;
    }
    .param-hint {
        margin: 0 0 1rem; font-size: 0.87rem; color: #64748B;
    }

    .fields-stack { display: flex; flex-direction: column; gap: 0.85rem; margin-bottom: 1.15rem; }
    .field label { display: block; font-size: 0.87rem; font-weight: 600; color: #2C3E50; margin-bottom: 0.3rem; }

    .field input {
        width: 100%; padding: 0.58rem 0.78rem; border: 1px solid #CBD5E1;
        border-radius: 8px; font-size: 0.93rem; background-color: #FFFFFF; color: #1E293B;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    /* État grisé en mode consultation seule */
    .field input[readonly] {
        background-color: #F1F5F9;
        color: #64748B;
        border-color: #E2E8F0;
        cursor: not-allowed;
    }

    .actions-row {
        display: flex;
        gap: 0.65rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn-primary {
        padding: 0.65rem 1.25rem; background-color: #800020; color: #FFFFFF;
        border: none; border-radius: 8px; font-weight: 700; cursor: pointer;
    }
    .btn-primary:hover { background-color: #630018; }

    .btn-secondary {
        padding: 0.65rem 1.1rem; background-color: #F1F5F9; color: #334155;
        border: 1px solid #CBD5E1; border-radius: 8px; font-weight: 600; cursor: pointer;
    }
    .btn-secondary:hover { background-color: #E2E8F0; }
</style>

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
    document.getElementById('profil-hint').textContent = editer
        ? 'Modifiez vos champs puis validez.'
        : 'Informations en lecture seule. Cliquez sur « Modifier mes informations » pour éditer.';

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