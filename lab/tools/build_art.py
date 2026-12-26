#!/usr/bin/env python3
"""Draw the watermarks that sit behind the ROSTER cards.

    python3 build_art.py UEG_PNG

UEG_PNG is "SLoftus CIV UEG.png" from Halopedia. The other pictures come from
files in this repository or are computed here. Needs numpy and Pillow.

All but routes.svg are used as CSS masks: only their opacity counts, the
stylesheet gives them their colour and strength.
"""
import math
import pathlib
import sys

import numpy as np
from PIL import Image, ImageFilter

ASSETS = pathlib.Path(__file__).resolve().parent.parent / "frontier/app/portal/assets"
OUT = ASSETS / "ui/art"
TAU = math.tau


def save_mask(alpha, name):
    alpha = Image.fromarray((np.clip(alpha, 0, 1) * 255).astype("uint8"))
    clear = Image.new("L", alpha.size, 255)
    Image.merge("LA", (clear, alpha)).convert("RGBA").save(OUT / f"{name}.webp", quality=60, alpha_quality=70, method=6)


def seal():
    """The agency seal as a stamp: its bright metal and lettering."""
    im = Image.open(ASSETS / "ocpa_seal.png").convert("RGBA")
    over = Image.new("RGBA", im.size, (0, 0, 0, 255))
    over.alpha_composite(im)
    grey = over.convert("L").resize((960, 960), Image.LANCZOS).filter(ImageFilter.GaussianBlur(1.2))
    a = np.asarray(grey, float) / 255
    t = np.clip((a - .38) / .22, 0, 1)
    save_mask(t * t * (3 - 2 * t), "seal")


def laurel(source):
    """The Unified Earth Government emblem."""
    im = Image.open(source).convert("RGBA")
    alpha = np.asarray(im.getchannel("A"), float) / 255
    if alpha.min() > .9:  # drawn on a plain ground
        grey = np.asarray(im.convert("L"), float) / 255
        alpha = np.abs(grey - grey[2, 2])
        alpha = np.clip(alpha / np.percentile(alpha, 99), 0, 1)
    im = Image.fromarray((alpha * 255).astype("uint8"))
    im = im.crop((6, 6, im.width - 6, im.height - 6))
    im = im.crop(im.point(lambda v: 255 * (v > 60)).getbbox())
    im.thumbnail((900, 900), Image.LANCZOS)
    save_mask(np.asarray(im, float) / 255, "laurel")


def svg(name, box, body, attrs='fill="none" stroke="#fff"'):
    (OUT / f"{name}.svg").write_text(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="{box}"><g {attrs}>\n{body}\n</g></svg>\n')


def path(points, close=False):
    """A smooth line through the points, as short relative steps."""
    points = [(round(x * 10), round(y * 10)) for x, y in points]
    out = [f"M{points[0][0] / 10:g} {points[0][1] / 10:g}l"]
    for (ax, ay), (bx, by) in zip(points, points[1:]):
        out.append(f"{(bx - ax) / 10:g} {(by - ay) / 10:g}")
    return f'<path d="{out[0]}{" ".join(out[1:])}{"z" if close else ""}"/>'


def rosette():
    """A guilloche rosette, as engraved on certificates and passports."""
    lines = []
    for radius, depth, waves, turns in ((300, 86, 12, 16), (168, 58, 9, 12), (74, 30, 6, 8)):
        for k in range(turns):
            shift = TAU * k / turns / waves
            pts = []
            for i in range(360):
                a = TAU * i / 360
                r = radius + depth * math.cos(waves * (a + shift))
                pts.append((400 + r * math.cos(a), 400 + r * math.sin(a)))
            lines.append(path(pts, True))
    svg("rosette", "0 0 800 800", "\n".join(lines), 'fill="none" stroke="#fff" stroke-width="1.1"')


def weave():
    """The wave band from the edge of the same kind of paper."""
    lines = []
    for k in range(22):
        p = k / 22
        pts = [(x, 160 + 88 * math.sin(TAU * (x / 600 + p)) * math.cos(TAU * (x / 1200 + p / 2)) + 34 * math.sin(TAU * (x / 300 - p)))
               for x in range(0, 1201, 8)]
        lines.append(path(pts))
    svg("weave", "0 0 1200 320", "\n".join(lines), 'fill="none" stroke="#fff" stroke-width="1.1"')


def contours():
    """Height lines of an invented valley, traced on a grid."""
    w, h, cell = 110, 75, 10
    yy, xx = np.mgrid[:h, :w].astype(float)
    rng = np.random.default_rng(28)
    land = .35 * yy / h
    for _ in range(17):
        cx, cy, s = rng.uniform(0, w), rng.uniform(0, h), rng.uniform(7, 22)
        land += rng.uniform(-.7, 1) * np.exp(-((xx - cx) ** 2 + ((yy - cy) * 1.25) ** 2) / (2 * s * s))
    lines = []
    for n, level in enumerate(np.linspace(land.min(), land.max(), 24)[1:-1]):
        links = {}
        for y in range(h - 1):
            for x in range(w - 1):
                corner = ((x, y), (x + 1, y), (x + 1, y + 1), (x, y + 1))
                cuts = []
                for a, b in zip(corner, corner[1:] + corner[:1]):
                    va, vb = land[a[1], a[0]] - level, land[b[1], b[0]] - level
                    if (va < 0) != (vb < 0):
                        t = va / (va - vb)
                        cuts.append((tuple(sorted((a, b))), (a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t)))
                for (ka, pa), (kb, pb) in zip(cuts[::2], cuts[1::2]):
                    links.setdefault(ka, [pa]).append(kb)
                    links.setdefault(kb, [pb]).append(ka)
        # join the pieces: open lines from their ends first, then the rings
        for start in sorted(links, key=lambda k: len(links[k])):
            if start not in links:
                continue
            line, key = [], start
            while key in links:
                point, *near = links.pop(key)
                line.append((point[0] * cell, point[1] * cell))
                key = next((k for k in near if k in links), None)
            if len(line) > 5:
                ring = math.dist(line[0], line[-1]) < cell * 1.6
                mark = path(line, ring)
                lines.append(mark.replace("/>", ' stroke-width="2"/>') if n % 5 == 2 else mark)
    svg("contours", f"0 0 {(w - 1) * cell} {(h - 1) * cell}", "\n".join(lines), 'fill="none" stroke="#fff" stroke-width="1" stroke-linejoin="round"')


def routes():
    """The shuttle network as a line map, in the colours of the lines."""
    lines = (("#5b9be8", "M-20 60H150q30 0 51 21l98 98q21 21 51 21H620"),
             ("#4fbf86", "M-20 250H120q30 0 51-21l98-98q21-21 51-21H420q30 0 51-21l110-110"),
             ("#9a9da3", "M240 540V270q0-30 21-51l40-40"),
             ("#d8ad54", "M480 540V290q0-30-21-51l-39-39"))
    stops = ((60, 60), (150, 60), (60, 250), (250, 130), (250, 150), (301, 179), (420, 200), (540, 200), (400, 110), (240, 340), (480, 340))
    body = "\n".join(f'<path d="{d}" stroke="{c}"/>' for c, d in lines)
    body += "\n" + "\n".join(f'<circle cx="{x}" cy="{y}" r="8" fill="#12161d" stroke="#e6e8ec" stroke-width="4"/>' for x, y in stops)
    svg("routes", "0 0 600 520", body, 'fill="none" stroke-width="9" stroke-linecap="round"')


if __name__ == "__main__":
    OUT.mkdir(exist_ok=True)
    seal()
    laurel(sys.argv[1])
    rosette()
    weave()
    contours()
    routes()
    for file in sorted(OUT.iterdir()):
        print(file.name, file.stat().st_size)
