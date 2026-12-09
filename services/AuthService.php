<?php
// ------------------------------------------------------------
// Fonctions globales pour la session et les rôles.
// "Globale" = on peut les appeler depuis n'importe quel fichier.
// ------------------------------------------------------------

// Démarre la session, mais seulement si elle n'est pas déjà démarrée
// (appeler session_start() deux fois donne un avertissement)
function demarrerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Vrai si l'utilisateur est un client connecté
// (les contrôleurs écrivent $_SESSION['client'] au login)
function isClient(): bool
{
    demarrerSession();
    return isset($_SESSION['client']);
}

// Vrai si l'utilisateur est un guide connecté
function isGuide(): bool
{
    demarrerSession();
    return isset($_SESSION['guide']);
}

// Vrai si l'utilisateur est un administrateur connecté
function isAdmin(): bool
{
    demarrerSession();
    return isset($_SESSION['admin']);
}

// Vrai si quelqu'un est connecté, quel que soit son rôle
function estConnecte(): bool
{
    return isClient() || isGuide() || isAdmin();
}