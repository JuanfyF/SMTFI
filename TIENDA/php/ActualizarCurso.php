<?php

    session_start();
    if(!isset($_SESSION['user']))
    {
            header("location:../index.php");
    }
    else
    {

            include("Conexion.php");
            $v_usuarioGraba=$_SESSION['user'];
            $v_PeriodoLectivo=$_POST['IdPeriodoLectivo'];
            $v_Paralelo=$_POST['IdParalelo'];
            $v_Nivel=$_POST['IdNivel'];
            $v_Estado=$_POST['Estado'];
            $v_Formacion=$_POST['IdFormacion'];
            $v_IdCurso = $_POST['IdCurso'];




            $stmt=$conexion->prepare("Update cursos set IdPeriodoLectivo=?,IdFormacion=?,IdParalelo=?,EstadoCursos=? where IdCurso=?");
            $stmt->bind_param("iissi",$v_PeriodoLectivo,$v_Formacion,$v_Paralelo,$v_Estado,$v_IdCurso);

            if ($stmt->execute())
            {
               header('Location:Mensajes.php?mensaje=Curso actualizado exitosamente&Destino=ConsultaCursos.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $conexion->close();
        }
