<?php
class Persona{

    private String $nombre;

    public function setNombre(String $nom){
        $this -> nombre=$nom;
    }

    public function imprimir(){
        echo $this->nombre;
        echo "<br>";
    }
}
/*
$hector = new Persona();
$hector->setNombre("Héctor");
$hector->imprimir();
