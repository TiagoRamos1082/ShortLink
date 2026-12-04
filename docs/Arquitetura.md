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
    └── Routes/

public/
└── index.php
```

## Responsabilidades

- `Domain`: entidade e regras próprias do link curto.
- `Application`: casos de uso e contrato do repository, sem SQL ou PDO.
- `Infrastructure`: conexão PostgreSQL e implementação do repository.
- `Http/App.php`: cria a aplicação Slim e configura os middlewares de roteamento, leitura do corpo e tratamento de erros.
- `Http/Factory/App.php`: ponto de composição das dependências dos controllers e das rotas.
- `public/index.php`: ponto de entrada HTTP, que carrega o autoloader e inicia a aplicação.

A listagem está implementada no repository e no caso de uso; o endpoint HTTP correspondente ainda está planejado. A atualização da URL também está implementada no repository e no caso de uso, mas sua rota HTTP continua planejada.

Slim fornece o roteador e os objetos HTTP PSR-7. As rotas de negócio e os controllers serão adicionados em etapas próprias.
