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
        $v_usuarioGraba             = $_SESSION['user'];
        $v_DescripcionCategoria     = $_POST['nombresubcategoria'];
        $v_EstadoCategoria          = $_POST['estadocategoria'];

        $SqlInsert="insert into subcategorias values(0, ?, ?, ?, now())";
        $stmt=$conexion->prepare($SqlInsert);
        $stmt->bind_param("sss", $v_DescripcionCategoria, $v_EstadoCategoria, $v_usuarioGraba);

            if ($stmt->execute()==TRUE)
            {
               header('Location:Mensajes.php?mensaje=Sub Categoria grabado exitosamente&Destino=ConsultaSubCategorias.php' );
            }
            else
            {
                echo "Error: ".$SqlInsert."<br>".$stmt->error;
            }
            $stmt->close();
            $conexion->close();
        }
