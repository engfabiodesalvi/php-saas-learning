<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';


use Engfabiodesalvi\PhpVariaveis\Tipos\ArrayType;
use Engfabiodesalvi\PhpVariaveis\Tipos\BooleanType;
use Engfabiodesalvi\PhpVariaveis\Tipos\ConstantType;
use Engfabiodesalvi\PhpVariaveis\Tipos\DateType;
use Engfabiodesalvi\PhpVariaveis\Tipos\FloatType;
use Engfabiodesalvi\PhpVariaveis\Tipos\IntegerType;
use Engfabiodesalvi\PhpVariaveis\Tipos\NullType;
use Engfabiodesalvi\PhpVariaveis\Tipos\StringExemplo;
use Engfabiodesalvi\PhpVariaveis\Tipos\StringType;

use Engfabiodesalvi\PhpVariaveis\Utils\Calculo;
use Engfabiodesalvi\PhpVariaveis\Utils\Debugger;
use Engfabiodesalvi\PhpVariaveis\Utils\NovaLinha;

use Engfabiodesalvi\PhpVariaveis\Models\Cliente;
use Engfabiodesalvi\PhpVariaveis\Models\Pedido;

//---------------

// Forma 1 de chamar funções de dentro de classes
// Função Anônima

// Para funções puras (não é o caso)
// use function Engfabiodesalvi\PhpVariaveis\Utils\NovaLinha\newLine;

// Para funções estáticas
// Cria a função anônima que envelopa a chamada (Caso 1 resolvido)
// $newLine = function($texto) {
//     return NovaLinha::newLine($texto);
// };

// Chama de forma simples
// $newLine("Minha String Aqui");

//---------------

// Forma 2 de chamar funções de dentro de classes
// Sintaxe mderna do php 8.1+

//$newLine = NovaLinha::newLine(...);

//---------------

// Forma 3 de chamar funções de dentro de classes
// Formato Array (PHP antigo)

// $newLine = [NovaLinha::class, 'newLine'];

// Chama passando a string
// $newLine("Minha String Aqui");

//---------------

// Forma 4 de chamar funções de dentro de classes
// Arrow Function (PHP 7.4+)

// Define a chamada simplificada em uma linha
// Adicina o texto em uma nova linha
$newLine = fn($texto) => NovaLinha::newLine($texto);

// Checa se a variável é do tipo nulo
$isNull = fn($variable) => NullType::isNull($variable);

// Get dumper
$getVarDump = fn($value) => Debugger::getVarDump($value);

// Get print_r
$getPrintR = fn($value) => Debugger::getPrinR($value);
// Chama passando a string
// $newLine("Minha String Aqui");

//---------------

echo "<h1>"
    . StringExemplo::executar()
    . "</h1>";

// echo "</br>";

// Uso de "." para concatenar  retorno de uma função a uma string 
echo "<h2>Exemplo do tipo string</h2>"
    . StringType::exemplo();

echo "<h2>Exemplo do tipo integer</h2>"
    . IntegerType::exemplo();

echo "<h2>Exemplo do tipo float</h2>"
    . FloatType::exemplo();

echo "<h2>Exemplo do tipo boolean</h2>"
    . BooleanType::exemplo();

echo "<h2>Exemplo do tipo array</h2>"
    . ArrayType::example();

echo "<h2>Exemplo do tipo date</h2>"
    . DateType::exemploDate()
    . $newLine(DateType::exemploSimples())
    . $newLine(DateType::exemploMedio())
    . $newLine(DateType::exemploComplexo())
    . $newLine(DateType::exemploCarbon());

echo "<h2>Exemplo do tipo constante</h2>"
    . ConstantType::exemplo();


$cpfCliente = null;
$listaIdsCompras = [344, 874, 988];

echo "<h2>Exemplo do tipo null</h2>"
    . "\$cpfCliente:"
    . $newLine($isNull($cpfCliente))
    . $newLine("")
    . $newLine("\$listaIdsCompras: ")    
    . $newLine($isNull($listaIdsCompras));        

$combustivel = 80;
$pedagios = 20;
$receita = 250;

echo "<h2>Exemplo do calculo de lucro aceitando int ou float (união de tipos) e realizando type castig (conversão de tipos)</h2>"
    . "\$combustivel = 80;"
    . $newLine("\$pedagios = 20;")
    . $newLine("\$receita = 250;")
    . $newLine(Calculo::lucro(
        (string)$combustivel, 
        (string)$pedagios, 
        (string)$receita))
    . $newLine(Calculo::lucro2($combustivel, $pedagios, $receita));

echo "<h2>Exemplo do calculo de total de vendas</h2>"
    . Calculo::totalVendas();

$cliente = new Cliente('João da Silva', 'São José Do Rio Preto');

echo "<h2>Exemplo de inclusão de cliente e uso do escopo global</h2>"
    . "Usuário incluído: "
    . $newLine("&nbsp;&nbsp;&nbsp;&nbsp;Nome: {$cliente->getNome()}")
    . $newLine("&nbsp;&nbsp;&nbsp;&nbsp;Cidade: {$cliente->getCidade()}")
    . $newLine("Usuário incluído (global):")
    . $newLine("&nbsp;&nbsp;&nbsp;&nbsp;Nome: {$cliente->getNomeExample()}")
    . $newLine("&nbsp;&nbsp;&nbsp;&nbsp;Cidade: {$cliente->getCidadeExample()}");
    


$numero = 234904;

// native Randomizer object
$randomizer = new \Random\Randomizer();

$itens = [
    [
        'id'          => 1,
        'nome'        => 'Wireless Headphones',
        'categoria'   => 'Electronics',
        'descricao'   => 'Over-ear noise-canceling bluetooth headphones.',
        'quantidade'  => $randomizer->getInt(5, 50), // Replaces rand()
        'preco'       => round($randomizer->getFloat(49, 299), 2) // Replaces lcg_value()
    ],
    [
        'id'          => 2,
        'nome'        => 'Running Shoes',
        'categoria'   => 'Footwear',
        'descricao'   => 'Lightweight breathable sneakers for long distance.',
        'quantidade'  => $randomizer->getInt(3, 30),
        'preco'       => round($randomizer->getFloat(59, 150), 2)
    ],
    [
        'id'          => 3,
        'nome'        => 'Organic Coffee Beans',
        'categoria'   => 'Groceries',
        'descricao'   => '1kg dark roast single-origin arabica coffee.',
        'quantidade'  => $randomizer->getInt(10, 100),
        'preco'       => round($randomizer->getFloat(12, 35), 2)
    ],
    [
        'id'          => 4,
        'nome'        => 'Ergonomic Office Chair',
        'categoria'   => 'Furniture',
        'descricao'   => 'High-back mesh chair with lumbar support.',
        'quantidade'  => $randomizer->getInt(2, 15),
        'preco'       => round($randomizer->getFloat(180, 450), 2)
    ],
    [
        'id'          => 5,
        'nome'        => 'Stainless Steel Water Bottle',
        'categoria'   => 'Accessories',
        'descricao'   => 'Vacuum insulated 750ml thermal flask.',
        'quantidade'  => $randomizer->getInt(20, 120),
        'preco'       => round($randomizer->getFloat(15, 40), 2)
    ]
];

$dataCriacao = new DateTimeImmutable(
    'now', //"2026-06-14 10:30:25",//'now' or 'YYYY-MM-DD HH:MM:SS'
    new DateTimeZone('America/Sao_Paulo')
);

$pedido = new Pedido(    
    $cliente,
    $numero,
    $itens,
    $dataCriacao
);

$pedidoArray = $pedido->getArray();

echo "<h2>Exemplo de criação de pedido</h2>"
    . "Pedido ID: " . $pedido->getId()
    . $newLine("Resumo do pedido:")
    . $newLine($pedido->toString())
    . $newLine("")
    . $newLine("Pedido em forma de array:")
    . $newLine("")
    . $newLine("dump_var():")
    . $newLine(
        $getVarDump($pedidoArray)
    )
    . $newLine("")
    . $newLine("print_r():")
    . $newLine(
        $getPrintR($pedidoArray)
    );   
    
echo "<h2>Exemplo de comparação fraca e forte</h2>"
    . "Fraca: 1 == \"1\" = " . $getVarDump(1 == "1")
    . $newLine("Fraca: 1 != \"1\" = " . $getVarDump(1 != "1"))
    . $newLine("Forte: 1 === \"1\" = " . $getVarDump(1 === "1"))
    . $newLine("Forte: 1 !== \"1\" = " . $getVarDump(1 !== "1"));

// > Verificando tipos
// var_dump($idade)


// Iniciar o servidor na pasta public!!
// $ php -S localhost:8000 -t public
// ou
// $ composer start_public

// Encerrar o serviço do servidor a força
// $ killall -9 php

// Após adiconar novas classes
// $ composer dump-autoload
// ou utilizar "-o" ("optimize")
// $ composer dump-autoload -o

// Validar
// $ composer validate





// Após inclusão de bibliotecas
//
// Esse é um problema muito comum no VS Code. O editor armazena um índice das classes na memória e, quando você instala um pacote novo pelo terminal, o VS Code não atualiza o cache de inteligência (IntelliSense) automaticamente, exibindo linhas vermelhas de erro ou não autocompletando o código, mesmo que o PHP execute sem problemas. [1] 
// Para forçar o VS Code a atualizar o contexto de compilação e leitura, siga estes passos:
// ## 1. Limpe o Cache da Extensão de PHP
// A maioria dos desenvolvedores PHP usa a extensão PHP Intelephense ou PHP Extension Pack. Elas travam o cache facilmente.

//    1. Abra a Paleta de Comandos do VS Code: pressione Ctrl + Shift + P (Windows/Linux) ou Cmd + Shift + P (Mac).
//    2. Digite: Intelephense: Index workspace e aperte Enter.
//    3. Se não resolver, digite: Developer: Reload Window para reiniciar o VS Code sem fechar o projeto.

// ## 2. Sincronize o Composer pelo Terminal do VS Code
// Certifique-se de que o VS Code gerou o mapa de classes otimizado rodando este comando no terminal embutido dele:

// composer dump-autoload -o

// O parâmetro -o (optimize) força a criação de um mapa estático, facilitando a leitura por parte das extensões do editor.
// ## 3. Verifique a pasta .vscode (Se houver)
// Se o VS Code continuar cego para o pacote ramsey/uuid, pode ser que a pasta vendor/ esteja listada para ser ignorada nas configurações do seu editor.

// * Abra o arquivo de configurações (settings.json).
// * Certifique-se de que "search.exclude" ou "files.exclude" não estejam ocultando a pasta vendor. [2] 

// Se o aviso vermelho persistir, me diga:

// * Qual é a extensão de PHP que você tem instalada no seu VS Code (ex: PHP Intelephense, PHP Tools ou PHP Language Server)?
// * O código chega a rodar com sucesso no navegador/terminal e o erro é apenas visual no VS Code, ou ocorre uma falha real de execução?


// [1] [https://www.reddit.com](https://www.reddit.com/r/webdev/comments/jmsrgc/vs_code_throwing_a_syntax_error_somewhere_and_i/?tl=pt-br)
// [2] [https://www.freecodecamp.org](https://www.freecodecamp.org/portuguese/news/o-que-fazer-quando-o-live-server-do-visual-studio-code-nao-funciona/)


// 1. Limpar e Forçar Reindexação Bruta
// - Pressione Ctrl + Shift + P (Windows/Linux) ou Cmd + Shift + P (Mac) para abrir a barra de comandos do VS Code.
// - Digite e selecione: Intelephense: Cancel indexing (caso haja algum processo travado em segundo plano).
// - Abra a barra de comandos novamente e selecione: Intelephense: Clear cache and reload.