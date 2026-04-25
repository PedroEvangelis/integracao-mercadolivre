# Gerenciamento de Perguntas e Contatos

## Contatos Recebidos

Quando usuários fazem buscas em anúncios classificados, podem contatar o vendedor através de:
- **Perguntas e Respostas**
- **Ver telefone**
- **WhatsApp**
- **Ligar** (botão no mobile)

---

## Total de Perguntas

### Por anúncio

```http
GET https://api.mercadolibre.com/items/{ITEM_ID}/contacts/questions?date_from={DATE}&date_to={DATE}
```

### Por usuário

```http
GET https://api.mercadolibre.com/users/{USER_ID}/contacts/questions?date_from={DATE}&date_to={DATE}
```

Resposta:
```json
{
  "item_id": "MLV421672596",
  "date_from": "2014-08-01T00:00:00.000-03:00",
  "date_to": "2014-08-02T23:59:59.999",
  "total": 9
}
```

---

## Perguntas por Data

### Por anúncio

```http
GET https://api.mercadolibre.com/items/{ITEM_ID}/contacts/questions/time_window?last={LAST}&unit={UNIT}
```

Parâmetros:
- `last`: quantidade de horas/dias
- `unit`: "hour" ou "day"

### Por usuário

```http
GET https://api.mercadolibre.com/users/{USER_ID}/contacts/questions/time_window?last={LAST}&unit={UNIT}
```

---

## Telefones de Contato (Ver telefone)

### Por anúncio

```http
GET https://api.mercadolibre.com/items/{ITEM_ID}/contacts/phone_views?date_from={DATE}&date_to={DATE}
```

### Por usuário

```http
GET https://api.mercadolibre.com/users/{USER_ID}/contacts/phone_views?date_from={DATE}&date_to={DATE}
```

Resposta:
```json
{
  "user_id": "52366166",
  "date_from": "2014-05-28T00:00:00.000-03:00",
  "date_to": "2014-05-29T23:59:59.999",
  "total": 71
}
```

---

## Telefones por Data

### Por anúncio

```http
GET https://api.mercadolibre.com/items/{ITEM_ID}/contacts/phone_views/time_window?last={LAST}&unit={UNIT}
```

### Por usuário

```http
GET https://api.mercadolibre.com/users/{USER_ID}/contacts/phone_views/time_window?last={LAST}&unit={UNIT}
```

Para múltiplos anúncios:
```http
GET https://api.mercadolibre.com/items/contacts/phone_views/time_window?ids=ID1,ID2&last=2&unit=hour
```

---

## Cliques no WhatsApp

### Por publicação

```http
GET https://api.mercadolibre.com/items/{ITEM_ID}/contacts/whatsapp?date_from={DATE}&date_to={DATE}
```

### Por usuário

```http
GET https://api.mercadolibre.com/users/{USER_ID}/contacts/whatsapp?date_from={DATE}&date_to={DATE}
```

Resposta:
```json
{
  "item_id": "MLA1116194549",
  "date_from": "2022-10-14T17:01:00Z",
  "date_to": "2022-10-29T17:01:00Z",
  "total": 3
}
```

---

## WhatsApp por Data

### Por publicação

```http
GET https://api.mercadolibre.com/items/{ITEM_ID}/contacts/whatsapp/time_window?unit={UNIT}&last={LAST}
```

### Por usuário

```http
GET https://api.mercadolibre.com/users/{USER_ID}/contacts/whatsapp/time_window?unit={UNIT}&last={LAST}
```

Parâmetros:
- `unit`: "day" ou "hour"
- `last`: quantidade
- `ending`: data de término (opcional)
- `ids`: múltiplos IDs separados por vírgula

Resposta:
```json
{
  "user_id": "127232529",
  "total": 31,
  "last": "3",
  "unit": "day",
  "results": [
    { "date": "2022-10-26T04:00:00Z", "total": 7 },
    { "date": "2022-10-27T04:00:00Z", "total": 16 },
    { "date": "2022-10-28T04:00:00Z", "total": 8 }
  ]
}
```

---

## Parâmetros

| Parâmetro | Tipo | Descrição |
|----------|------|-----------|
| userId | integer | ID do usuário |
| itemId | integer | ID do anúncio |
| dateFrom | date | Início da consulta (ISO) |
| dateTo | date | Fim da consulta (ISO) |
| limit | integer | Máximo de resultados |
| offset | integer | Paginação |
| last | integer | Horas/dias da amostra |
| unit | string | "dia" ou "hora" |
| ending | date | Data de finalização |
| order | string | "desc" ou "asc" |

---

## Considerações

- O formulário de perguntas (**botão "Perguntar"**) permanece ativo apenas para sellers com `user_type: car_dealer` que **não possuem número de WhatsApp** registrado.
- O botão "Ligar" (mobile) gera uma nova pergunta na mesma API.