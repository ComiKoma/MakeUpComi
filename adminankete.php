<?php
session_start();
    if(!isset($_SESSION["korisnik"]) || !$_SESSION["korisnik"]->admin) {
        header("Location: index.php");
    }
    include_once "header.php";
    include "php/ankete.php";

    if(isset($_POST['dodajAnketu'])) {
      echo $_POST['pitanje'];
      $anketa = dodajAnketu($_POST['pitanje']);
      if($anketa) {
        header("Location: adminankete.php");
      } else {
        echo "Anketa nije dodata!";
      }
    }

    if(isset($_POST['dodajOdgovor'])) {
      $odgovor = dodajOpciju($_POST['odgovor'], $_POST['anketaId']);
      if($odgovor) {
        echo "Odgovor je uspesno dodat!";
      } else {
        echo "Odgovor nije dodat!";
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

<button type="button" class="btn btn-outline-secondary" data-toggle="modal" data-target="#anketaModal">Dodaj Anketu</button>
<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Pitanje</th>
      <th scope="col">Dodaj Odgovor</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
    <?php
        $ankete1 = dohvatiSveAnkete();
        if($ankete1 > 0):
        $ankete = dohvatiSveAnkete();
        foreach($ankete as $anketa):
    ?>
    <tr>
      <th scope="row"><?= $anketa->id; ?></th>
      <td><?= $anketa->pitanje; ?></td>
      <td><button data-toggle="modal" data-target="#odgovorModal<?= $anketa->id?>" type="button" class="btn btn-success">Dodaj Odgovor</button></td>
      <td><a href="php/deleteanketa.php?id=<?= $anketa->id; ?>"><button type="button" class="btn btn-danger">Remove</button></a></td>
    </tr>
    <?php
        endforeach;
      endif;
    ?>
  </tbody>
</table>

<div class="modal fade" id="anketaModal" tabindex="-1" role="dialog" aria-labelledby="registerModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div style="background-color:black;" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Dodaj Anketu</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <div class="form-group">
            <label for="exampleInputPassword1">Pitanje</label>
            <input name="pitanje" type="text" class="form-control" id="exampleInputPassword1" placeholder="Pitanje">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="dodajAnketu" class="btn btn-primary">Dodaj Anketu</button>
      </div>
      </form>
    </div>
  </div>
</div>

<?php
      $ankete1 = dohvatiSveAnkete();
      if($ankete1 > 0):
      $ankete = dohvatiSveAnkete();
      foreach($ankete as $anketa):
?>
<div class="modal fade" id="odgovorModal<?=$anketa->id ?>" tabindex="-1" role="dialog" aria-labelledby="registerModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div style="background-color:black;" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Dodaj Odgovor</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <input type="hidden" name="anketaId" value="<?= $anketa->id?>">
        <div class="form-group">
            <label for="exampleInputPassword1">Pitanje</label>
            <input name="odgovor" type="text" class="form-control" id="exampleInputPassword1" placeholder="Odgovor">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="dodajOdgovor" class="btn btn-primary">Dodaj Odgovor</button>
      </div>
      </form>
    </div>
  </div>
</div>
<?php
endforeach;
endif;
?>

<?php
    include_once "footer.php";
?>