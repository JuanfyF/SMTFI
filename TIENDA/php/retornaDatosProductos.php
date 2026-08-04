<?php
    session_start();
    if(!isset($_SESSION['user']))
    {
        header("location:../index.php");
    }
    else
    {
       include("Conexion.php");
        $_usuario=$_SESSION['user'];
        $v_criterio= $_POST['CodigoBarra'];
        $sql   ="SELECT CodigoBarra AS Id ,DescripcionReferencia AS DescripcionProducto FROM referencias WHERE CodigoBarra=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $v_criterio);
        $stmt->execute();
        $rs = $stmt->get_result();
        $registro =  mysqli_fetch_assoc($rs);
        if($registro['Id']==null)
        {
                echo 0;
        }
        else
        {
            echo implode("_;_", $registro);
        }


  }
