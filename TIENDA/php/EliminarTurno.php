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
        $v_usuarioGraba         =   $_SESSION['user'];
        $IdTurno           =   $_REQUEST['IdTurno'];

        $stmt = $conexion->prepare("UPDATE turnos SET EstadoTurno = 'X' WHERE IdTurno = ?");
        $stmt->bind_param("i", $IdTurno);

            if ($stmt->execute())
            {
              header('Location:Mensajes.php?mensaje=Turno eliminado exitosamente&Destino=ConsultaTurnos.php' );
            }
            else
            {
                echo "Error: ".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }

