<?php
require_once 'modelo/alumno.php';

$alumno = new Alumno();

$alumno->Nombre = 'Agustin';
$alumno->Apellido = 'Barriento';
$alumno->Curso = 'Tecnico Analista Funcional de Sistemas Informaticos';
$alumno->Division = '2do año';

$alumno->MostrarAlumno();
