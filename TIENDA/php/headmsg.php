<?php
   include("Conexion.php");
   $x_Usuario = $_SESSION['user'];
   $x_IdAlmacen = $_SESSION['idalmacen'];
   $stmt = $conexion->prepare("SELECT * FROM systemprofile, almacenes WHERE IdEmpresa= ?");
   $stmt->bind_param("i", $x_IdAlmacen);
   $stmt->execute();
   $rs = $stmt->get_result();
   $regProfile = $rs->fetch_assoc();
   $stmt->close();
   $x_Empresa = $regProfile['NombreEmpresa'];
   $x_nombreAlmacen = $regProfile['DescripcionAlmacen'];
   $stmt = $conexion->prepare("SELECT * FROM admusuarios WHERE UserName= ?");
   $stmt->bind_param("s", $x_Usuario);
   $stmt->execute();
   $rs = $stmt->get_result();
   $regUsuario = $rs->fetch_assoc();
   $stmt->close();
   $x_NombreUsuario = $regUsuario['NombresUsuario'].' '.$regUsuario['ApellidosUsuario'];
 ?>


   <div style="width:50%;font-size: 11px;color:#B40431;">
        <?php echo 'System ATICUS 1.0 - '.htmlspecialchars($x_Empresa).' '.htmlspecialchars($x_nombreAlmacen).' - '.htmlspecialchars($x_Usuario).' - '.htmlspecialchars($x_NombreUsuario); ?>
   </div>
