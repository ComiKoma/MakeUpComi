<?php
session_start();
    if(!isset($_SESSION["korisnik"]) || !$_SESSION["korisnik"]->admin) {
        header("Location: index.php");
    }
    include_once "header.php";
    include "php/proizvodi.php";
    if(isset($_POST['dodajKategoriju'])) {

      $kreiraj = kreirajKategoriju($_POST['naziv']);
      if($kreiraj['success']) {
          header("Location: adminkorisnici.php");
      } else {
          echo "Nije uspesno kreiran";
      }
  }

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

<button type="button" class="btn btn-outline-secondary" data-toggle="modal" data-target="#categoryModal">Dodaj Kategoriju</button>
<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Naziv</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
    <?php
        $kategorije = dohvatiSveKategorije();
        foreach($kategorije as $kategorija):
    ?>
    <tr>
      <th scope="row"><?= $kategorija->id; ?></th>
      <td><?= $kategorija->naziv; ?></td>
      <td><a href="php/deletekategorija.php?id=<?= $kategorija->id; ?>"><button type="button" class="btn btn-danger">Remove</button></a></td>
    </tr>
    <?php
        endforeach;
    ?>
  </tbody>
</table>

<div class="modal fade" id="categoryModal" tabindex="-1" role="dialog" aria-labelledby="registerModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div style="background-color:black;" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Dodaj kategoriju</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <div class="form-group">
            <label for="exampleInputPassword1">Naziv</label>
            <input name="naziv" type="text" class="form-control" id="exampleInputPassword1" placeholder="Ime">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="dodajKategoriju" class="btn btn-primary">Dodaj kategoriju</button>
      </div>
      </form>
    </div>
  </div>
</div>

<?php
    include_once "footer.php";
?>