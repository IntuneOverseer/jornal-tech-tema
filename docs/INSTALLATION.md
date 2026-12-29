# Installation guide

**Before:** take a full backup (files and database), use a staging copy if you can, and note the current theme name.

1. Download [`jornal-tech-v1.0.0.zip`](../dist/jornal-tech-v1.0.0.zip?raw=true). Do not unzip it.
2. In WordPress: **Appearance → Themes → Add Theme → Upload Theme → Install Now**.
3. Use **Live Preview** first, then **Activate & Publish**.
4. Logo and site name: **Customize → Site Identity**. Colors and default theme: **Customize → Jornal Tech**. Menu: **Appearance → Menus** (location *Menu principal*). Extra blocks: **Appearance → Widgets**.
5. Give every post a featured image.

**Roll back:** Appearance → Themes → activate the previous theme. Posts are not deleted; check menus and widgets.

**Coming from Newsmag or another tagDiv theme:** content built with tagDiv Composer may show raw `[td_block...]` codes, and ads or scripts set in the theme panel stop showing. Common plugins should keep working but were not tested.
