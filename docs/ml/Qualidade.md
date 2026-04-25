# Qualidade das Publicações (Veículos)

## Visão Geral

O recurso `/health` permite consultar a qualidade das publicações, mostrando objetivos cumpridos e pendentes.

## Níveis de Qualidade por Site

### Health Levels

```http
GET https://api.mercadolibre.com/sites/{SITE_ID}/health_levels
Authorization: Bearer {ACCESS_TOKEN}
```

Exemplo de resposta:
```json
[
  {
    "level": "basic",
    "health_min": 0,
    "health_max": 0.49
  },
  {
    "level": "standard",
    "health_min": 0.5,
    "health_max": 0.65
  },
  {
    "level": "professional",
    "health_min": 0.66,
    "health_max": 1
  }
]
```

---

## Detalhe de Qualidade por Item

### Consultar health

```http
GET https://api.mercadolibre.com/items/{ITEM_ID}/health
Authorization: Bearer {ACCESS_TOKEN}
```

Resposta:
```json
{
  "item_id": "MLM735814032",
  "health": 0.66,
  "level": "basic",
  "goals": [
    {
      "id": "picture",
      "name": "picture",
      "apply": true,
      "progress": 0,
      "progress_max": 1,
      "data": { "min": 10 }
    },
    {
      "id": "whatsapp",
      "name": "whatsapp",
      "apply": true,
      "progress": 0,
      "progress_max": 1
    },
    {
      "id": "price",
      "name": "price",
      "apply": true,
      "progress": 1,
      "progress_max": 1,
      "completed": "2025-04-15T14:22:56.497Z"
    },
    {
      "id": "video",
      "name": "video",
      "apply": true,
      "progress": 0,
      "progress_max": 1
    },
    {
      "id": "description",
      "name": "description",
      "apply": true,
      "progress": 0,
      "progress_max": 1
    },
    {
      "id": "verification",
      "name": "verification",
      "apply": true,
      "progress": 0,
      "progress_max": 1,
      "data": { "is_data_filled": false }
    }
  ]
}
```

### Campos da Resposta

| Campo | Descrição |
|------|-----------|
| id | Identificador do objetivo |
| name | Nome descritivo |
| apply | Se o objetivo é aplicável |
| completed | Data quando o objetivo foi cumprido |
| progress_max | Maior valor possível |
| progress | Valor atual (igual ao max = concluído) |
| health | Porcentagem de qualidade |

---

## Ações para Melhorar Qualidade

### Consultar ações

```http
GET https://api.mercadolibre.com/items/{ITEM_ID}/health/actions
Authorization: Bearer {ACCESS_TOKEN}
```

Resposta:
```json
{
  "item_id": "MLM735814032",
  "health": 0.16,
  "actions": [
    { "id": "picture", "name": "picture" },
    { "id": "whatsapp", "name": "whatsapp" },
    { "id": "video", "name": "video" },
    { "id": "verification", "name": "verification" },
    { "id": "description", "name": "description" }
  ]
}
```

---

## Ações por Tipo de Publicação

### picture
- Adicionar imagens mínimas

### price
- Publicar com preço competitivo (range indicado na resposta)

### technical_specification
- Completar atributos técnicos específicos

### video
- Adicionar vídeo do veículo

### upgrade_listing
- Aplicar upgrade no tipo da publicação

### publish
- Concluído automaticamente ao publicar

---

## Considerações

- O WhatsApp não é mais considerado para qualidade, mas impacta positivamente nas conversões.
- O percentual de qualidade = objetivos cumpridos / objetivos aplicáveis