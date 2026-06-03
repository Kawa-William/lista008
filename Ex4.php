<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Veiculo
{
    private $marca;
    private $modelo;
    private $ano;

    public function getMarca(){ return $this->marca; }
    public function setMarca($marca){ $this->marca = $marca; }

    public function getModelo(){ return $this->modelo; }
    public function setModelo($modelo){ $this->modelo = $modelo; }

    public function getAno(){ return $this->ano; }

    public function setAno($ano)
    {
        if($ano > 1900){
            $this->ano = $ano;
        }
    }

    public function exibir()
    {
        return "Veículo: {$this->marca} {$this->modelo} | Ano: {$this->ano}";
    }
}

$veiculo = new Veiculo();
$veiculo->setMarca("Toyota");
$veiculo->setModelo("Corolla");
$veiculo->setAno(1800);
$veiculo->setAno(2023);

echo $veiculo->exibir();

?>
</body>
</html>