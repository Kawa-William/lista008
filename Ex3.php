<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Funcionario
{
    private $nome;
    private $cargo;
    private $salario;

    public function getNome(){ return $this->nome; }
    public function setNome($nome){ $this->nome = $nome; }

    public function getCargo(){ return $this->cargo; }
    public function setCargo($cargo){ $this->cargo = $cargo; }

    public function getSalario(){ return $this->salario; }

    public function setSalario($salario)
    {
        if($salario >= 0){
            $this->salario = $salario;
        }
    }

    public function exibir()
    {
        return "Funcionário: {$this->nome} | Cargo: {$this->cargo} | Salário: R$ {$this->salario}";
    }
}

$funcionario = new Funcionario();
$funcionario->setNome("Carlos");
$funcionario->setCargo("Programador");
$funcionario->setSalario(-1000);
$funcionario->setSalario(5000);

echo $funcionario->exibir();

?>
</body>
</html>