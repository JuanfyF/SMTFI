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
        include('generaXML.php');
        #---- Datos del sistema --------------------------#
        $xUsuario         = $_SESSION['user'];
        //$xIdAlmacen       = 1;
        $Flag_Error       = '';
        $xIdAsignacion    = 0;
        $xIdCaja          = 1;
        $xIdAlmacen     = $_SESSION['idalmacen'];
        $stmtProfile = $conexion->prepare("SELECT * FROM systemprofile WHERE IdEmpresa = ?");
        $stmtProfile->bind_param("i", $xIdAlmacen);
        $stmtProfile->execute();
        $reg = $stmtProfile->get_result()->fetch_assoc();
        $IvaActual      = $reg['Iva'];
        $RucEmpresa     = $reg['RUC'];
        $Telefonos      = $reg['Telefonos'];
        $Direccion      = $reg['Direccion'];
        $AsignarCajero  = $reg['AsignarCajero'];
        $stmtProfile->close();
        $xIdAlmacen     = $_SESSION['idalmacen'];
        $stmtSri = $conexion->prepare("SELECT * FROM srisecuencial WHERE IdAlmacen = ? AND IdTipoDocumento = 1");
        $stmtSri->bind_param("i", $xIdAlmacen);
        $stmtSri->execute();
        $regsri = $stmtSri->get_result()->fetch_assoc();
        $xSriSecuencial  = $regsri['SecuencialSRI'];
        $stmtSri->close();
        $stmtUsuarios = $conexion->prepare("SELECT * FROM admusuarios WHERE username = ?");
        $stmtUsuarios->bind_param("s", $xUsuario);
        $stmtUsuarios->execute();
        $regUsuarios = $stmtUsuarios->get_result()->fetch_assoc();
        $xIdUsuario     = $regUsuarios['IdUsuario'];
        $stmtUsuarios->close();

        if($AsignarCajero=='S')
        {
          $stmtAsig = $conexion->prepare("SELECT IdAsignacion, IdCaja FROM controlcaja WHERE IdCajero = ? AND EstadoAsignacion = 'A'");
          $stmtAsig->bind_param("i", $xIdUsuario);
          $stmtAsig->execute();
          $regAsignacion = $stmtAsig->get_result()->fetch_assoc();
          $xIdAsignacion  = $regAsignacion['IdAsignacion'];
          $xIdCaja        = $regAsignacion['IdCaja'];
          $stmtAsig->close();
        }
        else
        {
          $xIdAsignacion=0;
        }
        #-------------------------------------------------
        $j=0;
        $TipDoc                                 = '1';
        #--- Formas de Pago ------------------------------------------------#
        $xNumeroFormasPago                      = $_POST['CuantasFomasPago'];
        $xFormasPago                            = $_POST['formasPago'];
        $xBancos                                = $_POST['Bancos'];
        $xTarjetas                              = $_POST['Tarjetas'];
        $xNumerosTarjetas                       = $_POST['NumerosTarjetas'];
        $xValoresFormasPago                     = $_POST['ValoresFormasPago'];
        #--- Factura Cabecera ----------------------------------------------#
        $xIdCliente                             = $_POST['IdCliente'];
        $xIdEmpresa							    = $_POST['IdEmpresa'];
        if($xIdEmpresa==null)
        {
          $xIdEmpresa=0;
        }
        $xCedula                                = $_POST['Cedula'];
        $xSubtotal                              = $_POST['SubTotalFactura'];
        $xDescuento                             = $_POST['DescuentoFactura'];
        $xIva                                   = $_POST['IvaFactura'];
        $xTotalFactura                          = $_POST['TotalFactura'];
        #----Factura Detalle------------------------------------------------#
        $xCantidadItems                         = $_POST['CantidadItems'];
        $xReferencias                           = $_POST['Items'];
        $xPrecios                               = $_POST['Precios'];
        $xCantidades                            = $_POST['Cantidad'];
        $xTotalBrutoLinea                       = $_POST['TotalBruto'];
        $xDescuentoLinea                        = $_POST['Descuento'];
        $xSubtotalLinea                         = $_POST['Subtotal'];
        $xIvaLinea                              = $_POST['Iva'];
        $xTotalLinea                            = $_POST['TotalLinea'];
        $xCostoVenta                            = 0;
        $stockFinal                             = 0;
        #---------Inicia la transaccion ------------------------------------
        $flagError=0;
        $conexion->autocommit(FALSE);
        #-----------------Graba Cabercera ----------------------------------#
        $stmtMovta = $conexion->prepare("INSERT INTO movta VALUES(?, ?, 0, now(), ?, ?, ?, ?, ?, ?, ?, ?, ?, 'A', ?, now())");
        $stmtMovta->bind_param("siidddiiiiis", $TipDoc, $xIdCaja, $xSubtotal, $xDescuento, $xIva, $xTotalFactura, $xIdAsignacion, $xIdAlmacen, $xIdCliente, $xIdEmpresa, $xSriSecuencial, $xUsuario);
        if($stmtMovta->execute())
        {
          $last_id=$conexion->insert_id;
          $stmtMovta->close();
          #----------Graba detalle------------------
          $sqlInsertDetalle='';
          $i=0;
          $j=0;
          $NumeroItems=$xCantidadItems-1;
          $IdMov  = $last_id;
          for($i=0;$i<=$NumeroItems;$i++)
          {
                $j++;
                #------Tabla referencias -------#
                $stmtRef = $conexion->prepare("SELECT * FROM referencias WHERE IdReferencia = ?");
                $stmtRef->bind_param("i", $xReferencias[$i]);
                $stmtRef->execute();
                $reg = $stmtRef->get_result()->fetch_assoc();
                $xCostoVenta        = $reg['Costo1'];
                $xStockReferencia   = $reg['Stock'];
                $IdMov              = $last_id;
                $stockReferencias   = $reg['Stock']-$xCantidades[$i];
                $stmtRef->close();
                #-----------------Tabla Stock ------------------------#
                $stmtStock = $conexion->prepare("SELECT * FROM stock WHERE IdAlmacen = ? AND IdReferencia = ?");
                $stmtStock->bind_param("ii", $xIdAlmacen, $xReferencias[$i]);
                $stmtStock->execute();
                $regStock = $stmtStock->get_result()->fetch_assoc();
                $stock = $regStock['stock']-$xCantidades[$i];
                $stmtStock->close();

                $stmtDet = $conexion->prepare("INSERT INTO movref VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?)");
                $stmtDet->bind_param("isiiiiddddddddd", $xIdAlmacen, $TipDoc, $xIdCaja, $IdMov, $j, $xReferencias[$i], $xCantidades[$i], round($xPrecios[$i],4), round($xTotalBrutoLinea[$i],4), round($xDescuentoLinea[$i],4), round($xSubtotalLinea[$i],4), round($xIvaLinea[$i],4), round($xTotalLinea[$i],4), round($IvaActual,4), $xCostoVenta);

                    if($stmtDet->execute())
                    {
                        $stmtDet->close();
                        $stmtUpdStock = $conexion->prepare("UPDATE stock SET stock = ? WHERE IdAlmacen = ? AND IdReferencia = ?");
                        $stmtUpdStock->bind_param("dii", $stock, $xIdAlmacen, $xReferencias[$i]);
                        if($stmtUpdStock->execute()==TRUE)
                        {
                        }
                        else
                        {
                             $flagError=1;
                             $msgError.= "Error al grabar stock: .<br>".$conexion->error;
                        }
                        $stmtUpdStock->close();


                        #---------Graba en histrx -----------------------------
                        $stmtHistrx = $conexion->prepare("INSERT INTO histrx VALUES(0, NOW(), ?, ?, ?, ?, 'VM', ?, ?, ?, ?)");
                        $stmtHistrx->bind_param("iiiididii", $xReferencias[$i], $xIdAlmacen, $xIdAlmacen, $IdMov, $xCantidades[$i], $xCostoVenta, $xIdAlmacen, $xCostoVenta);
                        if($stmtHistrx->execute()==TRUE)
                        {
                           $stmtHistrx->close();
                           $stmtUpdSri = $conexion->prepare("UPDATE srisecuencial SET SecuencialSRI = ?+1, IdMovInterno = ? WHERE IdTipoDocumento = 1 AND IdAlmacen = ?");
                            if($stmtUpdSri->execute()==TRUE)
                            {
                              $msgError='';
                            }
                            else
                            {
                                 $flagError=1;
                                 $msgError.= "Error al actualizar serial SRI: .<br>".$conexion->error;
                            }
                            $stmtUpdSri->close();

                        }
                        else
                        {
                          $flagError=1;
                          $msgError.= "Error al grabar histrx: .<br>".$conexion->error;
                          $stmtHistrx->close();
                        }
                        #------------------------------------------------------
                    }
                    else
                    {
                        $flagError=1;
                        $msgError="Error al grabar detalle de factura ".$xReferencias[$i]." error ".$conexion->error;
                        echo $msgError;
                        $stmtDet->close();
                    }
          }
          ####################################################################
          #--------------- F o r m a s   d e   P a g o   --------------------#
          ####################################################################
          //$xNumeroFormasPago--;
          $j=0;
          for($i=0;$i<=($xNumeroFormasPago-1);$i++)
          {
                $j++;
                $sqlInsertFormasPago='';
                $sqlInsertCtasxCobrar='';
                $okFormaPago = FALSE;
                switch ($xFormasPago[$i])
                {
                  case '1':
                    $stmtFP = $conexion->prepare("INSERT INTO formapagofactura (IdAlmacen,TipDoc,IdMovta,IdSecuencial,IdFormaPago, Valor,aud_usuario_proc,aud_fecha_proc,Estado) VALUES(?, ?, ?, ?, ?, ?, ?, NOW(), 'A')");
                    $stmtFP->bind_param("isiiids", $xIdAlmacen, $TipDoc, $IdMov, $j, $xFormasPago[$i], $xValoresFormasPago[$i], $xUsuario);
                    $okFormaPago = TRUE;
                    break;
                  case '3':
                  case '4':
                    $stmtFP = $conexion->prepare("INSERT INTO formapagofactura(IdAlmacen,TipDoc,IdMovta,IdSecuencial,IdFormaPago, IdBanco,IdTarjetas,Numero,Valor,aud_usuario_proc,aud_fecha_proc,Estado) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'A')");
                    $stmtFP->bind_param("isiiiissds", $xIdAlmacen, $TipDoc, $IdMov, $j, $xFormasPago[$i], $xBancos[$i], $xTarjetas[$i], $xNumerosTarjetas[$i], $xValoresFormasPago[$i], $xUsuario);
                    $okFormaPago = TRUE;
                    break;
                  case '5':
                    $stmtFP = $conexion->prepare("INSERT INTO formapagofactura VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'A')");
                    $stmtFP->bind_param("isiiiissds", $xIdAlmacen, $TipDoc, $IdMov, $j, $xFormasPago[$i], $xBancos[$i], $xTarjetas[$i], $xNumerosTarjetas[$i], $xValoresFormasPago[$i], $xUsuario);
                    $okFormaPago = TRUE;
                    break;
                  case '7':
                  case '8':
                    $stmtFP = $conexion->prepare("INSERT INTO formapagofactura(IdAlmacen,TipDoc,IdMovta,IdSecuencial,IdFormaPago, Valor,aud_usuario_proc,aud_fecha_proc,Estado) VALUES(?, ?, ?, ?, ?, ?, ?, NOW(), 'A')");
                    $stmtFP->bind_param("isiiids", $xIdAlmacen, $TipDoc, $IdMov, $j, $xFormasPago[$i], $xValoresFormasPago[$i], $xUsuario);
                    $okFormaPago = TRUE;
                    $stmtCxC = $conexion->prepare("INSERT INTO ctasxcobrar(IdMov,TipDoc,IdEmpresa,IdCliente,IdAlmacen,FechaMov,ValorFactura,Estado,aud_usuario_proc,aud_fecha_proc) VALUES(?, ?, ?, ?, ?, now(), ?, 'P', ?, NOW())");
                    $stmtCxC->bind_param("isiiids", $IdMov, $TipDoc, $xIdEmpresa, $xIdCliente, $xIdAlmacen, $xTotalFactura, $xUsuario);
                    break;
                }
                if ($okFormaPago && $stmtFP->execute()==TRUE)
                {
                    if($xFormasPago[$i]=='7' || $xFormasPago[$i]=='8')
                    {
                      if ($stmtCxC->execute()==TRUE)
                      {
                      }
                      else
                      {
                        $flagError=1;
                        $msgError=$conexion->error;
                      }
                      $stmtCxC->close();
                    }
                    $stmtFP->close();
                }
                else
                {
                  $flagError=1;
                    $msgError= "cuantas formas de pago ".$xNumeroFormasPago." Error al grabar formas de Pago: .<br>".$conexion->error;
                }
          }      #-------------- F i n   d e   F o r m a s   d e   P a g o   -------#
          #-------------graba numeros de serie -------------------------------------

          $stmtSeries = $conexion->prepare("INSERT INTO ventasitemsseries SELECT ?, IdAlmacen, IdReferencia, NumeroSerie, UserName, NOW() FROM tmp_numeros_serie WHERE IdAlmacen = ? AND UserName = ?");
          $stmtSeries->bind_param("iis", $IdMov, $xIdAlmacen, $xUsuario);
                if ($stmtSeries->execute()==TRUE)
                {

                }
                else
                {
                  $flagError=1;
                    $msgError= "Error al grabar los numeros de Serie ".$conexion->error;
                }
                $stmtSeries->close();
          #-------------------------------------------------------------------------
        }
        else
        {
          $flagError=1;
          $msgError.= "Error al grabar movta de Pago: .<br>". $conexion->error;
          $stmtMovta->close();
        }
        if($msgError==null)
        {
           $msgError=$IdMov;
        }
        if($flagError==1)
        {
           $conexion->rollback();
        }
        else
        {
           $conexion->commit();
           generaXML_fe($IdMov);
        }
        echo $msgError;
    }
