import test from 'node:test'; import assert from 'node:assert/strict';
import mod, { setup } from '../index.mjs';
const ID = '123e4567-e89b-12d3-a456-426614174000';
test('adds one script at the end of the body, once', () => {
  const nuxt = { options: {} };
  setup({ siteId: ID }, nuxt); setup({ siteId: ID }, nuxt);
  const s = nuxt.options.app.head.script;
  assert.equal(s.length, 1); assert.equal(s[0].src, 'https://getfoxchat.com/widget.js'); assert.equal(s[0]['data-site-id'], ID); assert.equal(s[0].tagPosition, 'bodyClose');
});
test('reads the getfoxchat key of nuxt.config', async () => {
  const nuxt = { options: { getfoxchat: { siteId: ID } } };
  await mod(undefined, nuxt);
  assert.equal(nuxt.options.app.head.script.length, 1);
});
test('refuses a missing or wrong site ID', () => {
  assert.throws(() => setup({}, { options: {} }), /siteId/); assert.throws(() => setup({ siteId: 'x' }, { options: {} }), /siteId/);
});
