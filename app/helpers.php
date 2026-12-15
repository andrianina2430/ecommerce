<?php
function e($valeur): string
{
    return htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8');
}

function page(string $vue, array $donnees = [], string $titre = 'Hexashop', ?string $scripts = null): void
{
    $categories = list_categories();
    Flight::render('partials/header', ['categories' => $categories], 'header');
    Flight::render('partials/footer', ['categories' => $categories], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    if ($scripts) {
        Flight::render($scripts, $donnees, 'scripts');
    }
    Flight::render('layout', ['titre' => $titre]);
}

function url_photo(?string $fichier): string
{
    if (!$fichier) {
        return '/assets/images/logo.png';
    }
    return file_exists(__DIR__ . '/../public/uploads/' . $fichier)
        ? '/uploads/' . $fichier
        : '/assets/images/' . $fichier;
}

function etoiles(int $note): string
{
    $html = '<ul class="stars">';
    for ($i = 0; $i < $note; $i++) {
        $html .= '<li><i class="fa fa-star"></i></li>';
    }
    return $html . '</ul>';
}

function prix(float $p): string
{
    return '$' . number_format($p, 2, '.', '');
}