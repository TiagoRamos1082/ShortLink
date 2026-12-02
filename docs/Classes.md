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

`assignId` e `assignCode` só atribuem os valores uma vez. A entidade não possui setter para a URL atualmente; a edição da URL de destino está planejada e depende do caso de uso de atualização.

No banco, a propriedade `link` é armazenada na coluna `url` da tabela `short_links`.
