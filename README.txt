LISTA FINAL - PROGRAMAÇÃO ORIENTADA A OBJETOS
2º BCC 2026 | PHP 8.4

Aluno(a): João Pedro de Oliveira
RA: 2201469
Turma: BCC - C

1. COMO COMEÇAR

Baixe o arquivo lista_final.zip fornecido pelo professor e extraia seu conteúdo.
Abra a pasta lista_final no editor de código. Antes de começar a programar,
entre em CADA pasta de exercício pelo terminal e execute composer install.
Cada exercício é um projeto independente e possui sua própria instalação.

É necessário ter PHP 8.4 e Composer instalados. Confira no terminal:

    php --version
    composer --version

2. PREPARAR E EXECUTAR CADA EXERCÍCIO

Partindo da pasta lista_final, execute os comandos abaixo, um por vez.

Exercício 1 - O acervo do clube de cultura pop

    cd ex1
    composer install
    php index.php
    cd ..

Exercício 2 - A maratona de filmes e séries

    cd ex2
    composer install
    php index.php
    cd ..

Exercício 3 - A mochila antes da batalha final

    cd ex3
    composer install
    php index.php
    cd ..

Exercício 4 - A auditoria do escritório

    cd ex4
    composer install
    php index.php
    cd ..

O comando composer install prepara o autoload em vendor/autoload.php.
Os exercícios utilizam os recursos nativos de PHP, por isso não há pacotes
externos obrigatórios. O requisito de PHP já está definido em cada composer.json.
Não é necessário executar composer init nem criar outro composer.json.

Ao executar o index.php inicial, você verá uma mensagem confirmando que o
autoload foi carregado. Depois, substitua essa mensagem por sua demonstração.

3. ONDE ESCREVER O CÓDIGO

Cada exercício já contém:

    composer.json - configuração do projeto e do autoload
    index.php     - ponto de entrada e demonstração da solução
    src/          - local para as classes, interfaces e classes abstratas

O mapeamento PSR-4 em TODOS os projetos é:

    "App\\": "src/"

No JSON, as duas barras representam uma única barra do namespace PHP.
Arquivos diretamente em src/ devem declarar namespace App;.
Se você criar subpastas, o namespace deve acompanhar o caminho delas.
Os nomes dos arquivos devem corresponder aos nomes das classes ou interfaces,
respeitando letras maiúsculas e minúsculas.

Cada index.php já carrega seu próprio vendor/autoload.php. Importe os tipos
necessários com use e escreva nele a demonstração solicitada pelo enunciado.
O autoload deve ser carregado no ponto de entrada; os arquivos de src/ usam
namespace e, quando necessário, use para referenciar outros tipos.

As pastas src/ estão vazias de propósito: a modelagem e a implementação
fazem parte da atividade. Os quatro projetos usam App, mas são executados
separadamente, cada um com seu próprio autoload.

Depois de criar ou editar o código, execute php index.php dentro do exercício.
Se alterar a configuração de autoload do composer.json, execute:

    composer dump-autoload

4. ERROS COMUNS

Se vendor/autoload.php não for encontrado, execute composer install dentro
da pasta do exercício correspondente.

Se uma classe não for encontrada, confira namespace, use, caminho e nome
do arquivo. O nome do tipo e o nome do arquivo devem coincidir.

Se o Composer informar versão de PHP incompatível, confira php --version
no mesmo terminal e selecione PHP 8.4 no ambiente utilizado.

5. REGISTRO DA ATIVIDADE

Para cada exercício, preencha abaixo os requisitos identificados, uma breve
justificativa da modelagem, as suposições adotadas e onde foram aplicados os
conceitos de POO exigidos na lista. Registre também os casos demonstrados.

EXERCÍCIO 1 

Requisitos:

- Cadastrar livros, jogos e pessoas.
- Controlar a disponibilidade dos materiais.
- Limitar a dois empréstimos por pessoa.
- Calcular prazos e multas conforme o material.
- Realizar empréstimos e devoluções.
- Consultar materiais disponíveis e empréstimos pendentes.

Justificativa da modelagem:

A classe abstrata Material reúne os atributos comuns de livros e jogos. As classes Livro e Jogo utilizam herança e polimorfismo para definir seus próprios prazos e valores de multa. A classe Emprestimo relaciona uma pessoa a um material, enquanto Acervo gerencia os cadastros e empréstimos.

Conceitos utilizados:

- Encapsulamento: proteção dos atributos por meio de modificadores de acesso.
- Herança: Livro e Jogo herdam de Material.
- Classe abstrata: Material define atributos e métodos comuns.
- Polimorfismo: cálculo dos prazos e multas conforme o material.

Suposições:

- As datas são representadas por números inteiros.
- Os materiais são identificados por códigos únicos.
- As pessoas são identificadas pela matrícula.
- Os dados são armazenados em memória.

Casos demonstrados:

- Cadastro de livros, jogos e pessoas.
- Empréstimo de livro e jogo.
- Recusa de empréstimo de material indisponível.
- Recusa por atingir o limite de empréstimos.
- Devolução com atraso e cobrança de multa.
- Devolução sem atraso.
- Consulta de materiais disponíveis.
- Consulta de empréstimos pendentes.


EXERCÍCIO 2

Requisitos:

- Representar filmes, séries e episódios.
- Impedir episódios com números duplicados na série.
- Calcular a duração de cada produção.
- Controlar a classificação indicativa.
- Respeitar o limite de tempo da maratona.
- Impedir a inclusão de séries vazias.
- Permitir inclusão, retirada e consulta de produções.

Justificativa da modelagem:

A classe abstrata Producao reúne os atributos comuns. Filme e Serie utilizam herança e polimorfismo para calcular suas durações. Serie utiliza composição para criar e gerenciar seus episódios. Maratona controla as regras da programação.

Conceitos utilizados:

- Encapsulamento: atributos privados e métodos públicos.
- Classe abstrata: Producao define os atributos e métodos comuns.
- Herança: Filme e Serie herdam de Producao.
- Composição: Serie cria e gerencia seus episódios.
- Polimorfismo: cálculo da duração dos diferentes tipos de produção.

Suposições:

- A classificação indicativa livre é representada por zero.
- As durações são representadas em minutos.
- Os episódios cadastrados possuem duração positiva.
- Os dados das produções não são alterados após a inclusão na maratona durante a simulação.
- As produções são retiradas pelo próprio objeto.
- Os dados são armazenados em memória.

Casos demonstrados:

- Inclusão de filme e série.
- Recusa por classificação indicativa.
- Recusa por falta de tempo.
- Recusa de série vazia.
- Recusa de episódio duplicado.
- Retirada de produção e liberação de tempo.
- Exibição da programação, duração total e minutos restantes.


EXERCÍCIO 3 

Requisitos:

- Representar aventureiros e mochilas.
- Representar poções, armas e relíquias.
- Controlar o limite de peso.
- Impedir itens duplicados.
- Validar peso, recuperação, ataque e vida.
- Permitir o consumo de poções.
- Impedir recuperação acima da vida máxima.
- Impedir consumo quando a vida estiver cheia.
- Permitir descarte de itens.
- Exibir peso total e espaço restante.

Justificativa da modelagem:

Item é uma classe abstrata que reúne os atributos comuns. Pocao, Arma e Reliquia utilizam herança. Aventureiro possui uma Mochila por composição. A interface Consumivel define o comportamento dos itens que podem ser consumidos.

Conceitos utilizados:

- Encapsulamento: atributos privados e métodos públicos.
- Herança: Pocao, Arma e Reliquia herdam de Item.
- Classe abstrata: Item define atributos e métodos comuns.
- Interface: Consumivel define o contrato de uso.
- Composição: Aventureiro cria e possui uma Mochila.
- Polimorfismo: descrição dos diferentes tipos de itens e utilização dos itens consumíveis.

Suposições:

- O peso é representado em quilogramas.
- A vida é representada por números inteiros.
- Os itens são identificados por códigos únicos dentro da mochila.
- O consumo de itens é realizado pelo método usarItem() da classe Aventureiro.
- Os dados são armazenados em memória.

Casos demonstrados:

- Inclusão dos três tipos de itens.
- Recusa de item duplicado.
- Recusa por excesso de peso.
- Recuperação de vida.
- Respeito ao limite máximo de vida.
- Remoção da poção consumida.
- Recusa de consumo de armas e relíquias.
- Recusa de poção com vida cheia.
- Descarte de item.
- Consulta do peso total e espaço restante.


EXERCÍCIO 4 

Requisitos:

- Representar escritório, armários e gavetas.
- Representar documentos, equipamentos e papelaria.
- Controlar a capacidade das gavetas.
- Impedir códigos duplicados no escritório.
- Permitir guardar, retirar e localizar itens.
- Permitir transferências entre gavetas.
- Preservar o item na origem se a transferência falhar.
- Validar os valores monetários.
- Exibir armários e gavetas, inclusive vazios.
- Contabilizar itens por tipo.
- Calcular o valor total do inventário.

Justificativa da modelagem:

Item é uma classe abstrata com os atributos comuns. Documento, Equipamento e Papelaria utilizam herança. Escritorio e Armario utilizam composição para organizar armários e gavetas. O polimorfismo permite consultar as descrições e os valores dos diferentes tipos de itens. Escritorio controla as operações do inventário.

Conceitos utilizados:

- Encapsulamento: atributos privados e métodos públicos.
- Herança: Documento, Equipamento e Papelaria herdam de Item.
- Classe abstrata: Item reúne atributos e métodos comuns.
- Composição: Escritorio cria armários e Armario cria gavetas.
- Polimorfismo: os métodos getDetalhes(), getValor() e getTipo() possuem comportamentos específicos para cada tipo de item.

Suposições:

- Cada item ocupa uma posição na gaveta.
- Documentos retornam valor zero para fins de auditoria.
- Os identificadores das gavetas são únicos dentro de cada armário.
- Transferências para a própria gaveta são recusadas.
- As operações de inventário são realizadas pela classe Escritorio.
- Os dados são armazenados em memória.

Casos demonstrados:

- Cadastro de armários e gavetas.
- Inclusão dos três tipos de itens.
- Recusa de código duplicado.
- Transferência bem-sucedida.
- Transferência recusada por falta de espaço.
- Preservação do item na origem.
- Localização de item pelo código.
- Retirada de item.
- Exibição de armários e gavetas vazios.
- Contagem total e por tipo.
- Cálculo do valor total do inventário.

6. ENTREGA

Mantenha os quatro exercícios em suas respectivas pastas e preencha seus
dados neste README.txt. Confira a execução de cada index.php.
Compacte a pasta lista_final em ZIP conforme as orientações da atividade.
Inclua os arquivos composer.json, os composer.lock gerados, os index.php,
o código de src/ e este README.txt preenchido.
As pastas vendor/ são recriadas com composer install e podem ser excluídas
da cópia destinada ao ZIP de entrega.
