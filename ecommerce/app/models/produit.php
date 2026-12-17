<?php
function tous_les_produits() {
 return Flight::db()->query('SELECT * FROM produit ORDER BY id')->fetchAll();
}

function produits_par_categorie($idCategorie) {
 $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id');
 $st->execute([$idCategorie]);
 return $st->fetchAll();
}

function derniers_produits($idCategorie, $limite) {
 $st = Flight::db()->prepare('SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
 $st->bindValue(1, $idCategorie, PDO::PARAM_INT);
 $st->bindValue(2, $limite, PDO::PARAM_INT);
 $st->execute();
 return $st->fetchAll();
}

function fiche_produit($id) {
 $st = Flight::db()->prepare('SELECT p.*, c.nom AS categorie_nom FROM produit p JOIN categorie c ON c.id = p.categorie_id WHERE p.id = ?');
 $st->execute([$id]);
 $produit = $st->fetch();
 if (!$produit) {
 return null;
 }
 return $produit;
}

function produits_similaires($id, $categorieId, $limite) {
 $st = Flight::db()->prepare('SELECT * FROM produit WHERE id != ? ORDER BY (categorie_id = ?) DESC, id DESC LIMIT ?');
 $st->bindValue(1, $id, PDO::PARAM_INT);
 $st->bindValue(2, $categorieId, PDO::PARAM_INT);
 $st->bindValue(3, $limite, PDO::PARAM_INT);
 $st->execute();
 return $st->fetchAll();
}