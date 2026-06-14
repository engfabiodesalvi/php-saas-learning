# PHP Variáveis - Composer, PSR-4 e Tipos de Dados

## Objetivo do Projeto

Este projeto foi criado com o objetivo de estudar PHP moderno utilizando Composer, Autoload PSR-4 e Tipagem Forte, aplicando os conceitos fundamentais de variáveis e tipos de dados em um cenário próximo ao encontrado em aplicações corporativas.

Ao invés de utilizar exemplos isolados, como:

```php
$nome = "João";
$idade = 20;
```

o projeto demonstra como esses tipos são utilizados em contextos reais de sistemas de gestão, ERP, CRM e E-commerce.

---

# Conhecimentos Praticados

## Fundamentos de PHP

* Variáveis
* Strings
* Inteiros
* Float
* Boolean
* Arrays
* Null
* Constantes
* Datas
* Escopo de variáveis
* Type Casting
* Comparações (`==` e `===`)
* Debug com `print_r()` e `var_dump()`

---

## PHP Moderno

* Composer
* Autoload
* Namespaces
* PSR-4
* Strict Types
* Type Hints
* Return Types
* Union Types
* DateTimeImmutable

---

## Conceitos de Mercado

* Cliente
* Produto
* Pedido
* Estoque
* Pagamento
* Relatórios

---

# Pré-requisitos

Verificar se o PHP está instalado:

```bash
php --version
```

Verificar se o Composer está instalado:

```bash
composer --version
```

---

# O que é Composer?

Composer é o gerenciador de dependências oficial do PHP.

Ele possui função semelhante ao:

| Linguagem  | Gerenciador |
| ---------- | ----------- |
| PHP        | Composer    |
| JavaScript | npm         |
| Python     | pip         |
| Java       | Maven       |
| C#         | NuGet       |

Além de instalar bibliotecas, o Composer também é responsável pelo carregamento automático de classes através do Autoload.

---

# Criando o Projeto

Criar diretório:

```bash
mkdir php-variaveis
cd php-variaveis
```

Inicializar o Composer:

```bash
composer init
```

Durante a configuração foram utilizados os seguintes valores:

```text
Package name:
engfabiodesalvi/php-variaveis

Description:
Projeto de estudo sobre variáveis, tipos de dados e Composer em PHP

License:
MIT
```

---

# Estrutura Inicial do composer.json

```json
{
    "name": "engfabiodesalvi/php-variaveis",
    "description": "Projeto de estudo sobre variáveis, tipos de dados e Composer em PHP",
    "license": "MIT",
    "autoload": {
        "psr-4": {
            "Engfabiodesalvi\\PhpVariaveis\\": "src/"
        }
    },
    "authors": [
        {
            "name": "engfabiodesalvi",
            "email": "engfabiodesalvi@gmail.com"
        }
    ],
    "require": {}
}
```

---

# O que é PSR-4?

PSR-4 é o padrão oficial para carregamento automático de classes.

Mapeamento configurado:

```json
"autoload": {
    "psr-4": {
        "Engfabiodesalvi\\PhpVariaveis\\": "src/"
    }
}
```

Significa:

```text
Namespace:
Engfabiodesalvi\PhpVariaveis

Diretório:
src/
```

Exemplo:

```text
src/
└── Tipos/
    └── StringType.php
```

Deve possuir:

```php
namespace Engfabiodesalvi\PhpVariaveis\Tipos;
```

---

# Gerando o Autoload

Após qualquer alteração na estrutura de classes:

```bash
composer dump-autoload
```

ou

```bash
composer dump-autoload -o
```

A opção `-o` gera um autoload otimizado.

---

# Validando o Projeto

Validar o composer.json:

```bash
composer validate
```

Resultado esperado:

```text
./composer.json is valid
```

---

# Estrutura do Projeto

```text
php-variaveis/
│
├── composer.json
│
├── public/
│   └── index.php
│
├── src/
│
│   ├── Tipos/
│   │
│   ├── StringType.php
│   ├── IntegerType.php
│   ├── FloatType.php
│   ├── BooleanType.php
│   ├── ArrayType.php
│   ├── DateType.php
│   ├── NullType.php
│   ├── ConstantType.php
│   └── DebugType.php
│
│   ├── Models/
│   │
│   ├── Cliente.php
│   ├── Produto.php
│   └── Pedido.php
│
│   └── Services/
│       └── RelatorioService.php
│
└── vendor/
```

---

# Strict Types

Todos os arquivos devem iniciar com:

```php
<?php

declare(strict_types=1);
```

Objetivo:

Evitar conversões automáticas inesperadas.

Exemplo:

```php
function somar(int $a, int $b): int
{
    return $a + $b;
}
```

Sem strict types:

```php
somar("10", "20");
```

Funciona.

Com strict types:

```text
TypeError
```

---

# Tipos de Dados Estudados

## String

Representa textos.

Exemplos reais:

* Nome do cliente
* E-mail
* CPF
* Cidade

```php
$nomeCliente = "Fabio";
```

---

## Integer

Representa números inteiros.

Exemplos reais:

* Estoque
* Quantidade
* Número do pedido

```php
$quantidadeEstoque = 100;
```

---

## Float

Representa números decimais.

```php
$valorProduto = 199.90;
```

Observação:

Em sistemas financeiros normalmente utiliza-se centavos armazenados como inteiro.

```php
$valorEmCentavos = 19990;
```

---

## Boolean

Representa verdadeiro ou falso.

```php
$pedidoPago = true;
```

Exemplos:

* Pago
* Ativo
* Entregue
* Cancelado

---

## Array

Estrutura mais utilizada em aplicações PHP.

```php
$produtos = [
    'Notebook',
    'Mouse',
    'Monitor'
];
```

Array associativo:

```php
$cliente = [
    'nome' => 'Fabio',
    'email' => 'fabio@email.com'
];
```

---

## Null

Representa ausência de valor.

```php
$dataPagamento = null;
```

Exemplo:

Pedido criado mas ainda não pago.

---

## Constantes

Valores que não mudam durante a execução.

```php
const TAXA_JUROS = 0.12;
```

---

## Datas

Utilizar preferencialmente:

```php
DateTimeImmutable
```

Exemplo:

```php
$dataPedido = new DateTimeImmutable();
```

---

# Comparação Fraca e Forte

Evitar:

```php
1 == "1"
```

Preferir:

```php
1 === "1"
```

Comparação forte verifica valor e tipo.

---

# Type Casting

Conversão explícita de tipos.

```php
$valor = "199.90";

$preco = (float) $valor;
```

Muito comum em:

* APIs
* Banco de dados
* Arquivos CSV
* Formulários HTML

---

# Debug

## print_r

Visualização simples.

```php
print_r($cliente);
```

---

## var_dump

Mostra:

* Tipo
* Tamanho
* Valor

```php
var_dump($cliente);
```

---

# Cenário Corporativo Utilizado

O projeto simula um sistema de gestão comercial contendo:

## Cliente

Representa compradores cadastrados.

## Produto

Representa itens disponíveis para venda.

## Pedido

Representa compras realizadas.

## Relatório

Representa análises de vendas e faturamento.

---

# Próximos Passos

Após concluir este projeto recomenda-se estudar:

1. Orientação a Objetos
2. Enums
3. Interfaces
4. Traits
5. Exceptions
6. PHPUnit
7. PDO
8. MVC
9. Laravel
10. APIs REST

---

# Objetivo Final

Ao concluir este projeto o aluno deverá compreender:

* Como configurar o Composer
* Como funciona o Autoload
* Como utilizar PSR-4
* Como organizar um projeto PHP moderno
* Como utilizar os principais tipos de dados
* Como aplicar tipagem forte
* Como estruturar código semelhante ao encontrado em aplicações corporativas reais
