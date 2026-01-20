<?php
class pessoa{
    private $nome;
    private $idade;
    private $email;
    private $corgavorita;

    public function __construct{
        $nome,
        $idade,
        $email,
        $corgavorita}{
            $this -> nome = $nome;
            $this -> idade = $idade;
            $this -> email = $email;
            $this -> corfavorita = $corgavorita;
        }

        public function pegarnome(){
            return "Olá meu nome e{$this -> nome}";

        }

        public function pegaridade(){
            return "Minha idade e{$this -> $idade}";
        }

        public function pegaremail(){
            return "Meu email e {$this ->email}";
        }

        public function pegarcorfavorita(){
            return "Olá meu nome é {$this -> $corgavorita}";
        }
    }
$usuario = new pessoa("Jeovana Barbosa",20,"jeovana.nascimento@gmail.com","preto e vermelho");
echo $usuario ->apresentar();
?>
