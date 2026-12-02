LISTA DE EXERCÍCIOS – SEMANA 09
Parte A: Exercícios Teóricos de Fixação
1. Definição de CRUD:

CRUD significa Create, Read, Update e Delete. São as quatro operações básicas utilizadas para manipular dados em um banco de dados.
- Create: INSERT – cadastrar informações.
- Read: SELECT – consultar informações.
- Update: UPDATE – atualizar informações.
- Delete: DELETE – excluir informações.

2. Anatomia do SQL Injection:

O SQL Injection acontece quando alguém utiliza informações digitadas pelo usuário para alterar uma consulta SQL. Isso pode acontecer quando o código junta diretamente os dados recebidos pelo GET ou POST com a consulta, permitindo que comandos maliciosos sejam executados no banco.

3. Mecanismo das Prepared Statements:

As Prepared Statements protegem o sistema porque primeiro enviam a estrutura da consulta e depois os valores separados. Assim, o banco entende o conteúdo digitado pelo usuário apenas como um dado, e não como um comando SQL.

4. Marcadores Nomeados:

Os marcadores nomeados, como :sku e :preco, deixam o código mais organizado e fácil de entender. Também ajudam a identificar qual informação será enviada para cada campo da consulta.

5. Diferença entre Bindings:

O bindValue() envia o valor da variável no momento em que é chamado. Já o bindParam() trabalha com a referência da variável, utilizando o valor que ela tiver no momento da execução da consulta.

6. Tipagem no PDO:

Se não informarmos o tipo correto, o banco pode interpretar o valor de maneira diferente da esperada. Em uma cláusula LIMIT, por exemplo, é importante utilizar PDO::PARAM_INT para garantir que o valor seja tratado como inteiro.

7. Padrão DAO:

O padrão DAO serve para separar a parte responsável pelo acesso ao banco de dados do restante do sistema. Isso facilita a manutenção, deixa o código mais organizado e segue o princípio da responsabilidade única do SOLID.

8. Operações de Update:

Um UPDATE sem WHERE pode alterar todos os registros de uma tabela, causando perda de informações e problemas no sistema. Por isso, é muito importante verificar a condição antes de executar esse comando.

9. Impacto da LGPD:

Uma empresa que sofre vazamento de dados pode receber advertências, multas de até 2% do faturamento, limitadas a R$ 50 milhões por infração, além de outras penalidades previstas na LGPD. Também pode perder a confiança dos clientes e prejudicar sua reputação.