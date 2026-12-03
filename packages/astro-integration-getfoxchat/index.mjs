import { WIDGET_URL, checkSiteId } from './shared.mjs';

export default function getfoxchat(options = {}) {
  const siteId = checkSiteId(options.siteId);
  return {
    name: 'astro-integration-getfoxchat',
    hooks: {
      'astro:config:setup': ({ injectScript }) => {
        // page: runs on every page, in the page's own script, so the tag is added once per page load.
        injectScript('page', `if(!document.querySelector('script[data-getfoxchat]')){var s=document.createElement('script');s.src=${JSON.stringify(WIDGET_URL)};s.defer=true;s.setAttribute('data-site-id',${JSON.stringify(siteId)});s.setAttribute('data-getfoxchat','1');document.body.appendChild(s);}`);
      },
    },
  };
}
