# Banco de dados

O banco atual é PostgreSQL. A tabela `public.short_links` possui este schema:

| Coluna | Tipo | Restrições e valor padrão |
|---|---|---|
| `id` | `BIGINT` | `PRIMARY KEY`, `GENERATED ALWAYS AS IDENTITY` |
| `code` | `CHAR(8)` | `NOT NULL`, `UNIQUE`, padrão `gerar_codigo_unico()` |
| `url` | `TEXT` | `NOT NULL` |

O código público é gerado pelo banco e deve ser consultado ou excluído diretamente pelo valor armazenado em `code`. A documentação não assume uma codificação Base62; o algoritmo interno de `gerar_codigo_unico()` não está descrito aqui.

## Estrutura futura de usuários

A tabela de usuários ainda não existe. A proposta futura é:

### `users`

- `id`: `BIGINT`, chave primária e identity do PostgreSQL.
- `name`: `VARCHAR(255)`, obrigatório.
- `password`: `VARCHAR(255)`, obrigatório.

### Relação com `short_links`

Adicionar `user_id` em `short_links` como chave estrangeira para `users(id)`. Usar `user_id` de forma consistente com o padrão `snake_case`.
