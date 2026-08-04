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
            $v_usuarioGraba=$_SESSION['user'];
            $v_PeriodoLectivo=$_POST['IdPeriodoLectivo'];
            $v_anioInicial=$_POST['anioInicial'];
            $v_anioFinal=$_POST['anioFinal'];
            $v_Estado = $_POST['Estado'];



            $stmt = $conexion->prepare("UPDATE periodoslectivo SET anioInicial = ?, anioFinal = ?, Estado = ? WHERE IdPeriodoLectivo = ?");
            $stmt->bind_param("iisi", $v_anioInicial, $v_anioFinal, $v_Estado, $v_PeriodoLectivo);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Periodos Lectivos actualizado exitosamente&Destino=ConsultaPeriodosLectivos.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
