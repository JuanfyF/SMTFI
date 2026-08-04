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

       $IdMarca    = $_POST['IdMarca'];
       $DescMarca  = $_POST['nombremarca'];
       $Estado         = $_POST['estadomarca'];
       $v_usuarioGraba = $_SESSION['user'];

        $stmt = $conexion->prepare("UPDATE marcas SET DescripcionMarca = ?, EstadoMarca = ?, aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdMarca = ?");
        $stmt->bind_param("sssi", $DescMarca, $Estado, $v_usuarioGraba, $IdMarca);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Marca actualizado exitosamente&Destino=ConsultaMarcas.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
