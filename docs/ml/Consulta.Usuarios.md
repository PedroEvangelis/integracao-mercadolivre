# Consulta de Usuários

## Consultar Meus Dados

```http
GET https://api.mercadolibre.com/users/me
Authorization: Bearer {ACCESS_TOKEN}
```

Retorna: id, nickname, email, telefone, endereço, reputação, etc.

---

## Consultar Informações Públicas

```http
GET https://api.mercadolibre.com/users/{USER_ID}
Authorization: Bearer {ACCESS_TOKEN}
```

Retorna apenas dados públicos.

---

## Consultar Dados Privados de Outro Usuário

Use o access_token do usuário para obter dados privados.

```http
GET https://api.mercadolibre.com/users/{USER_ID}
Authorization: Bearer {ACCESS_TOKEN_DO_USUARIO}
```

---

## Endpoint block-api/search/users

Consultar usuários bloqueados.

Parâmetros:
- `client.id`: ID do cliente
- `type`: blocked_by_questions ou blocked_by_order
- `user_blocked`: ID do usuário bloqueado
- `caller.id`: ID do usuário que faz a chamada
- `offset`, `limit`

```http
GET https://api.mercadolibre.com/block-api/search/users/{user_id}?type=blocked_by_questions
Authorization: Bearer {ACCESS_TOKEN}
```

---

## Concessionárias

Para trabalhar como concessionária, cadastre-se no painel do Mercado Livre. Packages especiais disponíveis.