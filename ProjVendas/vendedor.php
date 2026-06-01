<?php
require "pessoa.php";

class Vendedor extends Pessoa {
    private $codFunc;    

    public function __construct($codFunc, $nome){
        parent::__construct($nome);
        $this->$codFunc = $codFunc;
    }
}