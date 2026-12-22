#!/usr/bin/env python3
"""Compile the project's simple, singular gettext PO catalogs into reproducible MO files.
No external packages required. Regional Spanish locales share the reviewed Spanish catalog.
"""
import ast
import gettext
import re
import struct
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
LANG = ROOT / "languages"
ALIASES = ("es_CL", "es_MX", "es_AR", "es_CO", "es_PE", "es_VE", "es_UY", "es_CR", "es_GT",
           "es_EC", "es_DO", "es_PR", "es_HN", "es_SV", "es_BO", "es_NI", "es_PY", "es_PA", "es_CU")
def parse(path):
    messages = {}
    key = value = None
    mode = None
    for line in path.read_text(encoding="utf-8").splitlines() + [""]:
        if line.startswith("msgid "):
            if key is not None:
                messages[key] = value
            key = ast.literal_eval(line[6:])
            value = ""
            mode = "id"
        elif line.startswith("msgstr "):
            value = ast.literal_eval(line[7:])
            mode = "str"
        elif line.startswith('"'):
            if mode == "id":
                key += ast.literal_eval(line)
            elif mode == "str":
                value += ast.literal_eval(line)
    if key is not None:
        messages[key] = value
    return messages

def compile_mo(messages):
    items = sorted((k.encode("utf-8"), v.encode("utf-8")) for k, v in messages.items())
    n = len(items)
    originals = b"".join(k + b"\0" for k, _ in items)
    translations = b"".join(v + b"\0" for _, v in items)
    key_start = 28 + 16 * n
    value_start = key_start + len(originals)
    keys, values = [], []
    for key, val in items:
        keys.extend((len(key), key_start))
        values.extend((len(val), value_start))
        key_start += len(key) + 1
        value_start += len(val) + 1
    return struct.pack("<7I", 0x950412DE, 0, n, 28, 28 + 8 * n, 0, 0) + struct.pack(
        "<" + "I" * (4 * n), *(keys + values)) + originals + translations

def main():
    source = (ROOT / "image-popup.php").read_text()
    for directory in ("includes", "templates"):
        source += "\n".join(p.read_text() for p in (ROOT / directory).glob("*.php"))
    expected = set(re.findall(r"(?:__|esc_html_e|esc_attr_e)\(\s*'([^']+)',\s*'image-popup'", source))
    expected.add(re.search(r"\* Description: (.+)", source).group(1))
    template = parse(LANG / "image-popup.pot")
    assert set(template) - {""} == expected, "POT does not match code"
    for locale in ("es_ES", "pt_BR", "pt_PT"):
        messages = parse(LANG / f"image-popup-{locale}.po")
        assert set(messages) - {""} == expected and all(messages.values()), f"Incomplete {locale}"
        compiled = compile_mo(messages)
        names = (locale,) + (ALIASES if locale == "es_ES" else ())
        for name in names:
            path = LANG / f"image-popup-{name}.mo"
            path.write_bytes(compiled)
            with path.open("rb") as stream:
                catalog = gettext.GNUTranslations(stream)
                assert all(catalog.gettext(k) == messages[k] for k in expected), f"MO mismatch {name}"
        print(f"PASS {locale}: {len(expected)} messages, {len(names)} locale files")
if __name__ == "__main__":
    main()
