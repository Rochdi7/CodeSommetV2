"""Google Business Profile visuals, CodeSommet, 22 Dec 2026.

System: every drawn shape is a rounded stroke on the slope of the logo's M (14 across, 36 down). Project images are
real screenshots of live client sites (capture_sites.py) or the site's own mockup captures. The video thumbnails are
not used: they carry an AI-generator mark. Colours and fonts are the website's.

posts/ designed cards    photos/ project screenshots with one strip on the bottom edge (9%)
Run from the repo root:  python docs/seo/gbp-codesommet-2026-12-22/build_visuals.py [filter]
"""
import pathlib, sys
from concurrent.futures import ThreadPoolExecutor
from io import BytesIO
from PIL import Image
from playwright.sync_api import sync_playwright
ROOT = pathlib.Path.cwd(); HERE = pathlib.Path(__file__).resolve().parent
PUB = ROOT/"public"; CAP = HERE/"captures"
C, B, K, W = "#00AEEF", "#0071BC", "#0F0F0F", "#F8F8F8"
u = lambda p: p.as_uri()
SH = {k: u(CAP/f"{k}.png") for k in "akoubri-d akoubri-m ama-d ama-m mq-d mq-m mednoukhal-d mednoukhal-m gls-d gls-m analyzer-d analyzer-m".split()}
SH |= {k: u(HERE/"_work"/f"{k}.png") for k in ("mq-d","ama-m","dental")}   # top bars with client phone numbers cut off
CROP = {"mq-d": (CAP/"mq-d.png", 78), "ama-m": (CAP/"ama-m.png", 62), "dental": (PUB/"mockups/dental-pro-top.png", 384)}
CSS = f"""@font-face{{font-family:Ph;src:url('{u(PUB/'fonts/phudu-latin.woff2')}');font-weight:300 900}}
@font-face{{font-family:Sa;src:url('{u(PUB/'fonts/satoshi-medium.woff2')}');font-weight:500}}@font-face{{font-family:Sa;src:url('{u(PUB/'fonts/satoshi-bold.woff2')}');font-weight:700}}
*{{margin:0;box-sizing:border-box}}body{{width:1200px;height:900px;overflow:hidden;position:relative}}body>*{{position:absolute}}
h1{{font:700 120px/.9 Ph;letter-spacing:-.025em;text-transform:uppercase;white-space:nowrap}}p{{font:500 33px/1.25 Sa;letter-spacing:-.01em}}
.s{{overflow:hidden;border-radius:20px;background:#fff}}.s img{{width:100%;height:100%;object-fit:cover;object-position:top;display:block}}
.m{{border:9px solid #0F0F0F;border-radius:46px;outline:2px solid #3a3a3a}}.l{{display:flex;align-items:center;font:700 35px/1 Sa;letter-spacing:-.02em}}
.c{{font:500 23px/1.2 Sa}}"""
def st(d, col, w): return f'<path d="{d}" stroke="{col}" stroke-width="{w}" fill="none" stroke-linecap="round" stroke-linejoin="round"/>'
def peak(x, y, h, col, w): d = h*14/36; return st(f"M{x-d:.0f},{y+h} L{x},{y} L{x+d:.0f},{y+h}", col, w)
def bar(x, y, h, col, w): return st(f"M{x},{y+h} L{x+h*14/36:.0f},{y}", col, w)   # one leg of the M
def svg(*p): return f'<svg width="1200" height="900" style="left:0;top:0">{"".join(p)}</svg>'
def scr(k, x, y, w, h, r=20): return f'<div class="s" style="left:{x}px;top:{y}px;width:{w}px;height:{h}px;border-radius:{r}px"><img src="{SH[k]}"></div>'
def tel(k, x, y, w): return f'<div class="s m" style="left:{x}px;top:{y}px;width:{w}px;height:{round(w*844/390)}px"><img src="{SH[k]}"></div>'
def h1(t, x, y, w, col, size=120): return f'<h1 class="fit" data-w="{w}" style="left:{x}px;top:{y}px;width:{w}px;color:{col};font-size:{size}px">{t}</h1>'
def p(t, x, y, w, col): return f'<p style="left:{x}px;top:{y}px;width:{w}px;color:{col}">{t}</p>'
def cap(t, x, y, col): return f'<div class="c" style="left:{x}px;top:{y}px;color:{col}">{t}</div>'
def logo(x, y, dark, tag=False):   # tag = solid label, for the cyan and blue backgrounds where the mark would vanish
    box = "background:#fff;padding:12px 20px 12px 16px;border-radius:14px;" if tag else ""
    return f'<div class="l" style="left:{x}px;top:{y}px;color:{"#fff" if dark else K};{box}"><img src="{u(HERE/"_work"/("mark-white.png" if dark else "mark.png"))}" style="height:44px;margin-right:14px">CodeSommet</div>'
def img(path, x, y, w): return f'<img src="{u(PUB/path)}" style="left:{x}px;top:{y}px;width:{w}px">'

CARDS = {
"01-creation-site-web-marrakech": (W, svg(peak(760,470,560,C,150), peak(1050,470,560,B,150)) + scr("akoubri-d",500,270,900,540) + tel("akoubri-m",420,440,225)
   + h1("Création de site web<br>à Marrakech",60,50,1080,K,104) + logo(60,806,0) + p("Site vitrine en ligne<br>en 2 à 5 jours",60,300,340,K)),
"02-site-ecommerce-maroc": (C, svg(bar(690,-120,1200,B,170)) + scr("dental",620,130,700,600) + h1("Site<br>e<span style='display:inline-block;width:.26em;height:.13em;background:currentColor;margin:0 .05em .27em'></span>commerce<br>au Maroc",60,50,520,K,124)
   + p("Catalogue, stock,<br>commandes et<br>paiement par carte",60,440,430,K) + cap("Projet : Dental Pro, matériel dentaire",60,745,K) + logo(60,790,0,1)),
"03-agence-seo-marrakech": (K, svg(bar(75,690,130,"#fff",92), bar(255,560,260,"#fff",92), bar(455,390,430,C,92), bar(700,150,670,B,92))
   + h1("Agence SEO<br>à Marrakech",60,50,640,"#fff",120) + p("Technique,<br>contenu et liens.<br>Suivi à 30 jours.",880,600,290,"#fff") + logo(838,806,1)),
"04-site-vitrine": (B, scr("mednoukhal-d",60,60,1080,520) + tel("mednoukhal-m",850,300,250) + h1("Site vitrine",60,606,740,"#fff",128)
   + p("Vos services, vos photos, vos contacts",60,738,560,"#fff") + logo(60,804,0,1)),
"05-boutique-shopify": (W, svg(st("M720,380 V250 A140,140 0 0 1 1000,250 V380",B,54), st("M640,390 H1080 L1140,800 H580 Z",C,110).replace('fill="none"',f'fill="{C}"'), st("M760,520 A100,100 0 0 0 960,520","#fff",60))
   + h1("Boutique<br>Shopify",60,50,520,K,132) + p("Produits, commandes et fiches prêtes pour Google",60,320,410,K) + logo(60,806,0)),
"06-application-web-saas": (K, svg(bar(820,-60,460,C,120), bar(1010,-60,460,B,120)) + h1("Application<br>web et SaaS",60,50,700,"#fff",128)
   + p("Tableaux de bord, portails clients, facturation",60,325,470,"#fff")
   + '<div style="left:60px;top:500px;width:520px;height:230px;background:#fff;border-radius:20px"></div><div style="left:620px;top:500px;width:520px;height:230px;background:#fff;border-radius:20px"></div>'
   + img("images/partners/hssabek-hd.webp",140,578,360) + img("images/partners/monasso-hd.webp",700,574,360) + logo(60,806,1) + cap("Deux SaaS conçus et développés par nous",730,820,"#fff")),
"07-refonte-site-web": (C, svg(bar(-40,520,460,B,130)) + scr("ama-d",330,300,1000,720) + tel("ama-m",130,360,240) + h1("Refonte de site web",60,50,1080,K,122)
   + p("Nouveau design, redirections prévues",60,178,700,K) + logo(775,176,0,1)),
"08-site-web-tourisme": (W, scr("mq-d",60,60,640,500) + tel("mq-m",730,60,215) + tel("ama-m",965,60,215) + svg(peak(840,690,420,C,96), peak(1010,630,480,B,96))
   + h1("Site web<br>tourisme",60,590,620,K,110) + logo(60,812,0)),
"09-site-web-ecole": (K, svg(st("M610,380 L860,500 L1110,380",C,120), st("M610,570 L860,690 L1110,570",B,120), st("M610,760 L860,880 L1110,760","#fff",120)) + tel("gls-m",100,-50,370)
   + h1("Site web<br>pour école",550,50,600,"#fff",118) + logo(112,806,1)),
"10-site-immobilier": (B, svg(st("M70,560 L600,240 L1130,560","#fff",96)) + scr("akoubri-d",210,520,780,440) + h1("Site immobilier",60,50,720,"#fff",112)
   + p("Annonces, recherche de biens, demandes",60,178,560,"#fff") + logo(775,60,0,1)),
"11-site-web-sante": (W, svg(st("M810,210 L810,690",C,200), st("M570,450 L1050,450",C,200), st("M810,390 L810,510",B,200))
   + h1("Site web<br>santé",60,50,520,K,140) + p("Cabinets et cliniques.<br>Rendez-vous en ligne.",60,640,400,K) + logo(60,806,0)),
"12-fiche-google-seo-local": (C, svg(st("M676,420 L860,790 L1044,420",B,130), f'<circle cx="860" cy="330" r="205" stroke="{K}" stroke-width="130" fill="{C}"/>', '<circle cx="860" cy="330" r="62" fill="#fff"/>')
   + h1("Fiche<br>Google<br>et SEO<br>local",60,50,520,K,138) + p("Apparaître quand un client cherche près de lui",60,640,420,K) + logo(60,790,0,1)),
"13-audit-seo-gratuit": (B, svg(st("M1090,640 L1230,780",C,120), f'<circle cx="840" cy="390" r="330" stroke="#fff" stroke-width="90" fill="{B}"/>') + tel("analyzer-m",695,170,290)
   + h1("Audit<br>SEO<br>gratuit",60,50,370,"#fff",128) + p("Votre site noté en 30 secondes environ",60,470,360,"#fff") + logo(60,790,0,1)),
}
sys.path.insert(0, str(HERE)); import concepts; CARDS.update(concepts.make(sys.modules[__name__]))   # the idea-led cards replace the first drafts
PHOTOS = [("creation-site-web-architecte-marrakech","Akoubri, architecte à Marrakech","akoubri-d"),("site-web-agence-voyage-marrakech","Authentic Morocco Adventures, circuits","ama-d"),
 ("site-web-dmc-maroc","Morocco Quest, agence de voyage","mq-d"),("site-web-videaste-marrakech","Med Noukhal, vidéaste à Marrakech","mednoukhal-d"),
 ("site-web-ecole-de-langues","GLS Sprachenzentrum, école d'allemand","gls-d"),("site-ecommerce-dentaire","Dental Pro, boutique en ligne","dental"),("analyseur-site-web-seo","Notre audit SEO gratuit","analyzer-d")]
def strip(name, k):
    return (W, f'<div class="s" style="left:0;top:0;width:1200px;height:819px;border-radius:0"><img src="{SH[k]}"></div><div style="left:0;top:819px;width:1200px;height:81px;background:{K}"></div>'
      + f'<svg width="1200" height="81" style="left:0;top:819px">{bar(24,14,53,C,20)}{bar(56,14,53,B,20)}</svg>'
      + f'<div style="left:120px;top:843px;color:#fff;font:700 31px/1.1 Sa">{name}</div>' + logo(850,838,1))
JS = """document.fonts.ready.then(async()=>{await Promise.all([...document.images].map(i=>i.decode()));let bad='';
for(const h of document.querySelectorAll('.fit')){let f=parseFloat(h.style.fontSize);while(h.scrollWidth>+h.dataset.w&&f>40){f-=2;h.style.fontSize=f+'px'}}
const T=[...document.querySelectorAll('h1,p,.c,.l')].map(e=>{const r=document.createRange();r.selectNodeContents(e);const b=r.getBoundingClientRect();return [e.className||e.tagName,b.left,b.top,b.right,b.bottom]});
T.forEach((a,i)=>{if(a[1]<0||a[2]<0||a[3]>1190||a[4]>895)bad+=' off:'+a[0];T.slice(i+1).forEach(b=>{if(a[1]<b[3]&&b[1]<a[3]&&a[2]+8<b[4]&&b[2]+8<a[4])bad+=' hit:'+a[0]+'/'+b[0]})});document.body.dataset.fit=bad||'ok'})"""
def marks(b):
    pg = b.new_page(viewport={"width":680,"height":320})
    for f, o in (("logo","mark"),("logo-white","mark-white")):
        s = (PUB/f"{f}.svg").read_text(encoding="utf-8").replace('width="220" height="150"','width="680" height="320"')
        pg.set_content(f'<body style="margin:0;background:transparent">{s}'); pg.evaluate("()=>{const s=document.querySelector('svg');s.pauseAnimations();s.setCurrentTime(1.7)}")
        im = Image.open(BytesIO(pg.screenshot(omit_background=True))); im.crop(im.getbbox()).save(HERE/"_work"/f"{o}.png")
def crops():
    for k, (src, y) in CROP.items():
        im = Image.open(src).convert("RGB"); im.crop((0, y, im.width, min(im.height, y + im.width*3))).save(HERE/"_work"/f"{k}.png")
def run(jobs):
    with sync_playwright() as pw:
        b = pw.chromium.launch(); pg = b.new_page(viewport={"width":1200,"height":900})
        for d, s, (bg, html) in jobs:
            f = HERE/"_work"/f"{s}.html"; f.write_text(f'<!doctype html><meta charset=utf-8><style>{CSS}</style><body style="background:{bg}">{html}<script>{JS}</script>', encoding="utf-8")
            pg.goto(u(f)); pg.wait_for_function("document.body.dataset.fit"); print(d, s, pg.evaluate("document.body.dataset.fit"))
            Image.open(BytesIO(pg.screenshot())).convert("RGB").save(HERE/d/f"{s}.jpg", quality=92, subsampling=0, optimize=True)
        b.close()
if __name__ == "__main__":
    for d in ("posts","photos","_work"): (HERE/d).mkdir(exist_ok=True)
    (HERE/"_work/.gitignore").write_text("*\n")
    with sync_playwright() as pw: b = pw.chromium.launch(); marks(b); b.close()
    crops()
    J = [("posts",k,v) for k,v in CARDS.items()] + [("photos",s,strip(n,k)) for s,n,k in PHOTOS]
    if len(sys.argv) > 1: J = [j for j in J if any(a in j[1] for a in sys.argv[1:])]
    with ThreadPoolExecutor(3) as ex: list(ex.map(run, [J[i::3] for i in range(3) if J[i::3]]))
