<?php
    session_start();
    if(!isset($_SESSION["korisnik"]) || !$_SESSION["korisnik"]->admin) {
        header("Location: index.php");
    }
    include_once "header.php";
?>

<ul class="nav nav-tabs">
  <?php
    include_once "php/dohvatiNavigaciju.php";
    $q = dohvatiZaAdminPanel();
    foreach($q as $h):
  ?>
    <li class="nav-item">
    <a class="nav-link <?= (($_SERVER['PHP_SELF'] == SERVER.$h->hrefLinka) ? 'active' : '');?>" href="<?=$h->hrefLinka?>"><?=$h->nazivLinka?></a>
    </li>
  <?php endforeach; ?>
</ul>

<div class="alert alert-primary" role="alert">
  Dobrodošli u admin panel, izaberite jednu od ponuđenih kategorija!
</div>


<?php
    include_once "footer.php";
?>