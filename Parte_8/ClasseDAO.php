<?php

// Tipos de functions em Classes:

// public:  Essa função do tipo pública , pode ser herdada ou receber uma herança!

// private:  ESsa função não pode receber ou realizar herança entre Classes, ela apenas auxilia funções públicas na classe da qual ela pertence!

// public static:  Essa função do tipo pública, pode ser herdada ou receber uma herança, porém se for do tipo static, 
//ela NUNCA sofrera alterações em seu conteúdo e forma de ser executada!

// private static: Essa função não pode receber ou realizar herança entre Classes, ela apenas auxilia funções publicas na Classe da qual ela pertence,
// porem se for do tipo static, ela NUNCA sofrera alterações em seu conteúdo e forma de ser executada!
  


class ClassDAO{
    public function CalcularCombustivel($tipo, $volume){
        if($tipo ==''||$volume == ''){
            return 0;
        }else{
            if($tipo == 0){
                $ret = $volume * 3.09;
                return $ret;
            }elseif($tipo == 1){
                $ret = $volume * 4.10;
                return $ret;
            }
        }
    }


    public function Conversor($uniMedida, $temp){
        if($uniMedida ==''|| $temp== ''){
            return 0;
        }else{
           if($uniMedida == 0){
            $ret = ($temp * 1.8) + 32;
            return $ret;
           }elseif($uniMedida == 1){
            $ret = ($temp - 32) / 1.8;
            return $ret;
           }
        }
    }
    
}

