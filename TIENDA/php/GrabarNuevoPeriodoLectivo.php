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
            include("conexion.php");
            $v_usuarioGraba=$_SESSION['user'];
            $v_anioInicial=$_POST['anioInicial'];
            $v_anioFinal=$_POST['anioFinal'];
            $v_Estado=$_POST['Estado'];

            $SqlInsert="insert into periodoslectivo values(0, ?, ?, ?)";
            $stmt=$conexion->prepare($SqlInsert);
            $stmt->bind_param("iis", $v_anioInicial, $v_anioFinal, $v_Estado);

            if ($stmt->execute()==TRUE)
            {
                 header('Location:Mensajes.php?mensaje=Periodo Lectivo grabado exitosamente&Destino=ConsultaPeriodoslectivos.php' );
            }
            else
            {
                echo "Error: ".$SqlInsert."<br>".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }
