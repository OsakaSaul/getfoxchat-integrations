import test from 'node:test'; import assert from 'node:assert/strict';
import plugin from '../index.mjs';
const ID = '123e4567-e89b-12d3-a456-426614174000';
function run(content, outputPath = 'a/index.html') {
  let fn; plugin({ addTransform: (_n, f) => (fn = f) }, { siteId: ID });
  return fn.call({ page: { outputPath } }, content, outputPath);
}
test('adds the tag once, just before the closing body tag', () => {
  const out = run('<html><body><p>hi</p></body></html>');
  assert.equal(out, `<html><body><p>hi</p><script src="https://getfoxchat.com/widget.js" data-site-id="${ID}" defer></script></body></html>`);
  assert.equal(run(out), out);
});
test('leaves non-HTML output alone', () => { assert.equal(run('</body>', 'feed.xml'), '</body>'); });
test('refuses a missing or wrong site ID', () => {
  assert.throws(() => plugin({ addTransform() {} }, {}), /siteId/); assert.throws(() => plugin({ addTransform() {} }, { siteId: 'x' }), /siteId/);
});
