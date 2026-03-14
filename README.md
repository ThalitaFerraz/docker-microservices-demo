# Projeto de Microsserviços com Docker (nível iniciante)

Este projeto foi feito para você que está começando a aprender Docker e microsserviços.
A ideia é mostrar como montar um ambiente simples com poucos comandos, mas que já demonstra:

- containerização (cada parte roda em um container separado)
- orquestração com Docker Compose
- comunicação entre serviços (PHP ↔ MySQL)
- balanceamento de carga básico (Nginx distribuindo entre 2 apps)

---

## ✅ O que está na aplicação

- **2 instâncias da aplicação PHP** (app1 e app2)
- **1 container Nginx** como balanceador de carga
- **1 container MySQL** para armazenar os dados

Ao acessar o navegador, o Nginx distribui a requisição entre as duas instâncias de PHP. Cada acesso insere um registro aleatório no banco e mostra qual container atendeu a requisição.

---

## 🧰 Pré-requisitos

Antes de começar, você precisa ter instalado:

- Docker
- Docker Compose (geralmente já vem com o Docker Desktop)

Se quiser, pode testar com:

```bash
docker --version
docker compose version
```

---

## ▶️ Passo a passo para executar

1) Abra o terminal e entre na pasta do projeto:

```bash
cd caminho/para/docker-microservices-demo
```

2) Torne os scripts executáveis (apenas uma vez):

```bash
chmod +x start.sh stop.sh
```

3) Suba todos os containers com um único comando:

```bash
./start.sh
```

4) Abra o navegador e acesse:

> http://localhost:8080

5) Quando quiser parar os containers:

```bash
./stop.sh
```

> Se preferir, também dá para usar os comandos diretos do Docker:
>
> `docker compose up --build` e `docker compose down`

---

## 🗂️ O que cada arquivo faz

- `docker-compose.yml` → define todos os serviços (db, app1, app2, nginx)
- `app/Dockerfile` → diz como construir a imagem PHP usada em app1 e app2
- `app/index.php` → código PHP que grava um registro no MySQL e mostra qual container respondeu
- `mysql/init.sql` → cria o banco de dados e a tabela quando o container MySQL inicia
- `nginx/nginx.conf` → configura Nginx para distribuir o tráfego entre app1 e app2

---

## ✅ Teste simples

- Abra http://localhost:8080
- Atualize a página algumas vezes
- Cada vez deve mudar o nome do container (app1 ou app2)
- O banco MySQL vai receber um registro novo a cada acesso

---

## 📌 Nota para quem está começando

Se quiser, posso te ajudar a adicionar:
- um arquivo `.env` para guardar senhas/variáveis
- comandos simples (`start.sh`, `stop.sh`) para não precisar decorar o `docker compose`
- uma pequena interface HTML para mostrar todos os registros do banco
