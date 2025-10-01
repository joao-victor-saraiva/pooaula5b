<?php
    class Dados{
        private $nome;
        private $email;
        private $idade;
        private $salario;
        private $pensao;
        private $liquido;
        //faça get e set das variaveis acima

        //setter
        public function setNome($nom){
            $this->nome = $nom;
        }

        public function setEmail($ema){
            $this->email = $ema;
        }

        public function setIdade($ida){
            $this->idade = $ida;
        }

        public function setSalario($sal){
            $this->salario = $sal;
        }

        public function setPensao($pen){
            $this->pensao = $pen;
        }

        public function setliquido($liq){
            $this->liquido = $liq;
        }

        //getter
        public function getNome(){
            return $this->nome;
        }

        public function getEmail(){
            return $this->email;
        }

        public function getIdade(){
            return $this->idade;
        }

        public function getSalario(){
            return $this->salario;
        }

        public function getPensao(){
            return $this->pensao;
        }

        public function getLiquido(){
            return $this->liquido;
        }
    }
?>