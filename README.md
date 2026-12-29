# TravelGo! - remake em PHP/MySQL

Remake fiel do projeto de aptidão profissional (PAP) do Leonardo, de 2023:
site de pacotes de viagem em HTML, CSS, JavaScript, PHP e MySQL,
com as melhorias que o relatório original listava como desenvolvimento futuro
(responsivo, filtros de pesquisa e favoritos).

## Funcionalidades

- Página inicial com hero "As melhores viagens estão aqui!", últimos produtos,
  sobre e contacto, barra "Novo Login | Registo" e ícones de pesquisa,
  utilizador e carrinho, como no original.
- Loja de pacotes com quantidade e adicionar ao carrinho.
- Pesquisa com filtros por destino, país, preço mínimo e máximo, duração
  máxima e ordenação.
- Página de detalhe de cada pacote, com pacotes relacionados.
- Sobre com "Porque escolher-nos?" e avaliação dos nossos clientes;
  utilizadores com sessão podem publicar a sua avaliação.
- Contacto ("Diga algo!") com mensagens guardadas para o administrador.
- Login, registo e perfil do utilizador (dados pessoais e palavra-passe),
  com papel de administrador.
- Carrinho com excluir tudo e checkout com os campos do pedido original
  (nome, telefone, email, método e endereço), pedidos do utilizador
  e favoritos.
- Painel de administração com as oito caixas do original (total pendentes,
  pagamentos concluídos, pedidos realizados, produtos adicionados,
  utilizadores normais, utilizadores administradores, total de contas e
  novas mensagens), pacotes (criar, atualizar, excluir), pedidos com
  gestão do estado do pagamento, utilizadores (excluir) e mensagens (excluir).
- Seed com os pacotes do projeto original de 2023 tal como aparecem na
  apresentação da PAP (Cancún, Seychelles, Phi Phi Islands, Pacote
  Aventureiro, Pacote Cultural na Cidade e Pacote Relaxante na Praia),
  além dos pacotes de demonstração do remake.

A imagem de cada pacote é um caminho local em `assets/img/` ou um URL https
validado, em vez de upload de ficheiro: mais simples e mais seguro.
As fotografias incluídas vieram do Unsplash e estão guardadas localmente,
para o site funcionar sem depender de serviços externos.
Os pedidos são de demonstração, sem pagamentos reais.

## Como correr (MySQL)

Pré-requisitos: PHP 8.1 ou superior com pdo_mysql, e MySQL ou MariaDB
(no Windows, o XAMPP do projeto original serve perfeitamente).

1. Criar a base de dados e importar esquema e dados:

   ```sh
   mysql -u root -p < database/schema.sql
   mysql -u root -p travelgo < database/seed.sql
   ```

2. Criar o utilizador da aplicação (ou ajustar as variáveis de ambiente):

   ```sql
   CREATE USER 'travelgo'@'localhost' IDENTIFIED BY 'travelgo';
   GRANT ALL PRIVILEGES ON travelgo.* TO 'travelgo'@'localhost';
   ```

3. Arrancar o servidor de desenvolvimento do PHP:

   ```sh
   php -S localhost:8080 -t .
   ```

4. Abrir http://localhost:8080

Configuração por variáveis de ambiente: `DB_HOST`, `DB_PORT`, `DB_NAME`,
`DB_USER`, `DB_PASS`. Por omissão: 127.0.0.1, 3306, travelgo, travelgo, travelgo.

## Contas de demonstração

- Administrador: admin@travelgo.pt / admin123
- Cliente: cliente@travelgo.pt / cliente123

Também aparecem na página de login. Trocar antes de qualquer uso real.

## Alternativa rápida sem MySQL (só para teste local)

```sh
DB_DRIVER=sqlite php database/setup-sqlite.php
DB_DRIVER=sqlite php -S localhost:8080 -t .
```

O MySQL continua a ser o motor principal, fiel ao original.

## Demo online (Vercel)

Demo pública em https://travelgo-16alves02.vercel.app

O Vercel não corre PHP/MySQL de forma nativa, por isso a demo usa o
runtime comunitário `vercel-php` (PHP 8.3), configurado no `vercel.json`,
com o front controller `api/index.php` a servir as páginas originais.
Como não há servidor MySQL, a demo usa SQLite em `/tmp`, criado e semeado
automaticamente em cada instância (`DB_DRIVER=sqlite` e
`DB_SQLITE_PATH=/tmp/travelgo.sqlite`).

Limites honestos da demo:

- Os dados são efémeros: contas novas, pedidos, mensagens e alterações
  do administrador desaparecem quando a instância reinicia (cold start).
- As contas de demonstração acima funcionam sempre, porque a base é
  semeada de novo em cada arranque.
- Para uso real, correr localmente com MySQL, como descrito acima.

## Estrutura

- `index.php`, `loja.php`, `pesquisa.php`, `pacote.php`, `sobre.php`,
  `contacto.php`, `carrinho.php`, `pedidos.php`, `favoritos.php`, `perfil.php`,
  `login.php`, `registo.php`, `logout.php` - páginas públicas e do utilizador,
  com os nomes do projeto original.
- `admin/` - painel de administração (index, pacotes, pedidos, utilizadores, mensagens).
- `includes/` - configuração, ligação PDO, funções partilhadas, cabeçalho e rodapé.
- `database/` - `schema.sql`, `seed.sql` e o setup alternativo em SQLite.
- `assets/` - CSS, JavaScript e fotografias dos pacotes.
- `api/index.php` e `vercel.json` - front controller e configuração da
  demo no Vercel (não são usados na execução local).

## Segurança

Prepared statements em todas as consultas, `password_hash`/`password_verify`,
sessões com cookie httponly e SameSite, tokens CSRF em todos os formulários,
escape de saída com `htmlspecialchars` e proteção das rotas de administração.
