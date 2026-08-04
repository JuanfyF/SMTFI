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
        $v_criterio= $_POST['Codigo'];
        $sql   ="select IdReferencia, CodigoBarra,DescripcionReferencia,IFNULL(UltimoCosto,0),CargaIva,Iva from referencias,systemprofile where IdReferencia=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $v_criterio);
        $stmt->execute();
        $rs = $stmt->get_result();
        $registro =  mysqli_fetch_assoc($rs);
        if($registro['IdReferencia']==null)
        {
            $sql2   ="select IdReferencia, CodigoBarra,DescripcionReferencia,IFNULL(UltimoCosto,0),CargaIva,Iva from referencias,systemprofile where CodigoBarra=?";
            $stmt2 = $conexion->prepare($sql2);
            $stmt2->bind_param("s", $v_criterio);
            $stmt2->execute();
            $rs2 = $stmt2->get_result();
            $registro2   =  mysqli_fetch_assoc($rs2);
            if($registro2['IdReferencia']==null)
            {
                echo 0;
            }
            else
            {
                echo implode("_;_", $registro2);
            }
        }
        else
        {
            echo implode("_;_", $registro);

        }


  }
