<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once BASE_PATH . '/assets/phpMailer/vendor/autoload.php';

class MailService
{
    private array $config;

    public function __construct()
    {
        $fichier = BASE_PATH . '/config/mail.php';
        if (!is_file($fichier)) {
            throw new RuntimeException('config/mail.php manquant : copier config/mail.example.php');
        }
        $this->config = require $fichier;
    }

    // Envoie l'e-mail de confirmation. Renvoie true si l'envoi a marché.
    public function envoyerConfirmation(string $email, string $prenom, string $lien): bool
    {
        $mail = new PHPMailer(true); // true = erreurs sous forme d'exceptions

        try {
            // Connexion au serveur Gmail
            $mail->isSMTP();
            $mail->Host       = $this->config['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $this->config['username'];
            $mail->Password   = $this->config['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $this->config['port'];
            $mail->CharSet    = 'UTF-8';

            // Expéditeur et destinataire
            $mail->setFrom($this->config['from'], $this->config['from_nom']);
            $mail->addAddress($email, $prenom);

            // On protège le texte avant de le mettre dans le HTML
            $prenomSafe = htmlspecialchars($prenom, ENT_QUOTES, 'UTF-8');
            $lienSafe   = htmlspecialchars($lien, ENT_QUOTES, 'UTF-8');

            $mail->isHTML(true);
            $mail->Subject = 'Confirmez votre inscription - Voyage60';
            $mail->Body = <<<HTML
<div style="font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:30px;border:1px solid #ddd;border-radius:10px;">
    <h2>Bienvenue sur Voyage60 !</h2>
    <p>Bonjour {$prenomSafe},</p>
    <p>Merci pour votre inscription. Pour activer votre compte, cliquez sur le bouton ci-dessous.</p>
    <p style="text-align:center;margin:30px;">
        <a href="{$lienSafe}" style="background:#7a0020;color:#fff;padding:14px 25px;text-decoration:none;border-radius:6px;display:inline-block;">Activer mon compte</a>
    </p>
    <p>Ce lien est valable 24 heures.</p>
    <p>Si vous n'êtes pas à l'origine de cette inscription, ignorez cet e-mail.</p>
    <p>L'équipe Voyage60</p>
</div>
HTML;
            // Version texte, pour les messageries qui n'affichent pas le HTML
            $mail->AltBody = "Bonjour $prenom,\n\nPour activer votre compte, ouvrez ce lien (valable 24 heures) :\n$lien";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log('Erreur MailService : ' . $mail->ErrorInfo);
            return false;
        }
    }
}
