# HelpDesk TI — Docker

Sistema simples de cadastro e consulta de chamados de suporte técnico, desenvolvido em PHP e MySQL.

## Requisitos
- Docker Desktop
- Docker Compose

## Como executar

1. Abra o terminal dentro da pasta `projeto-helpdesk-docker`.
2. Execute:

   ```bash
   docker compose up -d --build
   ```

3. Confira os contêineres:

   ```bash
   docker compose ps
   ```

4. Abra no navegador:

   http://localhost:8080

## Banco de dados
- Serviço/host usado pelo PHP: `db`
- Banco: `helpdesk`
- Usuário: `root`
- Senha: `root`
- Porta publicada no computador: `3307`
- Porta interna do MySQL: `3306`

A tabela `chamados` é criada automaticamente quando a aplicação é aberta.

## Parar os contêineres

```bash
docker compose down
```

Os dados ficam no volume Docker `helpdesk_data` e permanecem mesmo após parar os contêineres.
