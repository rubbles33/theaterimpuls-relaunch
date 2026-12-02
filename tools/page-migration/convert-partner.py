"""One-off conversion of the public Partner page from WPBakery to core blocks."""

import html
import json
import re
from pathlib import Path
from urllib.parse import quote, unquote

BASE = Path(__file__).parent
source = json.loads((BASE / "partner-source.json").read_text(encoding="utf-8-sig"))
media = json.loads((BASE / "partner-attachment-map.json").read_text(encoding="utf-8-sig"))
content = source["post_content"]

token_pattern = re.compile(r"\[(/?)(vc_row_inner|vc_column_inner|vc_row|vc_column|vc_custom_heading|vc_column_text|us_separator|us_image)([^\]]*)\]")
attr_pattern = re.compile(r'([\w-]+)="([^"]*)"')
root = {"tag": "root", "attrs": {}, "children": []}
stack = [root]
pos = 0
for match in token_pattern.finditer(content):
    if match.start() > pos:
        stack[-1]["children"].append(content[pos:match.start()])
    close, tag, raw = match.groups()
    if close:
        assert stack[-1]["tag"] == tag, (stack[-1]["tag"], tag)
        stack.pop()
    else:
        node = {"tag": tag, "attrs": dict(attr_pattern.findall(raw)), "children": []}
        stack[-1]["children"].append(node)
        if tag not in {"vc_custom_heading", "us_separator", "us_image"}:
            stack.append(node)
    pos = match.end()
assert len(stack) == 1, [x["tag"] for x in stack]
if pos < len(content):
    root["children"].append(content[pos:])


def block(name, body, attrs=None):
    options = " " + json.dumps(attrs, ensure_ascii=False, separators=(",", ":")) if attrs else ""
    return f"<!-- wp:{name}{options} -->\n{body}\n<!-- /wp:{name} -->"


def text_html(raw):
    raw = raw.replace("\r", "").strip()
    if not raw:
        return ""
    # WPBakery's vc_column_text applies wpautop to unwrapped text.
    parts = re.split(r"\n\s*\n", raw)
    rendered = []
    for part in parts:
        part = part.strip()
        if not part:
            continue
        if re.match(r"^<(?:p|ul|ol|div|h[1-6]|figure|blockquote|table)\b", part, re.I):
            rendered.append(part)
        else:
            rendered.append("<p>" + part.replace("\n", "<br>\n") + "</p>")
    return "\n".join(rendered)


def image_link(value):
    decoded = unquote(value)
    if decoded.startswith("{"):
        return json.loads(decoded).get("url", "")
    if decoded.startswith("url:"):
        return decoded[4:].split("|", 1)[0]
    return ""


def render(node):
    if isinstance(node, str):
        return block("html", text_html(node)) if node.strip() else ""
    tag, attrs = node["tag"], node["attrs"]
    children = [render(child) for child in node["children"]]
    body = "\n".join(item for item in children if item)
    if tag == "root":
        return body
    if tag in {"vc_row", "vc_column"}:
        options = {"anchor": attrs["el_id"]} if attrs.get("el_id") else None
        identifier = f' id="{html.escape(attrs["el_id"], quote=True)}"' if options else ""
        return block("group", f"<div class=\"wp-block-group\"{identifier}>\n{body}\n</div>", options)
    if tag == "vc_row_inner":
        return block("columns", f'<div class="wp-block-columns">\n{body}\n</div>')
    if tag == "vc_column_inner":
        width = attrs.get("width", "")
        percent = {"1/2": "50%", "1/4": "25%", "3/4": "75%", "1/3": "33.33%", "2/3": "66.67%"}.get(width)
        options = {"width": percent} if percent else None
        style = f' style="flex-basis:{percent}"' if percent else ""
        return block("column", f'<div class="wp-block-column"{style}>\n{body}\n</div>', options)
    if tag == "vc_custom_heading":
        title = html.escape(attrs["text"])
        level_match = re.search(r"tag:(h[1-6])", attrs.get("font_container", ""))
        level = int(level_match.group(1)[1]) if level_match else 2
        return block("heading", f"<h{level} class=\"wp-block-heading\">{title}</h{level}>", {"level": level} if level != 2 else None)
    if tag == "vc_column_text":
        raw = "".join(x for x in node["children"] if isinstance(x, str))
        return block("html", text_html(raw)) if raw.strip() else ""
    if tag == "us_image":
        identifier = attrs["image"]
        assert identifier in media, f"Missing migrated attachment {identifier}"
        path = media[identifier]["relative_file"]
        url = "https://stage.theaterimpuls.de/wp-content/uploads/" + "/".join(quote(part) for part in path.split("/"))
        img = f'<img src="{html.escape(url, quote=True)}" alt="" class="wp-image-{identifier}"/>'
        target = image_link(attrs.get("link", ""))
        if target:
            assert target.startswith(("http://", "https://")), target
            img = f'<a href="{html.escape(target, quote=True)}" target="_blank" rel="noopener noreferrer">{img}</a>'
        return block("image", f'<figure class="wp-block-image">{img}</figure>', {"id": int(identifier)})
    if tag == "us_separator":
        return ""  # Layout spacing from Impreza is intentionally replaced by theme defaults.
    raise ValueError(tag)


result = render(root)
assert "[vc_" not in result and "[us_" not in result
assert result.count("<!-- wp:image") == content.count("[us_image")
(BASE / "partner-blocks.html").write_text(result, encoding="utf-8")
print(json.dumps({"source_chars": len(content), "block_chars": len(result), "images": result.count("<!-- wp:image"), "headings": result.count("<!-- wp:heading"), "sections": result.count("<!-- wp:group")}, ensure_ascii=False))
