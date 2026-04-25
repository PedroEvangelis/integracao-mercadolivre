# Listagem de Marcas e Modelos - OLX

Última atualização: 04/03/2026

> **Referência:** [Documentação Oficial OLX](https://developers.olx.com.br/anuncio/api/autos/car_models.html)

> **IMPORTANTE:** Os detalhes de marcas, modelos e versões passaram por uma equalização em **25/09/2025**. Anúncios com valores incorretos serão rejeitados.

---

## Endpoints

| Recurso | Endpoint | Método |
|---------|---------|--------|
| Marcas de carros | `/autoupload/car_info` | POST |
| Modelos de carro | `/autoupload/car_info/{id_marca}` | POST |
| Versões de modelo | `/autoupload/car_info/{id_marca}/{id_modelo}` | POST |
| Marcas de motos | `/autoupload/moto_info` | POST |
| Modelos de moto | `/autoupload/moto_info/{id_marca}` | POST |
| Versões de moto | `/autoupload/moto_info/{id_marca}/{id_modelo}` | POST |
| Cilindradas | `/autoupload/moto_cubiccms_info` | POST |

### Base URL

```
https://apps.olx.com.br
```

### Headers

| Header | Valor |
|--------|-------|
| Content-Type | application/json |
| User-Agent | Mozilla/5.0 |

---

## Automóveis

### 1. Listar Marcas de Carros

**Endpoint:** `POST /autoupload/car_info`

**Request:**

```json
{
    "access_token": "token"
}
```

**Response:**

```json
{
    "status": "ok",
    "data": {
        "AM GEN": 1,
        "ACURA": 2,
        "AGRALE": 3,
        "ALFA ROMEO": 4,
        "ASIA MOTORS": 5,
        "AUDI": 6,
        "BMW": 7,
        "BRM": 8,
        "BUGGY": 9,
        "BUGRE": 10,
        "CBT JIPE": 11,
        "CHANGAN": 12
    }
}
```

### 2. Listar Modelos de uma Marca

**Endpoint:** `POST /autoupload/car_info/{id_marca}`

**Exemplo:** `/autoupload/car_info/6` (AUDI)

**Request:**

```json
{
    "access_token": "token"
}
```

**Response:**

```json
{
    "status": "ok",
    "data": {
        "80": 2,
        "100": 1,
        "A1": 3,
        "A3": 4,
        "A4": 5,
        "A5": 6,
        "A6": 7,
        "A7": 8,
        "A8": 9
    }
}
```

### 3. Listar Versões de um Modelo

**Endpoint:** `POST /autoupload/car_info/{id_marca}/{id_modelo}`

**Exemplo:** `/autoupload/car_info/6/3` (AUDI A3)

**Request:**

```json
{
    "access_token": "token"
}
```

**Response:**

```json
{
    "status": "ok",
    "data": {
        "A1 1.4 TFSI 122CV S-TRONIC 3P": 1,
        "A1 SPORT 1.4 TFSI 185CV 3P S-TRONIC": 2,
        "A1 SPORTBACK 1.4 TFSI 185CV 5P S-TRONIC": 3,
        "A1 SPORTBACK 1.4 TFSI 5P S-TRONIC": 4,
        "A1 2.0 TFSI QUATTRO 256CV 3P": 5,
        "A1 SPORTBACK 1.8 TFSI 192CV 5P S-TRONIC": 6,
        "A1 SPORT. S EDITION 1.4 TFSI 5P S-TRONIC": 7
    }
}
```

---

## Motos

### 1. Listar Marcas de Motos

**Endpoint:** `POST /autoupload/moto_info`

**Request:**

```json
{
    "access_token": "token"
}
```

**Response:**

```json
{
    "status": "ok",
    "data": {
        "DUCATI": 1,
        "BUELL": 2,
        "KTM": 3,
        "KAHENA": 4,
        "FOX": 5,
        "MRX": 6,
        "YAMAHA": 7
    }
}
```

### 2. Listar Modelos de uma Marca

**Endpoint:** `POST /autoupload/moto_info/{id_marca}`

**Exemplo:** `/autoupload/moto_info/7` (YAMAHA)

**Request:**

```json
{
    "access_token": "token"
}
```

**Response:**

```json
{
    "status": "ok",
    "data": {
        "80": 2,
        "750": 1,
        "AXIS": 2,
        "BW'S": 3,
        "CRYPTON": 4,
        "DT": 5,
        "FAZER": 6
    }
}
```

### 3. Listar Versões de uma Moto

**Endpoint:** `POST /autoupload/moto_info/{id_marca}/{id_modelo}`

**Exemplo:** `/autoupload/moto_info/7/6` (YAMAHA FAZER)

**Request:**

```json
{
    "access_token": "token"
}
```

**Response:**

```json
{
    "status": "ok",
    "data": {
        "FAZER 600/ FZ6 S": 1
    }
}
```

### 4. Listar Cilindradas

**Endpoint:** `POST /autoupload/moto_cubiccms_info`

**Request:**

```json
{
    "access_token": "token"
}
```

**Response:**

```json
{
    "status": "ok",
    "data": {
        "1": "50",
        "2": "125",
        "3": "250",
        "4": "500",
        "5": "750",
        "6": "1000",
        "7": "150",
        "8": "200",
        "9": "300",
        "10": "350",
        "11": "400",
        "12": "450",
        "13": "550",
        "14": "600",
        "15": "650",
        "16": "700",
        "17": "800",
        "18": "850",
        "19": "900",
        "20": "950",
        "21": "Acima de 1.000",
        "22": "100"
    }
}
```

---

## Fluxo de Uso

```
1. Listar Marcas (car_info)
   │
   ▼
2. Listar Modelos (car_info/{id_marca})
   │
   ▼
3. Listar Versões (car_info/{id_marca}/{id_modelo})
   │
   ▼
4. Usar os IDs no payload de importação
```

### Exemplo de Payload

```json
{
    "params": {
        "vehicle_brand": "6",      // AUDI
        "vehicle_model": "3",     // A3
        "vehicle_version": "1"    // A1 1.4 TFSI 122CV S-TRONIC 3P
    }
}
```

---

## Notas Importantes

1. **Valores incorretos serão rejeitados** - Anúncios com IDs desatualizados serão rejeitados
2. Atualizar os IDs após **25/09/2025** - A equalização alterou varios IDs
3. Estrutura: Marca → Modelo → Versão
4. Sempre consultar o endpoint para obter IDs atualizados

---

## Referências

- [Categorias de Autos](./Categorias.Auto.md)
- [Importação de Anúncios](./Importacao.Anuncios.md)