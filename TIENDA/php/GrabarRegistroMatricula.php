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
            $v_usuario          = $_SESSION['user'];
            $v_IdCurso          = $_POST['Curso'];
            $v_IdRepresentante  = $_POST['IdRepresentante'];
            $v_IdEstudiante     = $_POST['IdEstudiante'];
            $v_CedulaEstudiante = $_POST['CedulaEstudiante'];
            $v_PersonaInscribe  = $_POST['PersonaMatricula'];

            $SqlProfile= "SELECT * FROM systemprofile";
            $rs                 = mysqli_query($conexion,$SqlProfile);
            $reg                = mysqli_fetch_assoc($rs);
            $v_numMeses         = $reg['MesesEscolares'];

            ############################
            # Obtiene valor de la beca
            #############################
            $v_valorMatricula   = 0;
            $v_valorPension     = 0;

            $stmtCursos = $conexion->prepare("SELECT * FROM cursos WHERE idcurso = ?");
            $stmtCursos->bind_param("i", $v_IdCurso);
            $stmtCursos->execute();
            $rs = $stmtCursos->get_result();
            $reg = mysqli_fetch_assoc($rs);
            $idNivel = $reg['IdNivel'];
            $stmtCursos->close();

            $stmtNiveles = $conexion->prepare("SELECT * FROM niveles WHERE idNivel = ?");
            $stmtNiveles->bind_param("i", $idNivel);
            $stmtNiveles->execute();
            $rs = $stmtNiveles->get_result();
            $reg=mysqli_fetch_assoc($rs);
            $v_valorMatricula   = $reg['ValorMatricula'];
            $v_valorPension     = $reg['ValorPension'];
            $stmtNiveles->close();

            #---Obtiene valores de la becas si tuviese---------------
            $stmtAlumno = $conexion->prepare("SELECT IdBeca FROM alumnos WHERE IdAlumno = ?");
            $stmtAlumno->bind_param("i", $v_IdEstudiante);
            $stmtAlumno->execute();
            $rs = $stmtAlumno->get_result();
            $reg_alumnos= mysqli_fetch_assoc($rs);
            $IdBeca = $reg_alumnos['IdBeca'];
            $stmtAlumno->close();

            #----- beca ------------------------------------------
            $stmtBeca = $conexion->prepare("SELECT * FROM becas WHERE idbeca = ?");
            $stmtBeca->bind_param("i", $IdBeca);
            $stmtBeca->execute();
            $rsbeca = $stmtBeca->get_result();
            $reg_beca = mysqli_fetch_assoc($rsbeca);
            $v_DescuentoBeca=$reg_beca['porcentaje'];
            $stmtBeca->close();

            #---------calcula valores ya con descuentos de la beca------------
            $v_vDescuentoMatricula=0;
            $v_vDescuentoPension=0;

            $v_vDescuentoMatricula=$v_valorMatricula*($v_DescuentoBeca/100);
            $v_valorMatricula=$v_valorMatricula-$v_vDescuentoMatricula;

            $v_vDescuentoPension=$v_valorPension*($v_DescuentoBeca/100);
            $v_valorPension=$v_valorPension-$v_vDescuentoPension;
            #---------Graba en tabla registro_matricula--------------------
            $stmtMat = $conexion->prepare("INSERT INTO registromatricula VALUES (0, ?, ?, ?, ?, now(), ?, 'A', ?, now())");
            $stmtMat->bind_param("iissss", $v_IdRepresentante, $v_IdEstudiante, $v_CedulaEstudiante, $v_IdCurso, $v_PersonaInscribe, $v_usuario);
            if ($stmtMat->execute())
            {
                $IdRegistroMatricula=  mysqli_insert_id($conexion);
                $stmtMat->close();

                $stmtOblig1 = $conexion->prepare("INSERT INTO registroobligaciones VALUES(?, ?, ?, 'M', '0', 'Matricula', ?, 0, ?, now(), null, 'P')");
                $stmtOblig1->bind_param("iiidd", $IdRegistroMatricula, $v_IdRepresentante, $v_IdEstudiante, $v_valorMatricula, $v_valorMatricula);
                if ($stmtOblig1->execute()){}else
                {
                     echo "Error al grabar: .<br>".$conexion->error;
                }
                $stmtOblig1->close();

                for($i=1;$i<=$v_numMeses;$i++)
                {
                    $stmtOblig2 = $conexion->prepare("INSERT INTO registroobligaciones VALUES(?, ?, ?, 'P', ?, ?, ?, 0, ?, now(), null, 'P')");
                    $stmtOblig2->bind_param("iiiisdd", $IdRegistroMatricula, $v_IdRepresentante, $v_IdEstudiante, $i, "Pension ".$i, $v_valorPension, $v_valorPension);
                    if ($stmtOblig2->execute()){}else
                    {
                         echo "Error al grabar: .<br>".$conexion->error;
                    }
                    $stmtOblig2->close();
                }
            }
            else
            {
                 echo "Error al grabar: ".$conexion->error;
                 $stmtMat->close();
            }

            $conexion->close();
        }
