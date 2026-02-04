<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta name="google-site-verification" content="rjg2-hUyT-gH5IlmzHwzmZKuRyEF7TbiRPfVaPc4Erw" />
<meta name="description" content="Fábrica de almohadas, acolchados y sabanas de la más alta calidad, en Argentina. Almohadas artesanales de fibra poliester y espuma de poliuretano, cervicales, viscoelasticas, artesanales, mayor resistencia y confort"/>
<meta name="keywords" content="almohadas, acolchados, sabanas, fibrargent, fibrargent.com, cervicales, viscoelasticas, artesanales, fibra, poliester, espuma, poliuretano, espuma poliuretano, fibra poliester, Argentina"/>
<meta name="robots" content="all"/>
<meta name="rating" content="General"/>
<meta name="expires" content="never"/>
<meta name="language" content="spanish"/>
<meta name="charset" content="ISO-8859-1"/>
<meta name="distribution" content="Global"/>
<meta name="revisit-after" content="7 Days"/>
<meta name="copyright" content="FIBRARGENT S.A. ©2011 - All rights reserved"/>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Fibrargent</title>
<link href="styles.css" rel="stylesheet" type="text/css" />

	<script type="text/javascript" src="jquery.js"></script>
	<script type="text/javascript" src="menu.js"></script>	<!--perteneciente al menu arriba -->
    
	<script src="Scripts/AC_RunActiveContent.js" type="text/javascript"></script>
    
    
<!-- Let's do the animation -->
<script type="text/javascript">
	$(function() {
		// set opacity to nill on page load
		$("#menu1 span,#esencia span,#dubella span,#duvetina span,#cherie span,#contacto span,#borrar span,#enviar span,#prot_suamir span,#cherie_eternelle span,#cherie_naturelle span,#cherie_capullos span,#catalogo span,#sucursales span").css("opacity","0");
		// on mouse over
		$("#menu1 span,#esencia span,#dubella span,#duvetina span,#cherie span,#contacto span,#borrar span,#enviar span,#prot_suamir span,#cherie_eternelle span,#cherie_naturelle span,#cherie_capullos span,#catalogo span,#sucursales span").hover(function () {
			// animate opacity to full
			$(this).stop().animate({
				opacity: 1
			}, "slow");
		},
		// on mouse out
		function () {
			// animate opacity to nill
			$(this).stop().animate({
				opacity: 0
			}, "slow");
		});
	});
	
</script>
 

<script type=text/JavaScript> 

function vacio(cadena) 
{ // DECLARACION DE CONSTANTES 
var blanco = " \n\t" + String.fromCharCode(13); // blancos 
// DECLARACION DE VARIABLES 
var i; // indice en cadena 
var es_vacio; // cadena es vacio o no 
for(i = 0, es_vacio = true; (i < cadena.length) && es_vacio; i++) // INICIO 
es_vacio = blanco.indexOf(cadena.charAt(i)) != - 1; 
return(es_vacio); 
} 
function salta_alfanumerico(cadena, i, otros) 
{ // DECLARACION DE VARIABLES 
var j; // indice en cadena 
var car; // caracter de cadena 
var alfanum; // cadena[j] es alfanumerico u otros 
for(j = i, alfanum = true; (j < cadena.length) && alfanum; j++) // INICIO 
{ 
car = cadena.charAt(j); 
alfanum = alfanumerico(car) || (otros.indexOf(car) != -1); 
} 
if(!alfanum) // lee "alfanumX" 
j--; 
return(j); 
} 

/* dice si car es alfanumerico */ 
function alfanumerico(car) 
{ 
return(alfabetico(car) || numerico(car)); 
} 


/* dice si car es alfabetico */ 
function alfabetico(car) // DECLARACION DE CONSTANTES 
{ // caracteres alfabeticos 
var alfa = "ABCDEFGHIJKLMNOPQRSTUWXYZabcdefghijklmnopqrstuvxyz"; 
return(alfa.indexOf(car) != - 1); // INICIO 
} 


/* dice si car es numerico */ 
function numerico(car) 
{ // DECLARACION DE CONSTANTES 
var num = "0123456789"; // caracteres numericos 
return(num.indexOf(car) != - 1); // INICIO 
} 


function email(cadena, otros) 
{ // DECLARACION-INICIALIZACION VARIABLES 
var i, j; // indice en cadena 
var es_email = 0 < cadena.length; // cadena es email o no 
i = salta_alfanumerico(cadena, 0, otros); // INICIO 
if(es_email = 0 < i) // lee "alfanum*" 
if(es_email = (i < cadena.length)) 
if(es_email = cadena.charAt(i) == '@') // lee "alfanum@*" 
{ 
i++; 
j = salta_alfanumerico(cadena, i, otros); 
if(es_email = i < j) // lee "alfanum@alfanum*" 
if(es_email = j < cadena.length) 
if(es_email = cadena.charAt(j) == '\.') 
{ // lee "alfanum@alfanum.*" 
j++; 
i = salta_alfanumerico(cadena, j, otros); 
if(es_email = j < i) // lee "alfanum@alfanum.alfanum*" 
while(es_email && (i < cadena.length)) 
if(es_email = cadena.charAt(i) == '\.') 
{ 
i++; 
j = salta_alfanumerico(cadena, i, otros); 
if(es_email = i < j) // lee "alfanum@alfanum.alfanum[.alfanum]*" 
i = j; 
} 
} 
} 
return(es_email); 
} 


function validaCampos(form1){ 
if(vacio(form1.nombre.value)) 
alert("Nombre no puede estar vacío");	
//else if(vacio(form1.empresa.value)) 
//alert("Empresa no puede estar vacío"); 
//else if(vacio(form1.movil.value)) 
//alert("ciudad no puede estar vacío");
else if(vacio(form1.email.value)) 
alert("email de correo no puede estar vacio"); 
//else if(vacio(form1.como.value)) 
//alert("Como se entero de nosotros no puede estar vacío"); 
else if(vacio(form1.mensaje.value)) 
alert("Tu mensaje no puede estar vacío"); 

else 
form1.submit(); 
return(false); 
} 
function enviar() { 
//validaCampos(); 
document.getElementById("form1").submit(); 
} 

</script>
		
    <style>
    <!--


body {
	background-color: #020241;
	background-image: url(imagenes/fondo3.jpg);
	background-repeat: no-repeat;
	background-position: center top;
	}	
	#imagen{
    background-image: url(imagenes/contacto_form.jpg);
    background-repeat: no-repeat;
    background-position: center bottom;
    position: relative;
    width: 789px;
    margin-top: 0;
    margin-right: auto;
    margin-bottom: 0;
    margin-left: auto;
    height: 488px;
    z-index: 1;
    padding: 20px;
	/ padding: 5px;
    }
#cuerpo_principal_inicio {
	height: 528px;
	width: 1000px;
	background-repeat: no-repeat;
	margin: 0 auto;
	}
#contenedor_inicio{
	position: relative;
	width: 794px;
	height: 475px;
	z-index: 1;
	padding-bottom: 20px;
	margin: 0 auto;
	}
	

/*------------------------------------------------------------*/
/*------------------------------------------------------------*/

#cherie {
	width:248px;
	height:185px;
	list-style:none;
	margin:0;
	padding:0;
	float:left;
	margin-top: 13px;
	margin-left: -2px;
}

#cherie a {
background:url(imagenes/cherie.jpg) no-repeat scroll top left;
display:block;
height:185px;
position:relative;
}

#cherie a.home {
width:248px;
}

#cherie a span {
background:url(imagenes/cherie.jpg) no-repeat scroll bottom left;
display:block;
position:absolute;
top:0;
left:0;
height:100%;
width:100%;
z-index:100;
}

#cherie a.home span {
background-position:0px -185px;
}

#cherie a span:hover {
cursor:pointer;
}

#formulario{
	width: 300px;
	height: 230px;
	padding-left: 380px;
	/	padding-left: 42px;
	padding-top: 178px;
	/	padding-top: 168px;
	padding-right: 50px;
	}
.campo {
	height: 25px;
	width: 210px;
	margin: 6px;
	float: right;
	background-color: transparent;
	border: none;
	outline: 0;
}
.area {
	height: 90px;
	/ height: 72px;
	width: 210px;
	float: right;
	margin: 5px;
	/	margin-bottom: 17px;
	border: none;
	outline: 0;
	background-color: transparent;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 12px;
}
.campos {
	float: left;
	height: 25px;
	width: 60px;
	color: #FFFFFF;
	margin: 5px;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 12px;
}
#enviar	{
	float:left;
	width:65px;
	height:21px;
	border:none;
	background-image:url(imagenes/enviar.jpg);
	outline:0px;
	display:block;
	text-indent:-9999px;
	background-color:transparent;
	margin-top: 0px;
	margin-right: 20px;
	margin-bottom: 0px;
	margin-left: 20px;
	}
#enviar:hover	{
	background:url(imagenes/enviar.jpg) no-repeat 0 -21px;
	background-color:transparent;
	}
#borrar	{
	float:left;
	width:65px;
	height:21px;
	border:none;
	background-image:url(imagenes/borrar.jpg);
	outline:0px;
	display:block;
	text-indent:-9999px;
	background-color:transparent;
	}
#borrar:hover	{
	background:url(imagenes/borrar.jpg) no-repeat 0 -21px;
	background-color:transparent;
	}

#botones {
	height: 42px;
	width: 215px;
	padding: 0 0 0 85px;
	float: left;
}
#mensaje {
	height: 20px;
	width: 250px;
	color: #FFFFFF;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 12px;
	float: left;
	text-align: right;
	padding-left: 20px;
}
-->
	</style>

</head>


<body>

<div id="cuerpo_principal_inicio">

<div id="menu1">
    <a href="index.html" class="home" title="Inicio"><span></span></a></div>

<div id="menu">
  <ul class="menu">
           
        <li><a href="suamir.html" class="parent"><span>Suamir</span></a>
               <div><ul>
                   <li><a href="suamir_esencia.html"><span>Esencia</span></a>
                      <!-- <div><ul><li><a href="#"><span>level 3</span></a></li></ul></div>--></li>
                   <li><a href="suamir_massage.html"><span>Massage</span></a></li>
                   <li><a href="suamir_hipersoft.html"><span>Hipersoft</span></a></li>
               </ul></div>
           </li>
         
         <li><a href="dubella.html" class="parent"><span>Dubella</span></a>
                 <div><ul>
                     <li><a href="soft.html"><span>Soft</span></a></li>
                    <li><a href="hipersoft.html"><span>Hipersoft</span></a></li>
                    <li><a href="matelasse.html"><span>Matelasse</span></a></li>
                </ul></div>
         </li>
           
           <li><a href="cherie.html" class="parent"><span>Cherie</span></a>
<div><ul>
                    <li><a href="eternelle.html"><span>Eternelle</span></a></li>
                    <li><a href="naturelle.html"><span>Naturelle</span></a></li>
                    <li><a href="capullos.html"><span>Capullos</span></a></li>
                    </ul></div>
           </li>      
           
         <li><a href="duvetina.html"><span>Duvetina</span></a></li>
         <li><a href="prot_suamir.html"><span>Protector Suamir</span></a></li>
       </ul>
  </div>


  <div id="contenedor">
  <div id="imagen">
  <div style="font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#FFFFFF;width:240px; height:200px; float:left; padding-top:180px; padding-left:100px; /padding-left:90px; padding-right:10px;line-height: 16px;">Ante cualquier consulta puede enviarnos un email a <a href="mailto:info@fibrargent.com.ar">info@fibrargent.com.ar</a> o completar el siguiente formulario:</div>
  <div id="formulario">
  <form id="form1" name="form1" method="post" onSubmit="return validaCampos(this)">
  <label for="nombre" class="campos">Nombre:</label>		<input type="text" name="nombre" id="nombre" class="campo"/><br/>
  <label for="email" class="campos">Email:</label>		<input type="text" name="email" id="email" class="campo"/><br/>
  <label for="mensaje" class="campos">Mensaje:</label>	<textarea name="mensaje" scroll="no" class="area"/></textarea><br/>
   
   <div id="botones">
   <label for="enviar"></label><input type="submit" id="enviar" name="enviar" value=""/><span><a href=""></a></span>
   
   <label for="borrar"></label><input type="reset" id="borrar" name="borrar" value=""/><span><a href=""></a></span></div>
   
   </form>
   
 <?php
$msg = "";
if(isset($_POST['nombre'])){
$nombre = $_POST['nombre'];
$mail = $_POST['email'];
$header = 'From: ' . $mail . " \r\n";
$header .= "X-Mailer: PHP/" . phpversion() . " \r\n";
$header .= "Mime-Version: 1.0 \r\n";
$header .= "Content-Type: text/plain";
$mensaje = "Este mensaje fue enviado por " . $nombre . " \r\n";
//$mensaje .= "Su teléfono es: " . $telefono . " \r\n";
$mensaje .= "Su e-mail es: " . $mail . " \r\n";
$mensaje .= "Mensaje: " . $_POST['mensaje'] . " \r\n";
$mensaje .= "Enviado el " . date('d/m/Y', time());

$para = "no-reply@c1901176.ferozo.com, hernansgodoy@hotmail.com, info@fibrargent.com.ar, jorgefronco@gmail.com, hernansgodoy@gmail.com";
$asunto = 'Mensaje desde la Web';
mail($para, $asunto, utf8_decode($mensaje),$header);
$msg = "Mensaje enviado correctamente";
}
?>
<div id="mensaje"><?php if(isset($msg)) echo $msg; ?></div>

  </div><!--termina formulario -->
  </div>
  </div>
  <!--termina contenedor_inicio -->

</div><!--termina cuerpo principal -->
<div id="pie">
    
    
    
    <div id="text_pie"> 
    
        
        <div id="sucursales">
			<a href="sucursales.html" title="Sucursales"><span></span></a>
     	</div>

        <div id="contacto">
			<a href="contacto.html" title="Contacto"><span></span></a>
     	</div>

        <div id="catalogo">
			<a href="https://joom.ag/TV6W" title="Catalogo Digital Fibrargent" target="_blank"><span></span></a>
     	</div>
        
  </div>
  
</div><!--termina pie -->

</body>
</html>
<div style="visibility:hidden">
<a href="http://apycom.com/">Apycom jQuery Menus</a>
</div>