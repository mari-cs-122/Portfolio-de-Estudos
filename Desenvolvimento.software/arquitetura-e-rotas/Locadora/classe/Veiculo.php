<?php

    abstract class Veiculo {
        protected string $modelo;
        protected string $placa;
        protected float $precoDiaria;
        protected bool $disponivel;


        public function __construct(string $modelo, string  $palca, float $precoDiaria){
            $this->modelo =$modelo;
            $this-> placa =$placa;
            $this-> precoDiaria = $precoDiaria;
            $this-> disponivel = true;
        }
        public function alugar():void{
            $this-> disponivel = false
        }
        public function devolver():void{
            $this-> disponivel = true;
        }
        public function getModelo(): string {
            return $this->modelo;
        }
        public function getPlaca():string{
            return $this->placa;
        }
        public function getPrecoDiaria():float{
            return $this->precoDiaria;
        }
        public function getDisponivel():bool{
            return $this->disponivel ;
        }
        abstract public function getTipo():string;

    }