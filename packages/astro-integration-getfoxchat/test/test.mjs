import test from 'node:test'; import assert from 'node:assert/strict';
import getfoxchat from '../index.mjs';
const ID = '123e4567-e89b-12d3-a456-426614174000';
test('adds one script to every page', () => {
  const calls = [];
  getfoxchat({ siteId: ID }).hooks['astro:config:setup']({ injectScript: (stage, code) => calls.push({ stage, code }) });
  assert.equal(calls.length, 1); assert.equal(calls[0].stage, 'page');
  assert.ok(calls[0].code.includes('https://getfoxchat.com/widget.js')); assert.ok(calls[0].code.includes(ID));
});
test('refuses a missing or wrong site ID', () => {
  assert.throws(() => getfoxchat(), /siteId/); assert.throws(() => getfoxchat({ siteId: 'abc' }), /siteId/);
  assert.throws(() => getfoxchat({ siteId: `${ID}"><script>` }), /siteId/);
});
