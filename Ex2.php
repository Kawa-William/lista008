<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Aluno
{
    private $nome;
    private $matricula;
    private $nota;

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getMatricula()
    {
        return $this->matricula;
    }

    public function setMatricula($matricula)
    {
        $this->matricula = $matricula;
    }

    public function getNota()
    {
        return $this->nota;
    }

    public function setNota($nota)
    {
        if ($nota >= 0 && $nota <= 10) {
            $this->nota = $nota;
        }
    }

    public function exibir()
    {
        return "Aluno: {$this->nome} | Matrícula: {$this->matricula} | Nota: {$this->nota}";
    }
}

$aluno = new Aluno();
$aluno->setNome("Lucas");
$aluno->setMatricula("2025001");
$aluno->setNota(12);
$aluno->setNota(8.5);

echo $aluno->exibir();

?>
</body>
</html>