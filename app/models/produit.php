<?php

function tous_les_produits()
{
    $sql = "SELECT produit.*, categorie.nom AS categorie_nom
            FROM produit
            JOIN categorie ON produit.categorie_id = categorie.id
            ORDER BY produit.id ASC";

    $stmt = Flight::db()->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

function produits_par_categorie($idCategorie)
{
    $sql = "SELECT produit.*, categorie.nom AS categorie_nom
            FROM produit
            JOIN categorie ON produit.categorie_id = categorie.id
            WHERE produit.categorie_id = ?
            ORDER BY produit.id ASC";

    $stmt = Flight::db()->prepare($sql);
    $stmt->execute([$idCategorie]);

    return $stmt->fetchAll();
}

function fiche_produit($id)
{
    $sql = "SELECT produit.*, categorie.nom AS categorie_nom
            FROM produit
            JOIN categorie ON produit.categorie_id = categorie.id
            WHERE produit.id = ?";

    $stmt = Flight::db()->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch();
}

function produits_similaires($id, $categorieId, $limite)
{
    $sql = "SELECT * FROM produit
            WHERE id != ?
            ORDER BY (categorie_id = ?) DESC, id DESC
            LIMIT ?";

    $stmt = Flight::db()->prepare($sql);
    $stmt->execute([$id, $categorieId, $limite]);

    return $stmt->fetchAll();
}
