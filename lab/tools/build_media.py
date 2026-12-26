#!/usr/bin/env python3
"""Build the ROSTER pictures and video loops that are made from source art.

    python3 build_media.py ART_DIR FONT_DIR [seal|cards|hero|cams|photos ...]

ART_DIR holds the Halo concept art and film stills (Halopedia file names, every
run of non-word characters turned into "_"); FONT_DIR holds BarlowCondensed-SemiBold
and IBMPlexMono-Medium from github.com/google/fonts. Needs numpy, Pillow and
ffmpeg. The lab networks have no internet, so the results are committed.
"""
import math
import pathlib
import re
import subprocess
import sys
from concurrent.futures import ProcessPoolExecutor

import numpy as np
from PIL import Image, ImageDraw, ImageFilter, ImageFont

LAB = pathlib.Path(__file__).resolve().parent.parent
ASSETS = LAB / "frontier/app/portal/assets"
ART, FONTS = map(pathlib.Path, sys.argv[1:3])
TAU = math.tau


# ---- agency seal -----------------------------------------------------------

def arc_text(size, text, font, radius, centre_deg, inward, spacing):
    """Text on a circle around the middle of a size x size layer."""
    layer = Image.new("L", (size, size))
    widths = [font.getlength(c) + spacing for c in text]
    angle = -sum(widths) / 2 / radius
    for char, width in zip(text, widths):
        mid = angle + width / 2 / radius
        angle += width / radius
        cell = Image.new("L", (size, size))
        y = size / 2 + radius if inward else size / 2 - radius
        ImageDraw.Draw(cell).text((size / 2, y), char, font=font, fill=255, anchor="mm")
        turn = (math.degrees(mid) if inward else -math.degrees(mid)) - centre_deg
        layer.paste(255, mask=cell.rotate(turn, Image.BICUBIC))
    return layer


def seal():
    """The metal OCPA seal at 480 px. The source is only 160 px, so its ring
    lettering is redrawn; the eagle in the middle is the original."""
    source = pathlib.Path(__file__).with_name("ocpa_seal_source.png")
    size, over = 480, 2
    n = size * over
    art = Image.open(source).convert("RGB").resize((n, n), Image.LANCZOS)
    dx, dy = round(n * 0.0032), round(n * 0.016)
    art = art.transform((n, n), Image.AFFINE, (1, 0, -dx, 0, 1, -dy), Image.BICUBIC)
    yy, xx = np.mgrid[:n, :n] - (n - 1) / 2
    r = np.hypot(xx, yy) / n
    px = np.asarray(art, float).copy()
    # enamel ring, lit from the top left like the rest of the seal
    light = 1 + 0.35 * (-(xx + yy) / n)
    grain = np.random.default_rng(4).normal(0, 2.2, (n, n))
    ring = (r > 0.362) & (r < 0.447)
    for i, c in enumerate((17, 29, 72)):
        px[..., i][ring] = (c * light + grain)[ring]
    for edge in (0.362, 0.447):
        rim = np.clip(1 - np.abs(r - edge) / 0.0045, 0, 1)[..., None]
        px = px * (1 - rim) + np.array((168, 160, 150)) * light[..., None] * rim
    art = Image.fromarray(px.clip(0, 255).astype("uint8"))
    font = ImageFont.truetype(str(FONTS / "BarlowCondensed-SemiBold.ttf"), round(n * 0.066))
    text = Image.new("L", (n, n))
    for words, inward in (("UNITED NATIONS SPACE COMMAND", False), ("OFFICE OF COLONIAL POPULATION AFFAIRS", True)):
        text.paste(255, mask=arc_text(n, words, font, n * 0.404, 0, inward, n * (0.0052 if inward else 0.0085)))
    draw = ImageDraw.Draw(text)
    for x in (-0.404, 0.404):
        cx = n / 2 + x * n
        draw.ellipse((cx - n * .011, n / 2 - n * .011, cx + n * .011, n / 2 + n * .011), fill=255)
    art.paste((6, 9, 24), mask=text.filter(ImageFilter.GaussianBlur(3)).transform((n, n), Image.AFFINE, (1, 0, -3, 0, 1, -3)))
    art.paste((206, 199, 188), mask=text)
    disc = Image.fromarray((np.clip((0.4665 - r) * n, 0, 1) * 255).astype("uint8"))
    art.putalpha(disc)
    art.resize((size, size), Image.LANCZOS).quantize(256, method=Image.FASTOCTREE, dither=Image.FLOYDSTEINBERG).save(ASSETS / "ocpa_seal.png", optimize=True)


# ---- case file cards -------------------------------------------------------

def cards():
    """A card for each public case that has none yet: the blank form from an
    existing card, its own scan damage, and the row from the LEDGER data."""
    rows = re.findall(r"\('([^']+)', '([^']+)', '(\d{4}-\d\d-\d\d)', '[^']+', '(OCPA-R4-\d+)'", (LAB / "relay/sql/init.sql").read_text("utf-8"))
    public = (ASSETS.parent / "content_en.php").read_text("utf-8")
    base = Image.open(ASSETS / "case_anand.png").convert("L")
    originals = {"okafor", "wren", "farrow", "anand", "webb", "song", "alvarez"}
    for name, colony, dob, ref in rows:
        key = name.split()[-1].lower()
        if key in originals or f"case_{key}.png" not in public:
            continue
        rng = np.random.default_rng(int(ref[-5:]))
        card = np.asarray(base, float).copy()
        # row of values: fill each cell with card texture from the space below
        for x0, x1 in ((23, 119), (123, 229), (233, 316), (320, 416), (420, 535)):
            card[436:463, x0:x1] = card[478:488, 300:301].mean() + rng.normal(0, 2.5, (27, x1 - x0))
        # damaged photo: shift bands of the scan sideways, drop some lines
        photo = card[70:393, 27:535]
        y = 0
        while y < photo.shape[0]:
            h = int(rng.integers(2, 26))
            if rng.random() < .45:
                photo[y:y + h] = np.roll(photo[y:y + h], int(rng.integers(-26, 27)), axis=1)
            if rng.random() < .12:
                photo[y:y + 2] = rng.integers(20, 200)
            y += h
        img = Image.fromarray(card.clip(0, 255).astype("uint8"))
        draw = ImageDraw.Draw(img)
        for x, width, value in ((30, 88, f"case_{key}.png"), (134, 94, name), (244, 72, colony), (334, 80, dob), (435, 98, ref)):
            size = 10.5
            while (font := ImageFont.truetype(str(FONTS / "IBMPlexMono-Medium.ttf"), size)).getlength(value) > width:
                size -= .25
            draw.text((x, 450), value, font=font, fill=196, anchor="lm")
        img.quantize(48).save(ASSETS / f"case_{key}.png", optimize=True)


# ---- video loops -----------------------------------------------------------

def art(name, size, box=None):
    im = Image.open(ART / name).convert("RGB")
    if box:
        im = im.crop(box)
    w, h = size
    scale = max(w / im.width, h / im.height)
    im = im.resize((math.ceil(im.width * scale), math.ceil(im.height * scale)), Image.LANCZOS)
    x, y = (im.width - w) // 2, (im.height - h) // 2
    return np.asarray(im.crop((x, y, x + w, y + h)), np.float32) / 255


def clouds(w, h, seed, octaves=5, base=3):
    """Smooth noise that tiles left to right, 0..1."""
    rng = np.random.default_rng(seed)
    out = np.zeros((h, w), np.float32)
    for o in range(octaves):
        gx, gy = base * 2 ** o, max(2, base * 2 ** o * h // w + 2)
        grid = rng.random((gy, gx)).astype(np.float32)
        grid = np.concatenate([grid[:, -2:], grid, grid[:, :2]], 1)
        big = Image.fromarray(grid).resize((round(w * (gx + 4) / gx), h), Image.BICUBIC)
        pad = round(w * 2 / gx)
        out += np.asarray(big)[:, pad:pad + w] * .5 ** o
    out -= out.min()
    return out / out.max()


def blur(plane, radius):
    """Gaussian blur of a 2-D float array (Pillow only filters 8-bit ones)."""
    top = max(float(plane.max()), 1e-6)
    img = Image.fromarray((plane.clip(0) / top * 255).astype("uint8"))
    return np.asarray(img.filter(ImageFilter.GaussianBlur(radius)), np.float32) / 255 * top


def encode(path, frames, w, h, fps, crf):
    cmd = ["ffmpeg", "-v", "error", "-y", "-f", "rawvideo", "-pix_fmt", "rgb24", "-s", f"{w}x{h}", "-r", str(fps), "-i", "-",
           "-an", "-c:v", "libvpx-vp9", "-crf", str(crf), "-b:v", "0", "-row-mt", "1", "-deadline", "good", "-cpu-used", "4",
           "-g", "240", "-pix_fmt", "yuv420p", str(path)]
    ff = subprocess.Popen(cmd, stdin=subprocess.PIPE)
    for frame in frames:
        ff.stdin.write((frame.clip(0, 1) * 255).astype("uint8").tobytes())
    ff.stdin.close()
    if ff.wait():
        raise SystemExit(f"ffmpeg failed on {path}")
    print(path.name, path.stat().st_size)


def grade(img, tint, gain, contrast=1.0, sat=1.0):
    grey = img @ np.array((.3, .59, .11), np.float32)
    img = grey[..., None] * (1 - sat) + img * sat
    return ((img - .5) * contrast + .5).clip(0, 1) * np.array(tint, np.float32) * gain


def hero():
    """Elysium City after dark: lit windows, drifting cloud, two aircraft."""
    w, h, fps, seconds = 1600, 560, 24, 12
    total = fps * seconds
    day = art("TFoR_AS_Elysium_City.jpg", (w, h))
    night = grade(day, (.52, .68, 1.0), .5, 1.15, .55)
    yy, xx = np.mgrid[:h, :w].astype(np.float32)
    # Windows go on the brightest details of the built-up area.
    grey = day.mean(2)
    detail = grey - blur(grey, 6)
    city = np.exp(-(((xx - w * .44) / (w * .21)) ** 2 + ((yy - h * .73) / (h * .2)) ** 2) * 1.5)
    rng = np.random.default_rng(11)
    odds = (np.clip(detail, .008, .12) ** 1.5 * city ** 1.4).ravel().astype(float)
    ys, xs = np.unravel_index(rng.choice(h * w, 2100, replace=False, p=odds / odds.sum()), (h, w))
    tone = np.where(rng.random((len(ys), 1)) < .8, (1.0, .74, .42), (.75, .87, 1.0)).astype(np.float32)
    power = rng.uniform(.2, 1.0, len(ys))[:, None]
    phase, speed = rng.random(len(ys))[:, None] * TAU, rng.integers(1, 7, len(ys))[:, None]
    flicker = np.where(rng.random((len(ys), 1)) < .3, .45, .06)
    fog, high = clouds(w, h, 3), clouds(w, h, 8, 4, 2)
    low = np.clip((yy / h - .45) * 1.7, 0, 1) * (1 - city * .75)
    sky = np.clip((.42 - yy / h) * 2.4, 0, 1)

    def frames():
        for f in range(total):
            t = f / total
            img = night.copy()
            glow = np.zeros((h, w, 3), np.float32)
            np.add.at(glow, (ys, xs), tone * power * (1 + flicker * np.sin(TAU * speed * t + phase)))
            soft = np.stack([blur(glow[..., c], 5) for c in range(3)], 2)
            img += glow + soft * 6
            drift = np.roll(fog, -round(t * w), 1)
            haze = (np.clip(drift - .42, 0, 1) * 1.5 * low + np.clip(np.roll(high, round(t * w), 1) - .45, 0, 1) * .8 * sky)[..., None]
            img = img * (1 - haze * .8) + np.array((.17, .22, .31), np.float32) * haze
            for start, y0, y1, way in ((.0, .30, .22, 1), (.45, .17, .25, -1)):
                p = (t - start) % 1 / .75
                if p < 1:
                    x = (p if way > 0 else 1 - p) * (w + 80) - 40
                    y = h * (y0 + (y1 - y0) * p)
                    beat = 1.0 if (f % 24) < 3 else .28
                    for off, colour in ((0, (1, .95, .9)), (-7 * way, (1, .25, .2))):
                        blob = np.exp(-((xx - x - off) ** 2 + (yy - y) ** 2) / 3.2)
                        img += blob[..., None] * np.array(colour, np.float32) * (beat if off else .8)
            yield img

    out = ASSETS / "ui"
    encode(out / "elysium_city.webm", frames(), w, h, fps, 33)
    Image.fromarray((next(frames()).clip(0, 1) * 255).astype("uint8")).save(out / "elysium_city.webp", quality=80, method=6)


# Building cameras: a wide still, a slow pan-tilt-zoom path over it, weather or
# lamps on top, then the camera's own faults (noise, hum bar, dropped blocks).
CAMS = {
    "cam_lobby": dict(src="HR_NAAtriumConcept.jpg", box=(60, 150, 1290, 760), tint=(.95, 1, .98), gain=.62, sat=.45, lamps=.10, rain=0, view=(.82, .30, .62, .62, .50)),
    "cam_grounds": dict(src="HR_NACourtyardConcept.jpg", box=(250, 180, 2100, 1090), tint=(.8, .93, 1), gain=.72, sat=.4, lamps=.03, rain=420, view=(.72, .35, .65, .60, .55)),
    "cam_perimeter": dict(src="HR_NAParkConcept.jpg", box=(120, 120, 2200, 1090), tint=(.78, 1, .86), gain=.8, sat=.12, lamps=.02, rain=700, view=(.66, .28, .70, .55, .48)),
    "cam_terminal": dict(src="Manassas_Spaceport.png", box=(130, 30, 940, 485), tint=(1, .93, .85), gain=.72, sat=.5, lamps=.05, rain=0, view=(.84, .42, .58, .60, .50)),
}


def cam(key):
    c = CAMS[key]
    w, h, fps, seconds = 640, 360, 12, 14
    total = fps * seconds
    big = Image.fromarray((grade(art(c["src"], (1280, 720), c["box"]), c["tint"], c["gain"], 1.12, c["sat"]).clip(0, 1) * 255).astype("uint8"))
    rng = np.random.default_rng(len(key) * 7)
    zoom, x0, x1, y0, y1 = c["view"]
    drops = np.stack([rng.random(c["rain"]) * w, rng.random(c["rain"]), rng.uniform(5, 13, c["rain"]), rng.integers(9, 15, c["rain"])], 1)
    yy = np.arange(h)[:, None, None]
    glitch = set(int(x) for x in rng.integers(20, total - 6, 3))
    shade = 1 - .38 * np.hypot(*(np.mgrid[:h, :w] / np.array((h, w))[:, None, None] - .5))[..., None] ** 2 * 2

    def frames():
        for f in range(total):
            t = f / total
            # there and back, holding at each end like a camera on presets
            p = (1 - math.cos(TAU * t)) / 2
            p = min(1, max(0, (p - .12) / .76))
            p = p * p * (3 - 2 * p)
            vw, vh = 1280 * zoom, 720 * zoom
            left = (1280 - vw) * (x0 + (x1 - x0) * p) + rng.normal(0, .25)
            top = (720 - vh) * (y0 + (y1 - y0) * p) + rng.normal(0, .25)
            img = np.asarray(big.resize((w, h), Image.BILINEAR, (left, top, left + vw, top + vh)), np.float32) / 255
            img = img * (1 + c["lamps"] * (.5 * math.sin(TAU * 9 * t) + rng.normal(0, .35)))
            if c["rain"]:
                layer = Image.new("L", (w, h))
                draw = ImageDraw.Draw(layer)
                for x, start, length, turns in drops:
                    y = ((start + t * turns) % 1) * (h + 40) - 20
                    draw.line((x, y, x - length * .18, y + length), fill=int(28 + length * 4))
                img = img + np.asarray(layer, np.float32)[..., None] / 255 * .55
            img = img * shade
            img = img * (1 + .05 * np.sin(TAU * (yy / h * 1.2 - 4 * t)))
            img = img + rng.normal(0, .034, (h, w, 1)) + rng.normal(0, .012, (h, w, 3))
            for g in glitch:
                if g <= f < g + 3:
                    img = img.copy()
                    for _ in range(5):
                        y = int(rng.integers(0, h - 24)) // 8 * 8
                        img[y:y + 16] = np.roll(img[y:y + 16], int(rng.integers(-90, 90)), 1)
            yield img

    out = ASSETS / "ui"
    encode(out / f"{key}.webm", frames(), w, h, fps, 44)
    Image.fromarray((next(frames()).clip(0, 1) * 255).astype("uint8")).save(out / f"{key}.webp", quality=70, method=6)


# ---- press photographs ------------------------------------------------------

# Film stills: name -> (source, crop as left, top, width in source pixels).
# Wide ones are 12:5, portraits 4:5. The crops also leave out studio marks.
WIDE = {
    "parade": ("HTVS2_ReachAwardsAudience.png", (72, 0, 1776)),
    "council": ("HTV_Unbound_SecurityCouncil.jpg", (0, 110, 1920)),
    "hall": ("FUD_CAMS_mess.jpg", (0, 0, 1917)),
    "mast": ("FUD_CAMS_view_2.jpg", (0, 0, 1917)),
    "campus": ("FUD_CAMS_overview.jpg", (180, 40, 1700)),
    "steps": ("FUD_CAMS_stairs.jpg", (0, 0, 1917)),
    "terrace": ("FUD_CorbuloStairs.jpg", (0, 130, 1280)),
    "court": ("CAMS_ext2.jpg", (0, 0, 1917)),
    "mural": ("H4FUD_CAMS_Stylized_ODST_Mural.jpg", (0, 0, 1917)),
    "valley": ("CirciniusIVMountainValley.png", (0, 0, 3560)),
    "lake": ("Nightfall_Sedran_forest.jpg", (0, 8, 1280)),
    "airfield": ("HTV_Unbound_D77410.jpg", (0, 90, 1920)),
    "hangar": ("Nightfall_ColonialPelican.png", (0, 0, 1276)),
    "city": ("HTV_Unbound_Reachpretty.jpg", (0, 20, 1920)),
}
PORTRAITS = {
    "director": ("H4FUD_ColonelMehaffey.jpg", (110, 0, 488)),
    "cases": ("HTV_Unbound_H4Navyuniform.jpg", (1455, 60, 460)),
    "records": ("Nightfall_Wisner_Second_Story.jpg", (165, 0, 441)),
    "facilities": ("Nightfall_Hundley.png", (155, 10, 448)),
}


def photo(name):
    """One still, graded so that shots from four productions look like the
    work of one press office: less colour, neutral greys, the same grain."""
    wide = name in WIDE
    source, (x, y, w) = (WIDE if wide else PORTRAITS)[name]
    ratio = 5 / 12 if wide else 5 / 4
    im = Image.open(ART / source).convert("RGB").crop((x, y, x + w, y + round(w * ratio)))
    full = (1920, 800) if wide else (640, 800)
    px = np.asarray(im.resize(full, Image.LANCZOS), np.float32) / 255
    grey = px @ np.float32([.2126, .7152, .0722])
    # take most of the cast out of the middle tones, keep the light
    cast = px.reshape(-1, 3).mean(0)
    px = px * (grey.mean() / cast) ** (.55 if wide else .85)
    grey = px @ np.float32([.2126, .7152, .0722])
    px = grey[..., None] + (px - grey[..., None]) * (.82 if wide else .5)
    low, high = np.percentile(px, (.5, 99.5))
    px = ((px - low * .8) / (high - low * .8)).clip(0, 1)
    px = px ** (math.log(.4) / math.log(max(.12, float(px.mean())))) ** .5
    rng = np.random.default_rng(len(name) * 97)
    px = px + rng.normal(0, .013, (*px.shape[:2], 1))
    im = Image.fromarray((px.clip(0, 1) * 255).astype("uint8"))
    out = ASSETS / "photos"
    out.mkdir(exist_ok=True)
    for width in ((1920, 960) if wide else (640,)):
        im.resize((width, round(width * ratio)), Image.LANCZOS).save(out / f"{name}-{width}.webp", quality=76, method=6)


if __name__ == "__main__":
    wanted = sys.argv[3:] or ["seal", "cards", "hero", "cams", "photos"]
    with ProcessPoolExecutor(4) as pool:
        jobs = [pool.submit(fn) for name, fn in (("seal", seal), ("cards", cards), ("hero", hero)) if name in wanted]
        if "cams" in wanted:
            jobs += [pool.submit(cam, key) for key in CAMS]
        if "photos" in wanted:
            jobs += [pool.submit(photo, name) for name in (*WIDE, *PORTRAITS)]
        for job in jobs:
            job.result()
