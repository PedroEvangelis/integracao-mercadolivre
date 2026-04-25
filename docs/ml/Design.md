# Considerações de Design

## Formato JSON

JSON é o padrão para troca de dados.

## JSONP

Adicione o parâmetro `callback` para receber resposta como JSONP:

```http
GET https://api.mercadolibre.com/currencies/ARS?callback=foo
```

Resposta:
```javascript
foo([200, {...headers...}, {...body...}])
```

Todas respostas JSONP retornam 200 OK.

---

## Tratamento de Erros

```json
{
  "message": "Texto legível",
  "error": "codigo_erro",
  "status": 400,
  "cause": []
}
```

---

## Redução de Respostas

Use o parâmetro `attributes` para limitar campos:

```http
GET https://api.mercadolibre.com/currencies?attributes=id
```

---

## Utilização de OPTIONS

Retorna documentação no formato JSON:

```http
OPTIONS https://api.mercadolibre.com/currencies
```

---

## Paginação

Parâmetros: `limit` e `offset`

```http
GET https://api.mercadolibre.com/sites/MLA/search?q=ipod&limit=3&offset=50
```

Valores padrão: `limit=50`, `offset=0`