import { WIDGET_URL, checkSiteId } from './shared.mjs';

export default function getfoxchat(eleventyConfig, options = {}) {
  const siteId = checkSiteId(options.siteId);
  const tag = `<script src="${WIDGET_URL}" data-site-id="${siteId}" defer></script>`;
  eleventyConfig.addTransform('getfoxchat', function (content) {
    const out = this && (this.page?.outputPath || this.outputPath);
    if (typeof content !== 'string' || (typeof out === 'string' && !out.endsWith('.html'))) return content;
    if (content.includes('data-site-id="' + siteId + '"')) return content;
    const i = content.toLowerCase().lastIndexOf('</body>');
    return i < 0 ? content : content.slice(0, i) + tag + content.slice(i);
  });
}
