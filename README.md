<!-- Troque pelo nome novo do projeto quando escolher -->
# 💼 Job Board Laravel

Plataforma de vagas de emprego feita com **Laravel 11**, em que empresas publicam, editam e removem vagas, e qualquer visitante pode navegar pelas oportunidades.

> 📘 O projeto começou como o exercício do curso [30 Days to Learn Laravel](https://laracasts.com/series/30-days-to-learn-laravel-11) (Laracasts) e está evoluindo para uma plataforma completa de vagas. O que construí além do curso está na seção [O que construí além do curso](#-o-que-construí-além-do-curso).

<!-- Quando fizer o deploy, troque o link abaixo -->
🔗 **Demo:** _em breve_

<!-- Coloque prints em docs/ e descomente:
![Listagem de vagas](docs/jobs-index.png)
![Detalhe da vaga](docs/job-show.png)
-->

---

## ✨ Funcionalidades

- **Listagem de vagas** com paginação e eager loading (`with('employer')`), o que evita o problema de N+1
- **CRUD de vagas** (criar, visualizar, editar e excluir) com validação no servidor
- **Autenticação** própria: cadastro, login e logout com regeneração de sessão
- **Autorização com Policy**: só o dono da vaga (o employer vinculado ao usuário) pode editá-la ou excluí-la, e o botão "Edit" aparece só para ele (`@can`)
- **E-mail em fila**: quando uma vaga é publicada, o dono recebe uma notificação (`Mailable` + `queue`)
- **Jobs em fila** com driver `database` (`TranslateJob`)
- **Componentes Blade reutilizáveis** (`x-layout`, `x-form-field`, `x-form-input`, `x-nav-link`, `x-button`…)
- **Factories e seeders** com Faker para gerar usuários, empresas e vagas falsas
- `Model::preventLazyLoading()` ativado para pegar consultas ineficientes ainda em desenvolvimento

## 🧩 O que construí além do curso

O curso ensina a base (rotas, Eloquent, autenticação, Policies e filas). Por conta própria, eu acrescentei:

- **Ambiente 100% em Docker**: montei o `Dockerfile` (PHP 8.2 + Apache + `pdo_mysql` + `mod_rewrite`), o vhost do Apache e o `docker-compose` com MySQL 8 e volume persistente, usando a senha do banco por variável de ambiente. Assim, o projeto roda sem PHP, Composer ou Node instalados na máquina.
<!-- Adicione aqui cada funcionalidade nova, por exemplo:
- **Dois tipos de conta (candidato e empresa)**: tela de escolha antes do cadastro; só empresas publicam vagas (Policy `create`)
- **Candidaturas**: candidatos se candidatam às vagas, e a empresa vê a lista de candidatos
- **Testes de feature** com PHPUnit/Pest cobrindo autorização e validação
- **Deploy** em produção
-->

## 🛠️ Stack

| Camada | Tecnologias |
|---|---|
| Back-end | PHP 8.2, Laravel 11, Eloquent ORM |
| Front-end | Blade, Tailwind CSS 3, Vite |
| Banco de dados | MySQL 8 |
| Infraestrutura | Docker, Docker Compose, Apache |
| Dev tools | Laravel Debugbar, Tinker, PHPUnit |

## 🗂️ Modelagem

```
users 1 ── 1 employers 1 ── N job_listings
```

- **User**: quem faz login
- **Employer**: empresa vinculada a um usuário
- **Job** (tabela `job_listings`): vaga publicada por um employer

## 🚀 Como rodar localmente

**Pré-requisitos:** [Docker](https://docs.docker.com/get-docker/) e Docker Compose. Não precisa ter PHP, Composer ou Node instalados na sua máquina.

```bash
# 1. Clone o repositório
git clone https://github.com/Geoo-Loos/30-days-to-learn-laravel.git
cd 30-days-to-learn-laravel

# 2. Crie o arquivo de ambiente
cp src/.env.example src/.env
```

Ajuste o banco no `src/.env`:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=30_days_to_learn_laravel
DB_USERNAME=root
DB_PASSWORD=secret
```

```bash
# 3. Instale as dependências PHP e JS (via containers temporários)
docker run --rm -v "$(pwd)/src:/app" -w /app composer install
docker run --rm -v "$(pwd)/src:/app" -w /app node:20 sh -c "npm install && npm run build"

# 4. Suba os containers
docker compose up -d --build

# 5. Gere a chave da aplicação e popule o banco
docker compose exec web php artisan key:generate
docker compose exec web php artisan migrate --seed

# 6. (Opcional) Processe a fila de e-mails/jobs
docker compose exec web php artisan queue:work
```

Acesse **http://localhost:8080** 🎉

### 👤 Usuário de teste

| E-mail | Senha |
|---|---|
| `test@example.com` | `password` |

> Os e-mails são gravados em log (`MAIL_MAILER=log`). Para vê-los, abra `src/storage/logs/laravel.log`.

## 📁 Estrutura

```
.
├── docker/                 # Dockerfile e configuração do Apache (vhost)
├── docker-compose.yml      # Serviços: web (PHP/Apache) e mysql
└── src/                    # Aplicação Laravel
    ├── app/
    │   ├── Http/Controllers/   # JobController, SessionController, RegisteredUserController
    │   ├── Jobs/               # TranslateJob (fila)
    │   ├── Mail/               # JobPosted (e-mail em fila)
    │   ├── Models/             # User, Employer, Job
    │   └── Policies/           # JobPolicy
    ├── database/               # migrations, factories e seeders
    ├── resources/views/        # Blade + componentes
    └── routes/web.php
```

## 🧭 Próximos passos

- [ ] Dois tipos de conta: candidato e empresa, com tela de escolha no cadastro
- [ ] Candidaturas às vagas e painel de candidatos para a empresa
- [ ] Testes de feature (autorização, validação, CRUD)
- [ ] Busca e filtro de vagas
- [ ] Deploy público

## 📚 O que aprendi

- Ciclo de requisição do Laravel: rotas, controllers, views e o route model binding
- Relacionamentos Eloquent e como evitar o problema de N+1
- Diferença entre **Gates** e **Policies**, e onde aplicar a autorização (rota, controller, view)
- Filas, jobs e e-mails assíncronos
- Montar um ambiente PHP + MySQL do zero com Docker

## 👨‍💻 Autor

Feito por **[Seu Nome]** · [GitHub](https://github.com/Geoo-Loos) · <!-- [LinkedIn](https://linkedin.com/in/seu-perfil) -->

---

A base do projeto veio do curso [30 Days to Learn Laravel](https://laracasts.com/series/30-days-to-learn-laravel-11), de Jeffrey Way (Laracasts). As melhorias listadas em "O que construí além do curso" são de minha autoria.
