<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

class Produto
{
    private $nome;
    private $preco;
    private $estoque;

    public function setNome($nome){ $this->nome = $nome; }
    public function getNome(){ return $this->nome; }

    public function setPreco($preco)
    {
        if($preco >= 0){
            $this->preco = $preco;
        }
    }

    public function getPreco(){ return $this->preco; }

    public function setEstoque($estoque)
    {
        if($estoque >= 0){
            $this->estoque = $estoque;
        }
    }

    public function getEstoque(){ return $this->estoque; }

    public function exibir()
    {
        return "Produto: {$this->nome} | Preço: R$ {$this->preco} | Estoque: {$this->estoque} unidades";
    }
}

$produto = new Produto();
$produto->setNome("Notebook");
$produto->setPreco(3500);
$produto->setEstoque(-5);
$produto->setEstoque(10);

echo $produto->exibir();

?>
</body>
</html>