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
            $conexion->autocommit(FALSE);
            $x_usuario                  = $_SESSION['user'];
            $x_IdAlmacen                = $_SESSION['idalmacen'];
            $x_NumeroFilas              = $_POST['NumeroFilas'];
            $x_IdCodigoTraslado         = $_POST['IdCodigoTraslado'];
            $x_fecMov                   = $_POST['fecMov'];
            $x_IdBodegaOrigen           = $_POST['IdBodegaOrigen'];
            $x_IdBodegaDestino          = $_POST['IdBodegaDestino'];
            $x_Observacion              = $_POST['observacion'];
            $x_Estado                   = 'A';
            $x_cantTrx                  = 0;
            $x_cantTrxStock             = 0;
            $x_Costo                    = 0;
            $stmtTrasl = $conexion->prepare("SELECT * FROM traslados WHERE IdCodigoTraslado = ?");
            $stmtTrasl->bind_param("s", $x_IdCodigoTraslado);
            $stmtTrasl->execute();
            $regTipoMovimiento = $stmtTrasl->get_result()->fetch_assoc();
            $stmtTrasl->close();
            #-------GRABA TRASLADO DE SALIDA ------------------------------#
            $xSigno             = $regTipoMovimiento['Signo'];
            $stmt = $conexion->prepare("INSERT INTO movimientosinventarios VALUES(0, ?, ?, ?, ?, ?, ?, ?, ?, ?, DATE_SUB(NOW(), INTERVAL 5 HOUR))");
            $stmt->bind_param("ssiiissss", $x_IdCodigoTraslado, $x_fecMov, $x_IdAlmacen, $x_IdBodegaOrigen, $x_IdBodegaOrigen, $x_IdBodegaDestino, $x_Observacion, $x_Estado, $x_usuario);

            if($stmt->execute())
            {
               $last_id=$conexion->insert_id;
               $x_IdMovimiento   = $last_id;

               $SqlInsertDetalle='';
               $i=0;

               for($i=1 ; $i<=$x_NumeroFilas; $i++)
               {
                         $x_Secuencial           = $i;
                         $x_IdReferencia         = "IdReferencia".$i;
                         $x_Cantidad             = "Cantidad".$i;

                         if (isset($_POST[$x_IdReferencia]))
                          {
                                 $v_IdReferencia         = $_POST[$x_IdReferencia];
                                 $v_Cantidad             = $_POST[$x_Cantidad];

                                 $x_Saldo                = 0;
                                 $x_cantRefe             = 0;
                                 $x_cantStock            = 0;
                                 $x_Costo                = 0;

                                 #--------obtengo el costo-------------------------
                                 $stmtRef = $conexion->prepare("SELECT * FROM referencias WHERE IdReferencia = ?");
                                 $stmtRef->bind_param("i", $v_IdReferencia);
                                 $stmtRef->execute();
                                 $rRef = $stmtRef->get_result()->fetch_assoc();
                                 $x_Costo    =  $rRef['Costo1'];
                                 $stmtRef->close();
                                 if ($x_Costo ==NULL)
                                    $x_Costo=0;
                                #---------------------------------------------------------------
                                if($v_IdReferencia!=null && $v_Cantidad!=null)
                                {
                                            $stmtStock = $conexion->prepare("SELECT * FROM stock WHERE IdReferencia = ? AND IdAlmacen = ?");
                                            $stmtStock->bind_param("ii", $v_IdReferencia, $x_IdAlmacen);
                                            $stmtStock->execute();
                                            $rs = $stmtStock->get_result();
                                            $regStock = mysqli_fetch_assoc($rs);
                                            $xIdCodigo = $regStock['IdReferencia'];
                                            $x_cantStock = $regStock['Stock']; if($x_cantStock==null){ $x_cantStock=0;}
                                            $x_cantTrxStock = 0;
                                            $x_SaldoStock = 0;
                                            $stmtStock->close();

                                            $stmtDet = $conexion->prepare("INSERT INTO movimientosinventariosdetalle VALUES(?, ?, ?, ?, ?)");
                                            $stmtDet->bind_param("iiidd", $x_IdMovimiento, $x_Secuencial, $v_IdReferencia, $v_Cantidad, $x_Costo);
                                              if($stmtDet->execute())
                                              {
                                                    $x_SaldoStock = $x_cantStock + ($v_Cantidad * $xSigno);

                                                    $stmtUpdStock = $conexion->prepare("UPDATE stock SET Stock = ? WHERE IdReferencia = ? AND IdAlmacen = ?");
                                                    $stmtUpdStock->bind_param("dii", $x_SaldoStock, $v_IdReferencia, $x_IdAlmacen);

                                                    if($stmtUpdStock->execute()==FALSE)
                                                    {
                                                       $flagError=1;
                                                       $msgError= "Error al actualizar stock: .<br>".$conexion->error;
                                                    }
                                                    $stmtUpdStock->close();

                                                    $stmtHistrx = $conexion->prepare("INSERT INTO histrx VALUES(0, DATE_SUB(NOW(), INTERVAL 5 HOUR), ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                                                    $stmtHistrx->bind_param("iiiisidii", $v_IdReferencia, $x_IdAlmacen, $x_IdBodegaDestino, $x_IdMovimiento, $x_IdCodigoTraslado, $v_Cantidad, $x_Costo, $x_IdAlmacen, $x_Costo);
                                                    if($stmtHistrx->execute()==FALSE)
                                                    {
                                                           $flagError=1;
                                                           $msgError= "Error al grabar tabla histrx: .<br>".$conexion->error;
                                                    }
                                                    $stmtHistrx->close();
                                              }
                                              else
                                              {
                                                  $flagError=1;
                                                  $msgError= "Error al grabar movimientosinventariosdetalle: .<br>".$conexion->error;
                                              }
                                              $stmtDet->close();
                                }
                          }

               }
            }
            else
            {
                 $flagError=1;
                 $msgError= "Error al grabar: .<br>".$conexion->error;
            }
            $stmt->close();
            #-------------graba Traslado de Entrada en bodega destino----------------#

            if ($x_IdCodigoTraslado=='TS')
            {
                $x_IdAlmacenDestino= $x_IdBodegaDestino;
                $x_Estado = 'P';
                $x_IdCodigoTrasladoDestino = 'TE';
                $stmtDest = $conexion->prepare("INSERT INTO movimientosinventarios VALUES(0, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $stmtDest->bind_param("ssiiissss", $x_IdCodigoTrasladoDestino, $x_fecMov, $x_IdAlmacenDestino, $x_IdBodegaOrigen, $x_IdBodegaOrigen, $x_IdBodegaDestino, $x_Observacion, $x_Estado, $x_usuario);
                if($stmtDest->execute())
                {
                   $last_idDestino=$conexion->insert_id;
                   $x_IdMovimiento2   = $last_idDestino;
                   $SqlInsertDetalle='';
                   $i=0;
                   for($i=1 ; $i<=$x_NumeroFilas; $i++)
                   {
                       $x_Secuencial           = $i;
                       $x_IdReferencia         = "IdReferencia".$i;
                       $x_Cantidad             = "Cantidad".$i;
                       $v_IdReferencia         = $_POST[$x_IdReferencia];
                       $v_Cantidad             = $_POST[$x_Cantidad];
                       $x_Saldo                = 0;
                       $x_cantRefe             = 0;
                       $x_cantStock            = 0;
                       #--------obtengo el costo-------------------------
                       $stmtRef = $conexion->prepare("SELECT * FROM referencias WHERE IdReferencia = ?");
                       $stmtRef->bind_param("i", $v_IdReferencia);
                       $stmtRef->execute();
                       $rRef = $stmtRef->get_result()->fetch_assoc();
                       $stmtRef->close();
                       $x_Costo    =  $rRef['Costo1'];

                       if ($x_Costo ==NULL)
                          $x_Costo=0;
                        #-------------------------------------------------
                       if($v_IdReferencia!=null)
                       {
                            $stmtDet2 = $conexion->prepare("INSERT INTO movimientosinventariosdetalle VALUES(?, ?, ?, ?, ?)");
                            $stmtDet2->bind_param("iiidd", $x_IdMovimiento2, $x_Secuencial, $v_IdReferencia, $v_Cantidad, $x_Costo);
                              if($stmtDet2->execute())
                              {

                              }
                              else
                              {
                                  $flagError=1;
                                  $msgError= "Error al grabar movimientosinventariosdetalle: .<br>".$conexion->error;
                              }
                              $stmtDet2->close();
                       }

                   }
                }
                else
                {
                     $flagError=1;
                     $msgError= "Error al grabar: .<br>".$conexion->error;
                }
                $stmtDest->close();
            }
            #-----FIN DE GRABAR EN EL DESTIBO

            if($flagError==0)
            {
                header('Location:MensajesFP.php?mensaje=Movimiento No. '.$x_IdMovimiento.' ingresada exitosamente&Destino=MovimientosInventarios.php&Destino2=ImpresionMovimiento.php?IdMovimiento='.$x_IdMovimiento);
                  $conexion->commit();
            }
            else
            {
                echo $msgError;
                $conexion->rollback();
            }


            $conexion->close();
      }
