<?php
require_once 'BibliotecaDB.php';
class Libro
{
    private $id;
    private $titulo;
    private $autor;
    private $editorial;
    private $anio;

    public function __construct( $titulo, $autor, $editorial, $id = 0, $anio=null)
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->editorial = $editorial;
        $this->anio = $anio ?? date('Y');
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }


    public function getTitulo()
    {
        return $this->titulo;
    }


    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;

        return $this;
    }


    public function getAutor()
    {
        return $this->autor;
    }


    public function setAutor($autor)
    {
        $this->autor = $autor;

        return $this;
    }


    public function getEditorial()
    {
        return $this->editorial;
    }


    public function setEditorial($editorial)
    {
        $this->editorial = $editorial;

        return $this;
    }


    public function getAnio()
    {
        return $this->anio;
    }

    public function setAnio($anio)
    {
        $this->anio = $anio;

        return $this;
    }

    public function insert() {
        $conexion = BibliotecaDB::connectDB();
        $insercion = "INSERT INTO libro (titulo, autor, editorial, anio) VALUES ('$this->titulo','$this->autor','$this->editorial', '$this->anio')";
        $conexion->exec($insercion);
        $this->id = (int) $conexion->lastInsertId();
        $conexion = null;
    }

    public function delete(){
        $conexion = BibliotecaDB::connectDB();
        $borrado = "DELETE FROM libro WHERE id='$this->id'";
        $conexion->exec($borrado);
        $conexion = null;
    }

    public function update() {
        $conexion = BibliotecaDB::connectDB();
        $actualiza = "UPDATE libro SET titulo='$this->titulo', autor='$this->autor', editorial='$this->editorial', anio='$this->anio'
        WHERE id='$this->id'";
        $conexion->exec($actualiza);
        $conexion=null;
    }

    public static function getLibro() {
        $conexion = BibliotecaDB::connectDB();
        $seleccion = "SELECT id, titulo, autor, editorial, anio FROM libro ORDER BY anio DESC";
        $consulta = $conexion->query($seleccion);
        $libros = [];
        while ($registro = $consulta->fetchObject()) {
            $libros[] = new Libro($registro->titulo, $registro->autor, $registro->editorial,$registro->id,  $registro->anio);
        }
        $conexion = null;
        return $libros;
    }

    public static function getLibroById($id) {
        $conexion = BibliotecaDB::connectDB();
        $seleccion = "SELECT id, titulo, autor, editorial, anio FROM libro WHERE id='$id'";
        $consulta = $conexion->query($seleccion);
        if ($consulta->rowCount()>0) {
            $registro = $consulta->fetchObject();
            $oferta = new Libro($registro->titulo, $registro->autor, $registro->editorial, $registro->id, $registro->anio);
            $conexion=null;
            return $oferta;
        }else{
            $conexion=null;
            return false;
        }
    }

    public static function contarLibro() {
        $conexion = BibliotecaDB::connectDB();
        $total = (int) $conexion->query("SELECT COUNT(*) FROM libro")->fetchColumn();
        $conexion = null;
        return $total;
    }

     public static function getLibroPaginados($inicio, $porPagina) {
        $conexion = BibliotecaDB::connectDB();
        $seleccion = "SELECT id, titulo, autor, editorial, anio FROM libro ORDER BY id LIMIT :inicio, :porPagina";
        $consulta = $conexion->prepare($seleccion);
        $consulta->bindValue(':inicio', (int)$inicio, PDO::PARAM_INT);
        $consulta->bindValue(':porPagina', (int)$porPagina, PDO::PARAM_INT);
        $consulta->execute();
        $libros = [];
        while ($registro = $consulta->fetchObject()) {
            $libros[] = new Libro($registro->titulo, $registro->autor, $registro->editorial, $registro->id, $registro->anio);
        }
        $conexion = null;
        return $libros;
    }


}
