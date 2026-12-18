# Deploy GitHub → HostGator

Objetivo: publicar `index.html` da branch `main` como `site.html` em
`agriculturadagente.org`, sem abrir o Gerenciador de Arquivos a cada mudança.

## Segurança

- Criar no cPanel uma conta FTP exclusiva, por exemplo
  `deploy-agricultura@agriculturadagente.org`, com diretório inicial
  `/home4/vict4869/agriculturadagente.org`.
- Não usar a conta FTP principal: a conta exclusiva não alcança os outros
  domínios/sites da hospedagem.
- Senha forte e exclusiva, guardada somente nos Secrets do GitHub:
  - `HOSTGATOR_FTP_HOST`: servidor FTP/FTPS informado pelo cPanel;
  - `HOSTGATOR_FTP_USER`: usuário completo da conta exclusiva;
  - `HOSTGATOR_FTP_PASSWORD`: senha dessa conta.
- O workflow usa FTPS explícito (`--ssl-reqd`), envia primeiro para
  `.site.html.uploading-<commit>`, renomeia para `site.html` e confere o
  SHA-256 servido em produção.
- Ele não apaga arquivos, não sincroniza pastas e não toca em `index.php`,
  `admin.php`, banco de dados ou outros domínios.

## Ativação (uma única vez, no navegador logado)

1. HostGator/cPanel → Contas FTP → criar a conta exclusiva acima, presa à
   pasta do domínio.
2. GitHub → repositório `vittoheavyTI/agricultura-da-gente-site` →
   Settings → Secrets and variables → Actions → cadastrar os três secrets.
3. GitHub → Actions → “Publicar no agriculturadagente.org (HostGator)” →
   Run workflow.
4. Só declarar conectado se a execução terminar verde na etapa
   “Conferir produção pelo hash”.

Depois disso, cada push aprovado na `main` que altere `index.html` publica
automaticamente no domínio.
