<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        require_once __DIR__ . '/csrf.php';
        verify_csrf();

            include("Conexion.php");
            $v_usuario=$_SESSION['user'];
            $v_ClaveActual=$_POST['claveactual'];
            $v_ClaveNueva=$_POST['clavenueva'];
            $v_ClaveConfirma=$_POST['confirmaclave'];

       $stmt = $conexion->prepare("SELECT * FROM admusuarios WHERE UserName = ?");
       $stmt->bind_param("s", $v_usuario);
       $stmt->execute();
       $ResultSet = $stmt->get_result();
       $reg_usuario=mysqli_fetch_assoc($ResultSet);
       $v_clave=  $reg_usuario['Password'];
       $stmt->close();
       if (password_verify($v_ClaveActual, $v_clave))
       {
            if($v_ClaveNueva ==$v_ClaveConfirma)
            {
                 $hashedPassword = password_hash($v_ClaveNueva, PASSWORD_BCRYPT);
                 $stmt2 = $conexion->prepare("UPDATE admusuarios SET Password = ? WHERE UserName = ?");
                 $stmt2->bind_param("ss", $hashedPassword, $v_usuario);
                 if ($stmt2->execute())
                 {
                      header('Location:Mensajes.php?mensaje=Clave actualizado exitosamente&Destino=../inicio/menu.php' );
                 }
                 else
                 {
                     echo "Error: ".$conexion->error;
                 }
                 $stmt2->close();
             }
              // header('Location:Mensajes.php?mensaje=Contraseñas ingresadas no coinciden&Destino=CambiarClave.php' );
            else
            {  header('Location:Mensajes.php?mensaje=Claves no coinciden&Destino=CambiarClave.php' );
            }




       }
           else // header('Location:Mensajes.php?mensaje=Clave ingresada no es la correcta&Destino=CambiarClave.php' );
       {
           header('Location:Mensajes.php?mensaje=Clave ingresada no es la correcta&Destino=CambiarClave.php' );
       }



            $conexion->close();
        }
