#!/usr/bin/env python3
"""Draw the scan of the back of a photograph kept in the property room.

    python3 build_print.py HAND_TTF STAMP_TTF

HAND_TTF is Nothing You Could Do, STAMP_TTF is Special Elite, both from Google
Fonts. The front is never drawn: the property room does not scan faces. Needs
numpy and Pillow.
"""
import pathlib
import sys

import numpy as np
from PIL import Image, ImageDraw, ImageFilter, ImageFont

OUT = pathlib.Path(__file__).resolve().parent.parent / "archive/shares/backups/print_2-12_reverse.jpg"
W, H = 1240, 880
rng = np.random.default_rng(212)


def cloud(w, h, cell):
    small = rng.random((h // cell + 3, w // cell + 3))
    im = Image.fromarray((small * 255).astype("uint8")).resize((w + 2 * cell, h + 2 * cell), Image.BICUBIC)
    return np.asarray(im.crop((cell, cell, cell + w, cell + h)), float) / 255


def ink(page, mask, colour, strength, wear):
    """Lay ink on the paper: it multiplies, and it is not even."""
    m = np.asarray(mask.filter(ImageFilter.GaussianBlur(.7)), float) / 255
    m = m * strength * np.clip(1 - wear * cloud(*mask.size, 7), 0, 1)
    c = np.array(colour, float) / 255
    return page * (1 - m[..., None] * (1 - c))


def write(font, lines, at, step, slant):
    im = Image.new("L", (W, H))
    d = ImageDraw.Draw(im)
    x, y = at
    for i, line in enumerate(lines):
        d.text((x + rng.integers(-8, 9), y + i * step + rng.integers(-5, 6)), line, 255, font=font)
    return im.rotate(slant, Image.BICUBIC, center=at)


hand, stamp = sys.argv[1:3]
paper = np.ones((H, W, 3)) * np.array([.905, .870, .790])
paper *= (.93 + .09 * cloud(W, H, 160) + .035 * cloud(W, H, 11) + .02 * rng.random((H, W)))[..., None]
yy, xx = np.mgrid[0:H, 0:W]
edge = np.minimum.reduce([xx, yy, W - 1 - xx, H - 1 - yy]).astype(float)
paper *= (1 - .16 * np.exp(-edge / 46))[..., None] ** np.array([.8, 1, 1.5])

# the maker's lines printed across the back, nearly gone
back = Image.new("L", (W * 2, H * 2))
d = ImageDraw.Draw(back)
f = ImageFont.truetype(stamp, 30)
for i in range(-2, 9):
    d.text((160 + (i % 2) * 260, 180 + i * 190), "COLONIAL PHOTO SUPPLY          " * 4, 255, font=f)
back = back.rotate(24, Image.BICUBIC).crop((W // 2, H // 2, W // 2 + W, H // 2 + H))
paper = ink(paper, back, (150, 140, 128), .20, .5)

# four spots where it was glued into an album
for x, y in ((92, 84), (W - 96, 92), (88, H - 90), (W - 90, H - 84)):
    r = np.hypot((xx - x) / 46, (yy - y) / 38) + .5 * cloud(W, H, 22) - .25
    spot = np.clip((1 - r) * 4, 0, 1)
    paper *= 1 - spot[..., None] * np.array([.10, .15, .24])

# a corner that was folded once
fold = np.abs((xx - W + 214) - (yy * 1.12)) / 1.5
paper *= (1 - .20 * np.exp(-fold ** 2 / 2))[..., None]
paper += (.09 * np.exp(-((xx - W + 218) - yy * 1.12) ** 2 / 9))[..., None]

paper = ink(paper, write(ImageFont.truetype(hand, 66), ["Eli on the lake wall, March", "Would not come down.", "He says you can see", "the school from up there"], (170, 210), 104, 1.6), (38, 48, 96), .86, .32)
paper = ink(paper, write(ImageFont.truetype(hand, 44), ["(you can't)"], (780, 640), 60, 3), (70, 70, 74), .62, .45)

tag = Image.new("L", (W, H))
d = ImageDraw.Draw(tag)
d.rectangle((830, 742, 1108, 818), outline=255, width=4)
d.text((850, 754), "OCPA R4 PROPERTY", 255, font=ImageFont.truetype(stamp, 25))
d.text((850, 784), "BOX 2-12", 255, font=ImageFont.truetype(stamp, 25))
paper = ink(paper, tag.rotate(-2.5, Image.BICUBIC, center=(960, 780)), (134, 34, 40), .78, .75)

# laid on the glass a little crooked, with the lid open
sheet = Image.fromarray((np.clip(paper, 0, 1) * 255).astype("uint8")).convert("RGBA")
sheet = sheet.rotate(-.9, Image.BICUBIC, expand=True)
glass = Image.new("RGBA", (W + 170, H + 150), (30, 31, 33, 255))
shade = Image.new("L", glass.size)
shade.paste(sheet.getchannel("A"), (78, 72))
glass.paste((8, 8, 9, 255), (0, 0), shade.filter(ImageFilter.GaussianBlur(9)))
glass.alpha_composite(sheet, (72, 62))
out = np.asarray(glass.convert("RGB"), float)
out = out * .97 + rng.normal(0, 2.2, out.shape)
Image.fromarray(np.clip(out, 0, 255).astype("uint8")).save(OUT, quality=82)
print(OUT.name, OUT.stat().st_size)
