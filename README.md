# API de Gerenciamento de Projetos e Sprints

API desenvolvida como parte de um projeto de pós-graduação, utilizando o framework Laravel. O objetivo é gerenciar projetos, sprints e tarefas em um modelo ágil, seguindo uma arquitetura de software robusta e documentando todos os endpoints.

## Tecnologias e Padrões Utilizados

- **Framework:** Laravel 11
- **Linguagem:** PHP 8.4
- **Autenticação:** JWT (JSON Web Tokens) com o pacote `tymon/jwt-auth`.
- **Documentação da API:** OpenAPI (Swagger) com o pacote `darkaonline/l5-swagger`.
- **Banco de Dados:** MySQL/MariaDB
- **Arquitetura:** Padrão em camadas (Controller, Service, Repository) para separação de responsabilidades.

## Funcionalidades

- Autenticação de usuários com JWT.
- CRUD completo para **Projetos**.
- CRUD completo para **Sprints**.
- CRUD completo para **Tarefas**.
- Relacionamento entre os modelos: `User`, `Projeto`, `Sprint` e `Tarefa`.
- Seeders para popular o banco de dados com dados de teste, incluindo um usuário administrador.

## Pré-requisitos

- [PHP](https://www.php.net/downloads.php) >= 8.2
- [Composer](https://getcomposer.org/download/)
- Um servidor de banco de dados (MySQL/MariaDB). Recomenda-se o uso do [XAMPP](https://www.apachefriends.org/index.html) para um ambiente de desenvolvimento local completo.

## Instalação e Configuração

1.  **Clone o repositório:**
    ```bash
    git clone <url-do-repositorio>
    cd apilaravel
    ```

2.  **Instale as dependências:**
    ```bash
    composer install
    ```

3.  **Configure o ambiente:**
    - Copie o arquivo de exemplo `.env.example` para `.env`.
    ```bash
    copy .env.example .env
    ```
    - Gere a chave da aplicação:
    ```bash
    php artisan key:generate
    ```
    - Gere o segredo para o JWT:
    ```bash
    php artisan jwt:secret
    ```

4.  **Configure o Banco de Dados:**
    - Abra o arquivo `.env` e configure as credenciais do seu banco de dados:
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=sua_base_de_dados
    DB_USERNAME=seu_usuario
    DB_PASSWORD=sua_senha
    ```

5.  **Execute as Migrations e Seeders:**
    ```bash
    php artisan migrate --seed
    ```

## Executando a Aplicação

1.  **Inicie o servidor de desenvolvimento:**
    ```bash
    php artisan serve
    ```
    A API estará disponível em `http://127.0.0.1:8000`.

## Documentação e Testes da API

A API está documentada com Swagger e pode ser acessada no seguinte endpoint:

- **URL da Documentação:** [http://127.0.0.1:8000/api/documentation](http://127.0.0.1:8000/api/documentation)

### Autenticação

Para testar os endpoints protegidos, primeiro utilize o endpoint `POST /api/login` para obter um token de acesso.

**Credenciais do usuário administrador (criado pelo seeder):**
- **Email:** `admin@example.com`
- **Senha:** `password`

Após obter o token, clique no botão **"Authorize"** no topo da página do Swagger e insira o token no formato `Bearer seu_token_aqui`.

### Endpoints Disponíveis

- **Autenticação:**
  - `POST /api/login`: Autentica um usuário e retorna um token JWT.
  - `POST /api/logout`: Invalida o token do usuário autenticado.
  - `POST /api/me`: Retorna as informações do usuário autenticado.

- **Projetos (`/api/projetos`):**
  - `GET /`: Lista todos os projetos.
  - `POST /`: Cria um novo projeto.
  - `GET /{id}`: Exibe um projeto específico.
  - `PUT /{id}`: Atualiza um projeto.
  - `DELETE /{id}`: Remove um projeto.

- **Sprints (`/api/sprints`):**
  - `GET /`: Lista todas as sprints.
  - `POST /`: Cria uma nova sprint.
  - `GET /{id}`: Exibe uma sprint específica.
  - `PUT /{id}`: Atualiza uma sprint.
  - `DELETE /{id}`: Remove uma sprint.

- **Tarefas (`/api/tarefas`):**
  - `GET /`: Lista todas as tarefas.
  - `POST /`: Cria uma nova tarefa.
  - `GET /{id}`: Exibe uma tarefa específica.
  - `PUT /{id}`: Atualiza uma tarefa.
  - `DELETE /{id}`: Remove uma tarefa.

### Relacionamentos

- **User** pode participar de vários **Projetos** (many-to-many)
- **Projeto** pode ter várias **Sprints** (one-to-many)
- **Sprint** pode ter várias **Tarefas** (one-to-many)
