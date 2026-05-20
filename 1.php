<form action="1.php" method="POST">
    
    <input type="text" name="nombre"  placeholder="Nombre" required> <br>
    <input type="text" name="correo" placeholder="Correo" required> <br>
    <input type="password" name="Pasword" placeholder="Contraseña" required> <br>
    <input type="submit" value="EJECUTAR">

</form>

<?php

if(isset($_POST['nombre'])){ // PREGUNTAS SI EL DATO 'NOMBRE' EXISTE EN EL FORMULARIO

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $PASWORD = $_POST['Pasword'];

    if(preg_match('/^[A-Z]/', $nombre)){
    echo "Nombre válido: ". $nombre;
    } else {
    echo "El nombre debe empezar con mayúscula: ". $nombre;
    }

    if (strpos($correo, "@") !== false && strpos($correo, ".") !== false) { // SI EXIXTE @ Y .
        echo "<br> Correo válido: " . $correo;
    } else {
        echo "<br> Correo no válido: " . $correo ;
    }

    if(strlen($PASWORD) >= 8  // PEGUNTA SI CUMPLE CON LAS 8 CARACTERES PARA VALIDAR LA CONDICION
        && preg_match('/[A-Z]/', $PASWORD)  //MAYUSCULA
         && preg_match('/[a-z]/', $PASWORD) //MINUSCULA
        && preg_match('/[0-9]/', $PASWORD)) { // NUMERO
        
        echo "<br>". "Contraseña válida: ". $PASWORD;
        
    } else {
        echo "<br> Contraseña no válida: ". $PASWORD;
    }

}
?>

