<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Imovel
{
    private $endereco;
    private $areaM2;
    private $valorAluguel;

    public function setEndereco($endereco){ $this->endereco = $endereco; }

    public function setAreaM2($area)
    {
        if($area > 0){
            $this->areaM2 = $area;
        }
    }

    public function setValorAluguel($valor)
    {
        if($valor >= 0){
            $this->valorAluguel = $valor;
        }
    }

    public function exibir()
    {
        return "Imóvel: {$this->endereco} | Área: {$this->areaM2} m² | Aluguel: R$ {$this->valorAluguel}/mês";
    }
}

$imovel = new Imovel();
$imovel->setEndereco("Rua das Flores, 100");
$imovel->setAreaM2(80);
$imovel->setValorAluguel(-500);
$imovel->setValorAluguel(1800);

echo $imovel->exibir();

?>
</body>
</html>