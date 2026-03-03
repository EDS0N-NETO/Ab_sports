## AB Sports - Loja de Ténis Online

Projeto de loja online focada em ténis (sneakers) como Air Force 1, Jordan, Dunk e outras coleções.  
Aplicação feita em **PHP** com **MySQL**, HTML, CSS e JavaScript, pensada para correr em ambiente local (ex.: XAMPP).

### Tecnologias

- **Backend**: PHP
- **Base de dados**: MySQL (ficheiro `ab_sports.sql`)
- **Frontend**: HTML5, CSS3, JavaScript
- **Servidor local recomendado**: XAMPP / WAMP / similar

### Estrutura principal

- **`index.php`**: página inicial com destaques das coleções.
- **`includes/`**: ficheiros partilhados como `header.php`, `footer.php`, `config.php`, funções, autenticação, etc.
- **`assets/`**: ficheiros estáticos (CSS, JS, imagens).
- **`admin/`**: área de administração (gestão de produtos, encomendas, utilizadores, etc.).
- **`api/`**: endpoints simples em PHP (ex.: carregamento de imagens de produtos).
- **`sql/` ou `ab_sports.sql`**: script da base de dados.

### Preparar o ambiente

1. **Instalar um servidor local**
   - Instalar XAMPP (ou semelhante) com Apache + PHP + MySQL.
2. **Colocar o projeto na pasta do servidor**
   - Copiar a pasta do projeto para a pasta `htdocs` (no caso do XAMPP).
3. **Criar a base de dados**
   - Iniciar MySQL e abrir o phpMyAdmin.
   - Criar uma base de dados (por exemplo `ab_sports`).
   - Importar o ficheiro `ab_sports.sql` para essa base de dados.
4. **Configurar a ligação à base de dados**
   - Abrir `includes/config.php`.
   - Ajustar host, nome da base de dados, utilizador e password de acordo com o seu ambiente local.

### Como executar

1. Ligar o Apache e o MySQL no painel do XAMPP.
2. No navegador, aceder a:  
   - `http://localhost/` seguido do nome da pasta do projeto (por exemplo `http://localhost/ab-sports`).
3. Explorar:
   - Página inicial, listagem de produtos, carrinho, checkout, área de cliente e área de administração (se configurada).

### Notas

- **Não versionar dados sensíveis**: credenciais, ficheiros `.env` ou dumps grandes de base de dados não devem ser enviados para o repositório remoto.
- O ficheiro `.gitignore` deste projeto já está configurado para ignorar artefactos comuns de ambiente, IDE e logs.

