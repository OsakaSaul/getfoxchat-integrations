import test from "node:test";
import assert from "node:assert/strict";
import fs from "node:fs";

const prompts = JSON.parse(fs.readFileSync(new URL("../prompts.json", import.meta.url), "utf8"));
const readme = fs.readFileSync(new URL("../README.md", import.meta.url), "utf8");
const SNIP = '<script src="https://getfoxchat.com/widget.js" data-site-id="YOUR_SITE_ID" defer></script>';

test("four builders, each with a prompt and a tagged guide link", () => {
  assert.deepEqual(Object.keys(prompts).sort(), ["bolt", "lovable", "replit", "v0"]);
  for (const [k, v] of Object.entries(prompts)) {
    assert.match(v.install_guide, /^https:\/\/getfoxchat\.com\/install\/(react|nextjs|custom)\?utm_source=github&utm_medium=prompt-pack&utm_campaign=ai-builders-/, k);
    assert.ok(v.install_guide.endsWith(k), k);
  }
});
test("every prompt carries the exact script address and the site ID placeholder, and tells the builder to change nothing else", () => {
  for (const [k, v] of Object.entries(prompts)) {
    assert.ok(v.prompt.includes("https://getfoxchat.com/widget.js"), k);
    assert.ok(v.prompt.includes("YOUR_SITE_ID"), k);
    assert.match(v.prompt, /Do not change anything else|do not add a package/i, k);
    if (k !== "v0") assert.ok(v.prompt.includes(SNIP), k);
    else assert.match(v.prompt, /next\/script/);
  }
});
test("the product name is always written in full, no prices and no model or data-source names", () => {
  const all = JSON.stringify(prompts) + readme;
  assert.doesNotMatch(all, /(?<!Get)FoxChat/);
  assert.doesNotMatch(all, /\$\s?\d/);
  assert.doesNotMatch(all, /\b(GPT|Claude|Gemini|DeepSeek|Sonnet|SEC)\b/);
});
test("the README holds every prompt verbatim and says what has not been run", () => {
  for (const v of Object.values(prompts)) assert.ok(readme.includes(v.prompt));
  assert.match(readme, /Not yet run inside the builders/);
});
