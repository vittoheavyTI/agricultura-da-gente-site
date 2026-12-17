# Agricultura da Gente (.com) — plano de organização

Data: 2026-12-15 · Estado: **prévia isolada, nada alterado no site**
Prévia: `index.html` nesta pasta.

## O que é o .com
Frente comercial e sonora do projeto: **loja da agricultura familiar + rádio ao vivo**.
O portal oficial é o **agriculturadagente.com.br** (mexer depois, não agora).
Os dois precisam compartilhar a mesma identidade para não parecerem projetos diferentes.

## Evidência (auditoria real, 2026-12-15)
- Admin logado, somente leitura: 646 visitas totais, 393 únicos; Home 44%, PodcastDetalhe 7%, ProdutoDetalhe 3%, Loja 3%.
- Nome divergente: configurações dizem "Rádio da Gente", título diz "Agricultura da Gente".
- Copyright 2017 no campo (Jordão inseriu) e outra data 2026 não localizada → padronizar **© 2017–2026**.
- WhatsApp com 10 dígitos exibidos (conferir DDD + 9), URLs de apps/Twitter/TikTok vazias.
- SEO: **0 de 12 páginas** configuradas.
- Módulos da Home: 15 módulos, quantidade 8, quase tudo ligado → home lotada.
- Notícias: lista vazia apesar de RSS configurado.
- Loja: 4 produtos ativos (R$ 25–50), estoques 0/9/10/20, títulos truncados, 0 pedidos.
- Usuários: 2 contas Admin (uma padrão "Não Excluir") → revisar necessidade/permissões.
- Auditoria entregue por Jordão: condiz no reposicionamento (rádio+loja, player fixo, origem no card, SEO), mas foi feita sem ver o Admin; os achados acima são do sistema real.

## Identidade proposta (na prévia)
- **Verde mata** `#173d27` — header do player, títulos, base institucional.
- **Verde folha** `#2e7d43` — ações principais.
- **Amarelo milho** `#f2b705` — destaque/compra (texto grafite, nunca branco pequeno).
- **Laranja argila** `#c65a2e` — detalhes, foco, selos.
- **Creme palha** `#f7efdc` — fundo quente da loja; papel `#fffaf0` nos cartões.
- **Marrom solo** `#4a3421` — rodapé.
- Nome único: **Agricultura da Gente**; slogan "A Melhor de Todas" como assinatura, não como explicação.
- Tipografia: título editorial serifado (calor rural) + interface humanista legível; corpo ≥16px, alvos ≥48px.

## Reposicionamento (home)
1. Barra fina: AO VIVO + rádio + WhatsApp + link do portal .com.br.
2. Header: logo, menu curto (Início, Loja, Rádio, Produtores, Notícias, Sobre), carrinho sempre visível.
3. Hero: promessa em uma frase + CTAs **Ver produtos** / **Ouvir rádio ao vivo**.
4. Faixa de confiança: compra direta, Pix/cartão, origem identificada, rádio ao vivo.
5. Loja: categorias do cotidiano; card com foto, produtor, município, peso, preço/Pix, selo, disponibilidade, comprar.
6. Rádio: bloco com programação + **player fixo inferior** que continua ao navegar, sem autoplay, botão grande, estado claro (carregando/tocando/pausado/erro), pedido por WhatsApp.
7. Produtores/território e conteúdo do portal (notícias/cotações) depois da loja.
8. Rodapé: CNPJ/razão social, contato, trocas/entrega, privacidade, © 2017–2026.
- Cortar/ocultar módulos que não servem à loja+rádio (enquetes, top 10, classificados etc. só se houver uso real) — decidir com Jordão/dono, sem apagar conteúdo.

## Plano por fases
### Fase 0 — antes de mexer (Hostinger)
- Backup completo arquivos + banco, com download e teste de restauração.
- Inventário: stack/template, tema, plugins/módulos, onde estão cores/fontes, streaming, loja/checkout, usuários.
- Ambiente de teste/subdomínio se o plano permitir; nunca experimentar direto em produção.

### Fase 1 — correções pelo Admin (fáceis, reversíveis)
- Nome único, © 2017–2026, WhatsApp correto, preencher/remover URLs vazias.
- SEO das 12 páginas (título/descrição por página; home: "Loja Agricultura da Gente | Produtos da agricultura familiar e rádio ao vivo").
- Reordenar/limitar módulos da Home; investigar Notícias vazia × RSS; conferir produto com estoque 0 e títulos truncados.
- Revisar as 2 contas Admin e senhas.

### Fase 2 — identidade no template (Hostinger)
- Aplicar tokens de cor/tipografia da prévia no CSS/tema, sem reescrever o sistema.
- Header/player/cards no padrão da prévia; fotos reais de produtores (sem banco genérico).
- Player global fixo, acessível, baixo consumo, reconexão; testar em celular e 4G fraco.

### Fase 3 — loja que vende
- Ficha de produto completa: história, origem, composição, validade, armazenamento, frete/prazo, troca.
- Checkout curto com Pix em destaque; WhatsApp como ajuda, não única via.
- Confiança: CNPJ, endereço, políticas, selos sanitários quando existirem, depoimentos reais.

### Fase 4 — depois
- Páginas de produtores/territórios, kits/assinatura, programação detalhada, avaliações.
- Alinhar o .com.br à mesma identidade (frente separada, com aval do dono).

## Riscos e cuidados
- Template pronto de terceiro: mudanças podem quebrar atualização/módulos → backup + diff mínimo + testar cada página.
- Não apagar conteúdo/módulos sem inventário e aval; ocultar ≠ excluir.
- Streaming: não expor URLs/credenciais; player sem autoplay com som.
- Dados do dono/amigo: só alterar com aval dele nas decisões de marca, produtos e preços.

## Decisões para Jordão/dono
1. Aprovar identidade e reposicionamento da prévia (ou ajustar cores/ordem).
2. Quais módulos saem da home.
3. Nome oficial único e slogan.
4. Produtos/fotos/preços reais e quem produz (para os cards).
5. WhatsApp oficial, CNPJ e políticas para o rodapé/confiança.
