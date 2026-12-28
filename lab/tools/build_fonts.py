#!/usr/bin/env python3
"""Rebuild the self-hosted web fonts used by the three lab sites.

    pip install fonttools brotli
    python3 lab/tools/build_fonts.py <dir-with-source-ttfs>

Sources (all SIL OFL, from github.com/google/fonts, folder ofl/):
    publicsans/PublicSans[wght].ttf          ROSTER
    roboto/Roboto[wdth,wght].ttf             webmail
    ibmplexsans/IBMPlexSans[wdth,wght].ttf   CAIRN
    courierprime/CourierPrime-Regular.ttf    ROSTER forms, CAIRN documents
    notosanstc/NotoSansTC[wght].ttf          zh, all three
    notoseriftc/NotoSerifTC[wght].ttf        zh, ROSTER forms, CAIRN documents

The lab networks have no route to a font CDN, so everything is served
locally. The Noto TC fonts are cut down to the characters the zh content really
uses; run this again after editing zh content, otherwise new characters fall
back to whatever CJK font the player's machine has.
"""
import io
import pathlib
import re
import sys

from fontTools import subset
from fontTools.ttLib import TTFont
from fontTools.varLib import instancer

LAB = pathlib.Path(__file__).resolve().parents[1]
FRONTIER = LAB / "frontier/app/portal/assets/ui"
ARCHIVE = LAB / "archive/app/admin/assets"
FRONTIER_TEXT = ["frontier/app/portal/content_zh.php", "frontier/app/portal/notes-zh/*.txt",
                 "frontier/app/views/*.php", "frontier/app/webmail/content_zh.py"]
ARCHIVE_TEXT = ["archive/app/admin/content_zh.py"]
LATIN = set(range(0x20, 0x7F)) | set(range(0xA0, 0x180)) | set(range(0x2010, 0x2040))


def pin(path, axes):
    """Limit the variable axes; round-trip through bytes so every table is
    fully compiled before the subsetter walks it."""
    buf = io.BytesIO()
    instancer.instantiateVariableFont(TTFont(path), axes).save(buf)
    buf.seek(0)
    return TTFont(buf)


def build(font, codepoints, target):
    opts = subset.Options(flavor="woff2", layout_features=["*"])
    s = subset.Subsetter(opts)
    s.populate(unicodes=codepoints)
    s.subset(font)
    subset.save_font(font, target, opts)
    print(target.relative_to(LAB), target.stat().st_size)


def unkern_space(font):
    """Public Sans kerns the space against the hyphen so tightly that " - "
    reads as "-". Take the space glyph out of its pair kerning."""
    space = font.getBestCmap()[0x20]
    for lookup in font["GPOS"].table.LookupList.Lookup:
        for st in lookup.SubTable:
            st = getattr(st, "ExtSubTable", st)
            if type(st).__name__ != "PairPos":
                continue
            if st.Format == 1:
                for pairs in st.PairSet:
                    pairs.PairValueRecord = [r for r in pairs.PairValueRecord if r.SecondGlyph != space]
                    pairs.PairValueCount = len(pairs.PairValueRecord)
                if space in st.Coverage.glyphs:
                    i = st.Coverage.glyphs.index(space)
                    del st.Coverage.glyphs[i], st.PairSet[i]
                    st.PairSetCount = len(st.PairSet)
            else:
                st.Coverage.glyphs = [g for g in st.Coverage.glyphs if g != space]
                st.ClassDef1.classDefs.pop(space, None)
                st.ClassDef2.classDefs.pop(space, None)
    return font


def cjk(globs, part=r".*"):
    used = {ord(c) for g in globs for f in LAB.glob(g) for c in re.search(part, f.read_text("utf-8"), re.S)[0]}
    return {c for c in used if c >= 0x2E80} | {0x2014, 0x2026} | set(range(0x3000, 0x3020)) | set(range(0xFF01, 0xFF5F))


src = pathlib.Path(sys.argv[1])
TEXT_WEIGHTS = {"wght": (400, 700)}
build(unkern_space(pin(src / "PublicSans[wght].ttf", TEXT_WEIGHTS)), LATIN, FRONTIER / "public-sans.woff2")
build(pin(src / "Roboto[wdth,wght].ttf", {"wdth": 100, **TEXT_WEIGHTS}), LATIN, FRONTIER / "roboto.woff2")
build(pin(src / "IBMPlexSans[wdth,wght].ttf", {"wdth": 100, **TEXT_WEIGHTS}), LATIN, ARCHIVE / "plex-sans.woff2")
for site in (FRONTIER, ARCHIVE):
    build(TTFont(src / "CourierPrime-Regular.ttf"), LATIN, site / "courier-prime.woff2")
build(pin(src / "NotoSansTC[wght].ttf", TEXT_WEIGHTS), cjk(FRONTIER_TEXT), FRONTIER / "noto-sans-tc.woff2")
build(pin(src / "NotoSansTC[wght].ttf", TEXT_WEIGHTS), cjk(ARCHIVE_TEXT), ARCHIVE / "noto-sans-tc.woff2")
# only the forms on the case page are set in it
build(pin(src / "NotoSerifTC[wght].ttf", TEXT_WEIGHTS), cjk(FRONTIER_TEXT[:1], r"\$LETTERS = array\(.*?\n\);"), FRONTIER / "noto-serif-tc.woff2")
build(pin(src / "NotoSerifTC[wght].ttf", {"wght": 400}), cjk(ARCHIVE_TEXT), ARCHIVE / "noto-serif-tc.woff2")
