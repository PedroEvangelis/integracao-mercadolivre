# Créditos Pré-Aprovados

## Visão Geral

O recurso `/vis/loans` permite consultar créditos pré-aprovados e recusados pelos bancos.

**Disponível para:** veículos no Brasil e imóveis no Chile.

---

## Notificações

Inscreva-se no tópico **leads credits** para receber notificações sobre novos leads de crédito.

---

## Consultar Créditos

```http
GET https://api.mercadolibre.com/vis/loans/search?seller_id={SELLER_ID}&date_from={DATE_FROM}&date_to={DATE_TO}
```

### Parâmetros

| Parâmetro | Tipo | Descrição |
|----------|------|---------|
| seller_id | int | ID do vendedor |
| date_from | datetime | Data início (ISO) |
| date_to | datetime | Data fim (ISO) |
| item_id | string | ID do item |
| status | string | approved, rejected, in_analysis, all |
| financial_entity_id | string | MERCADO_CREDITO, VOTORANTIM, SANTANDER, SCOTIA |

### Limitações

- Máximo 100 itens por página
- Período máximo: 3 meses

Resposta:
```json
{
  "results": [
    {
      "id": "14b556e2-85dc-11eb-8436-2753cb1f9665",
      "item_id": "MLB5903538649",
      "down_payment_amount": 9012.0,
      "installments_number": 9,
      "installments_amount": 1001.0,
      "seller_id": 707775316,
      "buyer_id": 65979,
      "proposal_id": "40962",
      "date_created": "2020-12-19T14:00:59",
      "financial_entity_id": "VOTORANTIM",
      "expired": false
    }
  ],
  "paging": { "offset": 0, "limit": 10, "total": 1 }
}
```

---

## Detalhes do Crédito

```http
GET https://api.mercadolibre.com/vis/loans/{CREDIT_ID}?seller_id={SELLER_ID}
```

Resposta:
```json
{
  "id": "14b52fd8-85dc-11eb-8436-2753cb1f9665",
  "item_id": "MLB3450596169",
  "down_payment_amount": 3575.0,
  "installments_number": 21,
  "installments_amount": 170.0,
  "seller_id": 707775316,
  "date_created": "2021-03-08T04:41:39",
  "financial_entity_id": "VOTORANTIM",
  "buyer": {
    "id": 7165,
    "full_name": "Natália Costa",
    "email": "Bernardo.Silva@example.com",
    "phone": "(46) 6501-4768"
  }
}
```

---

## Campos de Resposta

| Campo | Descrição |
|------|----------|
| id | ID do crédito |
| item_id | ID do item |
| down_payment_amount | Valor do adiantamento |
| installments_number | Quantidade de parcelas |
| installments_amount | Valor da parcela |
| seller_id | ID do vendedor |
| buyer_id | ID do comprador |
| proposal_id | ID da proposta (se disponível) |
| date_created | Data de criação |
| financial_entity_id | ID do banco |
| expired | true/false |
| status | approved, rejected, in_analysis |

---

## Link do Crédito (Mercado Crédito)

Para acessar o crédito simulado no Mercado Livre:
```
https://www.mercadolivre.com.br/financiamento/veiculos/venda-com-financiamento/{credit_id}
```

---

## Erros Possíveis

| Status | Erro | Causa |
|--------|------|------|
| 401 | Unauthorized | Sem access token |
| 400 | seller_id must match token | Token não pertence ao vendedor |
| 400 | Invalid date format | Formato de data inválido |
| 400 | Date range cannot exceed 3 months | Período maior que 3 meses |
| 400 | Invalid financial entity | Banco não existe |
| 404 | Detail not found | Crédito inexistente |
| 410 | The resource is expired | Crédito expirado |

---

## Dados de Teste

Para testes, utilize o header:
```http
x-sandbox: true
```