# Guia de instalação (simples)

## Antes de começar
1. **Faça um backup completo** (arquivos e banco de dados), pelo painel da hospedagem ou por um plugin de backup.
2. Se puder, teste primeiro em uma **cópia do site** (staging).
3. Anote o nome do tema atual, para poder voltar.

## Instalar
1. Baixe [`jornal-tech-v1.0.0.zip`](../dist/jornal-tech-v1.0.0.zip?raw=true). **Não descompacte.**
2. No painel do WordPress: **Aparência → Temas → Adicionar tema → Enviar tema**.
3. Escolha o `.zip` e clique em **Instalar agora**.
4. Clique em **Visualização ao vivo**. Os visitantes ainda veem o tema antigo.
5. Gostou? **Ativar e publicar**.

## Deixar com a sua cara
| O que | Onde |
|---|---|
| Logo | Aparência → Personalizar → Identidade do site |
| Nome e frase do topo | Aparência → Personalizar → Identidade do site |
| Cores e tema inicial | Aparência → Personalizar → Jornal Tech |
| Menu | Aparência → Menus → marque **Menu principal** |
| Newsletter, anúncios | Aparência → Widgets (**Abaixo da matéria** ou **Rodapé**) |

Cada notícia precisa de uma **imagem destacada**. Sem ela, o cartão aparece em azul.

## Voltar ao tema antigo
**Aparência → Temas → (tema antigo) → Ativar.** As notícias não são apagadas. Confira os menus e widgets depois.

## Atenção para quem usa Newsmag ou outro tema da tagDiv
- Páginas e matérias montadas com o **tagDiv Composer** podem mostrar códigos como `[td_block...]` no meio do texto.
- Anúncios, newsletter e códigos (por exemplo, de estatísticas) configurados **no painel do tema** deixam de aparecer. Anote antes e recoloque por widget ou plugin.
- Plugins comuns (cookies, popup, Site Kit) devem continuar, mas **não foram testados** com este tema.

## Depois de ativar, confira
- [ ] Capa e uma matéria, no computador e no celular
- [ ] Modo leitura
- [ ] Busca e menu
- [ ] Aviso de cookies, popup e estatísticas
- [ ] Páginas como "Contato" e "Sobre"

## Montar o .zip a partir do código
Compacte a pasta `jornal-tech` (a pasta inteira). No PowerShell:

```powershell
Compress-Archive -Path .\jornal-tech -DestinationPath .\jornal-tech.zip
```
