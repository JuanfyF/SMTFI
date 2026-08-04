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
        $v_NombreHabilidad          = $_POST['descripcionSkill'];
        $v_EstadoHabilidad          = $_POST['IdStatus'];

        $SqlInsert="insert into ADM_HABILIDADES(DESCRIPCION_HABILIDAD,CREATE_AT,USER_CREATED,STATUS_HABILIDAD)
                        values(?, now(), ?, ?)";
        $stmt=$conexion->prepare($SqlInsert);
        $stmt->bind_param("sss", $v_NombreHabilidad, $v_usuarioGraba, $v_EstadoHabilidad);

            if ($stmt->execute()==TRUE)
            {

               header('Location:Mensajes.php?mensaje=Succesfull add Skill&Destino=../inicio/skills.php' );
            }
            else
            {
                echo "Error: ".$SqlInsert."<br>".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }
