<?php
  include("head.php");
?> 
<style>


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
	</style>

</head>


<body>
<?php include_once("analyticstracking.php") ?>
<div id="cuerpo_principal_inicio">

<?php
include("head_menu.php");
?>

<div id="contenedor">
	<div id="imagen">
		<div style="font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#FFFFFF;width:240px; height:200px; float:left; padding-top:180px; padding-left:100px; /padding-left:90px; padding-right:10px;line-height: 16px;">Ante cualquier consulta puede enviarnos un email a <a href="mailto:info@fibrargent.com.ar">info@fibrargent.com.ar</a> o completar el siguiente formulario:
		</div>
		<div id="formulario">
		  <form id="contact" action="envia.php" method="post">

		  <label for="nombre" class="campos">Nombre:</label>
		  <input  name="nombre" placeholder="Tu nombre" type="text" tabindex="1" required autofocus class="campo"><br/>

		  <label for="email" class="campos">Email:</label>
		  <input name="email" placeholder="Tu email" type="email" tabindex="2" required class="campo"><br/>

		  <label for="mensaje" class="campos">Mensaje:</label>
		  <textarea name="mensaje" placeholder="Escribe tu mensaje...." tabindex="5" scroll="no" class="area" required></textarea><br/>
		   
		   <div id="botones">
		   <label for="enviar"></label>
		   <input type="submit" id="enviar" name="submit" value="" id="contact-submit" data-submit="Enviar"/><span><a href=""></a></span>
		   
		   <label for="borrar"></label><input type="reset" id="borrar" name="borrar" value=""/><span><a href=""></a></span></div>
		   
		   </form>
		   <div id="mensaje"><?php if(isset($estadoEnvio)) echo $estadoEnvio; ?></div>
		</div><!--termina formulario -->
	</div>
</div>
<!--termina contenedor_inicio -->

</div><!--termina cuerpo principal -->
<?php
    include("pie.php");
?>