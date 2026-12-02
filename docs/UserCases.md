# Casos de uso

## Em desenvolvimento

- `CreateShortLink::execute(string $link): ShortLink` — cria e retorna o link persistido.
- `GetByCodeShortLink::execute(string $code): ?ShortLink` — retorna o link ou `null` se não existir.
- `DeleteShortLinkByCode::execute(string $code): void` — solicita a exclusão pelo código. O contrato atual não informa se havia registro para excluir.
- `ListShortLink::execute(): ShortLink[]` — retorna os links em ordem crescente de `id`; retorna `[]` quando não houver registros.
- `UpdateShortLinkByCode::execute(string $code, string $url): ?ShortLink` — atualiza a URL de destino sem alterar o código; retorna `null` se o código não existir.

## Repository

O contrato em `src/Application/Repositories/IShortLinkRepository.php` define `save`, `getByCode`, `deleteByCode`, `put` e `listAll`. `listAll` retorna objetos `ShortLink` em ordem crescente de `id`, ou `[]` quando não houver registros. A operação `put` atualiza a URL usando o código curto e retorna `null` se nenhum registro corresponder.
