<?php

function liste_categories()
{
    $sql = "SELECT * FROM categorie ORDER BY id ASC";

    $stmt = Flight::db()->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

function categorie_par_id($id)
{
    $sql = "SELECT * FROM categorie WHERE id = ?";

    $stmt = Flight::db()->prepare($sql);
    $stmt->execute([$id]);

    return $stmt->fetch();
}