# Rotas HTTP

O contrato abaixo orienta a camada `Http`. A composição da aplicação e as rotas ainda serão implementadas.

## Formato dos dados

As requisições de criação e atualização enviam JSON:

```json
{
  "url": "https://exemplo.com"
}
```

A resposta com os dados de um link usa `code` e `url`:

```json
{
  "code": "a8Kx2pQ1",
  "url": "https://exemplo.com"
}
```

Respostas de erro usam JSON com uma mensagem:

```json
{
  "error": "Mensagem do erro"
}
```

Corpos JSON malformados, ou sem uma URL não vazia e válida, respondem `400 Bad Request`.

## POST `/` — criar link

Cria um link curto.

**Sucesso:** `201 Created`, com `code` e `url` no corpo JSON.

## GET `/view` — listar links

Retorna os links em ordem crescente de `id`.

**Sucesso:** `200 OK`, com uma lista JSON. Quando não houver links, retorna `[]`.

## GET `/view/{code}` — consultar detalhes

Retorna o código e a URL original em JSON.

**Exemplo:** `GET /view/a8Kx2pQ1`

**Sucesso:** `200 OK`, com `code` e `url`. Se o código não existir, responde `404 Not Found`.

## GET `/{code}` — redirecionar ao destino

Redireciona o navegador para a URL original.

**Exemplo:** `GET /a8Kx2pQ1`

**Sucesso:** `302 Found`, com o cabeçalho `Location` apontando para a URL original. Se o código não existir, responde `404 Not Found`.

## PUT `/{code}` — atualizar destino

Atualiza a URL original sem alterar o código curto.

**Exemplo:** `PUT /a8Kx2pQ1`

**Corpo:**

```json
{
  "url": "https://novo-destino.com"
}
```

**Sucesso:** `200 OK`, com `code` e a URL atualizada no corpo JSON. Se o código não existir, responde `404 Not Found`.

## DELETE `/{code}` — excluir link

Exclui o registro pelo código curto.

**Sucesso:** `204 No Content`. Responde `204` mesmo quando o código não existe, pois o caso de uso atual não informa se algum registro foi removido.

## Precedência das rotas

As rotas fixas `/view` e `/view/{code}` devem ser verificadas antes de `/{code}`, para que `view` não seja interpretado como um código curto.

## Identificação dos links

- A chave interna da tabela é `id`, do tipo PostgreSQL `BIGINT` identity.
- O código público é armazenado em `short_links.code`, do tipo `CHAR(8)`.
- O banco gera o código pelo padrão `gerar_codigo_unico()` e aplica uma restrição `UNIQUE`.
- Consulta, atualização e exclusão usam o código diretamente; não há conversão documentada de Base62 para o ID interno.
- A definição da função `gerar_codigo_unico()` é a fonte para documentar alfabeto, tamanho efetivo e método de geração.
