# Rotas HTTP

As rotas abaixo descrevem o contrato planejado. A camada `Http` ainda não está implementada.

## `GET /{code}` — consultar destino

Consulta a URL original pelo código curto.

**Exemplo:** `GET /a8Kx2p`

**Resposta planejada:** `200 OK`

```json
{
  "url": "https://novolink.com"
}
```

Ainda é necessário decidir se esta rota retornará JSON ou redirecionará o navegador para a URL original.

## `GET /view/{code}` — consultar detalhes

**Exemplo:** `GET /view/a8Kx2p`

**Resposta planejada:** `200 OK`

```json
{
  "linkcurto": "https://seulink.com/a8Kx2p",
  "url": "https://novolink.com"
}
```

## `GET /view/` — listar links

O caso de uso `ListShortLink` já retorna os links em ordem crescente de `id`; a rota HTTP continua planejada.

**Resposta planejada:** `200 OK`, com uma lista de links ou `[]` quando não houver registros.

## `DELETE /{code}` — excluir link

Exclui o registro pelo código curto.

**Resposta planejada:** `204 No Content`.

O caso de uso atual retorna `void`, então não distingue código encontrado de código inexistente. Definir se uma exclusão inexistente também responde `204` ou se o contrato deve passar a informar o resultado antes de implementar a rota.

## `PUT /{code}` — editar URL de destino

Rota planejada para alterar a URL original mantendo o mesmo código curto. O formato final da resposta ainda precisa ser definido antes da implementação.

**Corpo proposto:**

```json
{
  "url": "https://novo-destino.com"
}
```

## Identificação dos links

- A chave interna da tabela é `id`, do tipo PostgreSQL `BIGINT` identity.
- O código público é armazenado em `short_links.code`, do tipo `CHAR(8)`.
- O banco gera o código pelo padrão `gerar_codigo_unico()` e aplica uma restrição `UNIQUE`.
- Consulta e exclusão usam o código diretamente; não há conversão documentada de Base62 para o ID interno.
- A definição da função `gerar_codigo_unico()` é a fonte para documentar alfabeto, tamanho efetivo e método de geração.
