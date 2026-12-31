"""Real screenshots of live client sites (desktop + mobile) used in the listing visuals."""
import pathlib, sys
from concurrent.futures import ThreadPoolExecutor
from playwright.sync_api import sync_playwright
OUT = pathlib.Path(__file__).resolve().parent / "captures"; OUT.mkdir(exist_ok=True)
SITES = dict(akoubri="https://akoubri.com/", ama="https://www.authenticmoroccoadventures.com/", mq="https://morocco-quest.com/",
  mednoukhal="https://mednoukhal.com/", gls="https://gls-sprachzentrum.ma/fr", lmt="https://www.local-morocco-tours.com/",
  hssabek="https://hssabek.com/", dentalpro="https://dentalpro.ma/", glamworlds="https://glamworlds.com/",
  analyzer="https://codesommet.com/outils/analyseur-site-web", outils="https://codesommet.com/outils", home="https://codesommet.com/")
HIDE = """[class*=cookie i],[id*=cookie i],[class*=popup i],[class*=modal i],[class*=whatsapp i],[id*=chat i]{display:none!important}"""
def shot(kv):
    k, u = kv
    try:
        with sync_playwright() as pw:
            b = pw.chromium.launch()
            for name, w, h, s in (("d", 1440, 1080, 1.5), ("m", 390, 844, 2)):
                c = b.new_context(viewport=dict(width=w, height=h), device_scale_factor=s, locale="fr-FR", is_mobile=name == "m",
                    extra_http_headers={}, user_agent=None)
                c.add_init_script("try{localStorage.setItem('cs_notrack','1')}catch(e){}")
                p = c.new_page(); r = p.goto(u, timeout=25000, wait_until="load"); p.wait_for_timeout(3000)
                p.add_style_tag(content=HIDE); p.keyboard.press("Escape"); p.wait_for_timeout(300)
                p.screenshot(path=str(OUT / f"{k}-{name}.png")); st = r.status; t = p.title(); c.close()
            b.close(); print(k, st, t[:70].encode("ascii", "replace").decode())
    except Exception as e: print(k, "ERR", str(e)[:90].replace("\n", " "))
if __name__ == "__main__":
    J = [x for x in SITES.items() if len(sys.argv) < 2 or x[0] in sys.argv[1:]]
    with ThreadPoolExecutor(4) as ex: list(ex.map(shot, J))
