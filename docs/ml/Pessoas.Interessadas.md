# Pessoas Interessadas (Leads)

## Visão Geral

O recurso `/vis/users/{USER_ID}/leads/buyers` retorna dados de contato dos compradores interessados.

**Disponível para:** veículos e imóveis em todos os sites.

> O atributo `channels` está sendo substituído por `contact_types`.

---

## Consultar Interessados

```http
GET https://api.mercadolibre.com/vis/users/{USER_ID}/leads/buyers?offset={OFFSET}&limit={LIMIT}&date_from={DATE_FROM}&date_to={DATE_TO}&contact_types={TYPES}
```

### Parâmetros

| Parâmetro | Tipo | Opcional | Descrição |
|----------|------|----------|---------|
| USER_ID | int | Não | ID do vendedor |
| OFFSET | int | Sim | Posição inicial (padrão: 0) |
| LIMIT | int | Sim | Máximo resultados (padrão: 10) |
| DATE_FROM | string | Sim | Data início (YYYY-MM-DD) |
| DATE_TO | string | Sim | Data fim (YYYY-MM-DD) |
| CONTACT_TYPES | string | Sim | Tipos: credit, question, whatsapp, call, contact_request, visit_request, reservation |
| ITEM_ID | string | Sim | Filtrar por item |
| BUYER_IDS | int | Sim | Filtrar por compradores |
| INCLUDE_GUEST | boolean | Sim | Incluir leads de usuários não logados |

### Tipos de Leads

| Tipo | Descrição |
|------|---------|
| whatsapp | Comprador clica no botão WhatsApp |
| question | Comprador faz uma pergunta |
| call | Comprador clica no botão Ligar |
| credit | Simulação de crédito |
| contact_request | Solicita contato |
| visit_request | Solicita visita |
| reservation | Reserva de item |

---

## Resposta

```json
{
  "results": [
    {
      "id": 2522572034,
      "item_id": "MLB4037459422",
      "name": "Nome do Comprador",
      "email": "email@example.com",
      "phone": "+55 11 99999-9999",
      "leads": [
        {
          "id": "6b4aebf8-5570-47b8-9224-c1c177621575",
          "contact_type": "question",
          "created_at": "2024-05-14T14:15:39Z",
          "external_id": "12776297658",
          "item_id": "MLB4037459422",
          "status": "active"
        }
      ]
    }
  ],
  "paging": { "offset": 0, "limit": 10, "total": 1 },
  "date_from": "2024-05-14",
  "date_to": "2024-05-24"
}
```

---

## Incluir Guests (include_guest=true)

Quando ativado, a resposta inclui:
- `guest`: leads de usuários não logados
- `summary`: resumo por item

```http
GET https://api.mercadolibre.com/vis/users/{USER_ID}/leads/buyers?include_guest=true
```

Resposta adicional:
```json
{
  "guest": [
    {
      "item_id": "MLB4037459422",
      "leads": [
        { "id": "...", "contact_type": "whatsapp", "status": "active", "created_at": "..." }
      ]
    }
  ],
  "summary": [
    { "item_id": "MLB4037459422", "total": 2, "user": 1, "guest": 1 }
  ]
}
```

---

## Detalhes de um Lead

```http
GET https://api.mercadolibre.com/vis/leads/{LEAD_ID}
```

Resposta:
```json
{
  "id": "44115522",
  "item_id": "MLB4037459422",
  "created_at": "2024-02-14T00:00:00Z",
  "contact_type": "whatsapp",
  "external_id": "13864821",
  "status": "active",
  "buyer_id": 1091441589,
  "name": "Test Test",
  "email": "john@example.com",
  "phone": "+55 01 1111-1111"
}
```

---

## Detalhes para contact_request e reservation

```http
GET https://api.mercadolibre.com/leads/{LEAD_ID}/details
```

Resposta:
```json
{
  "id": "a2039207-9185-453b-a02f-aac9fc9ffacb",
  "item_id": "MLB4037459422",
  "contact_type": "contact_request",
  "status": "created",
  "buyer_id": 1091441589,
  "name": "Test Test",
  "email": "john@example.com",
  "phone": "+55 01 1111-1111",
  "identification_type": "CPF",
  "identification_number": "01011010110",
  "details": {
    "color": "Azul",
    "zip_code": "88000-000",
    "dealership": "COD001 - Nome"
  }
}
```

---

## Erros Possíveis

| Status | Erro | Causa |
|--------|------|------|
| 400 | invalid date range | Data início > data fim |
| 400 | invalid start date | Formato de data inválido |
| 400 | invalid format USER_ID | ID com formato errado |
| 403 | invalid token caller | Token não pertence ao vendedor |
| 403 | invalid token | Token expirado |
| 429 | quota exceeded | Muitas requisições |

---

## Notificações

Para receber notificações de novos leads, inscreva-se no tópico **VIS Leads** (via API de notificações).