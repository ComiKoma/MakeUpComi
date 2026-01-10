<?php
    session_start();
    include_once "header.php";
    include "php/ankete.php";

    if(isset($_POST['odgovor'])) {
        if(isset($_SESSION['korisnik'])) {
            $odgovor = odgovoriNaAnketu($_POST['anketa'], $_POST['opcija'], $_SESSION['korisnik']->id);
            if($odgovor) {
                header("Location: ankete.php");
            } else {
                echo "Imate pravo samo 1 put da glasate!";
            }
        } else {
            echo "Morate biti registrovani da bi glasali!";
        }
    }

?>

<div class="container">
    <div class="row">
        <?php
        $ankete = dohvatiSveAnkete();
        foreach($ankete as $anketa):
        ?>
        <div class="col-xs-12 col-md-6">
            <div class="card" style="width: 18rem;">
                    <div class="card-body">
                    <h5 class="card-title"><?= $anketa->pitanje; ?></h5>
                        <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                            <div class="form-group">
                                <input type="hidden" name="anketa" value="<?= $anketa->id ?>">
                                <label for="exampleInputPassword1">Izaberi</label>
                                <select name="opcija" class="form-control">
                                    <?php
                                        $opcije = dohvatiSveOpcije($anketa->id);
                                        if($opcije > 0):
                                        foreach($opcije as $opcija):
                                    ?>
                                    <option value="<?= $opcija->id; ?>"><?= $opcija->naziv; ?></option>
                                    <?php
                                        endforeach;
                                    ?>
                                </select>
                            </div>
                            <button name="odgovor" type="submit" class="btn btn-outline-secondary">Odgovori</button>
                        </form>
                        <?php
                            foreach($opcije as $opcija):
                        ?>
                            <label><?= $opcija->naziv; ?>: <?= $opcija->count; ?></label><br />
                        <?php
                            endforeach;
                        endif;
                        ?>
                </div>
            </div>
        </div>
        <?php
            endforeach;
        ?>
    </div>
</div>

<?php
    include_once "footer.php";
?>