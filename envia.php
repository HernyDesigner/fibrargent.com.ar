<?php
  include("head.php");
?> 

<?php
/**
 * @version 1.0
 */

require("class.phpmailer.php");
require("class.smtp.php");

// Valores enviados desde el formulario
if ( !isset($_POST["nombre"]) || !isset($_POST["email"]) || !isset($_POST["mensaje"]) ) {
    die ("Es necesario completar todos los datos del formulario");
}
$nombre = $_POST["nombre"];
$email = $_POST["email"];
$mensaje = $_POST["mensaje"];

// Datos de la cuenta de correo utilizada para enviar vía SMTP
$smtpHost = "c1901176.ferozo.com";  // Dominio alternativo brindado en el email de alta 
$smtpUsuario = "no-reply@c1901176.ferozo.com";  // Mi cuenta de correo
$smtpClave = "s*pFINp3dX";  // Mi contraseña

// Email donde se enviaran los datos cargados en el formulario de contacto
$emailDestino = "jorgefronco@gmail.com";

$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth = true;
$mail->Port = 465; 
$mail->SMTPSecure = 'ssl';
$mail->IsHTML(true); 
$mail->CharSet = "utf-8";


// VALORES A MODIFICAR //
$mail->Host = $smtpHost; 
$mail->Username = $smtpUsuario; 
$mail->Password = $smtpClave;

$mail->From = $email; // Email desde donde envío el correo.
$mail->FromName = $nombre;
$mail->AddAddress($emailDestino); // Esta es la dirección a donde enviamos los datos del formulario

$mail->Subject = "Mensaje enviado desde la web"; // Este es el titulo del email.
$mensajeHtml = nl2br($mensaje);
$mail->Body = "{$mensajeHtml}"; // Texto del email en formato HTML
$mail->AltBody = "{$mensaje} \n\n Mensaje enviado desde la web"; // Texto sin formato HTML
// FIN - VALORES A MODIFICAR //
$msgok = "El correo fue enviado correctamente.<br>Estaremos contestando a la brevedad.";
$msgerror = "El correo no pudo ser enviado.";
$estadoEnvio = $mail->Send();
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
	height: 100%;
	width: 100%;
	color: #FFFFFF;
	font-family: Arial, Helvetica, sans-serif;
	font-size: 14px;
	text-align: center;
	margin-left: 50%;
	left:-50%;
	margin-top: 50%;
	top:-40%;
	position: absolute;
}
	</style>

</head>


<body>
<?php include_once("analyticstracking.php") ?>
<div id="cuerpo_principal_inicio">

<?php
include("head_menu.php");
?>

<div id="contenedor_inicio">
	 <div id="mensaje">
	 	<?php
	 	if($estadoEnvio){
    echo $msgok;
} else {
    echo $msgerror;
}?>
	 </div>
</div>
<!--termina contenedor_inicio -->

</div><!--termina cuerpo principal -->
<?php
    include("pie.php");
?>