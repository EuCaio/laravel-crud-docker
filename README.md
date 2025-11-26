# Sistema de Gerenciamento de Categorias - Laravel com Docker

Este projeto é um sistema completo de CRUD (Create, Read, Update, Delete) para gerenciamento de categorias, desenvolvido com Laravel e executado em ambiente Docker.

## 📋 Requisitos

- Docker
- Docker Compose
- Git

## 🚀 Tecnologias Utilizadas

- **Laravel 11** - Framework PHP
- **MySQL 8.0** - Banco de dados
- **Nginx** - Servidor web
- **PHP 8.2** - Linguagem de programação
- **Docker** - Containerização
- **phpMyAdmin** - Gerenciamento de banco de dados

## 📁 Estrutura do Projeto

```
laravel-crud-docker/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── CategoryController.php
│   └── Models/
│       └── Category.php
├── database/
│   └── migrations/
│       └── 2025_11_25_232856_create_categories_table.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── categories/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
├── routes/
│   └── web.php
├── docker-compose.yml
├── Dockerfile
└── README.md
```

## 🔧 Instalação e Configuração

### 1. Clone o repositório

```bash
git clone <url-do-repositorio>
cd laravel-crud-docker
```

### 2. Configure as variáveis de ambiente

Copie o arquivo `.env.example` para `.env`:

```bash
cp .env.example .env
```

Certifique-se de que as seguintes variáveis estão configuradas no `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```

### 3. Inicie os containers Docker

```bash
docker-compose up -d
```

Este comando irá criar e iniciar os seguintes containers:
- **laravel-app**: Aplicação Laravel
- **laravel-nginx**: Servidor web Nginx
- **laravel-db**: Banco de dados MySQL
- **laravel-phpmyadmin**: Interface phpMyAdmin

### 4. Instale as dependências do Laravel

```bash
docker-compose exec app composer install
```

### 5. Gere a chave da aplicação

```bash
docker-compose exec app php artisan key:generate
```

### 6. Execute as migrations

```bash
docker-compose exec app php artisan migrate
```

## 🌐 Acessando a Aplicação

Após a instalação, você pode acessar:

- **Aplicação Laravel**: http://localhost
- **phpMyAdmin**: http://localhost:8081
  - Servidor: `db`
  - Usuário: `laravel`
  - Senha: `secret`

## 📝 Funcionalidades do CRUD

### Categorias

Cada categoria possui os seguintes campos:
- **ID**: Identificador único (gerado automaticamente)
- **Nome**: Nome da categoria (obrigatório)
- **Descrição**: Descrição da categoria (opcional)
- **Created_at**: Data de criação (automático)
- **Updated_at**: Data de atualização (automático)

### Operações Disponíveis

1. **Listar Categorias** (`GET /categories`)
   - Exibe todas as categorias cadastradas em uma tabela
   - Mostra ID, nome, descrição resumida e data de criação
   - Ações disponíveis: Ver, Editar, Excluir

2. **Criar Categoria** (`GET /categories/create` e `POST /categories`)
   - Formulário para cadastrar nova categoria
   - Validação de campos obrigatórios
   - Mensagem de sucesso após criação

3. **Visualizar Categoria** (`GET /categories/{id}`)
   - Exibe todos os detalhes de uma categoria específica
   - Mostra informações completas incluindo timestamps

4. **Editar Categoria** (`GET /categories/{id}/edit` e `PUT /categories/{id}`)
   - Formulário pré-preenchido com dados atuais
   - Validação de campos
   - Mensagem de sucesso após atualização

5. **Excluir Categoria** (`DELETE /categories/{id}`)
   - Confirmação antes de excluir
   - Mensagem de sucesso após exclusão

## 🗂️ Estrutura do Banco de Dados

### Tabela: categories

| Campo | Tipo | Descrição |
|-------|------|-----------|
| id | BIGINT UNSIGNED | Chave primária auto-incremento |
| nome | VARCHAR(255) | Nome da categoria |
| descricao | TEXT | Descrição da categoria (nullable) |
| created_at | TIMESTAMP | Data de criação |
| updated_at | TIMESTAMP | Data de atualização |

## 🎨 Interface

A interface foi desenvolvida com:
- Design moderno e responsivo
- Gradientes e cores vibrantes
- Formulários intuitivos
- Tabelas estilizadas
- Mensagens de feedback (sucesso/erro)
- Confirmação antes de excluir

## 🛠️ Comandos Úteis do Docker

### Visualizar logs dos containers
```bash
docker-compose logs -f
```

### Parar os containers
```bash
docker-compose down
```

### Reiniciar os containers
```bash
docker-compose restart
```

### Acessar o container da aplicação
```bash
docker-compose exec app bash
```

### Executar comandos Artisan
```bash
docker-compose exec app php artisan <comando>
```

### Limpar cache
```bash
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan route:clear
```

## 📚 Rotas da Aplicação

| Método | URI | Ação | Nome da Rota |
|--------|-----|------|--------------|
| GET | / | Redireciona para lista de categorias | - |
| GET | /categories | Lista todas as categorias | categories.index |
| GET | /categories/create | Exibe formulário de criação | categories.create |
| POST | /categories | Armazena nova categoria | categories.store |
| GET | /categories/{id} | Exibe detalhes da categoria | categories.show |
| GET | /categories/{id}/edit | Exibe formulário de edição | categories.edit |
| PUT/PATCH | /categories/{id} | Atualiza categoria | categories.update |
| DELETE | /categories/{id} | Exclui categoria | categories.destroy |

## 🧪 Testando a Aplicação

1. Acesse http://localhost
2. Você será redirecionado para a lista de categorias
3. Clique em "Nova Categoria" para adicionar uma categoria
4. Preencha o formulário e clique em "Salvar"
5. Teste as operações de visualizar, editar e excluir

## 📦 Arquivos Docker

### docker-compose.yml
Define os serviços:
- **app**: Container PHP com Laravel
- **nginx**: Servidor web
- **db**: Banco de dados MySQL
- **phpmyadmin**: Interface de gerenciamento do banco

### Dockerfile
Configura o ambiente PHP com:
- PHP 8.2 FPM
- Extensões necessárias (pdo_mysql, mbstring, etc.)
- Composer

## 🔒 Boas Práticas Implementadas

- ✅ Uso de Resource Controllers
- ✅ Validação de dados no backend
- ✅ Uso de Eloquent ORM
- ✅ Migrations para versionamento do banco
- ✅ Rotas RESTful
- ✅ Mensagens de feedback para o usuário
- ✅ Confirmação antes de ações destrutivas
- ✅ Separação de responsabilidades (MVC)
- ✅ Código em português para melhor compreensão

## 👨‍💻 Desenvolvimento

### Model (Category.php)
- Define os campos fillable (nome, descricao)
- Utiliza timestamps automáticos

### Controller (CategoryController.php)
- Implementa todos os métodos CRUD
- Validação de dados
- Mensagens de sucesso em português

### Views (Blade Templates)
- Layout base reutilizável
- Formulários com validação
- Tabelas responsivas
- Design moderno

### Migration
- Estrutura da tabela categories
- Campos com tipos apropriados
- Índices e constraints

## 📄 Licença

Este projeto foi desenvolvido para fins educacionais.

## 🤝 Contribuindo

Este é um projeto acadêmico. Sinta-se à vontade para fazer fork e experimentar!

## 📞 Suporte

Em caso de dúvidas ou problemas:
1. Verifique se todos os containers estão rodando: `docker-compose ps`
2. Verifique os logs: `docker-compose logs -f`
3. Certifique-se de que as migrations foram executadas
4. Verifique as configurações do `.env`

---

**Desenvolvido com ❤️ usando Laravel e Docker**
