# docusaurus-plugin-getfoxchat

Docusaurus plugin that adds the GetFoxChat AI chat to every page of your docs.

Add the [GetFoxChat](https://getfoxchat.com/?ref=npm-docusaurus) chat to every page of your site. You need a GetFoxChat site ID (it looks like `123e4567-e89b-12d3-a456-426614174000`); find it in your GetFoxChat dashboard.

## Use

```js
// docusaurus.config.js
export default {
  plugins: [['docusaurus-plugin-getfoxchat', { siteId: 'YOUR_SITE_ID' }]],
};
```

The chat loads from `https://getfoxchat.com/widget.js`, once per page, with `defer`. Without a site ID the package refuses to build, so you cannot ship a page without the chat by mistake.

Step by step guide: https://getfoxchat.com/install/docusaurus?ref=npm-docusaurus

## Test

```
npm test
```

The test renders the tag once and checks that a missing or wrong site ID is refused.

Licence: MIT.
