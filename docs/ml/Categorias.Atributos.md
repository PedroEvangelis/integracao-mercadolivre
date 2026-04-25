# Categorias e Atributos - Veículos

## Categorias

### Listar categorias de um site

```http
GET https://api.mercadolibre.com/sites/MLB/categories
```

### Detalhes de uma categoria

```http
GET https://api.mercadolibre.com/categories/MLB1744
```

Resposta inclui:
- `id`, `name`, `picture`, `total_items_in_this_category`
- `children_categories`: subcategorias
- `settings`: configurações da categoria

### Categorias de veículos (MLB1743)

| Categoria ID | Nome |
|------------|------|
| MLB1744 | Carros e Caminhonetes |
| MLB1763 | Motos |
| MLB5839 | Caminhões |
| MLB1745 | Carros Antigos |
| MLB7370 | Motorhomes |
|MLB1785 | Náutica |
| MLB47400 | Ônibus |

---

## Preditor de Categorias

Identificar a melhor categoria pelo título:

```http
GET https://api.mercadolibre.com/sites/MLB/domain_discovery/search?q=TITULO
```

Exemplo:
```http
GET https://api.mercadolibre.com/sites/MLB/domain_discovery/search?q=fiat%20uno
```

Resposta:
```json
{
  "domain_id": "MLB-CARS_AND_VANS",
  "domain_name": "Carros e caminhonetes",
  "category_id": "MLB24322",
  "category_name": "Uno"
}
```

---

## Atributos por Categoria

### Listar atributos

```http
GET https://api.mercadolibre.com/categories/MLB1744/attributes
```

### Atributos Obrigatórios (Carros e Caminhonetes)

| Atributo | Tipo | Obrigatório | Descrição |
|----------|------|------------|----------|
| BRAND | string | Sim | Marca |
| MODEL | string | Sim | Modelo |
| VEHICLE_YEAR | number | Sim | Ano |
| TRIM | string | Sim | Versão |

### Estrutura do Atributo

```json
{
  "id": "BRAND",
  "name": "Marca",
  "tags": {
    "catalog_required": true,
    "required": true
  },
  "hierarchy": "PARENT_PK",
  "value_type": "string",
  "values": [
    { "id": "60249", "name": "Volkswagen" },
    { "id": "66432", "name": "Ford" }
  ]
}
```

---

## Top Values (Valores Mais Utilizados)

Disponível apenas para Argentina, Brasil, México e Uruguai no domínio CARS_AND_VANS.

### Valores mais usados de um atributo

```http
POST https://api.mercadolibre.com/catalog_domains/MLB-CARS_AND_VANS/attributes/BRAND/top_values
```

### Com Known Attributes

```http
POST https://api.mercadolibre.com/catalog_domains/MLB-CARS_AND_VANS/attributes/BRAND/top_values
Content-Type: application/json

{
  "known_attributes": [
    { "id": "BRAND", "value_id": "60249" }
  ]
}
```

Retorna os modelos mais usados da marca Volkswagen.

---

## Dump de Categorias

Para processamento offline:

```http
GET https://api.mercadolibre.com/sites/MLB/categories/all
```

Headers:
- `X-Content-Created`: data da geração
- `X-Content-MD5`: checksum MD5

---

## Domínio para Categoria

```http
GET https://api.mercadolibre.com/catalog_domains/MLB-CARS_AND_VANS/categories
```

Resposta:
```json
[ { "id": "MLB1744", "name": "Carros e Caminhonetes" } ]
```

---

## Configurações da Categoria

Para Carros e Caminhonetes:
- `buying_modes`: classified
- `max_pictures_per_item`: 15
- `max_title_length`: 60
- `max_description_length`: 50000
- `price`: required
- `stock`: required
- `vertical`: motors
- `vip_subdomain`: carro