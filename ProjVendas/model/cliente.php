<?php
require "pessoa.php";
class Cliente extends Pessoa {
    private $cod;
    
        public function __construct($cod, $nome){
        parent::__construct($nome);
        $this->$cod = $cod;
    }
}