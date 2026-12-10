# GetFoxChat integrations

Small, MIT-licensed modules that add the [GetFoxChat](https://getfoxchat.com/?ref=integrations) chat to a site. Each one prints the chat script with the site ID you save, and nothing else. Get a site ID from your GetFoxChat dashboard.

## AI site builders (`ai-site-builders/`)

Copy-paste prompts that make Lovable, Bolt, v0 and Replit Agent add the chat to the app they built: [ai-site-builders](./ai-site-builders). A test checks each prompt holds the exact script line and nothing else; they have not been run inside the builders yet.

## Self-hosted shops and CMS (`cms/`)

| Folder | For | Install |
|---|---|---|
| cms/drupal/getfoxchat | Drupal 10 and 11 | Put it in modules/custom, enable it, then Configuration, Web services, GetFoxChat. Guide: https://getfoxchat.com/install/drupal?ref=integrations |
| cms/prestashop/getfoxchat | PrestaShop 8 | Zip the folder, upload under Modules, install, Configure. Guide: https://getfoxchat.com/install/prestashop?ref=integrations |
| cms/opencart/getfoxchat | OpenCart 4 | Zip as getfoxchat.ocmod.zip, upload in Extensions, Installer, install the module, set the site ID. |
| cms/magento2/getfoxchat | Magento 2 | Copy to app/code/GetFoxChat/Chat, `bin/magento module:enable GetFoxChat_Chat`, `setup:upgrade`, then Stores, Configuration, GetFoxChat. Guide: https://getfoxchat.com/install/magento?ref=integrations |

## Site generators and docs (`packages/`)

| Package | For | Install |
|---|---|---|
| packages/astro-integration-getfoxchat | Astro | `npm i astro-integration-getfoxchat` |
| packages/docusaurus-plugin-getfoxchat | Docusaurus | `npm i docusaurus-plugin-getfoxchat` |
| packages/nuxt-getfoxchat | Nuxt | `npm i nuxt-getfoxchat` |
| packages/eleventy-plugin-getfoxchat | Eleventy | `npm i eleventy-plugin-getfoxchat` |
| packages/mkdocs-getfoxchat | MkDocs | `pip install mkdocs-getfoxchat` (once on PyPI) |

The npm packages are published separately; until they appear on npm, use the folder. The chat appears on public pages only; leaving the site ID empty turns it off.

## What is tested

`php -l` on every PHP file and three scripts (`tests/prestashop_hook_test.php`, `tests/opencart_event_test.php`, `tests/drupal_hook_test.php`) that run the PrestaShop hook, the OpenCart footer event and the Drupal hook against stand-in classes. Each npm package has its own unit tests (`npm test` inside the folder). The MkDocs plugin has its own (`python -m unittest discover -s tests` inside the folder) and was run once in a real `mkdocs build` (MkDocs 1.6, 2026-12-10): the chat line lands once on each page; the 404 page is not passed through page hooks, so it has no chat. None of the CMS modules has been installed into Drupal, PrestaShop, OpenCart or Magento, and the npm packages have not been run inside a real Astro, Docusaurus, Nuxt or Eleventy site.

Licence: MIT.

---

Part of the Fox family, made by one developer: [FoxAPIs](https://foxapis.com), [FoxPlug](https://foxplug.com/?utm_source=github&utm_medium=readme&utm_campaign=getfoxchat-integrations), [GetFoxChat](https://getfoxchat.com/?utm_source=github&utm_medium=readme&utm_campaign=getfoxchat-integrations) and [MentionFox](https://mentionfox.com/?utm_source=github&utm_medium=readme&utm_campaign=getfoxchat-integrations). Every product is listed at https://github.com/OsakaSaul/OsakaSaul .
