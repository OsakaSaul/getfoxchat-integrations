# GetFoxChat for AI site builders

A copy-paste prompt for each AI site builder that adds the GetFoxChat chat widget to the app it made. The widget answers visitors from your own pages, points at the real button, and hands over to a person when it cannot.

Get your site ID first: try GetFoxChat on your own site with no account at https://getfoxchat.com/?utm_source=github&utm_medium=prompt-pack&utm_campaign=ai-builders , then copy the site ID from the install step. Plans are on the pricing page; nothing is typed here.

After the builder changes the project, open the live preview and check that the chat button is on every page you care about. These prompts have not been run inside each builder (see the end).

## Lovable

Lovable builds a React app with Vite, so the page that loads for every route is index.html at the project root.

Paste this into the builder's chat:

```text
Add the GetFoxChat chat widget to this site so it appears on every page.

1. Open index.html in the project root.
2. Paste this exact line on its own line just above the closing </body> tag:
   <script src="https://getfoxchat.com/widget.js" data-site-id="YOUR_SITE_ID" defer></script>
3. Keep the defer attribute and leave the src address exactly as written.
4. Do not change anything else and do not add a package.
Replace YOUR_SITE_ID with: [paste your GetFoxChat site ID here]
```

Guide with screenshots-free steps and what to check: https://getfoxchat.com/install/react?utm_source=github&utm_medium=prompt-pack&utm_campaign=ai-builders-lovable

## Bolt

Bolt builds Vite and React projects by default; the page that loads for every route is index.html at the project root.

Paste this into the builder's chat:

```text
Add the GetFoxChat chat widget to this site so it appears on every page.

1. Open index.html in the project root.
2. Paste this exact line on its own line just above the closing </body> tag:
   <script src="https://getfoxchat.com/widget.js" data-site-id="YOUR_SITE_ID" defer></script>
3. Keep the defer attribute and leave the src address exactly as written.
4. Do not change anything else and do not add a package.
Replace YOUR_SITE_ID with: [paste your GetFoxChat site ID here]
```

Guide with screenshots-free steps and what to check: https://getfoxchat.com/install/react?utm_source=github&utm_medium=prompt-pack&utm_campaign=ai-builders-bolt

## v0

v0 builds Next.js apps; the layout that wraps every route is app/layout.tsx.

Paste this into the builder's chat:

```text
Add the GetFoxChat chat widget to this app so it appears on every page.

1. Open app/layout.tsx (the root layout).
2. Add `import Script from 'next/script'` at the top.
3. Inside the returned <html> element, after {children}, add:
   <Script src="https://getfoxchat.com/widget.js" data-site-id="YOUR_SITE_ID" strategy="afterInteractive" />
4. Do not change anything else, do not add a package, and do not rewrite the script address.
Replace YOUR_SITE_ID with: [paste your GetFoxChat site ID here]
```

Guide with screenshots-free steps and what to check: https://getfoxchat.com/install/nextjs?utm_source=github&utm_medium=prompt-pack&utm_campaign=ai-builders-v0

## Replit Agent

Replit Agent builds many kinds of project; for a plain HTML or Vite site the shared page is index.html.

Paste this into the builder's chat:

```text
Add the GetFoxChat chat widget to this site so it appears on every page.

1. Open index.html in the project root.
2. Paste this exact line on its own line just above the closing </body> tag:
   <script src="https://getfoxchat.com/widget.js" data-site-id="YOUR_SITE_ID" defer></script>
3. Keep the defer attribute and leave the src address exactly as written.
4. Do not change anything else and do not add a package.
Replace YOUR_SITE_ID with: [paste your GetFoxChat site ID here]
```

Guide with screenshots-free steps and what to check: https://getfoxchat.com/install/custom?utm_source=github&utm_medium=prompt-pack&utm_campaign=ai-builders-replit

## If the chat button does not show
- Check that the line is in the file the builder actually serves (not a copy), and that the site ID has no brackets left in it.
- A builder that edits only components may skip the root file: tell it the file name.
- Remove it by deleting that line.

## Not yet run inside the builders
The prompts follow the same install steps as the GetFoxChat install guides, and a test here checks that each prompt holds the exact snippet and nothing else. They have not been run inside Lovable, Bolt, v0 or Replit (each needs a signed-in builder account). If a builder rewrites the script address or adds a package, open an issue.

MIT licence (see the repository's LICENSE).
