#!/usr/bin/env python3
"""Rebuild the self-hosted web fonts used by the three lab sites.

    pip install fonttools brotli
    python3 lab/tools/build_fonts.py <dir-with-source-ttfs>

Sources (all SIL OFL, from github.com/google/fonts, folder ofl/):
    saira/Saira[wdth,wght].ttf
    sharetechmono/ShareTechMono-Regular.ttf
    notosanstc/NotoSansTC[wght].ttf

The lab networks have no route to a font CDN, so everything is served
locally. Noto Sans TC is cut down to the characters the zh content really
uses; run this again after editing zh content, otherwise new characters fall
back to whatever CJK font the player's machine has.
"""
import io
import pathlib
import sys

from fontTools import subset
from fontTools.ttLib import TTFont
from fontTools.varLib import instancer

LAB = pathlib.Path(__file__).resolve().parents[1]
OUT = [LAB / "frontier/app/portal/assets/ui", LAB / "archive/app/admin/assets"]
TEXT = ["frontier/app/portal/content_zh.php", "frontier/app/portal/index.php",
        "frontier/app/portal/notes-zh/*.txt", "frontier/app/webmail/*.py",
        "archive/app/admin/*.py"]
LATIN = set(range(0x20, 0x7F)) | set(range(0xA0, 0x180)) | set(range(0x2010, 0x2040)) | {0x2190, 0x2192, 0x25C6, 0x25C7}


def pin(path, axes):
    """Limit the variable axes; round-trip through bytes so every table is
    fully compiled before the subsetter walks it."""
    buf = io.BytesIO()
    instancer.instantiateVariableFont(TTFont(path), axes).save(buf)
    buf.seek(0)
    return TTFont(buf)


def build(font, codepoints, name):
    opts = subset.Options(flavor="woff2", layout_features=["*"])
    s = subset.Subsetter(opts)
    s.populate(unicodes=codepoints)
    s.subset(font)
    for d in OUT:
        subset.save_font(font, d / name, opts)
        print(d / name, (d / name).stat().st_size)


src = pathlib.Path(sys.argv[1])
saira = pin(src / "Saira[wdth,wght].ttf", {"wdth": 100, "wght": (300, 700)})
build(saira, LATIN, "saira.woff2")
build(TTFont(src / "ShareTechMono-Regular.ttf"), LATIN, "share-tech-mono.woff2")
used = {ord(c) for g in TEXT for f in LAB.glob(g) for c in f.read_text("utf-8")}
cjk = {c for c in used if c >= 0x2E80} | set(range(0x3000, 0x3020)) | set(range(0xFF01, 0xFF5F))
noto = pin(src / "NotoSansTC[wght].ttf", {"wght": (400, 700)})
build(noto, cjk, "noto-sans-tc.woff2")
