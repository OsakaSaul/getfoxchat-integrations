import sys
import types
import unittest

# The test runs without MkDocs installed: a stand-in with the two names the plugin imports.
if "mkdocs" not in sys.modules:
    mk = types.ModuleType("mkdocs")
    cfg = types.ModuleType("mkdocs.config")
    opts = types.ModuleType("mkdocs.config.config_options")
    opts.Type = lambda *a, **k: ("Type", a, k)
    plugins = types.ModuleType("mkdocs.plugins")

    class BasePlugin:
        def __init__(self):
            self.config = {}

    plugins.BasePlugin = BasePlugin
    sys.modules.update({"mkdocs": mk, "mkdocs.config": cfg, "mkdocs.config.config_options": opts, "mkdocs.plugins": plugins})
    cfg.config_options = opts

from mkdocs_getfoxchat.plugin import GetFoxChatPlugin, add_tag, check_site_id  # noqa: E402

ID = "123e4567-e89b-12d3-a456-426614174000"


class T(unittest.TestCase):
    def test_tag_once_before_closing_body(self):
        out = add_tag("<html><body><p>hi</p></body></html>", ID)
        self.assertEqual(out, '<html><body><p>hi</p><script src="https://getfoxchat.com/widget.js" data-site-id="%s" defer></script></body></html>' % ID)
        self.assertEqual(add_tag(out, ID), out)

    def test_plugin_hooks(self):
        p = GetFoxChatPlugin()
        p.config = {"site_id": ID}
        p.on_config({})
        self.assertIn(ID, p.on_post_page("<body></body>", None, {}))

    def test_refuses_missing_or_wrong_id(self):
        for bad in ("", "abc", None, ID + '"><script>'):
            with self.assertRaises(ValueError):
                check_site_id(bad)


if __name__ == "__main__":
    unittest.main()
