<?php
require_once 'modelo/alumno.php';
require_once 'modelo/curso.php';

$alumno1 = new Alumno();
$alumno1->Nombre = "Juan";
$alumno1->Apellido = "Perez";
$alumno1->Dni = "12345678";

$alumno2 = new Alumno();
$alumno2->Nombre = "Maria";
$alumno2->Apellido = "Gomez";
$alumno2->Dni = "87654321";

$alumno3 = new Alumno();
$alumno3->Nombre = "Carlos";
$alumno3->Apellido = "Lopez";
$alumno3->Dni = "11223344";

$curso = new Curso();
$curso->NombreCurso = "Analisis de Sistemas";
$curso->Horas = '17';
$curso->Alumnos []= $alumno1;
$curso->Alumnos []= $alumno2;
$curso->Alumnos []= $alumno3;
$curso->MostrarCurso();