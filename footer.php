<?php
include_once "php/dohvatiNavigaciju.php";

?>
<footer>
    <div class="container-fluid padding">
    <div class="row text-center" id="footerJS">
    <?php
        $q = dohvatiZaFooter();
        foreach($q as $f):
    ?>
        <div class="col-md-3">
                <hr class="light">
                <h5><a class="nav-link" href="<?=$f->hrefLinka?>"><?=$f->nazivLinka?></a></h5>
                <hr class="light">
        </div>
    <?php endforeach; ?>
        <div class="col-12">
            <hr class="light">
            <h5>&copy www.comimakeup.com</h5>
        </div>
    </div>
    </div>
    <div id="skrolGore"><i class="fa fa-angle-double-up"></i></div>
</footer>  
<script src="script/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="script/main.js"></script>
<script type="text/javascript" src="script/jq.js"></script>
</body>
</html>