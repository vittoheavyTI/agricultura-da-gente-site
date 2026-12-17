# Agricultura da Gente

Site de notícias, rádio e histórias da agricultura familiar, publicado pelo
GitHub Pages para acompanhamento das mudanças.

- Site: https://vittoheavyti.github.io/agricultura-da-gente-site/
- `index.html` — site em arquivo único: Início, Notícias, Rádio, Histórias,
  Quem somos, Contato, Privacidade, Termos e painel administrativo em
  `#/admin`.
- `LEIA-ME.md` — guia de uso.
- `docs/` — registros de organização do projeto.

Notícias, histórias e programação ainda são ilustrativas. A rádio só toca
áudio real após configurar a URL pública oficial do streaming. O painel é
demonstrativo, sem senha, e salva alterações somente no navegador de teste.
Antes da publicação oficial, confirmar contatos, parceiros, textos jurídicos,
autenticação segura e backup do site atual.

## Atualização 17/12/2026 — informações reais
Conteúdo genérico substituído por informações reais do
agriculturadagente.com.br (notícias Em Destaque/Últimas Notícias com fonte e
data, banner Manifesto Agro Familiar Brasileiro, Canal TV, Painel do Dia,
Parceiros do agro: Hub Salvador, N3, ABAPA e AIBA; Apoio Institucional:
Sicredi, SENAI Cimatec, Sicoob, BNB e Sebrae), das redes
@agriculturadagente/@eusoufabiorocha e do documento de identidade.
Sem loja, mesmo layout.

## Vídeos do Instagram
Os quatro vídeos da Início usam o player oficial do Instagram
(`instagram-media` + `embed.js`) em modo clique-para-assistir: o print é a
capa de reserva e o vídeo carrega dentro do card, sem levar a pessoa ao
Instagram. A publicação original continua como link de reserva.

## Atualização 17/12/2026 — primeira dobra enquadrada
Topo somente com logomarca (sem nome duplicado), primeira dobra em tela cheia
preparada para vídeo de fundo (Admin → Identidade: URL MP4/WebM e imagem de
reserva), player da rádio reposicionado em card sobre a primeira dobra com
espaço/URL de incorporação para o player original, e banner Manifesto Agro
Familiar Brasileiro retirado da lateral cortada e reutilizado inteiro, sem
corte, logo abaixo da faixa de destaques.

## Players reais — rádio e TV
Card da primeira dobra com abas Rádio ao vivo / TV ao vivo. Rádio:
`https://stm1.voxhd.com.br:10190/stream`. TV HLS:
`https://stmv1.voxtvhd.com.br/fabio1684/fabio1684/playlist.m3u8`
(HLS nativo onde houver; hls.js carregado sob demanda nos demais navegadores).
A página da rádio também ganhou o Canal TV. Sem reprodução automática de som:
o visitante aperta o play.

## Vídeo de fundo da primeira dobra
Vídeo otimizado embutido no arquivo único (10s, sem áudio, autoplay mudo em loop) com poster embutido como imagem de reserva/mobile e para
`prefers-reduced-motion`.

## Quem faz parte da rede — carrossel
Parceiros em uma linha só, girando automaticamente em rolagem contínua e
suave (loop sem salto, conteúdo duplicado), com setas e arrastar. Pausa ao
passar o mouse, focar, tocar ou arrastar e retoma sozinho. Logos/banners
inteiros, sem corte (`object-fit: contain` sobre fundo branco). Sem giro
automático com `prefers-reduced-motion`.

## Gente que produz — páginas ricas e Fábio Rocha
Capas reais dos reels (Fábio/Cooperfan/Empório/Feira), título sem corte e
páginas de detalhe com fatos, fotos, vídeo, fontes e links. Página do Fábio
Rocha com cronograma Salvador → Barreiras até hoje: datas só verificadas
(2002 agro do Oeste, anos 2000 TV Oeste, 2006 Grand Prix, 2012 Barreiras,
2025 Band, 2026 Farm Show e nascimento da Agricultura da Gente) e lacunas
sinalizadas (início no rádio/universidade e fase em Salvador). Destaque
família/fé só com publicação pública dele, sem dados de menores.

## Banner acima, TV abaixo
Banner Manifesto antes da seção TV. Player no enquadramento real do stream
(856×480), sem poster genérico e sem tarjas: vídeo preenche o quadro.

## Painel do produtor — ticker, cotações e meteorologia
Banner fino fixo no topo com notícias da agricultura familiar e cotações
(arroba do boi, soja, milho, café, cacau, feijão, arroz, leite e dólar PTAX),
pausando ao passar o mouse ou focar. Na Início, o Painel do produtor reúne:
meteorologia simples por cidade ou GPS (chuva de hoje, chance e próximos
7 dias, via Open-Meteo, com atalho para avisos oficiais do INMET), cotações
com data e fonte e atalhos para MDA/editais e preços oficiais da CONAB.

Cotações agropecuárias ficam em `cotacoes.json`, atualizadas em dias úteis
pela automação `.github/workflows/cotacoes.yml`
(`scripts/atualizar-cotacoes.py`): só grava com valor, variação e data
válidos de todos os itens; se a fonte falhar, preserva a última cotação com
a data dela. Dólar PTAX é buscado ao vivo na API oficial do Banco Central.
Indicadores CEPEA/ESALQ são CC BY-NC: uso comercial exige autorização do
CEPEA — confirmar antes de monetizar o portal.

## Enquadramento notebook 1366×768
Layout compacto para notebook: topo e hero cabendo na primeira tela sem
corte, seções com menos respiro, cards de notícias mais baixos, banner
limitado em largura/altura e TV menor, mantendo o enquadramento geral.

## Ticker reposicionado, data no topo e página personalizada (prévia)
O ticker de notícias/cotações saiu do topo fixo: agora é uma faixa larga
automática (sem barra de rolagem manual) logo abaixo da faixa de destaques
e antes do Painel do produtor, também presente na página personalizada.
A barra superior ganhou a data do dia no espaço entre a rádio e o menu, o
hero foi compactado/centralizado para reduzir o vazio no notebook e entrou
o botão **Entrar / Cadastrar**.

`#/entrar` é somente estética demonstrativa, sem backend e sem senha real:
nome, perfil, cidade/UF, região, culturas e interesses ficam salvos apenas
no `localStorage` do navegador. `#/minha-pagina` mostra saudação, chips de
interesse, notícias priorizadas por região/culturas/temas, clima da cidade,
cotações e atalhos. Login seguro e cadastro real dependem de backend futuro.

## Vagas de emprego da região (prévia estética)
Na página personalizada, seção “Vagas perto de [cidade]” com filtros por
área (campo, agroindústria, comércio, temporárias) e cartões de exemplo
claramente marcados como prévia. Fonte real futura: SINE / Portal Emprega
Brasil, sempre atualizada e filtrada pela cidade/região do perfil; por ora
o botão leva ao portal oficial e nenhuma vaga de exemplo é apresentada como
aberta.

## Rodapé diferenciado e redes sociais
Rodapé em verde-sálvia suave, diferenciado do restante da página sem cor
forte, com botões das redes sociais oficiais configuradas: Instagram,
Facebook e WhatsApp. O botão de YouTube só aparece se uma URL oficial for
configurada no painel — nenhuma foi confirmada até 17/12/2026.

## Pitadas de mostarda
Detalhes sutis em mostarda (`#c2941f`) para diferenciar sem poluir: filete
antes dos rótulos de seção, destaque suave sob os itálicos dos títulos,
base dos botões primários e do item ativo do menu, linha superior da faixa
de destaques e do rodapé, etiquetas, linha dos cards e o ticker (rótulo,
separadores e destaques). Verde e areia seguem dominantes.

## Menu suspenso do smartphone
Barra flutuante inferior estilo Instagram, adaptada em CSS próprio (sem
Tailwind/CDN e sem avatar externo): Início, Notícias, Rádio/TV, Histórias e
Perfil/Entrar, em verde/areia com detalhe mostarda, respeitando a safe-area
do aparelho. O item ativo vem da rota atual; com perfil local salvo, o botão
Perfil mostra as iniciais da pessoa. Só aparece em telas de até 760px, onde
substitui o botão Menu do topo.
No smartphone a barra superior não é fixa (rola com a página); só o menu
inferior fica fixo.

## Mostarda reforçada
A pedido do Jordão (17/12/2026, "coloque mais mostarda, quase não tem"), a
tonalidade mostarda ficou visível e elegante sem poluir: botões principais,
Entrar/Cadastrar, play da rádio e item ativo do menu suspenso do smartphone em
mostarda com texto escuro; filetes de seção, destaques dos títulos, linha da
barra superior, faixa de destaques e rodapé em mostarda; ticker com rótulo
mostarda e destaques dourados; cards com base mostarda na imagem, etiquetas em
fundo mostarda claro e topo mostarda nos cards do painel/vagas/fatos. Verde e
areia seguem dominantes; layout inalterado.

## Feed Agro Agenda em visual de rede social
Referência avaliada: Mbouziani/Instagram_CloneUI-Flutter (Flutter, telas
Home/Search/Reels/Likes/Account e widgets de story/post). O repositório não
tem arquivo de licença, então nenhum código ou asset foi copiado; só o
conceito visual genérico foi recriado em CSS/SVG próprios: barra superior,
stories dos 6 passos com anel verde/mostarda, publicação oficial incorporada,
legenda e navegação inferior com atalhos reais.
