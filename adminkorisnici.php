<?php
  session_start();
    include "php/korisnici.php";
    if(!isset($_SESSION["korisnik"]) || !$_SESSION["korisnik"]->admin) {
        header("Location: index.php");
    }

    if(isset($_POST['dodajKorisnika'])) {
        $admin;
        if(@$_POST['admincheckNovi'] == '1') {
            $admin = 1;
        } else {
            $admin = 0;
        }
        $kreiraj = kreirajKorisnika($_POST['email'], $_POST['password'], $admin, $_POST['ime'], $_POST['prezime']);
        if($kreiraj['success']) {
            header("Location: adminkorisnici.php");
        } else {
            echo "Kreiranje korisnika neuspešno.";
        }
    }

    if(isset($_POST['updateKorisnika'])) {
        $admin;
        if($_POST['admincheckStari'] == '1') {
            $admin = 1;
        } else {
            $admin = 0;
        }
        $kreiraj = updateKorisnika($_POST['id'], $_POST['email'],$_POST['ime'], $admin,  $_POST['prezime']);
        if($kreiraj['success']) {
            if($_POST['password']) {
                $changedPassword = changePassword($_POST['id'], $_POST['password']);
                if($changedPassword['success']) {
                  header("Location: adminkorisnici.php");
                } else {
                  echo $changedPassword['message'];
                }
            } else {
              header("Location: adminkorisnici.php");
            }
            
        } else {
            echo $kreiraj['message'];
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

<?php
    $korisnici = dohvatiSveKorisnike();
    if(!$korisnici) {
       $korisnici = [];
    }
?>
<button type="button" class="btn btn-outline-secondary" data-toggle="modal" data-target="#registerModal">Dodaj Korisnika</button>
<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Email</th>
      <th scope="col">Ime</th>
      <th scope="col">Prezime</th>
      <th scope="col">Admin</th>
      <th scope="col">Edit</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
    <?php
        foreach($korisnici as $korisnik):
    ?>
    <tr>
      <th scope="row"><?= $korisnik->id; ?></th>
      <td><?= $korisnik->email; ?></td>
      <td><?= $korisnik->ime; ?></td>
      <td><?= $korisnik->prezime; ?></td>
      <td><?= $korisnik->admin; ?></td>
      <td><button data-toggle="modal" data-target="#editmodal<?= $korisnik->id; ?>" type="button" class="btn btn-success">Edit</button></td>
      <td><a href="php/deletekorisnik.php?id=<?= $korisnik->id; ?>"><button type="button" class="btn btn-danger">Remove</button></a></td>
    </tr>
    <?php
        endforeach;
    ?>
  </tbody>
</table>

<?php
    foreach($korisnici as $korisnik):
?>
    <div class="modal fade" id="editmodal<?=$korisnik->id;?>" tabindex="-1" role="dialog" aria-labelledby="editModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div style="background-color:black;" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Dodaj korisnika</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
      <div class="form-group">
            <input name="id" type="hidden" value="<?= $korisnik->id ?>">
        </div>  
      <div class="form-group">
            <label for="exampleInputEmail1">Email adresa</label>
            <input type="email" class="form-control" id="mailInput1" name="email" aria-describedby="emailHelp" value="<?= $korisnik->email;?>">
            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
            
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Password</label>
            <input name="password" type="password" class="form-control" id="passwordInput1" placeholder="Password">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Ime</label>
            <input name="ime" type="text" class="form-control" id="exampleInputPassword1" value="<?= $korisnik->ime; ?>">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Prezime</label>
            <input name="prezime" type="text" class="form-control" id="exampleInputPassword1" value="<?= $korisnik->prezime; ?>">
        </div>
        <div class="form-group form-check">
            <input <?php  if($korisnik->admin){echo "checked";}?> name="admincheckStari" value=1 type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Admin</label>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="updateKorisnika" class="btn btn-primary">Update korisnika</button>
      </div>
      </form>
    </div>
  </div>
</div>

<?php
    endforeach;
?>


<div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div style="background-color:black;" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Dodaj korisnika</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <div class="form-group">
            <label for="exampleInputEmail1">Email adresa</label>
            <input type="email" class="form-control" id="mailInput" name="email" aria-describedby="emailHelp" placeholder="Enter email">
            <label id="mailGreska">
            <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Password</label>
            <input name="password" type="password" class="form-control" id="passwordInput" placeholder="Password">
            <label id="passwordGreska">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Ime</label>
            <input name="ime" type="text" class="form-control" id="exampleInputPassword1" placeholder="Ime">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">Prezime</label>
            <input name="prezime" type="text" class="form-control" id="exampleInputPassword1" placeholder="Prezime">
        </div>
        <div class="form-group form-check">
            <input name="admincheckNovi" value=1 type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Admin</label>
        </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="dodajKorisnika" class="btn btn-primary">Dodaj korisnika</button>
      </div>
      </form>
    </div>
  </div>
</div>


<?php
    include_once "footer.php";
?>