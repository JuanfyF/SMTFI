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

       $IdEditorial    = $_POST['IdEditorial'];
       $DescEditorial  = $_POST['nombreeditorial'];
     //  $Estado         = $_POST['Estado'];
       $v_usuarioGraba = $_SESSION['user'];
        #       EstadoEditorial         =       '$Estado',
        $stmt = $conexion->prepare("UPDATE editorial SET DescripcionEditorial = ?, aud_usuario_proc = ?, aud_fecha_proc = now() WHERE IdEditorial = ?");
        $stmt->bind_param("ssi", $DescEditorial, $v_usuarioGraba, $IdEditorial);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Editorial actualizado exitosamente&Destino=ConsultaEditoriales.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
