import { WIDGET_URL, checkSiteId } from './shared.mjs';

export default function pluginGetFoxChat(context, options = {}) {
  const siteId = checkSiteId(options.siteId);
  return {
    name: 'docusaurus-plugin-getfoxchat',
    injectHtmlTags() {
      return { postBodyTags: [{ tagName: 'script', attributes: { src: WIDGET_URL, 'data-site-id': siteId, defer: true } }] };
    },
  };
}
