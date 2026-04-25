# Localização de Veículos

## Parametrização

Na publicação, enviar apenas o ID do bairro ou cidade:
- Se enviar ID do bairro → API completa automaticamente estado e cidade
- Se a cidade não tiver bairros → enviar ID da cidade
- **Não enviar ID do estado** (será rejeitado)

---

## Países Disponíveis

```http
GET https://api.mercadolibre.com/classified_locations/countries
```

Resposta:
```json
[
  { "id": "BR", "name": "Brasil", "locale": "pt_BR", "currency_id": "BRL" },
  { "id": "AR", "name": "Argentina", "locale": "es_AR", "currency_id": "ARS" },
  { "id": "MX", "name": "Mexico", "locale": "es_MX", "currency_id": "MXN" }
]
```

---

## Estados de um País

```http
GET https://api.mercadolibre.com/classified_locations/countries/BR
```

Resposta inclui:
- `id`, `name`, `currency_id`
- `states`: lista de estados com `id` e `name`
- `geo_information`: lat/long do país

---

## Cidades de um Estado

```http
GET https://api.mercadolibre.com/classified_locations/states/{STATE_ID}
```

Exemplo:
```http
GET https://api.mercadolibre.com/classified_locations/states/TUxBUENBUGw3M2E1
```

---

## Bairros de uma Cidade

```http
GET https://api.mercadolibre.com/classified_locations/cities/{CITY_ID}
```

Exemplo:
```http
GET https://api.mercadolibre.com/classified_locations/cities/TUxBQ0NBUGZlZG1sYQ
```

Resposta inclui:
- `id`, `name`
- `state`, `country`
- `neighborhoods`: lista de bairros
- `geo_information`: lat/long

---

## Detalhes de um Bairro

```http
GET https://api.mercadolibre.com/classified_locations/neighborhoods/{NEIGHBORHOOD_ID}
```

Resposta:
```json
{
  "id": "TUxBQkNBQjM4MDda",
  "name": "Caballito",
  "city": { "id": "...", "name": "Capital Federal" },
  "state": { "id": "...", "name": "Capital Federal" },
  "country": { "id": "AR", "name": "Argentina" },
  "geo_information": {
    "location": { "latitude": -34.6166667, "longitude": -58.45 }
  }
}
```

---

## Campos do Location

| Campo | Descrição |
|-------|-----------|
| country_id | ID do país |
| state_id | ID do estado |
| city_id | ID da cidade |
| neighborhood_id | ID do bairro |

Na publicação, enviar no campo `location`:
```json
{
  "location": {
    "city_id": "..."
  }
}
```
Ou com bairro:
```json
{
  "location": {
    "neighborhood_id": "...",
    "city_id": "..."
  }
}
```

---

## Brasil (MLB)

País: BR
Moeda: BRL
Site: MLB

Buscar estados, cidades e bairros via API conforme acima, passando o country_id como BR.