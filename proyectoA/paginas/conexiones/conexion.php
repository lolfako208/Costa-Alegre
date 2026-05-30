<?php
class conexion{
	//credenciales de la base de datos
	private $host = "localhost";
	private $usuario = "root";
	private $password = "";
	private $base = "costaalegrebd";
	public $sentencia;

	private $rows = array();
	private $conexion;

	//abre la conexion a la base de datos
	private function abrir_conexion(){
		$this->conexion=new mysqli($this->host, $this->usuario, $this->password, $this->base);
	}

	//cierra la conexion a la base de datos
	private function cerrar_conexion(){
		$this->conexion->close();
	}

	//ejecuta sentencias que no devuelven resultados (insert, update, delete)
	public function ejecutar_sentencia(){
		$this->abrir_conexion();
		$bandera = $this->conexion->query($this->sentencia);
		$this->cerrar_conexion();
		return $bandera;
	}

	//ejecuta sentencias que devuelven resultados (select)
	public function obtener_sentencia(){
		$this->abrir_conexion();
		$result = $this->conexion->query($this->sentencia);
		return $result;
	}

}

?>