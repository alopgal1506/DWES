<?php
require_once 'EscuelaDB.php';
class AlumnoAsignatura{

    public function matricular($matricula, $codigo){
        $conexion = EscuelaDB::connectDB();
        $insercion = "INSERT INTO matricula_asignatura (matricula, codigo) VALUES ($matricula,$codigo)";
        $conexion->exec($insercion);
        $conexion = null;
    }

    public function desmatricular($matricula, $codigo){
        $conexion = EscuelaDB::connectDB();
        $borrado = "DELETE FROM matricula_asignatura WHERE matricula=$matricula and codigo=$codigo";
        $conexion->exec($borrado);
        $conexion = null;
    }

    public function AsignaturasDisponibles(){
        $conexion = EscuelaDB::connectDB();
        $consulta = "SELECT a.codigo, a.nombre FROM asignatura a LEFT JOIN matricula_asignatura m ON a.codigo = m.codigo 
        WHERE m.codigo IS NULL";
        $consulta = $conexion->query($consulta);
        $asignaturas = [];
         while ($registro = $consulta->fetchObject()) {
            $asignaturas[] = new Asignatura($registro->codigo, $registro->nombre);
        }
        $conexion = null;
        return $asignaturas;
    }

}

?>