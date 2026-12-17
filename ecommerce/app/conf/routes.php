<?php
Flight::route('/', function () {
 page('home', ['titre' => 'Accueil']);
});

Flight::route('/produits', function () {
 page('produits', ['titre' => 'Produits', 'produits' => tous_les_produits(), 'active' => null]);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
 page('produits', ['titre' => 'Produits', 'produits' => produits_par_categorie($id), 'active' => (int) $id]);
});

Flight::route('/produit/@id:[0-9]+', function ($id) {
 $produit = fiche_produit($id);
 if (!$produit) {
 Flight::notFound();
 return;
 }
 $autres = produits_similaires($id, $produit['categorie_id'], 3);
 page('fiche', ['titre' => $produit['nom'], 'produit' => $produit, 'autres' => $autres]);
});