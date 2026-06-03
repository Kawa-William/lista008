<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Medico
{
    private $nome;
    private $crm;
    private $especialidade;

    public function setNome($nome){ $this->nome = $nome; }
    public function getNome(){ return $this->nome; }

    public function setCrm($crm){ $this->crm = $crm; }
    public function getCrm(){ return $this->crm; }

    public function setEspecialidade($especialidade){ $this->especialidade = $especialidade; }
    public function getEspecialidade(){ return $this->especialidade; }

    public function exibir()
    {
        return "Dr(a). {$this->nome} | CRM: {$this->crm} | Especialidade: {$this->especialidade}";
    }
}

$medico = new Medico();
$medico->setNome("Fernanda Souza");
$medico->setCrm("123456");
$medico->setEspecialidade("Cardiologia");

echo $medico->exibir();

?>
</body>
</html>