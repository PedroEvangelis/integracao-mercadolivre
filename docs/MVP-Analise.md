# MVP - Análise de Software

## Visão Geral

Este documento registra o processo de análise para criação do microsserviço de integração com marketplaces (Mercado Livre e OLX).

---

## Fase 1: Estrutura de Decomposição

### A. Identificação do Core Business

| Pergunta | Resposta |
|----------|----------|
| **Problema Central** | Centralizar publicação de veículos em múltiplos marketplaces (ML, OLX) sem que o sistema terceiro precise conhecer as especificidades de cada API |
| **Proposta de Valor** | Sincronização-centralizada de publicação de veículos únicos em múltiplas integrações simultâneas |
| **Fluxo Crítico** | Sistema terceiro envia veículo → microsserviço distribui para integrações ativas → veículos publicados nos marketplaces |

### B. Stack Técnica

| Componente | Tecnologia |
|------------|------------|
| Backend | PHP 8.4 + Laravel 13 |
| Database | MySQL/MariaDB |
| API | REST |
| Doc | Scribe |
| Frontend (futuro) | React |

---

## Fase 2: Rodadas de P&R

### Rodada 1: Lógica de Negócio e Regras de Escopo

**1. Passo Irrenunciável (do fluxo):**
- Publicar no marketplace (sem isso, não há valor entregue)

**2. Integrações Externas:**
- ML: Mandatória (implementação real)
- OLX: Mockada no MVP (implementação futura)

**3. Regras de Negócio:**
- Sincronização unidirecional: Sistema integrador → Microsserviço (o sistema第三方 avisa quando veículo foi vendido)
- Independência entre integrações: Falha em uma não afeta as outras
- Retry em falhas com backoff exponencial
- Sem rate limiting neste MVP

**Escopo Definido:**

| Escopo MVP | Escopo Futuro |
|-----------|-------------|
| Integração ML real | Integração OLX real |
| Push para marketplaces | Pull (venda detectada pelo sistema) |
| Retry em falhas | Rate limiting |
| Independência entre integrações | Auditoria/filas |

---

### Rodada 2: Modelagem de Dados e Entidades

**1. Entidades Principais:**

```
Company (empresa)
  └─ Integration (N)
  └─ Vehicle (N)
       └─ Publication (N)
```

| Entidade | Descrição | Relacionamento |
|---------|----------|---------------|
| Company | Empresa cliente | 1 → N Integration, 1 → N Vehicle |
| Integration | Conexão com marketplace (ML/OLX) | N → 1 Company |
| Vehicle | Veículo a publicar | N → 1 Company, 1 → N Publication |
| Publication | Publicação em marketplace específico | N → 1 Vehicle, N → 1 Integration |

**2. Auditoria:**
- Não no MVP. Adiar para pós-produção.

**3. Volume:**
- 5 empresas × 10 veículos = 50 veículos máx
- 50 publicações no ML

---

### Rodada 3: Arquitetura e Integração de IA

- Não aplicável neste projeto (pulado)

---

## Fase 3: Checklist de Saída

### Artefato 1: User Stories do MVP

| Eu, como usuário... | Quero... | Para... |
|------------------|---------|---------|
| Sistema third-party | Enviar veículo via API | Ter veículo no microsserviço |
| Sistema third-party | Publicar veículo no ML | Veículo apareça no marketplace |
| Admin | Logar nos marketplaces via OAuth 2 | Microsserviço ter acesso e publicar |
| Admin | Ver publicações de uma empresa | Monitorar status |

### Artefato 2: ERD (Modelo de Dados)

```
Company
├── id (PK)
├── name
├── api_token
├── created_at
└── updated_at

Integration
├── id (PK)
├── company_id (FK)
├── provider (ml/olx)
├── access_token
├── refresh_token
├── expires_at
├── created_at
└── updated_at

Vehicle
├── id (PK)
├── company_id (FK)
├── external_id
├── title
├── description
├── price
├── currency
├── type (s = venda, u = aluguel)
├── zipcode
├── phone
├── phone_hidden
├── images (JSON array)
├── video_url
├── status (pending/published/failed)
├── created_at
└── updated_at

VehicleAttribute
├── id (PK)
├── vehicle_id (FK)
├── key (BRAND, MODEL, VEHICLE_YEAR, etc)
├── value
├── created_at

Publication
├── id (PK)
├── vehicle_id (FK)
├── integration_id (FK)
├── external_id (id no marketplace)
├── status (pending/published/failed)
├── error_message
├── error_code
├── retry_count
├── created_at
└── updated_at
```

**Campos do Vehicle vs Integração:**

| Campo | ML | OLX |
|------|----|-----|
| title | title | subject |
| description | description | body |
| price | price | price |
| currency | currency_id | - |
| type | buying_mode: classified | type |
| zipcode | location.zip_code | zipcode |
| phone | seller_contact.phone | phone |
| images | pictures | images |
| video_url | video_id | videos |
| VehicleAttributes | attributes | params |

### Artefato 3: Contratos de API

| Método | Path | Descrição |
|--------|------|-----------|
| POST | /api/vehicles | Criar veículo |
| GET | /api/vehicles | Listar veículos |
| POST | /api/vehicles/{id}/publish | Publicar no ML |
| POST | /api/integrations | Criar integração (OAuth) |
| GET | /api/integrations/{id}/auth-url | Gerar URL OAuth |
| GET | /api/companies/{id}/publications | Listar publicações |

### Artefato 4: Definition of Done (DoD)

Uma tarefa está pronta quando:
- [x] Código written e commitado
- [x] Testes unitários passando
- [x] Endpoint documentado no Scribe
- [x] Migration executada
- [x] Tratamento de erro implementado (retry)
- [x] Response padronizada (json com success/error)

---

## Decisões Tomadas

1. **Vehicle único:** Cada veículo representa um único anúncio (estoque = 1)
2. **Campos unificados:** Vehicle cobre campos de ML e OLX para permitir futura expansão
3. **Async publication:** Publicações processadas em background via Redis queue
4. **Retry strategy:** Backoff exponencial em caso de falha
5. **Independent integrations:** Falha em uma integração não afeta as outras

---

## Pré-requisitos para Implementação

- Laravel 13 configurado
- MySQL com migrations
- Redis para queues
- OAuth 2.0 credentials (ML e OLX) para testes

---

## Referências

- `docs mercado livre/Publicar automoveis.md` - Especificação API ML
- `docs OLX/Importacao.Anuncios.md` - Especificação API OLX
- `insights.md` - Padrões de arquitetura