# Sincronização de Publicações (Veículos)

## Visão Geral

Após publicar anúncios, é necessário fazer atualizações periódicas para manter os dados sincronizados.

## Atualização de Anúncios

### Atualizar título e preço

```http
PUT https://api.mercadolibre.com/items/{ITEM_ID}
Authorization: Bearer {ACCESS_TOKEN}
Content-Type: application/json

{
  "title": "Novo título",
  "price": 1000
}
```

### Atualizar descrição

Consulte a documentação de descrições para detalhes.

### Atualizar imagens

Consulte o tutorial de imagens.

### Atualizar tipo de publicação

Consulte o tutorial de tipos de publicação e upgrades.

---

## Status das Publicações

| Status | Descrição |
|--------|------------|
| `encerrado` | Finaliza a publicação (não pode ser reativado, mas pode republicar) |
| `pausado` | Pausa a publicação (dados de contato removidos) |
| `ativo` | Reativa um produto pausado |

### Exemplo: Pausar anúncio

```http
PUT https://api.mercadolibre.com/items/{ITEM_ID}
Authorization: Bearer {ACCESS_TOKEN}
Content-Type: application/json

{
  "status": "paused"
}
```

---

## Opções de Financiamento

### WITH_FINANCING_OPTIONS

Disponível apenas para site MLA (Argentina).

Campo booleano que indica se aceita financiamento.

| Parâmetro | Tipo | Obrigatório | Valores |
|-----------|------|------------|---------|
| id | string | Não | WITH_FINANCING_OPTIONS |
| value_id | string | Não | 242085 (Sim) / 242084 (Não) |
| value_name | string | Não | Sim / Não |

### INITIAL_PAYMENT_AMOUNT

Valor inicial (entrada) para financiamento.

| Parâmetro | Tipo | Obrigatório | Valores |
|-----------|------|------------|---------|
| id | string | Não | INITIAL_PAYMENT_AMOUNT |
| value_name | string | Não | Valor numérico + moeda |
| value_struct.unit | string | Sim | Moeda (ex: ARS) |

---

## Exclusão de Publicações

```http
PUT https://api.mercadolibre.com/items/{ITEM_ID}
Authorization: Bearer {ACCESS_TOKEN}
Content-Type: application/json

{
  "status": "closed"
}
```

Segundo passo:
```http
PUT https://api.mercadolibre.com/items/{ITEM_ID}
Authorization: Bearer {ACCESS_TOKEN}
Content-Type: application/json

{
  "deleted": "true"
}
```

Nota: Se obter erro 409 (optimistic locking), aguarde alguns segundos e tente novamente.

---

## Sale Terms

### WITH_FINANCING_OPTIONS

```http
PUT https://api.mercadolibre.com/items/{ITEM_ID}
Authorization: Bearer {ACCESS_TOKEN}
Content-Type: application/json

{
  "sale_terms": [
    {
      "id": "WITH_FINANCING_OPTIONS",
      "value_id": "242085",
      "value_name": "Sim"
    }
  ]
}
```

### INITIAL_PAYMENT_AMOUNT

```http
PUT https://api.mercadolibre.com/items/{ITEM_ID}
Authorization: Bearer {ACCESS_TOKEN}
Content-Type: application/json

{
  "sale_terms": [
    {
      "id": "INITIAL_PAYMENT_AMOUNT",
      "value_name": "7500000 ARS",
      "value_struct": {
        "unit": "ARS"
      }
    }
  ]
}
```

---

## Considerações

- A partir de **12 de março de 2026**, anúncios silver/gold/gold_special/gold_premium serão rejeitados (HTTP 400) se não possuírem imagens quando `requires_picture: true`.