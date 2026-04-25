# Categorias de Autos - OLX

Última atualização: 04/03/2026

> **Referência:** [Documentação Oficial OLX](https://developers.olx.com.br/anuncio/api/autos/home.html)

---

## Visão Geral

Para importação da categoria de Autos, é necessário informar a `category`, que será utilizada para que o anúncio esteja disponível na categoria correta.

### Categorias Disponíveis

| category | Categoria na OLX |
|----------|-----------------|
| 2020 | Carros, vans e utilitários |
| 2060 | Motos |
| 2050 | Ônibus |
| 2040 | Caminhões |
| 2080 | Barcos e aeronaves |

### Subcategorias

- [Carros, vans e utilitários](#carros-vans-e-utilitários)
- [Motos](#motos)
- [Ônibus](#ônibus)
- [Caminhões](#caminhões)
- [Barcos e aeronaves](#barcos-e-aeronaves)

---

## Carros, vans e utilitários (category: 2020)

> **Referência:** [Documentação Oficial](https://developers.olx.com.br/anuncio/api/autos/sub_auto.html)

### Parâmetros Obrigatórios

| Parâmetro | Tipo | Descrição |
|----------|------|-----------|
| `regdate` | string | Ano do veículo |
| `mileage` | integer | Quilometragem |
| `vehicle_brand` | string | Marca do automóvel |
| `vehicle_model` | string | Modelo |
| `vehicle_version` | string | Versão do modelo |
| `vehicle_tag` | string | Placa do carro (maiúsculas) |

### Parâmetros Opcionais

| Parâmetro | Valores | Descrição |
|----------|---------|-----------|
| `gearbox` | 1=Manual, 2=Automático, 3=Semi-Automático, 4=Automatizado | Tipo de câmbio |
| `fuel` | 1=Gasolina, 2=Álcool, 3=Flex, 5=Diesel, 6=Híbrido, 7=Elétrico | Combustível |
| `gnv_kit` | 1=Sim, 2=Não | Kit GNV |
| `chassi` | string | Chassi |
| `renavam` | string | Renavam |
| `cpf_cnpj` | string |Dono do automóvel |
| `doors` | 1=2 portas, 2=4 portas, 3=3 portas | Número de portas |
| `car_steering` | 1=Hidráulica, 2=Elétrica, 3=Mecânica, 5=Eletro-hidráulica | Direção |
| `motorpower` | 1 a 12 | Potência do motor |
| `cartype` | 2=Conversível, 3=Pick-up, 5=SUV, 6=Buggy, 7=Van/Utilitário, 8=Sedã, 9=Hatch, 10=Caminhão Leve, 11=Coupé, 12=Perua | Tipo |
| `carcolor` | 1=Preto, 2=Branco, 3=Prata, 4=Vermelho, 5=Cinza, 6=Azul, 7=Amarelo, 8=Verde, 9=Laranja, 10=Outra | Cor |
| `exchange` | 1=Sim, 2=Não | Aceita trocas |
| `vehicle_history` | 1=Aplicar HV, 2=Não Aplicar HV | Histórico Veicular |
| `owner` | 1=Sim, 2=Não | Único dono |
| `owner_manual` | 1=Sim, 2=Não | Com manual |
| `extra_key` | 1=Sim, 2=Não | Chave reserva |
| `dealership_review` | 1=Sim, 2=Não | Revisões em concessionária |
| `warranty` | 1=Sim, 2=Não | Com garantia |
| `zero_km` | 1=Sim, 0=Não | Zero KM |

### Car Features (Opcionais)

| Valor | Descrição |
|-------|-----------|
| 1 | Ar condicionado |
| 3 | Vidro elétrico |
| 4 | Trava elétrica |
| 5 | Air bag |
| 6 | Alarme |
| 7 | Som |
| 8 | Sensor de ré |
| 9 | Câmera de ré |
| 10 | Blindado |
| 11 | Bancos de couro |
| 12 | Computador de bordo |
| 13 | Conexão USB |
| 14 | Volante multifuncional |
| 15 | Interface bluetooth |
| 16 | Navegador GPS |
| 17 | Controle automático de velocidade |
| 18 | Rodas de liga leve |
| 19 | Teto solar |
| 20 | Tração 4x4 |

### Financial (Estado Financeiro)

| Valor | Descrição |
|-------|-----------|
| 2 | IPVA Pago |
| 3 | Com multas |
| 4 | De leilão |

### Financial Status

| Valor | Descrição |
|-------|-----------|
| 1 | Quitado |
| 2 | Financiado |

### Valores de regdate (Ano do veículo)

| Valor | Ano |
|-------|-----|
| 1980+ | Ano específico |
| 1975 | Entre 1975 e 1980 |
| 1970 | Entre 1970 e 1975 |
| 1965 | Entre 1965 e 1970 |
| 1960 | Entre 1960 e 1965 |
| 1955 | Entre 1955 e 1960 |
| 1950 | 1950 ou anterior |

---

## Exemplo de Payload

```json
{
    "access_token": "ca18abccaadd282490e75173f98b8ec6f0c1c6c8",
    "ad_list": [
        {
            "id": "5555555555",
            "operation": "insert",
            "category": 2020,
            "subject": "Carro Novo",
            "body": "Corpo do anúncio",
            "phone": 2155555555,
            "type": "s",
            "price": 10500,
            "zipcode": "24230090",
            "params": {
                "vehicle_brand": "3",
                "vehicle_model": "6",
                "vehicle_version": "2",
                "regdate": "1988",
                "gearbox": "1",
                "financial": ["2", "3"],
                "financial_status": "1",
                "fuel": "1",
                "renavam": "123456789",
                "vehicle_tag": "ABC1234",
                "vehicle_history": "1",
                "cpf_cnpj": "12345678901",
                "cartype": "2",
                "mileage": 10000,
                "doors": "1",
                "motorpower": "5",
                "car_steering": "1",
                "carcolor": "1",
                "car_features": ["1", "3"]
            },
            "images": [
                "http://www.a.com/image1.png",
                "http://www.a.com/image2.png"
            ]
        }
    ]
}
```

---

## Parâmetros Gerais (Apply to All)

Além dos parâmetros específicos, todo anúncio deve conter:

| Parâmetro | Descrição |
|----------|-----------|
| `access_token` | Token de acesso |
| `ad_list` | Array de anúncios |
| `id` | ID único do anúncio |
| `operation` | insert, edit ou delete |
| `category` | Categoria (2020, 2040, etc) |
| `subject` | Título do anúncio |
| `body` | Descrição |
| `phone` | Telefone |
| `type` | tipo (s = particular) |
| `price` | Preço |
| `zipcode` | CEP |
| `images` | Array de URLs de imagens |

---

## Notas Importantes

1. **vehicle_tag** é obrigatório para veículos usados
2. **vehicle_brand**, **vehicle_model** e **vehicle_version** são obrigatórios
3. **renavam** e **cpf_cnpj** são obrigatórios se `vehicle_history` = 1
4. Não enviar parâmetro vazio ou 0 - remove o parâmetro do payload se não for obrigatório
5. Placa não é exibida nos anúncios

---

## Referências

- [Listagem de Marcas e Modelos](https://developers.olx.com.br/anuncio/api/autos/car_models.html)
- [Parâmetros Gerais](https://developers.olx.com.br/anuncio/api/import.html)