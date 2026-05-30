-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 08:42 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `costaalegrebd2`
--

-- --------------------------------------------------------

--
-- Table structure for table `asignaturas`
--

CREATE TABLE `asignaturas` (
  `id` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asignaturas`
--

INSERT INTO `asignaturas` (`id`, `nombre`) VALUES
(1, 'Programación');

-- --------------------------------------------------------

--
-- Table structure for table `asistenciassabatinos`
--

CREATE TABLE `asistenciassabatinos` (
  `id` int(11) NOT NULL,
  `idInscripcion` int(11) NOT NULL,
  `asistencia` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ciclosescolares`
--

CREATE TABLE `ciclosescolares` (
  `id` int(11) NOT NULL,
  `fechaInicio` date NOT NULL,
  `fechaFin` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ciclosescolares`
--

INSERT INTO `ciclosescolares` (`id`, `fechaInicio`, `fechaFin`) VALUES
(1, '2026-02-16', '2026-05-31');

-- --------------------------------------------------------

--
-- Table structure for table `cursos`
--

CREATE TABLE `cursos` (
  `id` int(11) NOT NULL,
  `idAsignatura` int(11) NOT NULL,
  `idCiclo` int(11) NOT NULL,
  `semestre` int(11) NOT NULL,
  `grupo` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cursos`
--

INSERT INTO `cursos` (`id`, `idAsignatura`, `idCiclo`, `semestre`, `grupo`) VALUES
(1, 1, 1, 6, 'B');

-- --------------------------------------------------------

--
-- Table structure for table `evaluaciones`
--

CREATE TABLE `evaluaciones` (
  `id` int(11) NOT NULL,
  `idMatricula` int(11) NOT NULL,
  `idProfesor` int(11) NOT NULL,
  `parcial` int(11) NOT NULL,
  `calificacion` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faltas`
--

CREATE TABLE `faltas` (
  `id` int(11) NOT NULL,
  `idMatricula` int(11) NOT NULL,
  `falta` date NOT NULL,
  `estado` enum('Sin Justificar','Justificada') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `horarios`
--

CREATE TABLE `horarios` (
  `id` int(11) NOT NULL,
  `idCursos` int(11) NOT NULL,
  `dia` enum('lunes','martes','miercoles','jueves','viernes','sabado') NOT NULL,
  `horaInicio` time NOT NULL,
  `horaFin` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `horarios`
--

INSERT INTO `horarios` (`id`, `idCursos`, `dia`, `horaInicio`, `horaFin`) VALUES
(1, 1, 'lunes', '13:10:00', '14:50:00'),
(2, 1, 'viernes', '13:10:00', '15:50:00');

-- --------------------------------------------------------

--
-- Table structure for table `imparte`
--

CREATE TABLE `imparte` (
  `id` int(11) NOT NULL,
  `idProfesor` int(11) NOT NULL,
  `idCurso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `imparte`
--

INSERT INTO `imparte` (`id`, `idProfesor`, `idCurso`) VALUES
(1, 45, 1);

-- --------------------------------------------------------

--
-- Table structure for table `inscripcionessabatinos`
--

CREATE TABLE `inscripcionessabatinos` (
  `id` int(11) NOT NULL,
  `idSabatino` int(11) NOT NULL,
  `idAlumno` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `justificantes`
--

CREATE TABLE `justificantes` (
  `id` int(11) NOT NULL,
  `idAlumno` int(11) NOT NULL,
  `fechaFalta` date NOT NULL,
  `estado` enum('En espera','Rechazada','Aceptada') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `matriculas`
--

CREATE TABLE `matriculas` (
  `id` int(11) NOT NULL,
  `idAlumno` int(11) NOT NULL,
  `idCurso` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sabatinos`
--

CREATE TABLE `sabatinos` (
  `id` int(11) NOT NULL,
  `idProfesor` int(11) NOT NULL,
  `nombre` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` text NOT NULL,
  `apellidos` text NOT NULL,
  `curp` text NOT NULL,
  `correo` text NOT NULL,
  `contraseña` text NOT NULL,
  `rol` enum('administrador','profesor','alumno') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellidos`, `curp`, `correo`, `contraseña`, `rol`) VALUES
(1, 'lol', 'vazban', '000000000000000000', 'lol@vazban.com', 'admin1', 'administrador'),
(2, 'Ethan Gael', 'Acevedo Orozco', '111111111111111111', 'ethan@aceoro.com', 'abc', 'alumno'),
(3, 'Yucari Alejandra', 'Amezcua Verduzco', '222222222222222222', 'yucari@amever.com', 'abcd', 'alumno'),
(4, 'Gael Vicenzo', 'Bayardo Velazquez', '333333333333333333', 'gael@bayvel.com', 'abcde', 'alumno'),
(5, 'Eric', 'Bojado Flores', '444444444444444444', 'eric@bojflo.com', 'abcdef', 'alumno'),
(6, 'Ricardo Manuel', 'Castellanos Munguia', '555555555555555555', 'ricardo@casmun.com', 'abcdefg', 'alumno'),
(7, 'Pablo Israel', 'Cisneros Rodriguez', '666666666666666666', 'pablo@cisrod.com', 'abcdefgh', 'alumno'),
(8, 'Angel Gabriel', 'Contreras Avila', '777777777777777777', 'angel@conavi.com', 'abcdefghi', 'alumno'),
(9, 'Evelyn Abigail', 'Coronado Sandoval', '888888888888888888', 'evelyn@corsan.com', 'abcdefghij', 'alumno'),
(10, 'Jorge Alberto', 'Covarrubias Renteria', '999999999999999999', 'jorge@covren.com', '123', 'alumno'),
(11, 'Andy Emmanuel', 'De Jesus Ascencio', '121212121212121212', 'andy@dejasc.com', '1234', 'alumno'),
(12, 'Luis Armando', 'Escobar Martinez', '131313131313131313', 'luis@escmar.com', '12345', 'alumno'),
(13, 'Jose Manuel', 'Garcia Gerardo', '141414141414141414', 'jose@garger.com', '123456', 'alumno'),
(14, 'Diego Paul', 'Garcia Ubaldo', '151515151515151515', 'diego@garuba.com', '1234567', 'alumno'),
(15, 'Estefania', 'Gonzalez Alvarez', '161616161616161616', 'estefania@gonalv.com', '12345678', 'alumno'),
(16, 'Soren Daniel', 'Guzman Denis', '171717171717171717', 'soren@guzden.com', '123456789', 'alumno'),
(17, 'Elian Aktsini', 'Lamas Arcega', '181818181818181818', 'elian@lamarc.com', '1a', 'alumno'),
(18, 'Itzel Alejandra', 'Lesama Apolinar', '191919191919191919', 'itzel@lesapo.com', '1b', 'alumno'),
(19, 'Pedro Antonio', 'Llerenas Mendoza', '212121212121212121', 'pedro@llemen.com', '1c', 'alumno'),
(20, 'Denis', 'Lopez Velazquez', '232323232323232323', 'denis@lopvel.com', '1d', 'alumno'),
(21, 'Oswaldo Israel', 'Macias Huerta', '242424242424242424', 'oswaldo@machue.com', '1e', 'alumno'),
(22, 'Israel Alejandro', 'Macias Megia', '252525252525252525', 'israel@macmeg.com', '1f', 'alumno'),
(23, 'Audrey Rashid', 'Marin Martinez', '262626262626262626', 'audrey@marmar.com', '1g', 'alumno'),
(24, 'Marely Guadalupe', 'Martinez Hernandez', '272727272727272727', 'marely@marher.com', '1h', 'alumno'),
(25, 'Julian Menatini', 'Martinez Larios', '282828282828282828', 'julian@marlar.com', '1j', 'alumno'),
(26, 'Aldo Roman', 'Mendoza Ceballos', '292929292929292929', 'aldo@menceb', '2a', 'alumno'),
(28, 'Felix Gabriel', 'Morelos Reyes', '313131313131313131', 'felix@morrey.com', '2b', 'alumno'),
(29, 'Valeria', 'Naranjo Millan', '323232323232323232', 'valeria@narmil.com', '2c', 'alumno'),
(30, 'German Roberto', 'Nava Ramos', '343434343434343434', 'german@navram.com', '2e', 'alumno'),
(31, 'Gaddiel Isaac', 'Neri Chavez', '353535353535353535', 'gaddiel@nercha.com', '2f', 'administrador'),
(32, 'Hugo Cesar', 'Ordoñez Martinez', '363636363636363636', 'hugo@ordmar.com', '2g', 'alumno'),
(33, 'Carlos Francisco', 'Orozco Dueñas', '373737373737373737', 'carlos@orodue.com', '2h', 'alumno'),
(34, 'Javier Emmanuel', 'Ramirez Hernandez', '383838383838383838', 'javier@ramher.com', '2i', 'alumno'),
(35, 'Dario', 'Rojas Cortes', '393939393939393939', 'dario@rojcor.com', '2j', 'alumno'),
(36, 'Juan Aaron', 'Romero Moreno', '414141414141414141', 'juan@rommor.com', '3a', 'alumno'),
(37, 'Jose Emmanuel', 'Sierra Angel', '424242424242424242', 'jose@sieang.com', '3b', 'alumno'),
(38, 'Abraham Haziel', 'Tapia Barrios', '434343434343434343', 'abraham@tapbar.com', '3c', 'alumno'),
(39, 'Jose Felix', 'Torres Martinez', '454545454545454545', 'jose@tormar.com', '3d', 'alumno'),
(40, 'Moises', 'Torres Rodriguez', '464646464646464646', 'moises@torrod.com', '3e', 'alumno'),
(41, 'Abril Stephania', 'Vazquez Trillo', '474747474747474747', 'abril@vaztri.com', '3f', 'alumno'),
(42, 'Tania Paola', 'Villa Serratos', '484848484848484848', 'tania@vilser.com', '3f', 'alumno'),
(43, 'Jose Dario', 'Virgen Zamora', '494949494949494949', 'jose@virzam.com', '3g', 'alumno'),
(44, 'Edson Manuel', 'Zepeda Chavez', '515151515151515151', 'edson@zepcha.com', '3h', 'alumno'),
(45, 'Hugo Cesar', 'Ponce Chavez', 'AAAAAAAAAAAAAAAAAA', 'hugo@poncha.com', 'ponce', 'profesor'),
(48, 'Angel', 'Ordoñez Ayala', 'BBBBBBBBBBBBBBBBBB', 'angel@ordaya.com', 'ordoñez', 'profesor'),
(49, 'Pedro', 'De la Cruz Santana', 'CCCCCCCCCCCCCCCCCC', 'pedro@crusan.com', 'santana', 'profesor'),
(50, 'Guadalupe Veronica', 'Arceo Rodriguez', 'DDDDDDDDDDDDDDDDDD', 'guadalupe@arcrod.com', 'arceo', 'profesor'),
(51, 'Daniel', 'Ochoa Torres', 'EEEEEEEEEEEEEEEEEE', 'daniel@ochtor.com', 'ochoa', 'profesor'),
(52, 'Lorena del Carmen', 'Vazquez Banda', '525252525252525252', 'lorena@vazban.com', '3k', 'alumno');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `asignaturas`
--
ALTER TABLE `asignaturas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `asistenciassabatinos`
--
ALTER TABLE `asistenciassabatinos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_asistencias_inscripcion` (`idInscripcion`);

--
-- Indexes for table `ciclosescolares`
--
ALTER TABLE `ciclosescolares`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cursos`
--
ALTER TABLE `cursos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idAsignatura` (`idAsignatura`),
  ADD KEY `idCiclo` (`idCiclo`);

--
-- Indexes for table `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idMatricula` (`idMatricula`,`parcial`),
  ADD KEY `idProfesor` (`idProfesor`);

--
-- Indexes for table `faltas`
--
ALTER TABLE `faltas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_faltas_alumno` (`idMatricula`);

--
-- Indexes for table `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idCursos` (`idCursos`);

--
-- Indexes for table `imparte`
--
ALTER TABLE `imparte`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idProfesor` (`idProfesor`),
  ADD KEY `idCurso` (`idCurso`);

--
-- Indexes for table `inscripcionessabatinos`
--
ALTER TABLE `inscripcionessabatinos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inscripciones_alumno` (`idAlumno`),
  ADD KEY `fk_inscripciones_sabatino` (`idSabatino`);

--
-- Indexes for table `justificantes`
--
ALTER TABLE `justificantes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_justificante_alumno` (`idAlumno`);

--
-- Indexes for table `matriculas`
--
ALTER TABLE `matriculas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idAlumno` (`idAlumno`,`idCurso`),
  ADD KEY `idCurso` (`idCurso`);

--
-- Indexes for table `sabatinos`
--
ALTER TABLE `sabatinos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_sabatinos_profesor` (`idProfesor`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `curp` (`curp`) USING HASH;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `asignaturas`
--
ALTER TABLE `asignaturas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `asistenciassabatinos`
--
ALTER TABLE `asistenciassabatinos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ciclosescolares`
--
ALTER TABLE `ciclosescolares`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cursos`
--
ALTER TABLE `cursos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `evaluaciones`
--
ALTER TABLE `evaluaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `faltas`
--
ALTER TABLE `faltas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `imparte`
--
ALTER TABLE `imparte`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inscripcionessabatinos`
--
ALTER TABLE `inscripcionessabatinos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `justificantes`
--
ALTER TABLE `justificantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `matriculas`
--
ALTER TABLE `matriculas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sabatinos`
--
ALTER TABLE `sabatinos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `asistenciassabatinos`
--
ALTER TABLE `asistenciassabatinos`
  ADD CONSTRAINT `fk_asistencias_inscripcion` FOREIGN KEY (`idInscripcion`) REFERENCES `inscripcionessabatinos` (`id`);

--
-- Constraints for table `cursos`
--
ALTER TABLE `cursos`
  ADD CONSTRAINT `cursos_ibfk_1` FOREIGN KEY (`idAsignatura`) REFERENCES `asignaturas` (`id`),
  ADD CONSTRAINT `cursos_ibfk_2` FOREIGN KEY (`idCiclo`) REFERENCES `ciclosescolares` (`id`);

--
-- Constraints for table `evaluaciones`
--
ALTER TABLE `evaluaciones`
  ADD CONSTRAINT `evaluaciones_ibfk_1` FOREIGN KEY (`idMatricula`) REFERENCES `matriculas` (`id`),
  ADD CONSTRAINT `evaluaciones_ibfk_2` FOREIGN KEY (`idProfesor`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `faltas`
--
ALTER TABLE `faltas`
  ADD CONSTRAINT `fk_faltas_alumno` FOREIGN KEY (`idMatricula`) REFERENCES `matriculas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`idCursos`) REFERENCES `cursos` (`id`);

--
-- Constraints for table `imparte`
--
ALTER TABLE `imparte`
  ADD CONSTRAINT `imparte_ibfk_1` FOREIGN KEY (`idProfesor`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `imparte_ibfk_2` FOREIGN KEY (`idCurso`) REFERENCES `cursos` (`id`);

--
-- Constraints for table `inscripcionessabatinos`
--
ALTER TABLE `inscripcionessabatinos`
  ADD CONSTRAINT `fk_inscripciones_alumno` FOREIGN KEY (`idAlumno`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `fk_inscripciones_sabatino` FOREIGN KEY (`idSabatino`) REFERENCES `sabatinos` (`id`);

--
-- Constraints for table `justificantes`
--
ALTER TABLE `justificantes`
  ADD CONSTRAINT `fk_justificante_alumno` FOREIGN KEY (`idAlumno`) REFERENCES `usuarios` (`id`);

--
-- Constraints for table `matriculas`
--
ALTER TABLE `matriculas`
  ADD CONSTRAINT `matriculas_ibfk_1` FOREIGN KEY (`idAlumno`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `matriculas_ibfk_2` FOREIGN KEY (`idCurso`) REFERENCES `cursos` (`id`);

--
-- Constraints for table `sabatinos`
--
ALTER TABLE `sabatinos`
  ADD CONSTRAINT `fk_sabatinos_profesor` FOREIGN KEY (`idProfesor`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
