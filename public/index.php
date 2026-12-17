<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', [
    'sqlite:' . __DIR__ . '/../data/shop.db'
], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $donnees = [])
{
    $categories = liste_categories();

    Flight::render('partials/header', [
        'categories' => $categories
    ], 'header');

    Flight::render('partials/footer', [
        'categories' => $categories
    ], 'footer');

    Flight::render($vue, array_merge($donnees, [
        'categories' => $categories
    ]), 'contenu');

    Flight::render('layout', [
        'titre' => $donnees['titre'] ?? 'Accueil'
    ]);
}

/* ACCUEIL */
Flight::route('/', function () {
    page('home', [
        'titre' => 'Accueil'
    ]);
});

/* TOUS LES PRODUITS */
Flight::route('/produits', function () {
    page('produits', [
        'titre' => 'Nos produits',
        'produits' => tous_les_produits(),
        'active' => null
    ]);
});

/* PRODUITS PAR CATÉGORIE */
Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = categorie_par_id($id);

    if (!$categorie) {
        Flight::notFound();
        return;
    }

    $produits = produits_par_categorie($id);

    page('produits', [
        'titre' => $categorie['nom'],
        'produits' => $produits,
        'active' => (int) $id
    ]);
});

/* FICHE D'UN PRODUIT */
Flight::route('/produit/@id:[0-9]+', function ($id) {

    $produit = fiche_produit($id);

    if (!$produit) {
        Flight::notFound();
        return;
    }

    $autres = produits_similaires(
        $id,
        $produit['categorie_id'],
        3
    );

    page('fiche', [
        'titre' => $produit['nom'],
        'produit' => $produit,
        'autres' => $autres
    ]);
});

Flight::start();