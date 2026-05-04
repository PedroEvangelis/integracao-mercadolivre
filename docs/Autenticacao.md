# Autenticação e Tokens

> **Fonte da Verdade**: `docs/task.md`
>
> Este documento complementa o task.md com a arquitetura de autenticação.

---

## Nomenclatura de Tokens

Para facilitar a referência, os tokens são nomeados:

| Nome | Propósito | Origem |
|------|----------|--------|
| **thirdParty** | App/sistema externo posta veículos | Admin gera no painel |
| **session** | Usuário admin/normal acessa painel | Login (email + password) |
| **ecommerceToken** | Integração OAuth com marketplace | OAuth callback (ML/OLX) |

---

## Fluxo de Autenticação

### thirdParty (Integração Externa)

```
┌─────────────────┐      thirdParty       ┌─────────────────┐
│  App Desktop    │ ──────────────────────→│   API Backend   │
│  (Third-party)  │   Bearer <token>      │   (Vehicles)    │
└─────────────────┘                        └─────────────────┘

1. Admin cria empresa no painel
2. Admin gera thirdParty token → armazena em Company.third_party_token
3. Third-party envia token no header → posta veículos
4. Token é validado → veículo criado com company_id correto
```

### session (Painel)

```
┌─────────────────┐      email+password    ┌─────────────────┐
│   Frontend      │ ──────────────────────→│   API Backend   │
│   (Painel)     │ ←──────────────────────│   (Auth)        │
└─────────────────┘     Bearer <token>     └─────────────────┘

1. Usuário faz login com email + password
2. Backend valida credenciais → gera Sanctum token
3. Frontend armazena token → usa em todas requisições
4. Token é validado → endpoint retorna dados do usuário
```

### ecommerceToken (OAuth)

```
┌─────────────────┐                        ┌─────────────────┐
│   Painel       │ ──────────────────────→│   API Backend   │
│   (Integração)  │   session              │   (OAuth)       │
└─────────────────┘                        └────────┬────────┘
                                                    │
                                                    ↓
┌─────────────────┐      redirect         ┌─────────────────┐
│  Marketplace    │ ←─────────────────────│   ML/OLX       │
│  (ML/OLX)       │   OAuth authorize    │   OAuth        │
└─────────────────┘                        └────────┬────────┘
                                                    │
                                                    ↓
                                            ┌─────────────────┐
                                            │   Callback      │
                                            │   (cria token)  │
                                            └─────────────────┘

1. Usuário clica em "Conectar" no painel
2. Backend gera OAuth URL → redireciona para ML/OLX
3. Usuário aprova → ML/OLX chama callback
4. Callback troca code por access_token + refresh_token
5. Tokens armazenados em Integration
```

---

## Endpoints e Tokens

### Tabela de Referência

| Método | Endpoint | Token | Descrição |
|--------|----------|-------|-----------|
| POST | /api/auth/token | - | Login (gera session) |
| POST | /api/vehicles | thirdParty | Criar veículo |
| GET | /api/vehicles | session | Listar veículos |
| GET/PUT/DELETE | /api/vehicles/{id} | session | Ver/Editar/Deletar veículo |
| POST | /api/vehicles/{id}/publish | session | Publicar veículo |
| GET | /api/integrations | session | Listar integrações |
| GET | /api/integrations/{id}/auth-url | session | Gerar URL OAuth |
| GET | /api/integrations/{provider}/callback | - | Callback OAuth (ml/olx) |
| GET/PATCH | /api/companies/me | session | Dados do usuário |
| GET | /api/admin/companies | session (admin) | Listar empresas |
| POST | /api/admin/companies | session (admin) | Criar empresa |
| POST | /api/admin/companies/{id}/reset-token | session (admin) | Regenerar thirdParty token |
| PATCH | /api/admin/companies/{id}/block | session (admin) | Bloquear empresa |

---

## Modelo de Dados

### Company

```php
// Campos relevantes para autenticação
class Company extends Model
{
    protected $fillable = [
        'name',
        'email',
        'password',              // hash para login (session)
        'third_party_token',     // token para third-party
        'is_active',             // pode acessar sistema
        'is_admin',              // é administrador
    ];

    // Sanctum para session
    use HasApiTokens;
}
```

### Integration

```php
// Campos relevantes para autenticação
class Integration extends Model
{
    protected $fillable = [
        'company_id',
        'provider',              // 'ml' ou 'olx'
        'access_token',         // ecommerceToken (OAuth)
        'refresh_token',        // para renovar
        'expires_at',           // quando expira
        'is_active',             // integração habilitada
    ];
}
```

---

## Validação de Propriedade (Ownership)

**Regra**: Todo dado pertence a uma empresa. Usuários só acessam dados da própria empresa.

### Veículos

```php
// POST /api/vehicles (thirdParty)
// Validation: company é identificado pelo token

// GET/PUT/DELETE /api/vehicles/{id} (session)
if ($vehicle->company_id !== $request->user()->id) {
    abort(403, 'Unauthorized');
}
```

### Integrações

```php
// Todas as operações (session)
if ($integration->company_id !== $request->user()->id) {
    abort(403, 'Unauthorized');
}
```

### Publicações

```php
// GET /api/companies/{id}/publications (session)
$company = Company::findOrFail($id);
if ($company->id !== $request->user()->id) {
    abort(403, 'Unauthorized');
}
```

---

## Casos de Desativação

### Integração Desativada

| Motivo | Ação | Resultado |
|--------|------|----------|
| Usuário desativa no painel | PATCH /api/integrations/{id} | `is_active = false` |
| Falha no refresh token | Job detecta erro | `is_active = false` |
| Revogação no marketplace | Webhook ou verificação | `is_active = false` |

### Empresa Desativada

| Motivo | Ação | Resultado |
|--------|------|----------|
| Admin bloqueia | PATCH /api/admin/companies/{id}/block | `is_active = false` |
| thirdParty token resetado | Admin regenera | Token antigo invalida |

---

## Configurações

### .env

```env
# Session (Sanctum)
SESSION_LIFETIME=120           # minutos
SESSION_DRIVER=redis

# thirdParty
THIRD_PARTY_TOKEN_LENGTH=64    # caracteres

# OAuth - Mercado Livre
MERCADO_LIVRE_CLIENT_ID=seu_client_id
MERCADO_LIVRE_CLIENT_SECRET=seu_client_secret
MERCADO_LIVRE_REDIRECT_URI=http://localhost:8000/api/integrations/ml/callback

# OAuth - OLX
OLX_CLIENT_ID=seu_client_id
OLX_CLIENT_SECRET=seu_client_secret
OLX_REDIRECT_URI=http://localhost:8000/api/integrations/olx/callback
```

## Refresh Token Automático

O schedule de refresh está configurado em `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule): void
    {
        $schedule->call(function () {
            $integrations = Integration::where('is_active', true)
                ->where('expires_at', '<=', now()->addMinutes(10))
                ->where('expires_at', '>', now())
                ->get();

        foreach ($integrations as $integration) {
            app(OAuthService::class)->refreshToken($integration);
        }
    })->hourly();
}
```

Executado a cada hora, verifica tokens que expiram em até 10 minutos e renova automaticamente.

---

## Histórico de Decisões

| Data | Decisão | Motivo |
|------|---------|--------|
| 2026-04-19 | Usar Sanctum para session | Padrão Laravel, suporte a múltiplos devices |
| 2026-04-19 | thirdParty como token fixo | Aplicações externas não precisam de sessão |
| 2026-04-19 | OAuth com refresh automático | Tokens ML/OLX expiram |

---

## Referências

- [Laravel Sanctum](https://laravel.com/docs/13.x/sanctum)
- [OAuth 2.0 ML](docs/ml/OAuth2.0.md)
- [OAuth 2.0 OLX](docs/OLX/OAuth2.0.md)
