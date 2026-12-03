// Shared by every GetFoxChat package: the one rule for a site ID and the one tag.
const SITE_ID = /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i;
export const WIDGET_URL = 'https://getfoxchat.com/widget.js';
export function checkSiteId(siteId) {
  if (typeof siteId !== 'string' || !SITE_ID.test(siteId.trim())) {
    throw new Error('GetFoxChat: siteId must be the site ID from your GetFoxChat dashboard (it looks like 123e4567-e89b-12d3-a456-426614174000).');
  }
  return siteId.trim().toLowerCase();
}
