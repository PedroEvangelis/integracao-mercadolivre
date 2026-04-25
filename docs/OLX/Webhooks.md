# Webhooks OLX

## Visão Geral

Webhook é um método de comunicação para receber notificações automáticas quando eventos relevantes ocorrem nos anúncios importados.

---

## Configuração de Notificações

### Criar Configuração

```http
POST https://apps.olx.com.br/autoservice/v1/notification
Authorization: Bearer {ACCESS_TOKEN}
Content-Type: application/json

{
  "method": "POST",
  "url": "https://seu-servidor.com.br/webhook",
  "media_type": "application/json",
  "token": "seu_token_autenticacao"
}
```

Resposta:
```json
{
  "id": "97370d55-e596-4598-8bc3-ee31403c3e43",
  "method": "POST",
  "url": "https://seu-servidor.com.br/webhook",
  "media_type": "application/json",
  "token": "seu_token",
  "type": "AD_STATUS"
}
```

### Consultar Configuração

```http
GET https://apps.olx.com.br/autoservice/v1/notification/{id}
Authorization: Bearer {ACCESS_TOKEN}
```

### Alterar Configuração

```http
PUT https://apps.olx.com.br/autoservice/v1/notification/{id}
Authorization: Bearer {ACCESS_TOKEN}
Content-Type: application/json

{
  "method": "POST",
  "url": "https://novo-endpoint.com.br/webhook",
  "media_type": "application/json",
  "token": "novo_token"
}
```

### Excluir Configuração

```http
DELETE https://apps.olx.com.br/autoservice/v1/notification/{id}
Authorization: Bearer {ACCESS_TOKEN}
```

---

## Modelo de Notificação

```json
{
  "id": "191389c3-d42a-464d-9c3f-4edfb6c1fc05",
  "topic": "AD_STATUS",
  "created_at": "2024-05-29T18:00:00.123Z",
  "data": {
    "ad": {
      "id": "12345",
      "list_id": 1234553,
      "category": 11020,
      "status": "published",
      "operation": "INSERT"
    },
    "actions": {
      "view": "https://www.olx.com.br/vi/1223432423.htm"
    }
  }
}
```

---

## Status de Anúncios

| Status | Descrição |
|--------|------------|
| `pending` | Aguardando moderação |
| `published` | Ativo/publicado |
| `paused` | Pausado |
| `deleted` | Excluído |
| `expired` | Expirado |
| `rejected` | Rejeitado |

---

## Autenticação

O webhook é enviado com o token configurado no header:

```http
X-Webhook-Token: {token_configurado}
```

---

## Campos da Configuração

| Campo | Descrição |
|-------|-----------|
| id | Identificador único |
| method | Método HTTP (apenas POST) |
| url | URL do servidor receptor |
| media_type | Tipo de mídia (apenas application/json) |
| token | Token para autenticação |
| type | Tipo de notificação (apenas AD_STATUS) |

---

## Escopo Necessário

Para utilizar webhooks, é necessário o scopes `autoupload` no OAuth.