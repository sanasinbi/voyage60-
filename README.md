# agence60+

- Application web de réservation et de gestion de voyages accompagnés pour seniors, développée en PHP / MySQL / JavaScript selon une architecture MVC.

## Prérequis
- Git
- VS Code
- XAMPP (Apache + MySQL, PHP 8+)

## Installation

1. Cloner le projet dans le dossier web de XAMPP :
   ```
   cd C:\xampp\htdocs
   git clone https://github.com/VOTRE-PSEUDO/voyage60-.git
   cd voyage60-
   code .
   ```
2. Lancer **Apache** et **MySQL** dans le XAMPP Control Panel.
3. Créer la configuration locale :
   ```
   ```
   Adapter les identifiants dans `config/db.php` si besoin.
4. Créer la base de données : ouvrir http://localhost/phpmyadmin,
   créer une base `voyage60` (utf8mb4_general_ci), puis importer `assets/jeu/voyage60.sql`.

5. ajouter le fichier vendor dans `assets/phpMailer`.

6. Ouvrir http://localhost/voyage60-/

## Structure
- `config/` : configuration et connexion à la base de données (PDO)
- `services/` : services transverses (authentification, envoi d'e-mails, etc.)
- `models/` : accès aux données et requêtes SQL
- `controllers/` : logique métier et traitement des actions par écran
- `views/` : templates HTML/PHP et composants partagés (`views/partials/` pour l'en-tête, le pied  de page, les menus et barres latérales)
- `assets/` : feuilles de style (CSS), scripts (JS), visuels et justificatifs uploadés
- `index.php` : point d'entrée unique et routeur centralisé (`?page=`... / `actions`)

## Ajouter une page
1. Ajouter la route dans le tableau `$routes` de `index.php`
2. Créer la méthode dans le contrôleur
3. Créer la vue dans `views/`

## Règles de travail en équipe
- `git pull` avant de commencer à travailler
- Une branche pour chaque développeur : `git checkout -b feature/nom`
- Commits clairs, puis Pull Request vers `main`
- Ne jamais commiter `config/db.php` ni les justificatifs clients

## Accessibilité (RGAA / public senior)
- Texte de 18px minimum
- Contrastes forts (charte Bordeaux / Or)
- Boutons et liens larges et explicites


## 
- Le fichier .gitkeep est nécessaire car Git ne sauvegarde pas les dossiers vides : sans lui, uploads/justificatifs/ n'apparaîtrait pas sur GitHub.
## 
- .gitignore, pour ne jamais publier vos identifiants ni les justificatifs clients (données personnelles) :

## 
- on a ajouter le fichier looping pour MCD et UML dans le dossiers `assets/looping`


##  Fonctionnalités clés par profil

1. Visiteur / Client :

- Consultation de la page d'accueil, de la page À propos, du formulaire de contact et du catalogue de circuits.

- Consultation du détail d'un circuit avec ses dates de départ, son programme, son tarif et ses modalités de réservation.

- Réservation avec choix de date, dépôt d'un justificatif (PDF/image) et sélection du mode de paiement (redirection automatique vers la connexion ou l'inscription si l'utilisateur n'est pas authentifié).

- Suivi des réservations (Voyage terminé, En attente de validation, Confirmée, Refusée, Annulée), accès au groupe WhatsApp des voyages confirmés, annulation des réservations éligibles et gestion du profil.

2. Guide :

- Tableau de bord dédié regroupant les voyages affectés (En cours, À venir, Passés).

- Gestion opérationnelle du groupe (appel de présence des clients).

- Déclaration et suivi des incidents rencontrés sur le terrain.

- Gestion des paramètres du compte guide.

3. Administrateur :

- Tableau de bord avec indicateurs clés et onglets de filtrage par statut.

- Traitement et validation/refus des réservations avec consultation contrôlée des justificatifs PDF.

- Gestion complète des circuits et voyages planifiés (création avec image principale et mode de transport lié à la base de données, calcul automatique de la date de fin selon la durée du circuit, modification et suppression).

- Consultation, modification et suppression des fiches clients et guides.

- Gestion et résolution des incidents signalés par les guides et consultation des messages issus du formulaire de contact.
