# astro-integration-getfoxchat

Astro integration that adds the GetFoxChat AI chat to every page.

Add the [GetFoxChat](https://getfoxchat.com/?ref=npm-astro) chat to every page of your site. You need a GetFoxChat site ID (it looks like `123e4567-e89b-12d3-a456-426614174000`); find it in your GetFoxChat dashboard.

## Use

```js
// astro.config.mjs
import getfoxchat from 'astro-integration-getfoxchat';

export default {
  integrations: [getfoxchat({ siteId: 'YOUR_SITE_ID' })],
};
```

The chat loads from `https://getfoxchat.com/widget.js`, once per page, with `defer`. Without a site ID the package refuses to build, so you cannot ship a page without the chat by mistake.

Step by step guide: https://getfoxchat.com/install/astro?ref=npm-astro

## Test

```
npm test
```

The test renders the tag once and checks that a missing or wrong site ID is refused.

Licence: MIT.
