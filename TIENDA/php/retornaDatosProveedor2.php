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
        $sql   ="SELECT IdProveedor AS Id, RUC AS Ruc,".
                  " DescripcionProveedor AS Nombres ".
                  " FROM proveedores where DescripcionProveedor LIKE ? ";

        $stmt = $conexion->prepare($sql);
        $like = "%".$v_criterio."%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $rs = $stmt->get_result();

        while($row = mysqli_fetch_array($rs))
        {
            $html.="<a href='#' class='list-group-item'  ruc='".htmlspecialchars($row['Ruc'], ENT_QUOTES, 'UTF-8')."' id='".htmlspecialchars($row['Id'], ENT_QUOTES, 'UTF-8')."' value='".htmlspecialchars($row['Nombres'], ENT_QUOTES, 'UTF-8')."'>".htmlspecialchars($row['Nombres'], ENT_QUOTES, 'UTF-8')."</a>";
        }

        echo $html;
    }
