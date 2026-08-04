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
        $v_usuarioGraba         =   $_SESSION['user'];
        $CodigoBarra            =   $_POST['codigoBarra'];
        $DescripcionReferencia  =   $_POST['nombreProducto'];
        $IdMarca                =   $_POST['IdMarca'];
        //$IdNivel                =   $_POST['IdNivel'];
        //$IdEditorial            =   $_POST['IdEditorial'];
        //$AnioEdicion            =   $_POST['anio'];
        //$IdAutor                =   $_POST['IdAutor'];
        $IdCategoria            =   $_POST['IdCategoria'];
        $IdProveedor            =   $_POST['IdProveedor'];
        $IdSubCategoria            =   $_POST['IdSubCategoria'];
        $Isbn                   =   $_POST['isbn'];
        $Costo                 =   $_POST['costo1'];
        $CostoPromedio                =   $_POST['costoPromedio'];
        $UltimoCosto            =   $_POST['ultimoCosto'];
        $Descuento              =   $_POST['descuento'];
        $Pvp                    =   $_POST['precio'];
        $IdUbicacion            =   $_POST['Ubicacion'];
        $Estado                 =   $_POST['Estado'];
        $Iva                    =   $_POST['IVA'];
        $xDescAmplia            =   $_POST['DescripcionAmplia'];
        $pvpFinal               =   $_POST['preciofinal'];
         if($IdMarca==null){
            $IdMarca=null;
        }
        if($IdEditorial==null){
            $IdEditorial=null;
        }
        if($IdProveedor==null){
            $IdProveedor=null;
        }
        if($IdUbicacion==null){
            $IdUbicacion=null;
        }


        if($Stock==null){
            $Stock=null;
        }

        if($IdCategoria==null){
            $IdCategoria=null;
        }
        if($IdSubCategoria==null){
            $IdSubCategoria=null;
        }


        if($IdAutor==null){
            $IdAutor=null;
        }
        if($AnioEdicion==null){
            $AnioEdicion=null;
        }        if($IdNivel==null){
            $IdNivel=null;
        }
        $stmt = $conexion->prepare("INSERT INTO referencias VALUES (0, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?, ?, now(), ?)");
        $stmt->bind_param("ssiiiiiiisiddddsdisss", $CodigoBarra, $DescripcionReferencia, $IdMarca, $IdEditorial, $AnioEdicion, $IdAutor, $IdCategoria, $IdSubCategoria, $IdProveedor, $Isbn, $IdNivel, $Costo, $CostoPromedio, $UltimoCosto, $Descuento, $Pvp, $Iva, $pvpFinal, $IdUbicacion, $Estado, $v_usuarioGraba, $xDescAmplia);


            if ($stmt->execute())
            {
                $last_id=$conexion->insert_id;
                $str2 = "select * from almacenes ";
                $rs2  = mysqli_query($conexion,$str2);
                while ($reg2 = mysqli_fetch_array($rs2))
                {
                        $stmt2 = $conexion->prepare("INSERT INTO stock VALUES(?, ?, ?, 0)");
                        $stmt2->bind_param("iii", $reg2['IdAlmacen'], $reg2['IdBodega'], $last_id);
                        if ($stmt2->execute())
                        {
                            header('Location:Mensajes.php?mensaje=Producto grabado exitosamente&Destino=ConsultaReferencias.php' );
                        }
                        else
                        {
                            echo "Error al grabar stock: ".$conexion->error;
                        }
                        $stmt2->close();
                }


            }
            else
            {
                echo "Error: ".$conexion->error;
            }
            $stmt->close();
            $conexion->close();
        }
