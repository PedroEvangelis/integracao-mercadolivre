# TODO - Projeto Integração Mercado Livre / OLX

## Documentação

### ✅ Concluído

- [x] **docs mercado livre/OAuth2.0.md** - Autenticação OAuth 2.0 Mercado Livre
- [x] **docs mercado livre/Gerenciamento de pacotes de veículos.md** - Pacotes de publicação
- [x] **docs mercado livre/Publicar automoveis.md** - Publicação de automóveis
- [x] **docs OLX/OAuth2.0.md** - Autenticação OAuth 2.0 OLX
- [x] **docs OLX/Categorias.Auto.md** - Categorias de Autos OLX (Carros, Motos, Caminhões, etc)
- [x] **docs OLX/Importacao.Anuncios.md** - Inserção/Edição/Deleção de anúncios OLX
- [x] **docs OLX/Modelos.Carros.md** - Listagem de Marcas e Modelos OLX
- [x] **docs/Estrutura.Veiculos.md** - Decisão de arquitetura (base OLX)
- [x] **docs/OAuth2.0.Geral.md** - Estrutura geral OAuth (comparativo entre provedores)
- [x] **task.md** - Requisitos do projeto
- [x] **insights.md** - Arquitetura e padrões
- [x] **docs/User-Stories.md** - User stories (admin + usuário normal)
- [x] **docs/Autenticacao.md** - Arquitetura de autenticação e tokens

### 📋 Pendente

- [ ] Documentar API de publicação da OLX
- [ ] Documentar sincronização de publicações (ML)

### ✅ Concluído (Novas adições)

- [x] **docs mercado livre/MCP.md** - Mercado Livre MCP Server (integração com IA)
- [x] **docs mercado livre/Sincronizacao.md** - Sincronização de publicações (atualização, pausa, exclusão)
- [x] **docs mercado livre/Qualidade.md** - Qualidade das publicações (health, goals, actions)
- [x] **docs mercado livre/Design.md** - Considerações de design (JSON, paginação, erros)
- [x] **docs mercado livre/Consulta.Usuarios.md** - Consulta de usuários ML
- [x] **docs mercado livre/Categorias.Atributos.md** - Categorias e atributos (preditor, top values, dump)
- [x] **docs mercado livre/Localizacao.Veiculos.md** - Localização (país, estado, cidade, bairro)
- [x] **docs mercado livre/Gerenciamento.Contatos.md** - Perguntas, telefone, WhatsApp
- [x] **docs mercado livre/Pessoas.Interessadas.md** - Leads (interessados, contact_types)
- [x] **docs mercado livre/Creditos.md** - Créditos pré-aprovados
- [x] **docs OLX/Webhooks.md** - Webhooks OLX (configuração, modelo, status)

---

## Autenticação e Tokens

### Nomenclatura de Tokens

| Nome | Propósito | Armazenamento | Tipo |
|------|----------|--------------|------|
| **thirdParty** | API para app/desktop postar veículos | `Company.third_party_token` | Token fixo (string aleatória) |
| **session** | Sessão admin/usuário no painel | Sanctum (`personal_access_tokens`) | Token JWT (tempo expirado) |
| **ecommerceToken** | Acesso API marketplace (ML/OLX) | `Integration.access_token` + `Integration.refresh_token` | OAuth tokens |

### Regras de Autenticação

#### 1. thirdParty Token
- Gerado apenas pelo admin
- Token fixo (não expira)
- Usado no header `Authorization: Bearer <thirdParty>`
- Cada empresa tem **apenas 1 token** - regenerar invalida o anterior
- Usado em: POST `/api/vehicles` - criar veículos

#### 2. session (Sanctum)
- Criado via login (email + password)
- Usado no header `Authorization: Bearer <session>`
- Usado em: Painel (veículos, integrações, publicações)
- Tempo de expiração configurável (session lifetime)

#### 3. ecommerceToken
- Gerado via OAuth 2.0 callback
- Armazenado em Integration (access_token + refresh_token)
- Usado para chamadas à API do marketplace
- Auto-renovável (refresh token)

### Tabela de Endpoints por Token

| Endpoint | Token Necessário | Validação |
|----------|--------------|----------|
| POST /api/auth/token | Nenhum | Gera session |
| POST /api/vehicles | thirdParty | `third_party_token` |
| GET /api/vehicles | session | `session` (owner) |
| POST /api/vehicles/{id}/publish | session | `session` (owner) |
| GET /api/integrations | session | `session` (owner) |
| GET /api/integrations/{id}/auth-url | session | `session` (owner) |
| GET /api/integrations/{provider}/callback | Nenhum | OAuth callback (ml/olx, state=integration_id) |
| GET /api/companies/me | session | `session` (owner) |
| PATCH /api/companies/me | session | `session` (owner) |
| GET /api/admin/companies | session (admin) | `session` + `is_admin` |

### Validações Obrigatórias

1. **Veículos**: Apenas o dono (`company_id`) pode ver/editar
2. **Integrações**: Apenas o dono pode ver/editar
3. **Publicações**: Apenas o dono pode listar
4. **Admin**: Pode listar todas empresas (apenas nome/email)
5. **Admin**: Pode gerar/resetar thirdParty token de qualquer empresa

### ⚠️ Regras Importantes

1. **NÃO CONFUNDIR api_token com thirdParty token**
   - `api_token` (Company/api_token) era para login inicial - está confuso
   - Deverá ser removido/substituído por: password hash para login session
   - Registrar no TODO: Revisar AuthController

2. **company_id NÃO deve estar no body de POST /api/integrations**
   - O OAuth deve inferir a empresa pelo token de sessão
   - Callback cria integração automaticamente

3. **Integrações são criadas automaticamente via OAuth**
   - Endpoint "criar integração" não é necessário
   - O callback OAuth cria a estrutura

4. **Desativação de Integração**
   - Por falha de token (OAuth): marcar `is_active = false`
   - Por ação do usuário no painel: marcar `is_active = false`
   - Por revogação no marketplace: detectar e desativar

5. **Fonte da Verdade**: docs/task.md
   - Toda documentação deve referenciar task.md
   - Decisões arquiteturais devem ser documentadas lá

---

## Funcionalidades Pós-Desenvolvimento

### 📋 Planejado

- [ ] Webhook endpoint para receber notificações de status (OLX)
- [ ] health endpoint ML para verificar qualidade das publicações
- [ ] Sincronização bidirecional (pull de alterações do marketplace)
- [ ] Qualidade das publicações ML (recomendações de melhoria)
- [ ] MCP Server do ML para integração com IA (futuro)

### 🔴 Prioridade Máxima (Pós-Produção)

- [x] Schedule de refresh token (hourly) - OAuthService::refreshToken()
- [x] Job de refresh automático - app/Console/Kernel.php
- [ ] Notificar usuário quando integração desconectar
  - Detectar falha no refresh token
  - Enviar email para o usuário da empresa avisando necessidade de reconectar
  - Link para fluxo de reautorização

### 🔴 Prioridade - Fluxo de Publicação (CORE DO PROJETO)

- [x] Especificar fluxo automático de publicação
  - Veículos criados por thirdParty enviam automaticamente para fila das integrações ATIVAS
  - Se não há integração ativa, salva normalmente (sem fila)
- [x] Endpoint POST /vehicles/{id}/publish (session only)
  - Usa mesma lógica automática
  - Idempotente: verifica se não está no marketplace E não está na fila
  - Parâmetro opcional ?integration_id para publicar em integração específica

### 📋 Divisão Documentação API

#### /docs (thirdParty - API Externa)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | /api/vehicles | Criar veículo |
| GET | /api/vehicles | Listar veículos |
| GET | /api/vehicles/{id} | Ver veículo |
| PUT | /api/vehicles/{id} | Atualizar veículo |
| DELETE | /api/vehicles/{id} | Deletar veículo |
| POST | /api/vehicles/{id}/publish | Publicar |

#### /docs/internal (session - Painel)

| Método | Endpoint | Descrição |
|--------|----------|-----------|
| POST | /api/auth/token | Login (gera session Sanctum) |
| POST | /api/auth/logout | Logout |
| GET | /api/vehicles | Listar veículos |
| POST | /api/vehicles/{id}/publish | Reenvio manual |
| GET | /api/integrations | Listar integrações |
| GET/POST | /api/integrations/auth-url | Gerenciar OAuth |
| GET | /api/integrations/{provider}/callback | Callback OAuth |
| GET/PATCH | /api/companies/me | Perfil |
| GET/POST/... | /api/admin/companies | Admin CRUD |

> **Nota**: Scribe (knuckleswtf/scribe) ainda não suporta Laravel 13. Alternativa: OpenAPI manual ou，等待官方支持。

> **README**: A estrutura final de acessos (thirdParty vs session) deve ser documentada no README.md

---

### 📋 Arquitetura de Acesso - Decisão de Design

#### Regra de Acesso

| Tipo | Escopo | Acesso |
|------|-------|--------|
| **thirdParty** | Sistema integrador (app/desktop) | CRUD veículos completo + publish |
| **session** | Painel administrativo | Visualização + reenvio manual |

#### thirdParty (API Externa - Sistema Integrador)

| Endpoint | Método | Descrição |
|----------|--------|----------|
| `/api/vehicles` | POST | Criar veículo (+ auto para filas ativas) |
| `/api/vehicles` | GET | Sincronizar/listar |
| `/api/vehicles/{id}` | GET | Ver veículo |
| `/api/vehicles/{id}` | PUT | Atualizar veículo |
| `/api/vehicles/{id}` | DELETE | Remover veículo |
| `/api/vehicles/{id}/publish` | POST | Escolher quando publicar |

#### session (Painel)

| Endpoint | Método | Descrição |
|----------|--------|----------|
| `/api/auth/logout` | POST | Logout |
| `/api/vehicles` | GET | Ver veículos cadastrados (só visualização) |
| `/api/vehicles/{id}/publish` | POST | Reenvio manual (fallback) |
| `/api/integrations/*` | CRUD | Gerenciar integrações OAuth |
| `/api/companies/me` | GET/PATCH | Dados do usuário |
| `/api/admin/*` | CRUD | Funções administrativas |

#### Motivos

- **task.md** diz: "A publicação no e-commerce é de escolha da aplicação terceira"
- thirdParty (sistema integrador) precisa de CRUD completo para sincronizar estoque
- Painel não edita veículos - apenas visualiza e reenvia em casos de erro
- Arquitetura limpa: API externa gerencia publishing, painel é fallback

---

## Implementação

### ✅ Concluído

- [x] Setup Laravel 13
- [x] Configuração Docker (Redis + MySQL)
- [x] Model Company
- [x] Model Integration
- [x] Model Vehicle
- [x] OAuth Service (abstract + adapters)
- [x] Job RefreshIntegrationToken
- [x] API endpoints (parciais - precisa revisão)
- [x] Seeders iniciais
- [ ] Documentação Scribe (/api/docs)

### 📋 Pendente (Revisão)

- [ ] Revisar AuthController - separar login de thirdParty
  - **BUG CONHECIDO**: `POST /api/auth/token` retorna 500 - `Class "App\Http\Controllers\Hash" not found`
  - **Correção**: Adicionar `use Illuminate\Support\Facades\Hash;` em AuthController (ou AuthService após refatoração)
  - **Prioridade**: ALTA - impediu teste de API no Postman (credenciais seed: `demo@mlintegration.local` / `demo123`)
- [ ] Refatorar todos os controllers para padrão Controllers → Services → Adapters (ver plano em docs/task.md)
  - AuthController: criar AuthService, mover para app/Company/Http/Controllers/
  - AdminCompanyController: criar CompanyService
  - CompanyController: usar CompanyService
  - IntegrationController: criar IntegrationService (mover lógica de callback)
  - VehicleController: mover ownership checks para VehicleService
  - AttributeController: mover validação para AttributeCacheService
- [ ] Remover company_id do body em integrações
- [ ] Implementar criação automática de integração via OAuth
- [ ] Adicionar validação de ownership em todos endpoints
- [ ] Implementar middleware para thirdParty token
- [ ] Adicionar campo third_party_token em Company
- [ ] Corrigir logs: usar `Log::channel('daily')` em todos os serviços (padrão AGENTS.md)

---

## Melhorias (Após Funcionalidades Principais)

### 📋 Pendente

- [ ] Implementar notificação por email quando integração desconectar
  - Detectar falha no refresh token
  - Enviar email para o usuário da empresa avisando necessidade de reconectar
  - Link para fluxo de reautorização

---

## Referências

- [Mercado Livre Developers](https://developers.mercadolivre.com.br/)
- [OLX Developers](https://developers.olx.com.br/)

### URLs Importantes

| Serviço | URL |
|---------|-----|
| ML Auth | auth.mercadolivre.com.br/authorization |
| ML Token | api.mercadolibre.com/oauth/token |
| ML API | api.mercadolibre.com |
| OLX Auth | auth.olx.com.br/oauth |
| OLX Token | auth.olx.com.br/oauth/token |
| OLX API | apps.olx.com.br/oauth_api |