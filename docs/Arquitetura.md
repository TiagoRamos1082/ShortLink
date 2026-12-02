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
- `Http`: controllers e rotas; esta camada ainda será implementada.

A listagem está implementada no repository e no caso de uso; o endpoint HTTP correspondente ainda está planejado. A atualização da URL também está implementada no repository e no caso de uso, mas sua rota HTTP continua planejada.
