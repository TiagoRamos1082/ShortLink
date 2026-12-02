# Casos de uso

## Em desenvolvimento

- `CreateShortLink::execute(string $link): ShortLink` — cria e retorna o link persistido.
- `GetByCodeShortLink::execute(string $code): ?ShortLink` — retorna o link ou `null` se não existir.
- `DeleteShortLinkByCode::execute(string $code): void` — solicita a exclusão pelo código. O contrato atual não informa se havia registro para excluir.
- `UpdateShortLinkByCode::execute(string $code, string $url): ?ShortLink` — atualiza a URL de destino sem alterar o código; retorna `null` se o código não existir.

## Planejados

- `ListShortLink::execute(): array` — retorna uma lista de `ShortLink`; deve retornar `[]` quando não houver registros.

## Repository

O contrato em `src/Application/Repositories/IShortLinkRepository.php` define `save`, `getByCode`, `deleteByCode` e `put`. A operação `put` atualiza a URL usando o código curto e retorna `null` se nenhum registro corresponder. Listagem também precisará de um método no contrato.
