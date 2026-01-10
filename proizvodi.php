<?php 
session_start();
include_once "header.php";
//include_once "php/conn.php";
include_once "php/proizvodi.php";
include_once "php/paginacija.php";
?>
<!--- Products -->

    <div class="container padding">
        <div class="container-fluid">
            <div class="row">
                <div id="kategdorijeSort" class="btn-group dropdown d-flex justify-content-end col-12">
                    <select id="ddlSort">
                        <option value="0">Sve kategorije</option>
                        <?php 
                            $kat = dohvatiSveKategorije();
                            foreach($kat as $k):
                        ?>

                        <option  value="<?php echo $k->id; ?>"><?php echo $k->naziv; ?></option>

                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <div class="row text-center" id="proizvodi">

            <?php 
            $proizvodi = sviProizvodiISlike(0);

            foreach($proizvodi as $proizvod):
            ?>

            <div class="col-md-4 proizvod">
                <div class="men-pro-item simpleCart_shelfItem">
                    <div class="men-thumb-item text-center">
                        <img src="<?php echo $proizvod->href; ?>" class='img-fluid slikaProizvod' alt="<?php echo $proizvod->alt; ?>">
                    </div>
                    <div class="item-info-proizvod text-center mt-4">
                        <h4 class="pt-1">
                            <a href="#"><?php echo $proizvod->naziv; ?></a>
                        </h4>
                        <div class="info-proizvod-price my-2">
                            <span class="item_price"><?php echo $proizvod->cena; ?>.00</span>
                        </div>
                        <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                            <input type="button" data-id="<?php echo $proizvod->id; ?>" value="Dodaj u korpu" class="btn btn-outline-secondary dodajUKorpu" />
                        </div>
                    </div>
                </div>
            </div>

            <?php  endforeach; ?>

        </div>
    </div>
    <nav aria-label="...">
        <ul class="pagination justify-content-center"  id="pagination">
            <?php
                $brojProizvoda = dohvatiZaPaginaciju();
                for($i = 1; $i <= $brojProizvoda; $i++):
            ?>
                <li class="page-item">
                    <a class="page-link post-pagination" href="#" data-page="<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
    
<?php include_once "footer.php";
?>