LISTA DE EXERCÍCIOS – SEMANA 10
Sessões, Cookies e Autenticação de Usuários
Parte A – Exercícios Teóricos de Fixação
1. Protocolo Stateless:

O HTTP é chamado de stateless porque não guarda automaticamente as informações de uma requisição anterior. Isso significa que cada acesso é tratado de forma independente. Os cookies e as sessões são utilizados para manter informações do usuário, como seu login, enquanto ele navega pelo sistema.

2. Cookies vs. Sessões:

Os cookies armazenam informações diretamente no navegador do usuário, enquanto as sessões armazenam os dados no servidor, utilizando um identificador para reconhecer cada usuário. As sessões são mais seguras para informações confidenciais, pois os dados não ficam diretamente armazenados no navegador.

3. A Flag HttpOnly:

A configuração HttpOnly => true impede que códigos JavaScript acessem diretamente o cookie de sessão. Isso dificulta que um invasor consiga roubar o identificador da sessão por meio de uma falha XSS. Porém, ela não impede que o próprio código malicioso realize ações dentro da página.

4. A Flag SameSite:

O atributo SameSite=Lax controla quando os cookies podem ser enviados em requisições feitas a partir de outros sites. Ele ajuda a proteger a aplicação contra ataques CSRF, que tentam realizar ações sem a autorização do usuário.

5. Ataque de Fixação de Sessão:

O Session Fixation acontece quando um invasor tenta fazer com que a vítima utilize um identificador de sessão conhecido por ele. Por isso, depois do login, devemos utilizar session_regenerate_id(true) para gerar um novo identificador e descartar o anterior.

6. MD5 e Rainbow Tables:

O MD5 e o SHA256 não são recomendados para armazenar senhas porque são algoritmos muito rápidos, facilitando os testes de milhares de combinações por invasores. As Rainbow Tables são tabelas que armazenam hashes previamente calculados para tentar descobrir as senhas originais.

7. O Papel do Salt:

O Salt é um valor aleatório adicionado durante a criação do hash da senha. Ele faz com que duas pessoas que utilizam a mesma senha tenham hashes diferentes, dificultando ataques que utilizam tabelas de hashes prontas. O password_hash() do PHP já gera esse valor automaticamente.

8. Argon2id vs Bcrypt:

O Argon2id é considerado uma opção mais moderna porque utiliza bastante memória durante o processamento da senha, dificultando ataques realizados com placas de vídeo e equipamentos especializados. O Bcrypt também é seguro, mas não possui a mesma característica de resistência baseada no uso de memória.

9. Timing Attacks:

O password_verify() é utilizado porque realiza a verificação da senha de maneira segura, evitando comparações comuns que podem apresentar diferenças no tempo de execução. Além disso, ele trabalha diretamente com os hashes gerados pelo password_hash().