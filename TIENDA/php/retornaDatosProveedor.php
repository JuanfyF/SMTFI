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
        $v_criterio= $_POST['ruc'];
        $html='';
        $sql   ="SELECT IdProveedor AS Id, RUC AS Ruc,".
                  " DescripcionProveedor AS NombreProveedor ".
                  " FROM proveedores where RUC = ? ";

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
