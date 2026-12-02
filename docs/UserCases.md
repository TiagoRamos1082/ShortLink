# Casos de uso

## Em desenvolvimento

- `CreateShortLink::execute(string $link): ShortLink` — cria e retorna o link persistido.
- `GetByCodeShortLink::execute(string $code): ?ShortLink` — retorna o link ou `null` se não existir.
- `DeleteShortLinkByCode::execute(string $code): void` — solicita a exclusão pelo código. O contrato atual não informa se havia registro para excluir.

## Planejados

- `ListShortLink::execute(): array` — retorna uma lista de `ShortLink`; deve retornar `[]` quando não houver registros.
- `UpdateShortLinkByCode::execute(string $code, string $url): ?ShortLink` — atualiza a URL de destino sem alterar o código. A assinatura final deve ser definida junto com a feature.

## Repository

O contrato em `src/Application/Repositories/IShortLinkRepository.php` define `save`, `getByCode`, `deleteByCode` e `put`. `put` ainda não está implementado no repository concreto; listagem também precisará de um método no contrato.
