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
        $v_criterio= $_POST['Criterio'];
        $html='';
        $sql   ="SELECT descripciontipodocumento AS TipDoc, IdCliente AS Id,CedulaRUC AS Ruc,".
                  " CONCAT(IFNULL(Apellidos,''),IFNULL(Nombres,'')) AS Nombres,Telefonos AS Telefono,Email as email, ".
                  " direccion as direccion FROM clientes ".
                  " INNER JOIN admtipodocumento ON clientes.IDTIPODOCUMENTO = admtipodocumento.IDTIPODOCUMENTO ".
                  " AND (Apellidos LIKE ? or Nombres LIKE ?)";

        $stmt = $conexion->prepare($sql);
        $like = "%".$v_criterio."%";
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        $rs = $stmt->get_result();

        while($row = mysqli_fetch_array($rs))
        {
            $html.="<a href='#' class='list-group-item' tipdoc='".htmlspecialchars(utf8_encode($row['TipDoc']), ENT_QUOTES, 'UTF-8')."' direccion='".htmlspecialchars($row['direccion'], ENT_QUOTES, 'UTF-8')."' email='".htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8')."' telefonos='".htmlspecialchars($row['Telefono'], ENT_QUOTES, 'UTF-8')."' cedula='".htmlspecialchars($row['Ruc'], ENT_QUOTES, 'UTF-8')."' id='".htmlspecialchars($row['Id'], ENT_QUOTES, 'UTF-8')."' value='".htmlspecialchars($row['Nombres'], ENT_QUOTES, 'UTF-8')."'>".htmlspecialchars($row['Nombres'], ENT_QUOTES, 'UTF-8')."</a>";
        }

        echo $html;
    }
