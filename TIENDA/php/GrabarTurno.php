<?php

    session_start();
    require_once __DIR__ . '/csrf.php';
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {
        verify_csrf();
        include("Conexion.php");
        $v_usuarioGraba         = $_SESSION['user'];
        $v_turnoinicio          = $_POST['horainicio'];
        $v_turnofin          = $_POST['horafin'];
        $v_estadoturno          = $_POST['estadoturno'];

        $SqlInsert="insert into turnos values(0, ?, ?, ?)";
        $stmt=$conexion->prepare($SqlInsert);
        $stmt->bind_param("sss", $v_turnoinicio, $v_turnofin, $v_estadoturno);

            if ($stmt->execute()==TRUE)
            {
               header('Location:Mensajes.php?mensaje=Turno grabado exitosamente&Destino=ConsultaTurnos.php' );
            }
            else
            {
                echo "Error: ".$SqlInsert."<br>".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }
