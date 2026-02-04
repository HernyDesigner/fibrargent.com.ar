<?php
  include("head.php");
?>
    <style>
    <!--
    #cuerpo_principal1 #imagen{
	background-image: url(imagenes/cont_suamir1.jpg);
	background-repeat: no-repeat;
	background-position: center bottom;
	position: relative;
	width: 794px;
	margin-top: 0;
	margin-right: auto;
	margin-bottom: 0;
	margin-left: auto;
	height: 300px;
	padding: 20px;
    }
#mercosur {
    width: 350px;
    float: left;
    height: 90px;
    padding-top: 25px;
    padding-bottom: 155px;
    font-family: Arial, Helvetica, sans-serif;
    color: #FFFFFF;
    font-size: 0.8em;
    font-style: italic;
    text-align: center;
}
#items_inf {
    font-family: Arial, Helvetica, sans-serif;
    color: #FFFFFF;
    font-size: 10px;
    font-weight: bold;
    text-align: center;
    height: 15px;
    float: left;
    width: 330px;
    text-transform: uppercase;
    padding: 10px;
}

        -->
    </style>
</head>


<body>
<?php include_once("analyticstracking.php") ?>
<div id="cuerpo_principal1">
<?php
include("head_menu.php");
?>

 <div id="contenedor">
  
  <div id="imagen">
  <div class="txt_suamir">
          <p>Las almohadas <span class="suamir_txt">SUAMIR</span> est&aacute;n rellenas con espuma de poliuretano <strong>Hipersoft de alta densidad de 26 kg/m3</strong>, y una manta de fibra poliester siliconada, las cuales confieren máxima <strong>RESISTENCIA</strong> y <strong>CONFORT</strong>.</p>
      </div>
  <div class="txt_suamir">
          <p>Sus fibras son cardadas y peinadas con "cardas" especiales que tratan delicadamente fibra por fibra, confiriendo m&aacute;xima resiliencia y durabilidad, y  a la vez mayor suavidad y mullidez.</p>
    </div>
    <div id="mercosur">Es la Unica en el <strong>MERCOSUR</strong> que ofrece<br/><strong> 5 A&Ntilde;OS de GARANTIA TOTAL</strong><br/>
     por su calidad, gracias a sus n&uacute;cleos de espuma de poliuretano.</div>
    <div class="text_el_cardado">EL CARDADO DE LAS FIBRAS HACE LA DIFERENCIA</div>
     <div id="items_inf">Hipoalergenicas &#8226; Inalterables &#8226; Indeformables <br/>&#8226; No se aplastan</div>
    
  </div> <!--fin imagen -->
  
</div> 
  <!--termina div contenedor -->
 <div class="cont_cont_info">
 <div class="cont_info1">
  <div class="pict_dubella"><a href="suamir_esencia.php" title="Esencia"><img src="imagenes/icono_esencia.png" alt="Esencia" border="0"/></a></div>
     <div class="titulo_cont_info">Esencia</div>
    <div class="text_cont_info">Suav&iacute;sima y Resistente</div>
 </div>
 <div class="cont_info2">
   <div class="pict_dubella"><a href="suamir_massage.php" title="Massage"><img src="imagenes/icono_esencia.png" alt="Massage" border="0"/></a></div>
   <div class="titulo_cont_info">Massage</div>
   <div class="text_cont_info">La almohada que reacomoda tus cervicales.</div>
 </div>
 <div class="cont_info3">
    <div class="pict_dubella"><a href="suamir_hipersoft.php" title="Hipersoft"><img src="imagenes/icono_hipersoft_suamir.png" alt="Hipersoft" border="0"/></a></div>
    <div class="titulo_cont_info">Hipersoft</div>
     <div class="text_cont_info">La almohada mas resistente. Inalterable.</div>
 </div>   
 </div><!--termina cont_cont_info -->
</div> <!--termina cuerpo principal1 -->
<div id="sombra-cuerpo"></div>

<?php
    include("pie.php");
?>