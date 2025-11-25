<?php
class Invoker{
    public $list = [];

     static public function run(){
        try {
            if(empty(self::$list)){
                throw new Exception('Lista vazia!');
            }

        } catch (\Exception $e) {
            echo "Ocorreu um erro\n\t\t-> $e->getMessage()";
        }
    }
}