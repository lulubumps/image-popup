# Image Popup para WordPress

[Español](../README.md) · [English](README.en.md) · **Português**

Plugin gratuito e leve, desenvolvido por [Lulubumps](https://github.com/lulubumps), para exibir avisos exclusivamente com imagens no WordPress.

## Recursos

| Recurso | Descrição |
| --- | --- |
| Biblioteca de mídia | Selecione ou envie imagens pelo WordPress. |
| Vários avisos | Crie, publique, edite e desative avisos individualmente. |
| Seleção de páginas | Escolha páginas publicadas específicas ou todo o site público. |
| Fechamento automático | De 1 a 300 segundos, a partir do carregamento da imagem. |
| Fechamento manual | Botão de fechar, clique no fundo ou tecla Esc. |
| Responsivo | Preserva a proporção da imagem em celulares e computadores. |
| Privacidade | Sem cookies próprios, rastreamento, CDN ou chamadas a serviços externos durante a execução. |

## Instalação

1. Baixe o [ZIP do código-fonte](https://github.com/lulubumps/image-popup/archive/refs/heads/main.zip).
2. No WordPress, acesse **Plugins → Adicionar plugin → Enviar plugin**.
3. Envie o ZIP, instale e ative **Image Popup**.
4. Abra **Avisos de imagem → Adicionar aviso** no painel.

Requisitos: WordPress 6.2+, PHP 7.4+, navegador moderno com suporte ao elemento HTML dialog e tema que implemente wp_footer. O suporte a JPEG, PNG, GIF, WebP e AVIF depende do servidor. SVG e arquivos que não sejam imagens são rejeitados.

## Configuração

| Campo | Descrição |
| --- | --- |
| Título | Identificação interna; não aparece para o visitante. |
| Imagem | Arquivo da biblioteca de mídia; inclua um texto alternativo descritivo. |
| Modo de fechamento | Automático e manual ou apenas manual. |
| Duração | Segundos; ignorada no modo manual. |
| Onde exibir | Páginas selecionadas ou todo o site público. |
| Publicação | Publicado = ativo; rascunho = desativado. |

Quando vários avisos correspondem à página, o publicado mais recentemente tem prioridade. Uma seleção vazia não exibe avisos. Cada novo carregamento de página elegível pode abrir o aviso novamente. Páginas privadas ou protegidas por senha, prévias, feeds e erros 404 são excluídos.

## Estrutura do repositório

- image-popup.php — inicialização e hooks.
- includes/ — modelo, administração e lógica pública.
- templates/ — marcação PHP com saída escapada.
- assets/ — CSS e JavaScript separados por contexto.
- tests/ — testes unitários sem dependências externas.
- docs/ — documentação técnica e traduções.
- .github/workflows/ — validação automatizada.

[Arquitetura](ARCHITECTURE.md) · [Segurança](../SECURITY.md) · [Plano de testes](TESTING.md) · [Histórico](../CHANGELOG.md)

## Atualização e solução de problemas

A versão 1.2 mantém o tipo de conteúdo e os metadados da 1.0, sem necessidade de migração. Faça backup e envie o ZIP atualizado mantendo a pasta original do plugin (inclusive image-popup-main se esse era o diretório do ZIP do GitHub).

Se um aviso não aparecer, verifique a publicação, a imagem, a seleção de páginas, a compatibilidade do tema e o cache. Limpe o cache após alterar avisos. Desativar ou desinstalar o plugin não exclui automaticamente os dados nem as imagens.

## Idiomas

O WordPress utiliza automaticamente o idioma do site ou do perfil do usuário. Inglês é o idioma de origem; incluem-se espanhol (Espanha, Chile e outras variantes latino-americanas), português do Brasil e de Portugal. O conteúdo das imagens não é traduzido. Edite os catálogos PO ou o modelo POT em [languages/](../languages/) e gere os arquivos MO com python3 scripts/build-translations.py.

## Desenvolvimento

Execute php -l image-popup.php, php tests/config-test.php, node --check assets/admin.js e node --test tests/popup.test.js. Os testes unitários usam simulações e não substituem testes reais de integração.

## Licença

GPL-2.0-or-later. © Lulubumps.
