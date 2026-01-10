window.onload = function(){
/********************************************NAVIGACIJA***************************************************/

/*popuniNavigaciju();
function popuniNavigaciju(){
    var glavnaNavigacija=[{"Naziv":"Početna","href":"index.php"},{"Naziv":"Proizvodi","href":"proizvodi.php"},{"Naziv":"Korpa","href":"korpa.php"},{"Naziv":"Registracija","href":"registracija.php"},{"Naziv":"Prijava","href":"prijava.php"}];
    ispis="";
    for(let i of glavnaNavigacija){
        
        ispis+=`
            <li class="nav-item">
                <a class="nav-link`
                url=window.location.href;
                if(url.indexOf(i.href)!= -1){
                    ispis+=` active`;
                }
                ispis+=`" href="${i.href}">${i.Naziv}</a>
            </li>
        `;
    };
    if(url.indexOf("proizvodi.php")!= -1){ispis+=`<li><input type="text" id="search" class="form-control" placeholder="Pretražite proizvode..."/></li>`;}

    document.getElementById("glavnaNavigacija").innerHTML=ispis;
}

/***********************************************FUTER******************************************************/

/*popuniFuter();
function popuniFuter(){
    var futer=[{"Naziv":"Početna","href":"index.php"},{"Naziv":"SiteMap","href":"sitemap.xml"},{"Naziv":"Dokumentacija","href":"dokumentacija.pdf"},{"Naziv":"O autoru","href":"autor.php"}];
    ispis="";
    for(i of futer){
    ispis+=`    
        <div class="col-md-3">
            <hr class="light">
            <h5><a class="nav-link" href="${i.href}">${i.Naziv}</a></h5>
            <hr class="light"> 
        </div>
    `;
    }
    ispis+=`<div class="col-12">
        <hr class="light">
        <h5>&copy www.comimakeup.com</h5>
        </div>`
    document.getElementById("footerJS").innerHTML=ispis;
}

/************************************** ONLOAD F-JE PO STRANI ****************************************/
    url=window.location.href;

    if(url.indexOf("proizvodi.php")!= -1){
        $.ajax({
            url : "data/proizvodi.json",
            success : function(data) {
                //dohvatiProizvode(data);
            }
        })
        //document.getElementById("search").addEventListener("keyup", filtriranjePostova);
        $(".sort-element").click(onSortProducts);
        dohvatiKategorije();
        document.querySelector("#kategorijeSort").addEventListener("change", filtrirajKategorije);
        
    }
    // if(url.indexOf("prijava.php")!= -1){
    //     document.getElementById("mail").focus();
    //     document.getElementById("posalji").addEventListener("click", provera);
    // }
    // if(url.indexOf("registracija.php")!= -1){
    //     document.getElementById("imePrezime").focus();
    //     document.getElementById("posalji").addEventListener("click", provera);
    // }
    if(url.indexOf("korpa.php")!= -1){
            let proizvodi = proizvodiIzKorpe();

            if(!proizvodi)
                praznaKorpa();
            else
                sadrzajKorpe();

    }



}
    

/********************************************* PROIZVODI ************************************************/  

/*sortiranje*/

function onSortProducts(e){
    e.preventDefault();

    let sortBy = $(this).data('sortby');
    let order = $(this).data('order');
    rememberSort(sortBy, order);

    ajaxProducts(function(proizvodi){
        sortProducts(proizvodi, sortBy, order);
        dohvatiProizvode(proizvodi);
    });
}
function ajaxProducts(callbackSuccess){
    $.ajax({
        url: "data/proizvodi.json",
        method: "GET",
        success: callbackSuccess
    });
}

function sortFilterByRemembered(products){
    if(!isEmptyStorage()){
        let selection = getStorage();
        if(!isEmptyStorage()){
            sortProducts(products, selection.sortBy, selection.order);
        }
    }
}

function sortProducts(products, sortBy, order) {
    products.sort(function(a,b){
        let valueA = (sortBy=='cena.iznos')? a.cena.iznos : a.naziv;
        let valueB = (sortBy=='cena.iznos')? b.cena.iznos : b.naziv;
        if(valueA > valueB)
            return order=='asc' ? 1 : -1;
        else if(valueA < valueB)
            return order=='asc' ? -1 : 1;
        else 
            return 0;
    });
}

function rememberSort(sortBy, order){
    setStorage({ sortBy: sortBy, order: order});
}
function getStorage(){
    return JSON.parse(localStorage.getItem('sort'));
}
function setStorage(value){
    return localStorage.setItem('sort', JSON.stringify(value));
}
function isEmptyStorage(){
    return localStorage.getItem('sort') === null;
}
/*filtriranje po kategorijama*/
/*function dohvatiKategorije(){
    $.ajax({
        url: "data/kategorije.json",
        success: function(data){
            let ispisKategorije = `<select id="sortiraj"><option value='0'>Izaberite kategoriju</option>`;

            data.forEach( k => {
                ispisKategorije += `<option value="${ k.id }">${k.nazivKat}</option>`;
            });

            ispisKategorije += "</select>";

            document.querySelector("#kategorijeSort").innerHTML = ispisKategorije;
        }
    })
    
}*/

function filtrirajKategorije(){
    let izabranaKat = document.querySelector("#sortiraj").options[document.querySelector("#sortiraj").selectedIndex].value;
    $.ajax({
        url: "data/proizvodi.json",
        success: function(proizvodi){
            let filtriraneKategorije = [];
            if(izabranaKat != '0'){
                filtriraneKategorije = proizvodi.filter(x => x.kategorija == izabranaKat);
            }
            else {
                filtriraneKategorije = proizvodi;
            }
            prikazi(filtriraneKategorije);
        }
    })
    
}

function prikazi(filtriraneKategorije){
    let ispisProizvodi = "";
    filtriraneKategorije.forEach( proizvod => {
        ispisProizvodi += `
        <div class="col-md-4 proizvod-men mt-5">
            <div class="men-pro-item simpleCart_shelfItem">
                <div class="men-thumb-item text-center">
                    <img src="${proizvod.slika}" class='img-fluid slikaProizvod' alt="${proizvod.naziv}">
                </div>
                <div class="item-info-proizvod text-center mt-4">
                    <h4 class="pt-1">
                        <a href="#">${proizvod.naziv}</a>
                    </h4>
                    <div class="info-proizvod-price my-2">
                        <span class="item_price">${proizvod.cena.iznos}.00</span>
                    </div>
                    <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                        <input type="button" data-id=${proizvod.id} value="Dodaj u korpu" class="btn btn-outline-secondary dodajUKorpu" />
                    </div>
                </div>
            </div>
        </div>
    `
    })
    document.querySelector("#proizvodi").innerHTML = ispisProizvodi;
    bindCartEvents();
}

/*prikaz*/
/*
function dohvatiProizvode(data) {
        let proizvodiHtml = "";
        for(let proizvod of data) {
            proizvodiHtml += `
            <div class="col-md-4 proizvod-men mt-5">
                <div class="men-pro-item simpleCart_shelfItem">
                    <div class="men-thumb-item text-center">
                        <img src="${proizvod.slika}" class='img-fluid slikaProizvod' alt="${proizvod.naziv}">
                    </div>
                    <div class="item-info-proizvod text-center mt-4">
                        <h4 class="pt-1">
                            <a href="#">${proizvod.naziv}</a>
                        </h4>
                        <div class="info-proizvod-price my-2">
                            <span class="item_price">${proizvod.cena.iznos}.00</span>
                        </div>
                        <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                            <input type="button" data-id=${proizvod.id} value="Dodaj u korpu" class="btn btn-outline-secondary dodajUKorpu" />
                        </div>
                    </div>
                </div>
            </div>
        `;
        }
        ajaxProducts(
            function(proizvodi){
                sortFilterByRemembered(proizvodi);
            }
        );

        document.getElementById("proizvodi").innerHTML=proizvodiHtml;
    
        bindCartEvents();
    }
    

    /*funkcionalnosti slanja u localStorage*/

    function bindCartEvents() {
        $(".dodajUKorpu").click(dodajUKorpu);
    }
    
    function proizvodiIzKorpe() {
        return JSON.parse(localStorage.getItem("proizvodi"));
    }
    
    function dodajUKorpu() {
        let id = $(this).data("id");
    
        var proizvodi = proizvodiIzKorpe();
    
        if(proizvodi) {
            if(proizvodJeVecUKorpi()) {
                obnoviKolicinu();
            } else {
                dodajULocalStorage()
            }
        } else {
            prviPutULocalStorage();
        }

        function proizvodJeVecUKorpi() {
            return proizvodi.filter(p => p.id == id).length;
        }
    
        function dodajULocalStorage() {
            let proizvodi = proizvodiIzKorpe();
            proizvodi.push({
                id : id,
                quantity : 1
            });
            localStorage.setItem("proizvodi", JSON.stringify(proizvodi));
        }
    
        function obnoviKolicinu() {
            let proizvodi = proizvodiIzKorpe();
            for(let i in proizvodi)
            {
                if(proizvodi[i].id == id) {
                    proizvodi[i].quantity++;
                    break;
                }      
            }
    
            localStorage.setItem("proizvodi", JSON.stringify(proizvodi));
        }
    
        
    
        function prviPutULocalStorage() {
            let proizvodi = [];
            proizvodi[0] = {
                id : id,
                quantity : 1
            };
            localStorage.setItem("proizvodi", JSON.stringify(proizvodi));
        }
    }
    
    
    
    function isprazniKorpu() {
        localStorage.removeItem("proizvodi");
    }

    function filtriranjePostova() {
        const unosKorisnika = this.value;
        $.ajax({
          url: 'data/proizvodi.json',
          method: 'GET',
          dataType: 'json',
          success: function (postovi) {
            const filtriraniPostovi = postovi.filter(el => {
              if (el.naziv.toLowerCase().indexOf(unosKorisnika.toLowerCase()) !== -1) {
                return true;
              }
              if (el.brend.toLowerCase().indexOf(unosKorisnika.toLowerCase()) !== -1) {
                return true;
              }
            });
            ispisProizvoda(filtriraniPostovi);
          },
          error: function (err) {
            console.error(err);
          }
        });
      }
    
      function ispisProizvoda(data) {
        html = "";
        data.forEach(proizvod => {
            html += `
            <div class="col-md-4 proizvod-men mt-5">
                <div class="men-pro-item simpleCart_shelfItem">
                    <div class="men-thumb-item text-center">
                        <img src="${proizvod.slika}" class='img-fluid slikaProizvod' alt="${proizvod.naziv}">
                    </div>
                    <div class="item-info-proizvod text-center mt-4">
                        <h4 class="pt-1">
                            <a href="#">${proizvod.naziv}</a>
                        </h4>
                        <div class="info-proizvod-price my-2">
                            <span class="item_price">${proizvod.cena.iznos}.00</span>
                        </div>
                        <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                            <input type="button" data-id=${proizvod.id} value="Dodaj u korpu" class="btn btn-outline-secondary dodajUKorpu" />
                        </div>
                    </div>
                </div>
            </div>
            `;
          })

          document.getElementById("proizvodi").innerHTML = html;
        }
/********************************************* K O R P A **************************************************/
function sadrzajKorpe() {
    let proizvodi = proizvodiIzKorpe();

    $.ajax({
        url : "data/proizvodi.json",
        success : function(data) {
            data = data.filter(p => {
                for(let pro of proizvodi)
                {
                    if(p.id == pro.id) {
                        p.quantity = pro.quantity;
                        return true;
                    }
                        
                }
                return false;
            });
            if(data.length){
                korpa(data)
            }
            else{
                praznaKorpa()
            }
            
        }
    });

    
}

function korpa(proizvodi) {
    let html = `
    <div class="col-12 padding d-flex justify-content-center">
            <table id="tabelaKorpa" border>
				<thead>
					<tr class="invert">
						<th colspan="2">Proizvod</th>
                        <th>Količina</th>
						<th>Ukupno</th>
						<th>Ukloni</th>
					</tr>
				</thead>
                <tbody>
                <p class="ukupnaCena"></p>`;
                
    for(let p of proizvodi) {
        html += `<tr class="">
        <td class="">
            <a href="#">
                <img src="${p.slika}"alt="${p.naziv}" class=" slikaKorpaP">
            </a>
        </td>
        <td class="invert">${p.naziv}</br>${p.cena.iznos} din.</td>
        <td class="invert kolicinaTr">${p.quantity}</td>
        <td class="invert">${p.cena.iznos * p.quantity} din.</td>
        <td class="invert">
            <div class="">
                <div class="ukloni"><button onclick='izbaciIzKorpe(${p.id})' class="btn btn-outline-secondary smanjiBtn">x</button> </div>
            </div>
        </td>
    </tr>`;
    }

    html +=`    </tbody>
            </table></div>`;

    document.getElementById("sadrzajKorpe").innerHTML=html;
}

function praznaKorpa() {
    document.getElementById("sadrzajKorpe").innerHTML=`<div class="col-12 justify-content-center"><h1 id='emptyCartText'>Još uvek niste dodali nijedan proizvod u korpu.</h1></br><img id='emptyCart' src='img/empty_cart.png' alt='emptyCart'/>`;
}

function proizvodiIzKorpe() {
    return JSON.parse(localStorage.getItem("proizvodi"));
}



function izbaciIzKorpe(id) {
    let proizvodi = proizvodiIzKorpe();
    let filtered = proizvodi.filter(p => p.id != id);

    localStorage.setItem("proizvodi", JSON.stringify(filtered));

        sadrzajKorpe();
}

$("mailInput").change(function(){
    console.log("ALOO")
    proveriMail($("mailInput").val())
});

function proveriMail(email) {
    console.log("RADI")
    $.ajax({
        url: 'php/checkEmail.php?email='+email,
        method: 'GET',
        dataType: 'json',
        success: function () {
          $("mailGreska").innerHTML = 'Email je zauzet!';
        },
        error: function (err) {
          $("mailGreska").innerHTML = '';
        }
      });
}

/******************************************* Provera forme ************************************************/


/*function provera(){
    var imePrezime, mail, telefon, reImePrezime, reEmail, reTelefon, nizGreske, nizOK;

    imePrezime = document.getElementById("imePrezime");
    mail = document.getElementById("mail");
    telefon = document.getElementById("telefon");

    reImePrezime = /^[A-Z]{1}[a-z]+(\s[A-Z]{1}[a-z]+)+$/;
    reEmail = /^[a-z]+\.[a-z]+\.([1-9][0-9]{0,3})\.(1[0-8])\@gmail\.com$/;
    reTelefon = /^([+381]\0)6\d{8}$/;

    nizGreske = ["*Ime i prezime nisu u ispravnom formatu", "*Email nije u ispravnom formatu","*Broj telefona nije unet u ispravnom formatu"];
    nizOK = [];
    
    //provera imena i prezimena

    if(imePrezime.value==""){
        document.getElementById("imePrezime").setAttribute("class","greska");
        document.getElementById("imePrezimeGreska").innerHTML="<p class='ispisGreska'>*Morate popuniti ovo polje</p>";
    }
    else if(!reImePrezime.test(imePrezime.value)){
        document.getElementById("imePrezime").setAttribute("class","greska");
        document.getElementById("imePrezimeGreska").innerHTML="<p class='ispisGreska'>"+nizGreske[0]+"</p>";
    }
    else{
        nizOK.push(imePrezime.value);
    }

    //provera maila

    if(mail.value==""){
        document.getElementById("mail").setAttribute("class","greska");
        document.getElementById("mailGreska").innerHTML="<p class='ispisGreska'>*Morate popuniti ovo polje</p>";
    }
    else if(!reEmail.test(mail.value)){
        document.getElementById("mail").setAttribute("class","greska");
        document.getElementById("mailGreska").innerHTML="<p class='ispisGreska'>"+nizGreske[1]+"</p>";
    }
    else{
        nizOK.push(mail.value);
    }

}


var nekiObjekat = {
    ime: "Ime",
    prezime: "Prezime",
    godina: 123,
    gay: true,
    kakoSeZovem: function () {
        return `${this.ime} ${this.prezime}`;
    }
}

nekiObjekat.kakoSeZovem();
*/
