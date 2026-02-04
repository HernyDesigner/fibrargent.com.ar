<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Documento sin título</title>
</head>

<body>
<?php
$mail="micorreo@loquesea.com";
$nombre=$_POST["nombre"];
$telefono=$_POST["tel"];
$email=$_POST["email"];
$mensaje=$_POST["mensaje"];

$texto="Nombre de remitente".$nombre;
Telefono:".$telefono";
Telefono:".$telefono";
Telefono:".$telefono";

$enviado="gracias.html";
if (mail($mail;"Formulario enviado desde mi web",$texto))
{
	header ("Location:$enviado");
	}
?>
</body>
</html>