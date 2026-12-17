# Agricultura da Gente — site completo (guardado, não publicado)

Repositório **privado** com o site completo criado a partir da prévia editorial
(creme, verde-sálvia/mata suave, argila como acento, fotografia protagonista).

**Decisão do dono (2026-12-17):** ele não aprovou substituir o site atual por
este. O site que está no ar (`agriculturadagente.com`) será apenas
**organizado**, sem trocar template nem estrutura. Este código fica guardado
aqui para continuarmos trabalhando nele e para uma possível venda futura.
Nada aqui está publicado; não há GitHub Pages nem deploy configurado.

## O que tem aqui

- `index.html` — site completo em arquivo único, funciona offline:
  Início, Loja, produto, carrinho, checkout demonstrativo, Rádio, Notícias,
  Produtores, Sobre, Contato, Entrega, Trocas, Privacidade, Termos e 404,
  mais painel administrativo em `#/admin` (notícias, produtos, produtores,
  programação, pedidos, mídia, identidade, SEO, usuários, backup JSON/CSV).
- `LEIA-ME.md` — guia de uso do site demonstrativo.
- `docs/plano-organizacao-2026-12-15.md` — plano original de organização.
- `docs/organizacao-site-no-ar.md` — inventário, backup e ajustes reversíveis
  do site que já está no ar (frente ativa).

## Limites (não é produção)

- Produtos, preços, produtores, notícias e programação são **ilustrativos**.
- Checkout **não cobra**, não reserva estoque e não envia dados a servidor.
- Admin demonstrativo **sem senha**; alterações ficam no `localStorage` do
  navegador de teste e só migram por exportar/importar backup JSON.
- Rádio só toca áudio real após configurar a URL pública oficial do streaming.
- WhatsApp, CNPJ, endereço, redes sociais e textos jurídicos precisam de
  confirmação do dono.
- Antes de qualquer publicação futura: backup completo do site atual,
  autenticação segura com segundo fator, servidor/banco para pedidos e
  usuários, pagamento oficial e revisão LGPD/jurídica.
