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
            $v_usuarioGraba=$_SESSION['user'];
            $v_PeriodoLectivo=$_POST['IdPeriodoLectivo'];
            $v_Paralelo=$_POST['IdParalelo'];
            $v_Nivel=$_POST['IdNivel'];
            $v_Estado=$_POST['Estado'];
            $v_Formacion=$_POST['IdFormacion'];




            $stmt=$conexion->prepare("insert into cursos values(0,?,?,?,?,50,50,1,'A')");
            $stmt->bind_param("iiis",$v_Formacion,$v_Nivel,$v_PeriodoLectivo,$v_Paralelo);
            if ($stmt->execute())
            {
                 header('Location:Mensajes.php?mensaje=Curso grabado exitosamente&Destino=ConsultaCursos.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
