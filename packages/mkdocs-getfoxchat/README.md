# mkdocs-getfoxchat

MkDocs plugin that adds the [GetFoxChat](https://getfoxchat.com/?ref=pypi-mkdocs) AI chat to every page of your docs. You need a GetFoxChat site ID (it looks like `123e4567-e89b-12d3-a456-426614174000`); find it in your GetFoxChat dashboard.

## Use

```
pip install mkdocs-getfoxchat
```

```yaml
# mkdocs.yml
plugins:
  - search
  - getfoxchat:
      site_id: YOUR_SITE_ID
```

The chat loads from `https://getfoxchat.com/widget.js`, once per page, with `defer`. Without a valid site ID the build stops, so you cannot publish docs without the chat by mistake. The 404 page is not passed through page hooks by MkDocs, so it has no chat.

Step by step guide: https://getfoxchat.com/install/mkdocs?ref=pypi-mkdocs

## Test

```
python -m unittest discover -s tests
```

Licence: MIT.
