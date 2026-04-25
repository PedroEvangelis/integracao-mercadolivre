# ML Integration

Microsserviço Laravel para publicação de veículos no Mercado Livre e OLX.

## Quick Start

```bash
# Iniciar
docker-compose up -d --build

# Migrar
docker-compose exec app php artisan migrate --force

#Seed (cria empresa admin automática)
docker-compose exec app php artisan db:seed

# Testes
docker-compose exec app ./vendor/bin/phpunit
```

## Credenciais Demo

Após o seed, uma empresa admin é criada automaticamente:

| Campo | Valor |
|-------|-------|
| Email | `demo@mlintegration.local` |
| Senha | `demo123` |
| third_party_token | Exibido nooutput do seed, store em `companies.third_party_token` |

## Stack

| Componente | Versão |
|------------|--------|
| Laravel | 13.x |
| PHP | 8.3+ |
| MySQL | 8.0 |
| Redis | 7.x |
| Nginx | alpine |

## Ambiente

```bash
# .env required vars
DB_CONNECTION=mysql
DB_HOST=ml-mysql
DB_DATABASE=ml_integration
DB_USERNAME=root
DB_PASSWORD=

REDIS_HOST=ml-redis

MERCADO_LIVRE_CLIENT_ID=
MERCADO_LIVRE_CLIENT_SECRET=
MERCADO_LIVRE_REDIRECT_URI=

OLX_CLIENT_ID=
OLX_CLIENT_SECRET=
OLX_REDIRECT_URI=
```

## Arquitetura

```
app/
├── Company/       # Empresas (tenants)
├── Integration/   # OAuth ML/OLX + Adapters
├── Vehicle/       # Veículos + Jobs de Publicação
└── Http/
    └── Middleware/
        ├── AuthenticateToken.php   # Detecta tipo auth
        ├── ThirdPartyOnly.php  # API Externa
        ├── SessionOnly.php   # Painel
        └── AdminOnly.php    # Admin
```

## Autenticação

| Token | Armazenamento | Uso |
|-------|---------------|-----|
| thirdParty | `Company.third_party_token` | Sistemas externos (CRUD) |
| session | Sanctum (personal_access_tokens) | Painel (leitura + publicar) |

## Endpoints

| Método | Endpoint | Auth | Descrição |
|--------|----------|------|-----------|
| POST | /api/auth/login | - | Obter token sessão |
| POST | /api/auth/logout | SessionOnly | Logout |
| GET/POST | /api/vehicles | ThirdPartyOrSession | Listar/Criar veículo |
| GET/PUT/DELETE | /api/vehicles/{id} | ThirdPartyOnly | Ler/Atualizar/Deletar |
| POST | /api/vehicles/{id}/publish | ThirdPartyOrSession | Publicar |
| GET | /api/integrations | SessionOnly | Listar integrações |
| GET/POST | /api/integrations/auth-url | SessionOnly | Obter URL OAuth |
| GET | /api/integrations/{provider}/callback | - | Callback OAuth |
| GET/PATCH | /api/companies/me | SessionOnly | Perfil |
| GET/POST/... | /api/admin/companies | AdminOnly | CRUD Admin |

## Banco

| Tabela | Propósito |
|--------|-----------|
| companies | Empresas (nome, email, third_party_token) |
| integrations | Tokens ML/OLX (provider, access_token, refresh_token) |
| vehicles | Anúncios de veículos |
| vehicle_attributes | Especificações (marca, modelo, ano) |
| publications | Status por integração |
| personal_access_tokens | Sessões Sanctum |

## Jobs

```bash
# Queue worker (roda no container ml-queue)
docker-compose exec app php artisan queue:work --sleep=3

# Scheduler (roda no container ml-scheduler)
docker-compose exec app php artisan schedule:work
```

## Testes

```bash
# Testes unitários
docker-compose exec app ./vendor/bin/phpunit tests/Unit

# Arquivo único
docker-compose exec app ./vendor/bin/phpunit tests/Unit/VehicleServiceTest.php

# Com coverage
docker-compose exec app ./vendor/bin/phpunit --coverage-text
```

## Containers Docker

| Serviço | Porta | Propósito |
|---------|-------|-----------|
| ml-nginx | 80, 443 | Servidor web |
| ml-app | 9000 | PHP-FPM |
| ml-queue | - | Queue worker |
| ml-mysql | 3306 | Banco de dados |
| ml-redis | 6379 | Cache/Queue |
| ml-redis-commander | 8081 | UI Redis (dev) |

## Estrutura do Projeto

- Feature-first: `app/Vehicle/`, `app/Integration/`, `app/Company/`
- Padrão: Controllers → Services → Adapters
- Publicação assíncrona via Redis queue
- Falhas de integração independentes (cada marketplace separado)
