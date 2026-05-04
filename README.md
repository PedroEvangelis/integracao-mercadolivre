# ML/OLX Vehicle Integration

Microsserviço Laravel para publicação de veículos no Mercado Livre e OLX.

---

## Quick Start

```bash
# 1. Iniciar containers
docker-compose up -d --build

# 2. Migrar banco
docker-compose exec app php artisan migrate --force

# 3. Criar dados iniciais (empresa admin)
docker-compose exec app php artisan db:seed
```

**O projeto rodará em:** `http://localhost:8000`

---

## Documentação da API

A documentação da API está disponível em: `/api/docs`

**Gerada com**: Scribe (knuckleswtf/scribe)  
**Comando para regenerar**: `php artisan scribe:generate`

---

## Autenticação e Tokens

### Token (third_party_token)

O projeto usa **apenas um tipo de token** para todas as operações.

#### Obter Token (Apenas Admin)

| | |
|---|---|
| **Rota** | `POST /api/auth/token` |
| **Body** | `{ "email": "demo@mlintegration.local", "password": "demo123" }` |
| **Response** | `{ "token": "xxx", "token_type": "third_party_token", "company": {...} }` |

#### Utilização

```
Authorization: Bearer <token>
```

#### Funcionalidades por Tipo

| Recurso | Admin | Não-Admin |
|---------|-------|-----------|
| GET /api/vehicles | ✅ | ✅ |
| POST /api/vehicles | ✅ | ✅ |
| POST /api/vehicles/{id}/publish | ✅ | ✅ |
| GET /api/integrations | ✅ | ✅ |
| POST /api/integrations/auth-url | ✅ | ✅ |
| GET /api/admin/companies | ✅ | ❌ |
| POST /api/admin/companies | ✅ | ❌ |

**Nota**: Empresas não-admin NÃO podem fazer login via API (403). O admin gera o token delas via endpoint `/api/admin/companies/{id}/reset-token`.

---

## Fluxo: Conectar Marketplace (OAuth)

### Passo 1: Obter Token Admin
```http
POST {{base_url}}/api/auth/token
Content-Type: application/json

{ "email": "demo@mlintegration.local", "password": "demo123" }
```
Salve o `token` retornado.

### Passo 2: Obter URL de Autorização
```http
POST {{base_url}}/api/integrations/auth-url
Authorization: Bearer {{token}}
Content-Type: application/json

{ "provider": "ml" }
```
Response retorna `url` (URL de autorização do Mercado Livre).

### Passo 3: Autorizar no Browser
Abra a `url` retornada no browser, faça login no Mercado Livre e autorize o app.

### Passo 4: Callback
O Mercado Livre redireciona para:
```
{{base_url}}/api/integrations/ml/callback?code=XXX&state=1
```
A integração será criada automaticamente.

### Repetir para OLX
Substitua `provider: "ml"` por `provider: "olx"` no Passo 2.

---

## Fluxo: Publicar Veículo

### Opção A: Admin Faz Tudo

1. Obter token admin (Passo 1 do fluxo OAuth)

2. Criar veículo:
```http
POST {{base_url}}/api/vehicles
Authorization: Bearer {{admin_token}}
Content-Type: application/json

{
  "title": "Honda Civic 2020",
  "price": 85000,
  "zipcode": "01201000",
  "phone": "1199999999"
}
```

3. Publicar veículo:
```http
POST {{base_url}}/api/vehicles/{vehicle_id}/publish
Authorization: Bearer {{admin_token}}
```

### Opção B: Empresa Não-Admin

1. Admin cria empresa:
```http
POST {{base_url}}/api/admin/companies
Authorization: Bearer {{admin_token}}
Content-Type: application/json

{ 
  "name": "Empresa Teste", 
  "email": "teste@empresa.com", 
  "password": "senha123" 
}
```

2. Admin gera token para empresa:
```http
POST {{base_url}}/api/admin/companies/{company_id}/reset-token
Authorization: Bearer {{admin_token}}
```
Response retorna o novo `third_party_token` da empresa.

3. Empresa cria veículo (usando seu token):
```http
POST {{base_url}}/api/vehicles
Authorization: Bearer {{company_token}}
Content-Type: application/json

{
  "title": "Honda Civic 2020",
  "price": 85000,
  "zipcode": "01201000",
  "phone": "1199999999"
}
```

4. Publicar veículo:
```http
POST {{base_url}}/api/vehicles/{vehicle_id}/publish
Authorization: Bearer {{company_token}}
```

---

## Credenciais

| | |
|---|---|
| **Email** | `demo@mlintegration.local` |
| **Senha** | `demo123` |
| **Admin** | ✅ Sim |
| **third_party_token** | Gerado automaticamente no login |

---

## Verificação Rápida

1. ✅ `docker-compose up -d --build`
2. ✅ `docker-compose exec app php artisan migrate --force`
3. ✅ `docker-compose exec app php artisan db:seed`
4. ✅ POST /api/auth/token → copiar token
5. ✅ GET /api/vehicles com token → 200
6. ✅ GET /api/admin/companies com token → 200 (admin OK)
7. ✅ GET /api/docs → documentação carrega

---

## Endpoints Principais

| Método | Rota | Descrição |
|--------|------|-----------|
| POST | /api/auth/token | Login admin (gera token) |
| GET | /api/vehicles | Listar veículos |
| POST | /api/vehicles | Criar veículo |
| POST | /api/vehicles/{id}/publish | Publicar |
| GET | /api/integrations | Listar integrações |
| POST | /api/integrations/auth-url | Gerar URL OAuth |
| GET/POST/PATCH/DELETE | /api/admin/companies | CRUD admin |

---

## Comandos Úteis

```bash
# Iniciar
docker-compose up -d --build

# Parar
docker-compose down

# Logs
docker-compose logs -f app

# Testes
docker-compose exec app ./vendor/bin/phpunit --no-coverage
```

---

## Arquitetura

- **Stack**: Laravel 13, PHP 8.3+, MySQL 8.0, Redis 7.x
- **Padrão**: Controllers → Services (Model, Service, Controller)
- **Filas**: Redis queue para publicações assíncronas
- **Auth**: third_party_token (NÃO usa Sanctum)

---

## Variáveis de Ambiente para execução

Crie um arquivo `.env` baseado no `.env.example` com as seguintes variáveis obrigatórias:

### Aplicação

| Variável | Descrição | Exemplo |
|----------|-----------|---------|
| `APP_NAME` | Nome da aplicação | `ML Integration` |
| `APP_ENV` | Ambiente (`production`) | `production` |
| `APP_DEBUG` | Debug (deve ser `false` em produção) | `false` |
| `APP_URL` | URL base da aplicação | `https://seu-dominio.com` |
| `APP_KEY` | Chave da aplicação (gerar com `php artisan key:generate`) | `base64:...` |

### Banco de Dados

| Variável | Descrição | Exemplo |
|----------|-----------|---------|
| `DB_CONNECTION` | Driver do banco | `mysql` |
| `DB_HOST` | Host do banco | `mysql` |
| `DB_PORT` | Porta do banco | `3306` |
| `DB_DATABASE` | Nome do banco | `ml_integration` |
| `DB_USERNAME` | Usuário do banco | `root` |
| `DB_PASSWORD` | Senha do banco | `root` |

### Redis

| Variável | Descrição | Exemplo |
|----------|-----------|---------|
| `REDIS_HOST` | Host do Redis | `redis` |
| `REDIS_PORT` | Porta do Redis | `6379` |

### Mercado Livre (Obrigatório)

Obtenha as credenciais em: https://developers.mercadolivre.com.br/

| Variável | Descrição | Exemplo |
|----------|-----------|---------|
| `MERCADO_LIVRE_CLIENT_ID` | App ID do Mercado Livre | `123456789` |
| `MERCADO_LIVRE_CLIENT_SECRET` | Secret do Mercado Livre | `seu_client_secret` |
| `MERCADO_LIVRE_REDIRECT_URI` | URI de callback (deve ser cadastrada no app) | `https://seu-dominio.com/api/integrations/ml/callback` |
| `MERCADO_LIVRE_SITE_ID` | Site ID (MLB = Brasil) | `MLB` |

### OLX (Opcional)

| Variável | Descrição | Exemplo |
|----------|-----------|---------|
| `OLX_CLIENT_ID` | App ID da OLX | `123456789` |
| `OLX_CLIENT_SECRET` | Secret da OLX | `seu_client_secret` |
| `OLX_REDIRECT_URI` | URI de callback | `https://seu-dominio.com/api/integrations/olx/callback` |

### Email

| Variável | Descrição | Exemplo |
|----------|-----------|---------|
| `MAIL_MAILER` | Driver de email | `smtp` |
| `MAIL_HOST` | Host SMTP | `smtp.gmail.com` |
| `MAIL_PORT` | Porta SMTP | `587` |
| `MAIL_USERNAME` | Usuário SMTP | `noreply@dominio.com` |
| `MAIL_PASSWORD` | Senha SMTP | `sua_senha` |
| `MAIL_ENCRYPTION` | Criptografia | `tls` |
| `MAIL_FROM_ADDRESS` | Email remetente | `noreply@dominio.com` |
