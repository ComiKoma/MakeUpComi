<?php
    session_start();
    if(!isset($_SESSION["korisnik"]) || !$_SESSION["korisnik"]->admin) {
        header("Location: index.php");
    }
    include "php/slike.php";
    if(isset($_POST["dodajSliku"])) {
    $target_dir = "img/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    // Check if image file is a actual image or fake image
    @$check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check !== false) {
      if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        $slika = kreirajSliku($target_file, $_POST['alt']);
        if($slika) {
          header("Location: adminslike.php");
        } else {
          echo "Upload fail";
        }
      } else {
          echo "Sorry, there was an error uploading your file.";
      }
    } else {
        echo "File is not an image.";
        $uploadOk = 0;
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

<button type="button" class="btn btn-outline-secondary" data-toggle="modal" data-target="#slikeModal">Dodaj Sliku</button>
<table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Preview</th>
      <th scope="col">src</th>
      <th scope="col">alt</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
    <?php
        $slike = dohvatiSveSlike();
        foreach($slike as $slika):
    ?>
    <tr>
      <th scope="row"><?= $slika->id; ?></th>
      <td><img style="max-width:100px;" src="<?= $slika->href; ?>" alt="<?= $slika->alt; ?>" class="img-thumbnail img-fluid"></td>
      <td><?= $slika->href; ?></td>
      <td><?= $slika->alt; ?></td>
      <td><a href="php/deleteslika.php?id=<?= $slika->id; ?>"><button type="button" class="btn btn-danger">Remove</button></a></td>
    </tr>
    <?php
        endforeach;
    ?>
  </tbody>
</table>

<div class="modal fade" id="slikeModal" tabindex="-1" role="dialog" aria-labelledby="registerModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div style="background-color:black;" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Dodaj sliku</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" enctype="multipart/form-data">
        <div class="form-group">
            <label for="exampleInputPassword1">Slika</label>
            <input name="fileToUpload" type="file" class="form-control" id="exampleInputPassword1" placeholder="Ime">
        </div>
        <div class="form-group">
            <label for="exampleInputPassword1">ALT</label>
            <input name="alt" type="text" class="form-control" id="exampleInputPassword1" placeholder="Alt">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Close</button>
        <button type="submit" name="dodajSliku" class="btn btn-primary">Dodaj sliku</button>
      </div>
      </form>
    </div>
  </div>
</div>


<?php
    include_once "footer.php";
?>