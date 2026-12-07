# agence60+

Site de réservation de voyages pour seniors (PHP / MySQL, architecture MVC).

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
   créer une base `agence60plus` (utf8mb4_general_ci), puis importer `database.sql`.
5. Ouvrir http://localhost/voyage60-/

## Structure
- `config/` : connexion base de données
- `services/` : authentification, e-mails
- `models/` : requêtes SQL
- `controllers/` : logique de chaque page
- `views/` : pages HTML/PHP affichées
- `assets/` : CSS, JS, justificatifs uploadés
- `index.php` : routeur (toutes les pages passent par `?page=...`)

## Ajouter une page
1. Ajouter la route dans le tableau `$routes` de `index.php`
2. Créer la méthode dans le contrôleur
3. Créer la vue dans `views/`

## Règles de travail en équipe
- `git pull` avant de commencer à travailler
- Une branche par fonctionnalité : `git checkout -b feature/nom`
- Commits clairs, puis Pull Request vers `main`
- Ne jamais commiter `config/db.php` ni les justificatifs clients

## Accessibilité (RGAA / public senior)
- Texte de 18px minimum
- Contrastes forts (charte Bordeaux / Or)
- Boutons et liens larges et explicites


## 
Le fichier .gitkeep est nécessaire car Git ne sauvegarde pas les dossiers vides : sans lui, uploads/justificatifs/ n'apparaîtrait pas sur GitHub.


.gitignore, pour ne jamais publier vos identifiants ni les justificatifs clients (données personnelles) :