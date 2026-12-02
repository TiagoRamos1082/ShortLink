# Classe `ShortLink`

Arquivo: `src/Domain/ShortLink.php`.

## Atributos

- `id`: `?int`; identificador interno, preenchido após persistência.
- `code`: `?string`; código público, preenchido após persistência.
- `link`: `string`; URL original de destino.

## Métodos

- `__construct(string $link)`
- `getId(): ?int`
- `getCode(): ?string`
- `getLink(): string`
- `assignId(int $id): void`
- `assignCode(string $code): void`

`assignId` e `assignCode` só atribuem os valores uma vez. A atualização da URL é coordenada pelo caso de uso e pelo repository, mantendo o código curto existente.

No banco, a propriedade `link` é armazenada na coluna `url` da tabela `short_links`.
