<?php
class Curso
{
    public $NombreCurso;
    public $Alumnos = [];
    public $Horas;
    public function MostrarCurso()
    {
        echo "Curso: " . $this->NombreCurso . "<br>";
        echo "Horas: " . $this->Horas . "<br><br>";
        foreach ($this->Alumnos as $alumno) {
            echo "Nombre: " . $alumno->Nombre . "<br>";
            echo "Apellido: " . $alumno->Apellido . "<br>";
            echo "DNI: " . $alumno->Dni . "<br><br>";
        }
    }
}
