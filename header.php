<?php
include_once "php/dohvatiNavigaciju.php";
include "php/conn.php";
define('SERVER', "/Web programiranje PHP 1/");
?>
<!DOCTYPE html>
<html lang="sr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            Make up COMI - šminkica za svaku damu
        </title>
		<meta name="author" content="Milica Pavlović"/>
        <meta name="keywords" content="make, makeup, makeupcomi, comi, makeupCOMI, damu, naše, pogledajte, prilike, proizvode, svaku, sminkanje, šminkanje, šminkica, Šminka, proizvodi, cena proizvodi, proizvod, puder, paleta, senki, konture, konturisanje, cetkice,cetke, četke, četkice, bredovi, huda,too faced, cala, makeup revolution, dodaj u korpu, sortiraj, kategorije, kategoriji, korpu, korpa">
        <meta name="description" content="Make up COMI - Šminkica za svaku damu">
        <link rel="shortcut icon" href="img/logo/logo.png">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
        <script src="https://use.fontawesome.com/releases/v5.0.8/js/all.js"></script>
        <link href="css/style.css" type="text/css" rel="stylesheet"/>
    </head>
    <body>

<!-- Navigation -->
        <nav class="navbar navbar-expand-md navbar-inverse sticky-top">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php"><img class="img-fluid" src="img/logo/logo.jpg" id="logoSlika" alt="logoSlika"/></a>
                <button class="navbar-toggler navbar-dark" type="button" data-toggle="collapse" data-target="#navbarResponsive">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ml-auto" id="glavnaNavigacija">
                    <?php
                        $q = dohvatiZaHeader();
                        foreach($q as $h):
                    ?>
                        <li class="nav-item">
                            <a class="nav-link <?= (($_SERVER['PHP_SELF'] == SERVER.$h->hrefLinka) ? 'active' : '');?>" href="<?=$h->hrefLinka?>"><?=$h->nazivLinka?></a>
                        </li>
                    <?php
                        endforeach;
                    ?>
                        <?php if(!isset($_SESSION["korisnik"])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($_SERVER['PHP_SELF'] == SERVER.'registracija.php' ? 'active' : ''); ?>" href="registracija.php">Registracija</a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link <?= ($_SERVER['PHP_SELF'] == SERVER.'prijava.php' ? 'active' : ''); ?>" href="prijava.php">Prijava</a>
                        </li>
                        <?php endif; ?>

                        <?php if(isset($_SESSION["korisnik"]) && $_SESSION["korisnik"]->admin): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= ($_SERVER['PHP_SELF'] == SERVER.'admin.php' ? 'active' : ''); ?>" href="admin.php">Admin</a>
                        </li>
                        <?php endif; ?>

                        <?php if(isset($_SESSION["korisnik"])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="odjava.php">Odjava</a>
                        </li>
                        <?php endif; ?>

                    </ul>
                </div>
            </div>
        </nav>