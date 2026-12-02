<?php
class Alumno {
    private $nombre;
    private $nota;
    private $modulo;
    private $grupo;
    private static $fichero = "alumnos.txt";

    public function __construct($nombre = "", $nota = 0, $modulo = "", $grupo = "") {
        $this->nombre = $nombre;
        $this->nota   = $nota;
        $this->modulo = $modulo;
        $this->grupo  = $grupo;
    }

    public function getNombre() { return $this->nombre; }
    public function getNota()   { return $this->nota; }
    public function getModulo() { return $this->modulo; }
    public function getGrupo()  { return $this->grupo; }

    public function setNota($nota)     { $this->nota = $nota; }
    public function setModulo($modulo) { $this->modulo = $modulo; }
    public function setGrupo($grupo)   { $this->grupo = $grupo; }

    // Objeto -> array asociativo (para json_encode)
    public function toArray() {
        return ['nombre' => $this->nombre, 'nota' => $this->nota,
                'modulo' => $this->modulo, 'grupo' => $this->grupo];
    }

    // Objeto -> linea del txt
    private function toLinea() {
        return "$this->nombre,$this->nota,$this->modulo,$this->grupo";
    }

    // RECUPERACION: lee todo el txt y devuelve un array de objetos
    public static function getAlumnos() {
        $alumnos = [];
        if (!file_exists(self::$fichero)) return $alumnos;

        $f = fopen(self::$fichero, "r");
        while (($linea = fgets($f)) !== false) {
            $d = explode(",", trim($linea));
            if (count($d) < 4) continue; // salta lineas vacias
            $alumnos[] = new Alumno($d[0], $d[1], $d[2], $d[3]);
        }
        fclose($f);
        return $alumnos;
    }

    // RECUPERACION de uno solo por nombre (devuelve objeto o false)
    public static function getAlumnoByNombre($nombre) {
        foreach (self::getAlumnos() as $a) {
            if (strcasecmp($a->getNombre(), $nombre) == 0) return $a;
        }
        return false;
    }

    // SELECT / CONSULTA con filtros opcionales
    public static function select($nombre = null, $modulo = null, $grupo = null, $notaMin = null) {
        $resultado = [];
        foreach (self::getAlumnos() as $a) {
            if (!empty($nombre) && mb_stripos($a->getNombre(), $nombre) === false) continue;
            if (!empty($modulo) && $a->getModulo() != $modulo) continue;
            if (!empty($grupo)  && $a->getGrupo()  != $grupo)  continue;
            if ($notaMin !== null && $notaMin !== "" && $a->getNota() < $notaMin) continue;
            $resultado[] = $a;
        }
        return $resultado;
    }

    // INSERT: anade al final. Devuelve false si ya existe (conflicto 409)
    public function insert() {
        if (self::getAlumnoByNombre($this->nombre)) return false;
        $f = fopen(self::$fichero, "a");
        fwrite($f, $this->toLinea() . PHP_EOL);
        fclose($f);
        return true;
    }

    // UPDATE: reescribe el txt cambiando la linea de ese alumno
    public function update() {
        $alumnos = self::getAlumnos();
        $encontrado = false;
        $f = fopen(self::$fichero, "w"); // "w" = sobrescribe
        foreach ($alumnos as $a) {
            if (strcasecmp($a->getNombre(), $this->nombre) == 0) {
                fwrite($f, $this->toLinea() . PHP_EOL);
                $encontrado = true;
            } else {
                fwrite($f, $a->toLinea() . PHP_EOL);
            }
        }
        fclose($f);
        return $encontrado; // false => 404
    }

    // DELETE: reescribe el txt sin ese alumno
    public function delete() {
        $alumnos = self::getAlumnos();
        $encontrado = false;
        $f = fopen(self::$fichero, "w");
        foreach ($alumnos as $a) {
            if (strcasecmp($a->getNombre(), $this->nombre) == 0) {
                $encontrado = true; // no lo escribimos
            } else {
                fwrite($f, $a->toLinea() . PHP_EOL);
            }
        }
        fclose($f);
        return $encontrado;
    }
}
