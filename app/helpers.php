<?php
function e($valeur): string
{
    return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
}

function page(string $vue, array $donnees = [], string $titre = 'Hexashop', ?string $scripts = null): void
{
    Flight::render('partials/header', [], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    if ($scripts) {
        Flight::render($scripts, $donnees, 'scripts'); 
    }
    Flight::render('layout', ['titre' => $titre]);
}