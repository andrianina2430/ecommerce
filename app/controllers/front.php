<?php
function home_action(): void
{
    page('home', [], 'Accueil');
}

function categorie_action($id): void
{
    $categorie = trouver_categorie((int)$id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    page('produits', [
        'categorie' => $categorie,
        'produits'  => produits_par_categorie($categorie['id']),
    ], $categorie['nom']);
}