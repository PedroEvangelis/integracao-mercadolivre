# Mercado Livre MCP Server

## Visão Geral

O Model Context Protocol (MCP) é um protocolo aberto que padroniza a conexão de modelos de inteligência artificial com diferentes fontes de dados e ferramentas. O MCP Server do Mercado Livre oferece utilities para interagir com APIs usando linguagem natural.

## Requisitos

- Cliente MCP (Cursor, Windsurf, Cline, Claude Desktop, ChatGPT, etc)
- Access Token do Mercado Livre

## Instalação

### Cursor

```json
{
  "mcpServers": {
    "mercadolibre-mcp-server": {
      "url": "https://mcp.mercadolibre.com/mcp",
      "headers": {
        "Authorization": "Bearer SEU_ACCESS_TOKEN"
      }
    }
  }
}
```

### Windsurf

```json
{
  "mcpServers": {
    "mercadolibre-mcp-server": {
      "serverUrl": "https://mcp.mercadolibre.com/mcp",
      "headers": {
        "Authorization": "Bearer SEU_ACCESS_TOKEN"
      }
    }
  }
}
```

### Outros IDEs

```json
{
  "mcpServers": {
    "mercadolibre-mcp-server": {
      "command": "npx",
      "args": ["-y", "mcp-remote", "https://mcp.mercadolibre.com/mcp", "--header", "Authorization:${AUTH_HEADER}"],
      "env": {
        "AUTH_HEADER": "Bearer SEU_ACCESS_TOKEN"
      }
    }
  }
}
```

---

## Ferramentas Disponíveis

### search_documentation

Busca termos específicos na documentação técnica.

Parâmetros:
- `query` (obrigatório): Palavras-chave
- `language` (obrigatório): Idioma (en_us, es_ar, pt_br)
- `siteId` (opcional): País (MLA, MLB, MLM, etc)
- `limit` (opcional): Máximo de resultados
- `offset` (opcional): Resultados a omitir

### get_documentation_page

Obtém conteúdo completo de uma página específica.

Parâmetros:
- `path` (obrigatório): Caminho da página
- `language` (obrigatório): Idioma
- `siteId` (opcional): País

---

## Casos de Uso

### Busca na documentação

O IDE Agent pode buscar termos-chave e identificar rotas relevantes, depois acessar o conteúdo completo automaticamente.

### Geração de código

As ferramentas são utilizadas pelo IDE Agent para gerar código de integração, consultando a documentação e aplicando modificações no projeto.

---

## Erros Comuns

### Token inválido ou ausente

- Token não fornecido no header
- Token expirado
- Token com formato inválido
- Token sem permissões necessárias

Solução: Verificar se o token está presente e não expirou.