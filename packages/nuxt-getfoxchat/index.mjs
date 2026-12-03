import { WIDGET_URL, checkSiteId } from './shared.mjs';

// A Nuxt module is a function of (options, nuxt) with `meta`; this form needs no build step and no @nuxt/kit import.
export function setup(options, nuxt) {
  const siteId = checkSiteId(options.siteId);
  const app = (nuxt.options.app ||= {});
  const head = (app.head ||= {});
  const script = (head.script ||= []);
  if (!script.some((s) => s && s['data-site-id'] === siteId)) {
    script.push({ src: WIDGET_URL, 'data-site-id': siteId, defer: true, tagPosition: 'bodyClose' });
  }
}
const module = (inline, nuxt) => setup({ ...(nuxt.options.getfoxchat || {}), ...(inline || {}) }, nuxt);
module.getOptions = (inline, nuxt) => ({ ...(nuxt.options.getfoxchat || {}), ...(inline || {}) });
module.getMeta = () => ({ name: 'nuxt-getfoxchat', configKey: 'getfoxchat', compatibility: { nuxt: '>=3.0.0' } });
export default module;
