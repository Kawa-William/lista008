<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Atleta
{
    private $nome;
    private $modalidade;
    private $melhorTempo;

    public function setNome($nome){ $this->nome = $nome; }
    public function setModalidade($modalidade){ $this->modalidade = $modalidade; }

    public function setMelhorTempo($tempo)
    {
        if($tempo > 0){
            $this->melhorTempo = $tempo;
        }
    }

    public function exibir()
    {
        return "Atleta: {$this->nome} | Modalidade: {$this->modalidade} | Melhor Tempo: {$this->melhorTempo}s";
    }
}

$atleta = new Atleta();
$atleta->setNome("Usain Bolt");
$atleta->setModalidade("100m rasos");
$atleta->setMelhorTempo(-9.58);
$atleta->setMelhorTempo(9.58);

echo $atleta->exibir();

?>
</body>
</html>