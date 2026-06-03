<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Sensor
{
    private $identificador;
    private $leituraAtual;
    private $limiteMaximo;

    public function setIdentificador($identificador)
    {
        $this->identificador = $identificador;
    }

    public function setLeituraAtual($leitura)
    {
        $this->leituraAtual = $leitura;
    }

    public function setLimiteMaximo($limite)
    {
        if($limite > 0){
            $this->limiteMaximo = $limite;
        }
    }

    public function exibir()
    {
        return "Sensor: {$this->identificador} | Leitura: {$this->leituraAtual}°C | Limite Máximo: {$this->limiteMaximo}°C";
    }
}

$sensor = new Sensor();
$sensor->setIdentificador("TEMP001");
$sensor->setLeituraAtual(28.5);
$sensor->setLimiteMaximo(-100);
$sensor->setLimiteMaximo(40);

echo $sensor->exibir();

?>
</body>
</html>