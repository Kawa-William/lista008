<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class ContaDeEnergia
{
    private $titular;
    private $consumoKwh;
    private $tarifaPorKwh;

    public function setTitular($titular){ $this->titular = $titular; }

    public function setConsumoKwh($consumo)
    {
        if($consumo >= 0){
            $this->consumoKwh = $consumo;
        }
    }

    public function setTarifaPorKwh($tarifa)
    {
        if($tarifa > 0){
            $this->tarifaPorKwh = $tarifa;
        }
    }

    public function exibir()
    {
        $total = $this->consumoKwh * $this->tarifaPorKwh;

        return "Titular: {$this->titular} | Consumo: {$this->consumoKwh} kWh | Tarifa: R$ {$this->tarifaPorKwh}/kWh | Total: R$ {$total}";
    }
}

$conta = new ContaDeEnergia();
$conta->setTitular("João");
$conta->setConsumoKwh(250);
$conta->setTarifaPorKwh(-1);
$conta->setTarifaPorKwh(0.85);

echo $conta->exibir();

?>
</body>
</html>