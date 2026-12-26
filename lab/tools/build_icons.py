#!/usr/bin/env python3
"""Rebuild the icon sprites of the three lab sites from Lucide (ISC licence).

    npm pack lucide-static && tar xzf lucide-static-*.tgz
    python3 lab/tools/build_icons.py package/icons

A page draws an icon with <svg class="icon"><use href="...icons.svg#name"/></svg>.
Colour follows the text; setting --icon-fill fills the shape, which is how the
selected entry of a menu is marked.
"""
import pathlib
import re
import sys

LAB = pathlib.Path(__file__).resolve().parents[1]
SETS = {
    LAB / "frontier/app/portal/assets/ui/icons.svg": """
        activity archive arrow-right bell building-2 bus cctv check chevron-down chevron-left chevron-right circle-check
        circle-help clock cloud-snow contact copy file-check file-text folder-open folder-search house id-card
        layers mail mail-warning map-pin maximize megaphone menu message-square monitor-cog network newspaper pause phone
        pin play plus refresh-cw rows-3 school search send shield star ticket triangle-alert user-round
        user-round-pen users utensils wrench x""",
    LAB / "frontier/app/webmail/icons.svg": """
        arrow-left chevron-left chevron-right inbox log-out mail paperclip pencil pencil-line printer reply search send star tag trash-2 undo-2 x""",
    LAB / "archive/app/admin/assets/icons.svg": """
        archive arrow-left arrow-right contrast droplets film focus lightbulb log-out search server thermometer
        waves x zoom-in zoom-out""",
}

source = pathlib.Path(sys.argv[1])
for target, names in SETS.items():
    symbols = []
    for name in names.split():
        body = re.search(r"<svg[^>]*>(.*)</svg>", (source / f"{name}.svg").read_text(), re.S)[1]
        body = re.sub(r"\s*\n\s*", "", body)
        symbols.append(f'<symbol id="{name}" viewBox="0 0 24 24" style="fill:var(--icon-fill,none)" stroke="currentColor" '
                       f'stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">{body}</symbol>')
    target.write_text('<svg xmlns="http://www.w3.org/2000/svg">\n<!-- Icons: Lucide, ISC licence, lucide.dev -->\n' + "\n".join(symbols) + "\n</svg>\n")
    print(target.relative_to(LAB), len(symbols), target.stat().st_size)
