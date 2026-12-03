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
    ├── App.php
    ├── Factory/
    │   └── App.php
    ├── Controllers/
    │   └── ShortLinkController.php
    └── Routes/
        └── ShortLinkRoutes.php

public/
└── index.php
```

## Responsabilidades

- `Domain`: entidade e regras próprias do link curto.
- `Application`: casos de uso e contrato do repository, sem SQL ou PDO.
- `Infrastructure`: conexão PostgreSQL e implementação do repository.
- `Http/App.php`: despacho da requisição para a rota correspondente.
- `Http/Factory/App.php`: composição da conexão, repository, casos de uso, controller e rotas.
- `Http/Routes`: rotas organizadas por recurso; `ShortLinkRoutes` agrupa os caminhos por método HTTP.
- `Http/Controllers`: controllers que validam dados de entrada e chamam os casos de uso.
- `public/index.php`: ponto de entrada HTTP.

A criação, consulta, listagem, atualização e exclusão estão disponíveis pelos endpoints documentados em `Routes.md`.
