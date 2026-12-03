# Arquitetura do projeto

O projeto separa regras de negócio, casos de uso, acesso a dados e transporte HTTP.

```text
src/
├── Domain/
│   └── ShortLink.php
├── Application/
│   ├── Repositories/
│   │   └── IShortLinkRepository.php
│   └── UserCases/
│       ├── CreateShortLink.php
│       ├── GetByCodeShortLink.php
│       ├── DeleteShortLinkByCode.php
│       ├── ListShortLink.php
│       └── UpdateShortLinkByCode.php
├── Infrastructure/
│   ├── Database/
│   │   └── Connection.php
│   └── ShortLinkRepository.php
└── Http/
    ├── Controllers/
    └── Routes/
```

## Responsabilidades

- `Domain`: entidade e regras próprias do link curto.
- `Application`: casos de uso e contrato do repository, sem SQL ou PDO.
- `Infrastructure`: conexão PostgreSQL e implementação do repository.
- `Http`: despacho das requisições, composição das dependências, rotas organizadas por recurso e controllers que chamam os casos de uso.

A listagem, a criação, a consulta, a atualização e a exclusão estão disponíveis pelos endpoints documentados em `Routes.md`.
