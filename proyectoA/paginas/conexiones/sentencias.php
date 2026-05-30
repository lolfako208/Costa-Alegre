<?php
//incluye la conexion a la base de datos y la clase conexion
include("conexion.php");
Class objeto extends conexion{
	//*------------ METODOS ADMINISTRADOR ------------*
	public function obtenerRolDeInicio($correo, $contraseña){
		$this->sentencia = "SELECT * FROM usuarios WHERE correo = '$correo' AND contraseña = '$contraseña'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function altaCursoSabatino($idProfesor, $nombre){
		$this->sentencia = "INSERT INTO sabatinos VALUES ('', '$idProfesor', '$nombre');";
		$bandera = $this->ejecutar_sentencia();

	}

	public function altaFalta($idMatricula, $falta, $estado){
		$this->sentencia = "INSERT INTO faltas VALUES ('', '$idMatricula', '$falta', '$estado');";
		$bandera = $this->ejecutar_sentencia();
	}
	
	public function altaHorario($idCursos, $dia, $horaInicio, $horaFin){
		$this->sentencia = "INSERT INTO horarios VALUES ('', '$idCursos', '$dia', '$horaInicio', '$horaFin');";
		$bandera = $this->ejecutar_sentencia();	
	}
	
	public function altausuario($nombre, $apellidos, $curp, $correo, $contraseña, $rol){
		$this->sentencia = "INSERT INTO usuarios VALUES ('', '$nombre', '$apellidos', '$curp', '$correo', '$contraseña', '$rol')";
		$bandera = $this->ejecutar_sentencia();
	}

	public function altaasignatura($nombreasignatura){
		$this->sentencia = "INSERT INTO asignaturas VALUES ('', '$nombreasignatura')";
		$bandera = $this->ejecutar_sentencia();
	}

	public function altaCurso($asignatura, $ciclo, $semestre, $grupo){
		$this->sentencia = "INSERT INTO cursos VALUES ('', '$asignatura', '$ciclo', '$semestre', '$grupo')";
		$bandera = $this->ejecutar_sentencia();
	}

	public function altaInscripcionSabatino($idSabatino, $idAlumno){
		$this->sentencia = "INSERT INTO inscripcionessabatinos VALUES ('', '$idSabatino', '$idAlumno')";
		$bandera = $this->ejecutar_sentencia();
	}

	public function altaMatricula($idalumno, $idcurso){
		$this->sentencia = "INSERT INTO matriculas VALUES ('', '$idalumno', '$idcurso')";
		$bandera = $this->ejecutar_sentencia();
	}

	public function asignarProfesorACurso($idProfesor, $idCurso){
		$this->sentencia = "INSERT INTO imparte VALUES ('', '$idProfesor', '$idCurso')";
		$bandera = $this->ejecutar_sentencia();
	}

	public function guardarAsistenciaSabatino($idInscripcion, $asistencia){
		$this->sentencia = "INSERT INTO asistenciassabatinos VALUES ('', '$idInscripcion', '$asistencia')";
		$bandera = $this->ejecutar_sentencia();
	}

	public function consultaCursosDisponiblesParaAlumno($idAlumno){
		$this->sentencia = "SELECT * FROM cursos WHERE NOT id IN (SELECT idCurso FROM matriculas WHERE idAlumno = '$idAlumno')";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarJustificantesEnEspera(){
		$this->sentencia = "SELECT * FROM justificantes WHERE estado = 'En espera';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarCursosNoInscrito($idCursoMatriculado){
		$this->sentencia = "SELECT idCurso FROM matriculas WHERE idCurso != '$idCursoMatriculado'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function altaciclo($fechaInicio, $fechaFin){
		$this->sentencia = "INSERT INTO ciclosescolares VALUES ('', '$fechaInicio', '$fechaFin')";
		$bandera = $this->ejecutar_sentencia();
	}

	public function cargarusuarios($id){
		$this -> sentencia = "SELECT * FROM usuarios WHERE id = '$id'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function cargarasignaturas($id){
		$this -> sentencia = "SELECT * FROM asignaturas WHERE id = '$id'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarusuarios(){
		$this->sentencia = "SELECT * FROM usuarios;";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarProfesorConSabatinos($idProfesor){
		$this->sentencia = "SELECT * FROM sabatinos WHERE idProfesor = '$idProfesor'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarSabatinosDisponibles($idAlumno){
		$this->sentencia = "SELECT * FROM sabatinos WHERE NOT id IN (SELECT idSabatino FROM inscripcionessabatinos WHERE idAlumno = '$idAlumno')";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultaSabatinosDeAlumno($idAlumno){
		$this->sentencia = "SELECT * FROM inscripcionessabatinos WHERE idAlumno = '$idAlumno'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarAlumnosEnSabatino($idSabatino){
		$this->sentencia = "SELECT * FROM inscripcionessabatinos WHERE idSabatino = '$idSabatino'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarDatosSabatino($idSabatino){
		$this->sentencia = "SELECT * FROM sabatinos WHERE id = '$idSabatino'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarSemestreYGrupo($idCurso){
		$this->sentencia = "SELECT * FROM cursos WHERE id = '$idCurso'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarIDCiclo($idAsignatura){
		$this->sentencia = "SELECT idCiclo FROM cursos WHERE idAsignatura = '$idAsignatura'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarCicloPorID($idCiclo){
		$this->sentencia = "SELECT * FROM ciclosescolares WHERE id = '$idCiclo'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function validarCURPExistente($curp){
		$this->sentencia = "SELECT curp FROM usuarios WHERE curp = '$curp'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function cargarAsistenciasSabatino($idInscripcion){
		$this->sentencia = "SELECT asistencia FROM asistenciassabatinos WHERE idInscripcion = '$idInscripcion'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarAsignatura($idAsignatura){
		$this->sentencia = "SELECT * FROM asignaturas WHERE id = '$idAsignatura';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarAlumnos(){
		$this->sentencia = "SELECT * FROM usuarios WHERE rol = 'alumno';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarCiclosEscolares(){
		$this->sentencia = "SELECT * FROM ciclosescolares;";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarCursos(){
		$this->sentencia = "SELECT * FROM cursos;";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarCursosEspecificos($idCurso){
		$this->sentencia = "SELECT * FROM cursos WHERE id = '$idCurso';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarMatriculas(){
		$this->sentencia = "SELECT * FROM matriculas;";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarasignaturas(){
		$this->sentencia = "SELECT * FROM asignaturas;";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarprofesores(){
		$this->sentencia = "SELECT * FROM usuarios WHERE rol = 'profesor';";
		$resultado = $this->obtener_sentencia();	
		return $resultado;
	}

	public function consultaCursosDisponiblesParaProfesor($idProfesor){
		$this->sentencia = "SELECT * FROM cursos WHERE NOT id IN (SELECT idCurso FROM imparte WHERE idProfesor = '$idProfesor')";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultaCursosQueImparte($idProfesor){
		$this->sentencia = "SELECT idCurso FROM imparte WHERE idProfesor = '$idProfesor'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function bajausuario($id){
		$this->sentencia = "DELETE FROM usuarios WHERE id = '$id'";
		$this->ejecutar_sentencia();
	}

	

	public function modificarusuario($nombre, $apellidos, $curp, $correo, $contraseña, $rol, $id){
		$this -> sentencia = "UPDATE usuarios SET nombre = '$nombre', apellidos = '$apellidos', curp = '$curp', correo = '$correo', contraseña = '$contraseña', rol = '$rol' WHERE id = '$id'";
		$bandera = $this -> ejecutar_sentencia();
	}

	public function modificarEstadoJustificante($estadoActualizado, $idJustificante){
		$this->sentencia = "UPDATE justificantes SET estado = '$estadoActualizado' WHERE id = '$idJustificante'";
		$bandera = $this->ejecutar_sentencia();
	}

	public function modificarEstadoFalta($estadoActualizadoFecha, $idMatricula, $fechaFalta){
		$this->sentencia = "UPDATE faltas SET estado = '$estadoActualizadoFecha' WHERE idMatricula = '$idMatricula' AND DATE(falta) = '$fechaFalta';";
		$bandera = $this->ejecutar_sentencia();
	}

	public function modificarSemestreYGrupo($semestre, $grupo, $idCurso){
		$this->sentencia = "UPDATE cursos SET semestre = '$semestre', grupo = '$grupo' WHERE id = '$idCurso'";
		$bandera = $this -> ejecutar_sentencia();
	}

	public function modificarCicloEscolar($idCiclo, $idCurso){
		$this->sentencia = "UPDATE cursos SET idCiclo = '$idCiclo' WHERE id = '$idCurso'";
		$bandera = $this->ejecutar_sentencia();
	}

	public function modificarasignatura($asignatura, $id){
		$this -> sentencia = "UPDATE cursos SET idAsignatura = '$asignatura' WHERE id = '$id'";
		$bandera = $this -> ejecutar_sentencia();
	}

	//*------------ METODOS PROFESOR ------------*
	public function consultarAlumnosEnCurso($idCurso){
		$this->sentencia = "SELECT idAlumno FROM matriculas WHERE idCurso = '$idCurso';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarAlumnosPorID($idAlumno){
		$this->sentencia = "SELECT * FROM usuarios WHERE id = '$idAlumno'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarEstadoDeJustificantes($idAlumno){
		$this->sentencia = "SELECT * FROM justificantes WHERE idAlumno = '$idAlumno'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarCursoDeAlumno($idAlumno){
		$this->sentencia = "SELECT idCurso FROM matriculas WHERE idAlumno = '$idAlumno';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarMatriculasEspecificas($idAlumno, $curso){
		$this->sentencia = "SELECT id FROM matriculas WHERE idAlumno = '$idAlumno' AND idCurso = '$curso';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarTodasMatriculasEspecificas($idAlumno){
		$this->sentencia = "SELECT * FROM matriculas WHERE idAlumno = '$idAlumno';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}
	
	public function consultarMatriculasEspecificasDeCurso($idAlumno, $idCurso){
		$this->sentencia = "SELECT id FROM matriculas WHERE idAlumno = '$idAlumno' AND idCurso = '$idCurso';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function ponerCalificaciones($idMatricula, $idProfesor, $parcial, $calificacion){
		$this->sentencia = "INSERT INTO evaluaciones VALUES ('', '$idMatricula', '$idProfesor', '$parcial', '$calificacion')";
		$bandera = $this -> ejecutar_sentencia();
	}

	public function consultarParcialesCalificadas($idMatricula){
		$this->sentencia = "SELECT parcial FROM evaluaciones WHERE idMatricula = '$idMatricula'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function modificarCalificaciones($idEvaluacion, $calificacion){
		$this->sentencia = "UPDATE evaluaciones SET calificacion = '$calificacion' WHERE id = '$idEvaluacion'";
		$bandera = $this->ejecutar_sentencia();
	}

	public function consultarEvaluacionEspecifica($idMatricula, $parcial){
		$this -> sentencia = "SELECT * FROM evaluaciones WHERE idMatricula = '$idMatricula' AND parcial = '$parcial'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function cargarTodasEvaluaciones($idMatricula){
		$this -> sentencia = "SELECT * FROM evaluaciones WHERE idMatricula = '$idMatricula' ORDER BY parcial ASC";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarProfesorDeCurso($idCurso){
		$this -> sentencia = "SELECT idProfesor FROM imparte WHERE idCurso = '$idCurso'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarProfesoresPorId($idProfesor){
		$this->sentencia = "SELECT * FROM usuarios WHERE id = '$idProfesor';";
		$resultado = $this->obtener_sentencia();	
		return $resultado;
	}

	public function cargarAlumnosEspecificos($idAlumno){
		$this->sentencia = "SELECT * FROM usuarios WHERE id = '$idAlumno';";
		$resultado = $this->obtener_sentencia();	
		return $resultado;
	}

	public function consultarHorarios($idCurso){
		$this->sentencia = "SELECT * FROM horarios WHERE idCursos = '$idCurso';";
		$resultado = $this->obtener_sentencia();	
		return $resultado;
	}

	public function cargarFaltas($idMatricula){
		$this->sentencia = "SELECT * FROM faltas WHERE idMatricula = '$idMatricula'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function modificarFaltas($idFalta, $falta){
		$this->sentencia = "UPDATE faltas SET falta = '$falta' WHERE id = '$idFalta'";
		$bandera = $this->ejecutar_sentencia();
	}

	public function consultarFalta($idFalta){
		$this->sentencia = "SELECT * FROM faltas WHERE id = '$idFalta'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarFaltaDeAlumno($idMatricula){
		$this->sentencia = "SELECT * FROM faltas WHERE idMatricula = '$idMatricula'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function crearSolicitudJustificante($idAlumno, $fechaFalta, $estado){
		$this->sentencia = "INSERT INTO justificantes VALUES ('', '$idAlumno', '$fechaFalta', '$estado');";
		$bandera = $this->ejecutar_sentencia();
	}

	public function consultarFechasConSolicitud($idAlumno){
		$this->sentencia = "SELECT fechaFalta FROM justificantes WHERE idAlumno = '$idAlumno'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function consultarAsignaturaDeCurso($idCurso){
		$this->sentencia = "SELECT idAsignatura FROM cursos WHERE id = '$idCurso'";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function validarCursoExistente($semestre, $grupo, $idAsignatura, $idCiclo){
		$this->sentencia = "SELECT * FROM cursos WHERE semestre = '$semestre' AND grupo = '$grupo' AND idAsignatura = '$idAsignatura' AND idCiclo = '$idCiclo';";
		$resultado = $this->obtener_sentencia();
		return $resultado;
	}

	public function bajaCurso($id){
		$this->sentencia = "DELETE FROM cursos WHERE id = '$id'";
		$this->ejecutar_sentencia();
	}
}

?>