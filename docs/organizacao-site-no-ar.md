# Organização do site no ar — somente ajustes reversíveis

Data: 2026-12-17 · Decisão do dono: **não substituir o site atual** pelo site
novo guardado neste repositório. Organizar o que já está no ar
(`agriculturadagente.com`, loja + rádio; `.com.br` é o portal oficial e fica
para depois), sem trocar template, sem apagar conteúdo e sem mexer em
estrutura. Toda alteração precisa ser reversível e registrada.

## Inventário conhecido (auditoria somente leitura, 2026-12-15)

- Admin: 646 visitas totais, 393 únicos; Home 44%, PodcastDetalhe 7%,
  ProdutoDetalhe 3%, Loja 3%.
- Nome divergente: configurações dizem "Rádio da Gente", título diz
  "Agricultura da Gente".
- Copyright: 2017 no campo e outra data 2026 não localizada →
  padronizar **© 2017–2026** (ainda não aplicado).
- WhatsApp exibido com 10 dígitos (conferir DDD + 9); URLs de
  aplicativos/Twitter/TikTok vazias.
- SEO: **0 de 12 páginas** configuradas.
- Home: 15 módulos, quantidade 8, quase tudo ligado → home lotada.
- Notícias: lista vazia apesar de RSS configurado.
- Loja: 4 produtos ativos (R$ 25–50), estoques 0/9/10/20, títulos
  truncados, 0 pedidos.
- Usuários: 2 contas Admin (uma padrão "Não Excluir") → revisar necessidade
  e permissões, sem excluir nada sem aval do dono.

## Antes de qualquer ajuste (gate)

1. **Backup completo na Hostinger** (arquivos + banco), com download guardado
   fora da hospedagem e data registrada.
2. Inventário do template: stack, tema, módulos/plugins ativos, onde ficam
   cores/fontes, streaming, loja/checkout e usuários.
3. Registrar o estado atual (prints/exports das configurações) para poder
   desfazer cada ajuste.
4. Confirmar com o dono os dados oficiais: nome único, WhatsApp, CNPJ,
   endereço, redes sociais e políticas.

## Ajustes reversíveis propostos (um por vez, conferindo a tela real)

1. Nome único "Agricultura da Gente" nas configurações.
2. Copyright © 2017–2026.
3. WhatsApp corrigido (DDD + 9 dígitos) e URLs vazias preenchidas ou
   removidas da exibição.
4. SEO das 12 páginas (título/descrição por página).
5. Home: reordenar/limitar módulos — **ocultar, nunca excluir** — decidindo
   com o dono quais saem.
6. Notícias: investigar por que a lista está vazia com RSS configurado.
7. Loja: conferir produto com estoque 0, títulos truncados e fichas dos
   4 produtos (origem, peso, preço), sem mudar preço sem aval.
8. Revisar as 2 contas Admin e senhas (troca só pelo dono).

## Fora do escopo agora

- Trocar template, tema ou estrutura do site.
- Publicar o site novo deste repositório.
- Mexer no `agriculturadagente.com.br`.
- Apagar módulos, conteúdo, produtos ou usuários.
- Checkout/pagamento novo sem decisão e homologação próprias.
