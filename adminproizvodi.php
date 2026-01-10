<?php
    session_start();
    include "php/proizvodi.php";
    if(!isset($_SESSION["korisnik"]) || !$_SESSION["korisnik"]->admin) {
        header("Location: index.php");
    }

    if(isset($_POST['dodajProizvod'])) {
      echo $_POST['naziv'];
      echo $_POST['cena'];
      echo $_POST['kategorija'];
      echo $_POST['slika'];
      $kreiraj = kreirajProizvod($_POST['naziv'], $_POST['slika'], $_POST['kategorija'],$_POST['cena']);
      if($kreiraj) {
          header("Location: adminproizvodi.php");
      } else {
          echo "Nije uspesno kreiran";
      }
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

<button type="button" class="btn btn-outline-secondary" data-toggle="modal" data-target="#proizvodModal">Dodaj Proizvod</button>
<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Preview</th>
      <th scope="col">Naziv</th>
      <th scope="col">Kategorija</th>
      <th scope="col">Cena</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
    <?php
        $proizvodi = dohvatiSveProizvode();
        foreach($proizvodi as $proizvod):
    ?>
    <tr>
      <th scope="row"><?= $proizvod->id; ?></th>
      <td><img style="max-width:100px;" src="<?= $proizvod->href; ?>" alt="<?= $proizvod->alt; ?>" class="img-thumbnail img-fluid"></td>
      <td><?= $proizvod->naziv; ?></td>
      <td><?= $proizvod->kategorija; ?></td>
      <td><?= $proizvod->cena; ?></td>
      <td><a href="php/deleteproizvod.php?id=<?= $proizvod->id; ?>"><button type="button" class="btn btn-danger">Remove</button></a></td>
    </tr>
    <?php
        endforeach;
    ?>
  </tbody>
</table>

<div class="modal fade" id="proizvodModal" tabindex="-1" role="dialog" aria-labelledby="registerModal" aria-hidden="true">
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
            <input name="naziv" type="text" class="form-control" id="exampleInputPassword1" placeholder="Naziv">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Cena</label>
            <input name="cena" type="text" class="form-control" id="exampleInputPassword1" placeholder="Cena">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Kategorija</label>
            <select class="form-control" name="kategorija">
              <?php
                $kategorije = dohvatiSveKategorije();
                foreach($kategorije as $kategorija):
              ?>
              <option value="<?= $kategorija->id; ?>"><?= $kategorija->naziv; ?></option>
              <?php
                endforeach;
              ?>
            </select>
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Slika</label>
            <select class="form-control" name="slika">
              <?php
                include "php/slike.php";
                $slike = dohvatiSveSlike();
                foreach($slike as $slika):
              ?>
              <option value="<?= $slika->id; ?>"><?= $slika->href; ?></option>
              <?php
                endforeach;
              ?>
            </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="dodajProizvod" class="btn btn-primary">Dodaj proizvod</button>
      </div>
      </form>
    </div>
  </div>
</div>


<?php
    include_once "footer.php";
?>