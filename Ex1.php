<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Livro
{
    private $titulo;
    private $autor;
    private $preco;

    public function getTitulo()
    {
        return $this->titulo;
    }

    public function setTitulo($titulo)
    {
        $this->titulo = $titulo;
    }

    public function getAutor()
    {
        return $this->autor;
    }

    public function setAutor($autor)
    {
        $this->autor = $autor;
    }

    public function getPreco()
    {
        return $this->preco;
    }

    public function setPreco($preco)
    {
        if ($preco >= 0) {
            $this->preco = $preco;
        }
    }

    public function exibir()
    {
        return "Livro: {$this->titulo} | Autor: {$this->autor} | Preço: R$ {$this->preco}";
    }
}

$livro = new Livro();
$livro->setTitulo("Dom Casmurro");
$livro->setAutor("Machado de Assis");
$livro->setPreco(-50);
$livro->setPreco(39.99);

echo $livro->exibir();

?>
</body>
</html>