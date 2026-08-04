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
            //$v_idNivel =  $_POST['IdNivel'];
            //$v_codigoMateria=$_POST['CodigoMateria'];
            $v_idMateria = $_POST['idmateria'];
            $v_nombreMateria=$_POST['NombreMateria'];
            $v_horasMateria=$_POST['HorasMaterias'];
            $v_Creditos=$_POST['Creditos'];
            $v_Estado=$_POST['Estado'];

            $stmt = $conexion->prepare("UPDATE materias SET MateriaDescripcion = ?, MateriasHoras = ?, MateriaCredito = ?, MateriaEstado = ? WHERE idMaterias = ?");
            $stmt->bind_param("siisi", $v_nombreMateria, $v_horasMateria, $v_Creditos, $v_Estado, $v_idMateria);

            if ($stmt->execute())
            {
                 header('Location:Mensajes.php?mensaje=Materia actualizada exitosamente&Destino=ConsultaMaterias.php' );
            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
