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


        $v_IdTurno     = $_POST['IdTurno'];
        $v_usuarioGraba      = $_SESSION['user'];
        $v_turnoinicio       = $_POST['horainicio'];
        $v_turnofin          = $_POST['horafin'];
        $v_estadoturno       = $_POST['estadoturno'];



            $stmt = $conexion->prepare("UPDATE turnos SET HoraInicio = ?, HoraFin = ?, EstadoTurno = ? WHERE IdTurno = ?");
            $stmt->bind_param("sssi", $v_turnoinicio, $v_turnofin, $v_estadoturno, $v_IdTurno);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Turno actualizado exitosamente&Destino=ConsultaTurnos.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
