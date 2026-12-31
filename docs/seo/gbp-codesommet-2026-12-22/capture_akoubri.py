"""Saves the architecture images shown on the client's live site (akoubri.com) for the real-estate card."""
import pathlib
from io import BytesIO
from PIL import Image
from playwright.sync_api import sync_playwright
O = pathlib.Path(__file__).resolve().parent/"captures/akoubri"; O.mkdir(parents=True, exist_ok=True)
with sync_playwright() as pw:
    b = pw.chromium.launch(); p = b.new_page(viewport=dict(width=1440,height=1000)); got = {}
    def keep(r):
        if r.request.resource_type == "image" and len(got) < 24:
            try:
                im = Image.open(BytesIO(r.body())).convert("RGB")
                if min(im.size) > 420: got[r.url] = im
            except Exception: pass
    p.on("response", keep); p.goto("https://akoubri.com/", timeout=25000)
    for _ in range(12): p.mouse.wheel(0, 900); p.wait_for_timeout(350)
    b.close()
for i, im in enumerate(got.values()): im.thumbnail((900,900)); im.save(O/f"{i:02}.jpg", quality=88)
s = Image.new("RGB",(6*300,4*220))
for i, im in enumerate(got.values()): im.thumbnail((295,215)); s.paste(im,((i%6)*300,i//6*220))
s.save(r"C:/Users/ASUS/AppData/Local/Temp/claude/s/340995672656/scratchpad/ak.jpg"); print(len(got))
