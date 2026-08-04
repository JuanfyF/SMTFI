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
            $flagError=0;
            $msgError = "";
            $conexion->autocommit(FALSE);
            $x_usuario                  = $_SESSION['user'];
            $x_NumeroFilas              = $_POST['NumeroFilas'];
            $x_FacturaSri               = $_POST['FacturaSri'];
            $x_FechaFactura             = $_POST['FecFactura'];
            $x_IdProveedor              = $_POST['IdProveedor'];
            $x_SubTotal                 = $_POST['SubTotalPrincipal'];
            $x_Descuento                = $_POST['DescuentoPrincipal'];
            $x_Iva                      = $_POST['IvaPrincipal'];
            $x_TotalFactura             = $_POST['TotalFactura'];
            $x_IdFormaPago              = $_POST['IdFormaPagoProveedor'];
            $x_EstadoFinan              = $_POST['IdEstadoFinanciero'];
            $x_IdBanco                  = $_POST['IdBanco'];
            $x_Referencia                  = $_POST['Referencia'];

            $x_Estado                   = 'A';
            $x_IdAlmacen                = $_SESSION['idalmacen'];
            $x_IdBodega = '';

            //#-------------Detalle factura Proveedor------------
            //$xCantidadItems                         = $_POST['CantidadItems'];
            $xReferencias                           = $_POST['Items'];
            $xPrecios                               = $_POST['Precios'];
            $xCantidades                            = $_POST['Cantidad'];
            $xTotalBrutoLinea                       = $_POST['TotalBruto'];
            $xDescuentoLinea                        = $_POST['Descuento'];
            $xSubtotalLinea                         = $_POST['Subtotal'];
            $xIvaLinea                              = $_POST['Iva'];
           // $xTotalLinea                            = $_POST['TotalLinea'];
            $xCostoCompra                           = $_POST['CostoUnitario'];



            $stmtBodegas = $conexion->prepare("SELECT * FROM almacenes WHERE IdAlmacen = ?");
            $stmtBodegas->bind_param("i", $x_IdAlmacen);
            $stmtBodegas->execute();
            $regBodega = $stmtBodegas->get_result()->fetch_assoc();
            $x_IdBodega = $regBodega['IdBodega'];
            $stmtBodegas->close();


            $stmtFactProv = $conexion->prepare("INSERT INTO factprov VALUES(0, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, DATE_SUB(NOW(), INTERVAL 5 HOUR), ?, '', ?)");
            $stmtFactProv->bind_param("sssidddiisissss", $x_FacturaSri, $x_FechaFactura, $x_IdProveedor, $x_SubTotal, $x_Descuento, $x_Iva, $x_TotalFactura, $x_IdFormaPago, $x_IdAlmacen, $x_IdBodega, $x_EstadoFinan, $x_Estado, $x_usuario, $x_IdBanco, $x_Referencia);
            if($stmtFactProv->execute())
            {
               $stmtFactProv->close();
               $last_id=$conexion->insert_id;
               $x_IdFacturaProveedor   = $last_id;
               ######--- Graba detalle -----#######
               $SqlInsertDetalle='';
               $i=0;
               for($i=0;$i<$x_NumeroFilas;$i++)
               {
                  $x_Secuencial           = $i+1;


                  $v_IdReferencia         = $xReferencias[$i];
                  $v_Cantidad             = $xCantidades[$i];
                  $v_PrecioCompra         = $xPrecios[$i];
                  $v_TotalBrutoLinea      = $xTotalBrutoLinea[$i];
                  $v_DescuentoLinea       = $xDescuentoLinea[$i];
                  $v_SubtotalLinea        = $xSubtotalLinea[$i];
                  $v_IvaLinea             = $xIvaLinea[$i];
                  $v_TotalLinea           = ($v_PrecioCompra*$v_Cantidad)-$v_DescuentoLinea ;

                  if($v_IdReferencia!=null)
                  {
                    $stmtDet = $conexion->prepare("INSERT INTO factprovdetalle VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmtDet->bind_param("iiiidddddddd", $x_IdAlmacen, $x_IdBodega, $x_IdFacturaProveedor, $x_Secuencial, $v_IdReferencia, $v_Cantidad, round($v_PrecioCompra,4), round($v_TotalBrutoLinea,4), round($v_DescuentoLinea,4), round($v_SubtotalLinea,4), round($v_IvaLinea,4), round($v_TotalLinea,4));
                                if($stmtDet->execute())
                                {
                                    $stmtDet->close();
                                           #-------Sacar costo promedio en base a la suma de la cants en los almacenes -------
                                          $stmtSum = $conexion->prepare("SELECT sum(Stock) as sumstock FROM stock WHERE IdReferencia = ?");
                                          $stmtSum->bind_param("i", $v_IdReferencia);
                                          $stmtSum->execute();
                                          $regSumStock = $stmtSum->get_result()->fetch_assoc();
                                          $xcantStock = $regSumStock['sumstock'];
                                          $stmtSum->close();

                                          $stmtRefe = $conexion->prepare("SELECT * FROM referencias WHERE IdReferencia = ?");
                                          $stmtRefe->bind_param("i", $v_IdReferencia);
                                          $stmtRefe->execute();
                                          $regRefe = $stmtRefe->get_result()->fetch_assoc();
                                          $xCosto1 =round(($v_PrecioCompra + ($v_IvaLinea/$v_Cantidad)),4);
                                          $xUltimoCosto   = $regRefe['Costo1'];
                                          $xUltimoCostoPromedio = $regRefe['CostoPromedio'];
                                          $xCostoPromedio = (($xCosto1* $v_Cantidad)+($xUltimoCosto * $xcantStock))/($v_Cantidad+$xcantStock);
                                          $stmtRefe->close();

                                          $stmtUpdRef = $conexion->prepare("UPDATE referencias SET Costo1 = ?, UltimoCosto = ? WHERE IdReferencia = ?");
                                          $stmtUpdRef->bind_param("dii", $xCosto1, $xUltimoCosto, $v_IdReferencia);

                                         if ($stmtUpdRef->execute()==FALSE)
                                         {
                                                 $flagError=1;
                                                 $msgError= "Error al grabar en costos en tabla referencias : .<br>".$conexion->error;
                                         }
                                         else
                                         {
                                              $stmtUpdRef->close();
                                               ##--------Actualiza saldos si no existe los crea ----------#
                                               $stmtStockChk = $conexion->prepare("SELECT * FROM stock WHERE IdReferencia = ? AND IdAlmacen = ?");
                                               $stmtStockChk->bind_param("ii", $v_IdReferencia, $x_IdAlmacen);
                                               $stmtStockChk->execute();
                                               $regStock = $stmtStockChk->get_result()->fetch_assoc();
                                               $xIdCodigo = $regStock['IdReferencia'];
                                               $xSaldo    = $regStock['Stock'];
                                               $stmtStockChk->close();

                                               $stmtUpdStock = $conexion->prepare("UPDATE stock SET Stock = (? + ?) WHERE IdReferencia = ? AND IdAlmacen = ?");
                                               $stmtUpdStock->bind_param("ddii", $v_Cantidad, $xSaldo, $v_IdReferencia, $x_IdAlmacen);
                                               if ($stmtUpdStock->execute()==FALSE)
                                               {
                                                  $flagError=1;
                                                  $msgError= "Error al grabar actualizar costo: .<br>".$conexion->error;
                                               }
                                               else
                                               {
                                                  $stmtUpdStock->close();
                                                 $stmtHistrx = $conexion->prepare("INSERT INTO histrx VALUES(0, NOW(), ?, ?, ?, ?, 'CO', ?, ?, ?, ?)");
                                                 $stmtHistrx->bind_param("iiiisdiii", $v_IdReferencia, $x_IdAlmacen, $x_IdAlmacen, $x_IdFacturaProveedor, $v_Cantidad, $xCosto1, $x_IdAlmacen, $xCosto1);
                                                         if($stmtHistrx->execute()==FALSE)
                                                         {
                                                             $flagError=1;
                                                             $msgError= "Error al grabar histrx: .<br>".$conexion->error;
                                                         }
                                                         $stmtHistrx->close();
                                               }
                                         }

                                }
                                else
                                {
                                    $flagError=1;
                                    $msgError= "Error al grabar  detalle: .<br>".$conexion->error;
                                    $stmtDet->close();
                                }
                    #-----------fin de grabar el detalle ------------------------------------

                }

                 }
               ##########--------GRabar numeros de serie ------------------------------
                         $stmtSeries = $conexion->prepare("INSERT INTO comprasitemsseries SELECT ?, IdAlmacen, IdReferencia, NumeroSerie, UserName, NOW() FROM tmp_numeros_serie_co WHERE NumeroSerie IS NOT NULL");
                         $stmtSeries->bind_param("i", $x_IdFacturaProveedor);
                           if($stmtSeries->execute()==FALSE)
                           {
                             $flagError=1;
                             $msgError= "Error al grabar los numeros de Serie ".$conexion->error;
                           }
                           $stmtSeries->close();

            }
            else
            {
               $flagError=1;
               $msgError= "Error al grabar factura proveedor : .<br>".$conexion->error;
            }
        if($msgError==null)
        {
          $flagError=0;
          $msgError=$x_IdFacturaProveedor;
        }
        if($flagError==1)
        {
           $conexion->rollback();
        }
        else
        {
           $conexion->commit();
        }
        echo $msgError;
   }
?>
