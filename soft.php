<?php
  include("head.php");
?>
	<style>
    <!--
	#cuerpo_principal1 #imagen{
	background-image: url(imagenes/cont_dubella_soft.jpg);
	background-repeat: no-repeat;
	background-position: center bottom;
	position: relative;
	width: 834px;
	margin-top: 0;
	margin-right: auto;
	margin-bottom: 0;
	margin-left: auto;
	height: 340px;
	z-index: 1;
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
 
  <div id="imagen"></div> 
  <!--fin imagen -->
  
  <!--<div id="_txt1">Tela Percale de 180 hilos</div>
  <div id="_txt3">Fibra poliéster hueca hiper-siliconada, tratada con cardas especiales, cardada y peinada, obteniendo suavidad, mullidez y máxima duración.</div>
<div id="_txt2">Mucho más Suave 0,700 kg.</div>-->
</div> 
  <!--termina div contenedor -->
 <div class="cont_cont_info">
 <div class="cont_info1">
    <div class="iconos"><img src="imagenes/cordones.png" alt="fibra suamir"/></div>
 	<div class="titulo_cont_info">Cordones de Seguridad</div>
    <div class="text_cont_info">Los cordones otorgan elegancia a las costuras de seguridad.</div>
 </div>
 <div class="cont_info2">
   <div class="iconos"><img src="imagenes/lupa-fibra-poliester-conjgate-cardada.png" alt="fibra suamir"/></div>
   <div class="titulo_cont_info">Fibras Poliéster hueca</div>
   <div class="text_cont_info">Cardada y peinada con cardas especiales, obteniendo suavidad, mullidez y máxima duración. </div>
 </div>
 <div class="cont_info3">
 	<div class="iconos_dubella"><img src="imagenes/0-800kg.png" alt="0.800 kg"/></div>
    <div class="titulo_cont_info">Máxima<span class="-text_amarillo"></span> Duración</div>
 	<div class="text_cont_info">Resistente y Durable 0,800 kg.</div>
 </div>   
 </div><!--termina cont_cont_info -->
</div> <!--termina cuerpo principal1 -->
<div id="sombra-cuerpo"></div>
<?php
    include("pie.php");
?>