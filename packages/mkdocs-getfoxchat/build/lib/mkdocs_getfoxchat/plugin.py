import re

from mkdocs.config import config_options
from mkdocs.plugins import BasePlugin

WIDGET_URL = "https://getfoxchat.com/widget.js"
_SITE_ID = re.compile(r"^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$", re.I)


def check_site_id(value):
    if not isinstance(value, str) or not _SITE_ID.match(value.strip()):
        raise ValueError(
            "GetFoxChat: site_id must be the site ID from your GetFoxChat dashboard "
            "(it looks like 123e4567-e89b-12d3-a456-426614174000)."
        )
    return value.strip().lower()


def add_tag(html, site_id):
    tag = '<script src="%s" data-site-id="%s" defer></script>' % (WIDGET_URL, site_id)
    if 'data-site-id="%s"' % site_id in html:
        return html
    i = html.lower().rfind("</body>")
    return html if i < 0 else html[:i] + tag + html[i:]


class GetFoxChatPlugin(BasePlugin):
    config_scheme = (("site_id", config_options.Type(str, default="")),)

    def on_config(self, config):
        self.site_id = check_site_id(self.config["site_id"])
        return config

    def on_post_page(self, output, page, config):
        return add_tag(output, self.site_id)
