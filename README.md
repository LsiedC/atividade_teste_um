## Atividade CRUD - 01 

### Objetivo da aplicação
#### Esse projeto tem como objetivo fazer com que os estudantes relembrem e pesquisem o que foi feito em sala pelo professor. Fazendo com que entedamos o código.

### Tecnologias utilizadas
#### As tecnologias utilizadas foram:
- XAMPP para ligarmos o nosso servidor
- .sql para criarmos nosso BD
- Fomos introduzidos ao .php também que nos permite executar códigos de BD para dentro do nosso sistema, funcionando como uma "ponte".


### Estrutura básica dos arquivos
####    Os arquivo foram divididos em "public", que são de acesso livre para todos e "infra" que engloba a pasta "db", local onde está presente o código para a conexão do banco de dados.


### Explicação geral sobre o funcionamento do código
#### Esse código exemplo funciona como um login, caso tenha seu usuario dentro do nosso banco de dados, Também como um sistema de cadastro para que novos usuarios possam ser cadastrados.

#### Atualização (Agora temos a opção de excluir as pessoas já cadastradas). A exclusão foi implementada através de uma pergunta: "Qual o ID do usuario você quer excluir?". Assim que o usuario digitar o ID ele clica no botão "Excluir" e o usuario com aquele ID alocado é excluído.

### Principais aprendizados obtidos durante a análise
#### Aprendemos a compreender como o banco de dados é inserido dentro do código. Com a ajuda do professor aprendemos a interpretar o código também. Além disso com os comentarios reforçamos esse aprendizado, fazendo com que pesquisássemos sobre o que estavamos comentando para relembrar. Já na parte dois a exclusão dos usuarios nos ensinou a utilizar o metodo GET ao invés do POST




### Como a funcionalidade poderia ser implementada?

#### A funcionalidade poderia ser aplicada através de um botão dentro da tabela de visualização dos usuarios.

### Quais arquivos poderiam ser modificados? 

#### O arquivo que foi modificado foi o index adicionando a função de REQUEST_METHOD pro GET. No caso quando ele ouvisse um "GET" ele vai excluir o usuario.

### Qual seria a lógica necessária para realizar a exclusão;

#### A mesma lógica da de registrar um usuario, entretanto utilizando um GET e basicamente usando um DELET e deletando o que estava cadastrado no ID que foi pedido.

### Quais pesquisas, testes ou tentativas foram realizadas durante o desenvolvimento?

#### Bom, inicialmente pensei na mesma lógica do cadastro, onde um usuario informa o nome e a senha e ele é cadastrado. Entretanto o que mudou foi que ao ele digitar o ID de exclusão, ao clicar em enviar, o usuario seria excluído.