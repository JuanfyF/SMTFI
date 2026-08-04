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

            $x_fecMov                   = $_POST['fecMov'];
           // $x_IdBodegaOrigen           = $_POST['BodegaOrigen'];
           // $x_IdBodegaDestino          = $_POST['BodegaDestino'];
            $x_Observacion              = $_POST['observacion'];
            $x_IdMovimiento             = $_POST['IdTransferencia'];
            $x_Estado                   = 'A';
            $x_cantTrx                  = 0;
            $x_cantTrxStock             = 0;
            $x_Costo                    = 0;
            $x_IdBodegaOrigen           = '';
            $x_IdBodegaDestino           = '';
            $x_IdCodigoTraslado         = 'TE';
            $stmtTrasl = $conexion->prepare("SELECT * FROM traslados WHERE IdCodigoTraslado = ?");
            $stmtTrasl->bind_param("s", $x_IdCodigoTraslado);
            $stmtTrasl->execute();
            $regTipoMovimiento = $stmtTrasl->get_result()->fetch_assoc();
            $stmtTrasl->close();
            $xSigno             = $regTipoMovimiento['Signo'];
            #-----------obtengo datos de la transferencia -----------------
            $stmt1 = $conexion->prepare("SELECT * FROM movimientosinventarios WHERE IdMovInventario = ? AND IdCodigoTraslado = 'TE' AND EstadoMovimiento = 'P'");
            $stmt1->bind_param("i", $x_IdMovimiento);
            $stmt1->execute();
            $rs_sql1 = $stmt1->get_result();
            $r = mysqli_fetch_assoc($rs_sql1);
            $x_IdBodegaOrigen = $r['IdBodegaOrigen'];
            $x_IdBodegaDestino =$r['IdBodegaDestino'] ;
            $stmt1->close();

            $stmtUpd = $conexion->prepare("UPDATE movimientosinventarios SET EstadoMovimiento = 'A' WHERE IdMovInventario = ? AND IdCodigoTraslado = 'TE'");
            $stmtUpd->bind_param("i", $x_IdMovimiento);

            if($stmtUpd->execute())
            {

               ############################
               # Graba detalle            #
               ############################

               $i=0;
               for($i=0 ; $i<=$x_NumeroFilas; $i++)
               {
                   $x_Secuencial           = $i;
                   $x_IdReferencia         = "IdReferencia".$i;
                   $x_Cantidad             = "Cantidad".$i;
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
                   $stmtRef->close();
                   $x_Costo    =  $rRef['Costo1'];
                   if ($x_Costo ==NULL)
                   {   $x_Costo=0;   }
                        #---------------------------------------------------------------
                   if($v_IdReferencia!=null)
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

                        $x_SaldoStock = $x_cantStock + ($v_Cantidad * $xSigno);

                        $stmtUpdStock = $conexion->prepare("UPDATE stock SET Stock = ? WHERE IdReferencia = ? AND IdAlmacen = ?");
                        $stmtUpdStock->bind_param("dii", $x_SaldoStock, $v_IdReferencia, $x_IdAlmacen);

                         if($stmtUpdStock->execute()==FALSE)
                         {
                            $flagError=1;
                            $msgError= "Error al actualizar stock: .<br>".$conexion->error;
                         }
                         $stmtUpdStock->close();

                         $stmtHistrx = $conexion->prepare("INSERT INTO histrx VALUES(0, now(), ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                         $stmtHistrx->bind_param("iiiisisdii", $v_IdReferencia, $x_IdBodegaOrigen, $x_IdBodegaDestino, $x_IdMovimiento, $x_IdCodigoTraslado, $v_Cantidad, $x_Costo, $x_IdAlmacen, $x_Costo);
                         if($stmtHistrx->execute()==FALSE)
                         {
                                 $flagError=1;
                                 $msgError= "Error al grabar tabla histrx: .<br>".$conexion->error;
                         }
                         $stmtHistrx->close();
                   }
               }

            }
            else
            {
                 $flagError=1;
                 $msgError= "Error al actualizar movimiento : .<br>".$conexion->error;
            }
            $stmtUpd->close();
            #-------------graba Traslado de Entrada en bodega destino----------------#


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
