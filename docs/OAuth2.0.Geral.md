# OAuth 2.0 - Campos e Estrutura Geral

Este documento define os campos e estrutura padrão que cada integração (Mercado Livre, OLX, etc.) deve implementar no microsserviço.

---

## Estrutura de Credenciais por Integração

### Campos Obrigatórios

| Campo | Tipo | Descrição | Mercado Livre | OLX |
|-------|------|-----------|-------------|-----|
| `integration_id` | UUID | ID único da integração | ✅ | ✅ |
| `provider` | Enum | Nome do provedor (ml, olx, etc) | ✅ | ✅ |
| `client_id` | String | ID do cliente no provedor | ✅ | ✅ |
| `client_secret` | String | Chave secreta | ✅ | ✅ |
| `redirect_uri` | String | URL de callback | ✅ | ✅ |
| `access_token` | String | Token de acesso atual | ✅ | ✅ |
| `refresh_token` | String | Token de refresh (se aplicável) | ✅ | ❌ |
| `token_expires_at` | DateTime | Data de expiração do token | ✅ | ❌ |
| `user_id` | String | ID do usuário no provedor | ✅ | ✅ |
| `scopes` | Array | Permissões concedidas | ✅ | ✅ |
| `status` | Enum | active, expired, revoked | ✅ | ✅ |
| `created_at` | DateTime | Data de criação | ✅ | ✅ |
| `updated_at` | DateTime | Data de atualização | ✅ | ✅ |

---

## Fluxo de Autenticação

### authorization_code (Padrão)

```
┌──────────────┐     ┌──────────────┐     ┌──────────────┐
│   App/User   │────▶│  Autentica   │────▶│   Provedor   │
│             │     │   (navegador)│     │  (OAuth)    │
└──────────────┘     └──────────────┘     └──────────────┘
       ▲                                           │
       │                                           ▼
       │              ┌──────────────┐     ┌──────────────┐
       │              │  Redirect    │◀────│  Authorization
       │              │  (code)     │     │    Code     │
       │              └──────────────┘     └──────────────┘
       │                    │
       ▼                    ▼
┌──────────────┐     ┌──────────────┐
│   Token      │◀────│  Exchange   │
│   Request   │     │  (POST)     │
└──────────────┘     └──────────────┘
       │
       ▼
┌──────────────┐
│ Access Token │
│  ( resposta) │
└──────────────┘
```

---

## Comparação de Provedores

### Endpoints

| Provedor | Auth URL | Token URL | API URL |
|---------|----------|-----------|--------|
| Mercado Livre | auth.mercadolivre.com.br/authorization | api.mercadolibre.com/oauth/token | api.mercadolibre.com |
| OLX | auth.olx.com.br/oauth | auth.olx.com.br/oauth/token | apps.olx.com.br/oauth_api |

### Scopes/Permissões

| Provedor | Scopes Disponíveis |
|----------|-------------------|
| Mercado Livre | offline_access, read, write |
| OLX | basic_user_info, autoupload, autoservice, chat |

### Diferenças Técnicas

| Aspecto | Mercado Livre | OLX |
|---------|--------------|-----|
| **Suporte PKCE** | ✅ Sim | ❌ Não |
| **Refresh Token** | ✅ Sim (6 meses) | ❌ Não |
| **Expiração Auth Code** | Não especificada | 10 minutos |
| **Registro App** | Painel Dev | Via email |
| **grant_type** | authorization_code, refresh_token | authorization_code |

---

## Campos do Usuário por Integração

### basic_user_info (OLX)

```json
{
  "user_name": "José da Silva",
  "user_email": "jose.silva@sample.com"
}
```

### user_info (Mercado Livre)

```json
{
  "id": 1944040506,
  "nickname": "JOSEDASILVA",
  "first_name": "José",
  "last_name": "Silva",
  "email": "jose.silva@sample.com"
}
```

---

## Modelagem de Dados Proposta

### Integration (Entidade)

```php
<?php
// app/Models/Integration.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Integration extends Model
{
    protected $fillable = [
        'company_id',
        'provider',           // ml, olx, etc
        'client_id',
        'client_secret',     // encrypted
        'redirect_uri',
        'access_token',      // encrypted
        'refresh_token',    // encrypted
        'token_expires_at',
        'external_user_id',
        'scopes',
        'status',            // active, expired, revoked
    ];

    protected $casts = [
        'scopes' => 'array',
        'token_expires_at' => 'datetime',
    ];
}
```

### Company (Entidade)

```php
<?php
// app/Models/Company.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    public function integrations()
    {
        return $this->hasMany(Integration::class);
    }
}
```

---

## Fluxo de Refresh Token

### Mercado Livre

```bash
# 1. Verificar se token está prestes a expirar (ex: 1 hora antes)
# 2. Se expired ou null, fazer refresh

curl -X POST \
  -H 'content-type: application/x-www-form-urlencoded' \
  'https://api.mercadolibre.com/oauth/token' \
  -d 'grant_type=refresh_token' \
  -d 'client_id=$APP_ID' \
  -d 'client_secret=$SECRET_KEY' \
  -d 'refresh_token=$REFRESH_TOKEN'
```

### OLX

```bash
# OLX NÃO oferece refresh_token
# O fluxo deve ser reiniciado do zero quando o token expira
# Redirecionar usuário para authorization_code
```

---

## Job de Renovação Automática

```php
<?php
// app/Jobs/RefreshIntegrationToken.php

namespace App\Jobs;

use App\Models\Integration;
use Illuminate\Bus\Queueable;

class RefreshIntegrationToken implements ShouldQueue
{
    use Queueable;

    public function handle(Integration $integration)
    {
        // Verificar se precisa de refresh
        $expiresAt = $integration->token_expires_at;
        
        if ($expiresAt && $expiresAt->isPast()) {
            // Token expirado
            $integration->update(['status' => 'expired']);
            return;
        }

        // Refresh 1 hora antes da expiração
        if ($expiresAt && $expiresAt->subHour()->isPast()) {
            $this->refreshToken($integration);
        }
    }

    protected function refreshToken(Integration $integration)
    {
        // Lógica específica por provider
        match ($integration->provider) {
            'ml' => $this->refreshMercadoLivre($integration),
            'olx' => $this->refreshOlx($integration),
            default => null,
        };
    }
}
```

---

## Scheduled Task

O schedule de refresh token está implementado em `app/Console/Kernel.php`:

```php
// app/Console/Kernel.php

protected function schedule(Schedule $schedule): void
{
    $schedule->call(function () {
        $integrations = Integration::where('is_active', true)
            ->where('expires_at', '<=', now()->addMinutes(5))
            ->get();

        foreach ($integrations as $integration) {
            app(OAuthService::class)->refreshToken($integration);
        }
    })->hourly();
}
```

Executado a cada hora, verifica tokens que expiram em até 5 minutos e renova automaticamente.
Em caso de falha no refresh, a integração é marcada como `is_active = false`.

---

## Referência de Arquivos por Integração

| Integração | Arquivo |
|------------|---------|
| Mercado Livre | `docs mercado livre/OAuth2.0.md` |
| OLX | `docs OLX/OAuth2.0.md` |