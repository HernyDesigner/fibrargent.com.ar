<?php
include "libmail.php";
$m= new Mail;
//correo desde el que se enviar�
$m->From( "info@fibrargent.com.ar");
//correo al que se enviar�. Se puede poner en ambos lugares el mismo correo
$m->To( "suamir@elbolson.com");
//el subject del email, ser� el email que haya escrito el usuario, salvo que lo cambiemos, pon lo que quieras
$m->Subject( "Mensaje desde la Web" );
//variables que hayamos declarado en la pelicula de flash
$m->Body( "Ingrese su Nombre:
$_POST[nombre]
Ingrese su direccion de E-mail:
$_POST[email]
Escriba su Mensaje:
$_POST[mensaje]" );
//Si queremos que el correo se env�e a m�s cuentas de correo, quitar las barras de comentario y especificar los correos
$m->Cc( "hernansgodoy@hotmail.com");
$m->Priority(1) ;
$m->Send();
?>

<script language="javascript">
window.location="contacto.html";
</script>