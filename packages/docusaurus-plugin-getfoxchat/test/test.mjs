import test from 'node:test'; import assert from 'node:assert/strict';
import plugin from '../index.mjs';
const ID = '123e4567-e89b-12d3-a456-426614174000';
test('adds one script after the body', () => {
  const tags = plugin({}, { siteId: ID }).injectHtmlTags().postBodyTags;
  assert.equal(tags.length, 1); assert.equal(tags[0].tagName, 'script');
  assert.equal(tags[0].attributes.src, 'https://getfoxchat.com/widget.js'); assert.equal(tags[0].attributes['data-site-id'], ID);
});
test('refuses a missing or wrong site ID', () => {
  assert.throws(() => plugin({}, {}), /siteId/); assert.throws(() => plugin({}, { siteId: 'nope' }), /siteId/);
});
