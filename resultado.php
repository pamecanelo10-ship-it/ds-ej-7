<?php
$usuario= $_POST['usuario'];
$contraseña= $_POST['contraseña'];

if($usuario == 'admin'){
    if($contraseña =='admin')

    echo 'Hola '.$usuario.', acceso correcto';
}
else{
    echo 'Hola, '.$usuario.' usuario o contraseña incorrectos';
}