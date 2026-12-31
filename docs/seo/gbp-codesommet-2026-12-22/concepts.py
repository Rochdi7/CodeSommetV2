"""One idea per card. Each function returns (background, html); helpers come from build_visuals."""
def bar_(v, *a): return v.bar(*a)
def make(v):
    C,B,K,W = v.C,v.B,v.K,v.W; svg,st,h1,p,cap,logo,scr,tel,u,SH = v.svg,v.st,v.h1,v.p,v.cap,v.logo,v.scr,v.tel,v.u,v.SH
    box = lambda x,y,w,h,css="",t="": f'<div style="left:{x}px;top:{y}px;width:{w}px;height:{h}px;{css}">{t}</div>'
    ak = lambda n: u(v.CAP/f"akoubri/{n:02}.jpg")
    def bars(x, y, w, h, col):
        o, i, cx = [], 0, x
        for i, k in enumerate("3121132112312113211231121321"*4):
            if cx + int(k)*3 > x+w: break
            o.append(f'<rect x="{cx}" y="{y}" width="{int(k)*3}" height="{h}" fill="{col}"/>'); cx += int(k)*3 + (3 if i%3 else 6)
        return "".join(o)
    out = {}

    # 01 creation = an address: the blue enamel street plaque of Moroccan medinas
    dot = "".join(f'<circle cx="{x}" cy="{y}" r="11" fill="#cfe6f6"/><circle cx="{x}" cy="{y}" r="4" fill="{K}"/>' for x in (46,1034) for y in (46,434))
    pl = (f'<div style="position:absolute;inset:0;background:{B};border-radius:22px;box-shadow:0 16px 0 #cfd6da"></div><div style="position:absolute;inset:20px;border:7px solid #fff;border-radius:12px"></div>'
      f'<svg width="1080" height="480" style="position:absolute;left:0;top:0">{dot}</svg><div style="position:absolute;left:0;top:56px;width:1080px;text-align:center;color:#fff"><div dir="rtl" style="font:700 92px/1.25 \'Segoe UI\',Tahoma,sans-serif">زنقة موقعكم</div>'
      f'<div style="font:700 108px/1.05 Ph;margin-top:16px;letter-spacing:-.01em">RUE DE VOTRE SITE</div><div style="font:700 42px/1 Sa;margin-top:34px;color:#fff">www.votre-entreprise.ma</div></div>')
    out["01-creation-site-web-marrakech"] = (W, box(60,56,1080,480,"",pl) + h1("Création de site web<br>à Marrakech",60,592,1080,K,112) + p("Donnez une adresse à votre entreprise.",60,812,640,K) + logo(838,804,0))

    # 02 e-commerce = the phone at 2 a.m., orders still coming in
    nt = "".join(box(560,390+i*122,580,106,f"background:{bg};border-radius:24px;color:{K};padding:20px 24px;display:flex;align-items:center",
      f'<svg width="60" height="60" style="margin-right:20px;flex:none"><rect width="60" height="60" rx="15" fill="{K}"/>{st("M17,31 L27,41 L44,20",C,7)}</svg><div style="flex:1"><div style="font:700 29px/1.2 Sa">Nouvelle commande</div><div style="font:500 24px/1.3 Sa;color:#333">{c}</div></div><div style="font:500 22px/1 Sa;color:#444;align-self:flex-start;padding-top:6px">{h}</div>')
      for i,(c,h,bg) in enumerate((("Tanger","02:14","#fff"),("Casablanca","01:52","#fff"),("Agadir","00:37","#BFE9FB"),("Rabat","23:48","#7CD3F7"))))
    out["02-site-ecommerce-maroc"] = (K, box(560,40,580,300,"color:#fff;text-align:center;font:700 270px/300px Ph;letter-spacing:-.04em","02:14") + nt
      + h1("Site<br>e<span style='display:inline-block;width:.26em;height:.13em;background:currentColor;margin:0 .05em .27em'></span>commerce<br>au Maroc",60,50,460,"#fff",124)
      + p("Vous dormez. Votre boutique en ligne, non.",60,420,400,"#fff") + logo(60,806,1))

    # 03 seo = climbing the results, position by position
    nb = "".join(f'<text x="{x}" y="{y}" font-family="Ph" font-weight="700" font-size="54" fill="{f}" text-anchor="middle">{n}</text>' for x,y,n,f in ((125,709,"9",K),(356,579,"6",K),(622,409,"3",K),(960,169,"1","#fff")))
    out["03-agence-seo-marrakech"] = (K, svg(bar_(v,75,690,130,"#fff",92), bar_(v,255,560,260,"#fff",92), bar_(v,455,390,430,C,92), bar_(v,700,150,670,B,92), nb)
      + h1("Agence SEO<br>à Marrakech",60,50,640,"#fff",120) + p("Chaque position gagnée se travaille.",880,640,280,"#fff") + logo(838,806,1))

    # 04 vitrine = shop window: the website fills the glass, the sign hangs on it
    out["04-site-vitrine"] = (B, scr("mednoukhal-d",0,0,1200,570,0) + svg(st("M925,440 L1010,352 L1095,440","#fff",5), '<circle cx="1010" cy="352" r="9" fill="#fff"/>')
      + box(880,436,260,116,"background:#fff;border-radius:14px;display:flex;align-items:center;justify-content:center;font:700 62px/1 Ph;transform:rotate(-3deg)","OUVERT")
      + h1("Site vitrine",60,614,760,"#fff",144) + p("Votre commerce a une vitrine.<br>Votre site aussi.",60,776,560,"#fff") + logo(775,788,0,1))

    # 05 Shopify = the receipt for a finished shop
    zig = "M0,0 H500 V845 " + " ".join(f"L{500-25*k-12.5},{820 if k%1==0 else 845} L{500-25*(k+1)},845" for k in range(20)) + " Z"
    rows = "".join(f'<div style="display:flex;justify-content:space-between;padding:15px 0;border-bottom:2px dashed #c9c9c9"><span>{a}</span><span>{b}</span></div>' for a,b in (("Thème à vos couleurs","1"),("Fiches produits","1"),("Collections","1"),("Commandes","1"),("SEO technique","1")))
    rec = f'<svg width="500" height="850" style="position:absolute;left:0;top:0"><path d="{zig}" fill="#fff"/>{bars(48,690,404,82,K)}</svg><div style="position:absolute;left:48px;top:100px;width:404px;font:500 28px/1.2 Sa;color:{K}"><div style="font:700 50px/1 Ph;text-align:center;margin-bottom:26px">VOTRE BOUTIQUE</div>{rows}<div style="display:flex;justify-content:space-between;font:700 50px/1 Ph;margin-top:34px"><span>TOTAL</span><span>PRÊTE</span></div></div>'
    out["05-boutique-shopify"] = (C, box(610,-50,500,850,"transform:rotate(5deg)",rec) + h1("Boutique<br>Shopify",60,50,500,K,138)
      + p("On livre la boutique, vous encaissez les ventes.",60,330,400,K) + logo(60,790,0,1))

    # 06 app = the spreadsheet that has gone too far
    cw, rh, ox, oy = 190, 60, 60, 44; g = f'<rect width="1200" height="{oy}" fill="#ececec"/><rect width="{ox}" height="900" fill="#ececec"/>'
    for i in range(7): g += f'<path d="M{ox+i*cw},0 V900" stroke="#cfcfcf" stroke-width="2"/><text x="{ox+i*cw+cw/2}" y="31" font-family="Sa" font-size="24" fill="#777" text-anchor="middle">{"ABCDEFG"[i]}</text>'
    for j in range(15): g += f'<path d="M0,{oy+j*rh} H1200" stroke="#cfcfcf" stroke-width="2"/><text x="30" y="{oy+j*rh+39}" font-family="Sa" font-size="22" fill="#777" text-anchor="middle">{j+1}</text>'
    cell = lambda c,r,t,f="#555": f'<text x="{ox+c*cw+12}" y="{oy+r*rh+40}" font-family="Sa" font-size="25" fill="{f}">{t}</text>'
    err = "".join(cell(c,r,t,B if t[0]=="#" else "#666") for c,r,t in ((4,0,"clients_v7"),(5,0,"FINAL_v2"),(4,1,"#REF!"),(5,1,"à vérifier"),(5,2,"#REF!"),(4,3,"???"),(5,4,"#N/A"),(4,5,"#REF!"),(0,6,"stock"),(1,6,"#VALEUR!"),(2,6,"demander à Ali"),(4,6,"doublon"),(5,6,"#REF!")))
    lg = lambda x, f, w, t: box(x,520,520,210,"background:#fff;border-radius:18px;display:flex;align-items:center;justify-content:center",f'<img src="{u(v.PUB/f)}" style="width:{w}px">')
    out["06-application-web-saas"] = ("#fff", svg(g, err) + box(62,106,756,236,"background:#fff") + h1("Application<br>web et SaaS",76,116,740,K,122) + svg(f'<rect x="60" y="104" width="760" height="240" fill="none" stroke="{B}" stroke-width="6"/><rect x="812" y="336" width="16" height="16" fill="{B}"/>')
      + box(0,470,1200,430,f"background:{K}") + lg(60,"images/partners/hssabek-hd.webp",320,"") + lg(620,"images/partners/monasso-hd.webp",320,"")
      + logo(60,806,1) + p("Quand le tableur ne suffit plus.",620,806,540,"#fff"))

    # 07 refonte = the old site and the new one, cut on the slope of the M
    old = '''<div style="position:absolute;inset:0;background:#c6c6c6;font-family:'Times New Roman',serif;color:#000;padding:34px 40px"><div style="background:#000080;color:#ff0;font-size:42px;font-weight:700;padding:16px 20px;width:640px">Bienvenue sur notre site !!!</div>
    <div style="display:flex;gap:26px;margin-top:24px"><div style="width:180px;font-size:27px;line-height:1.75;color:#00e;text-decoration:underline">Accueil<br>Qui sommes nous<br>Photos (3)<br>Livre d'or<br>Contact</div><div style="width:330px;font-size:25px;line-height:1.3">Notre site est en construction.<br><br><span style="color:#c00;font-weight:700">NOUVEAU !</span> Mise à jour du 14/03/2009<br><br><span style="background:#000;color:#0f0;font-family:'Courier New';padding:5px 10px">0004217</span> visiteurs</div></div></div>'''
    out["07-refonte-site-web"] = (K, box(0,0,1200,610,"overflow:hidden",old + f'<div style="position:absolute;inset:0;clip-path:polygon(787px 0,1200px 0,1200px 610px,550px 610px)"><img src="{SH["ama-d"]}" style="position:absolute;left:330px;top:0;height:790px"></div>')
      + svg(st("M795,-20 L550,610",C,26)) + box(0,610,1200,290,f"background:{K}") + h1("Refonte de site web",60,650,1080,"#fff",124) + p("Même adresse, même activité. Nouveau site.",60,800,680,"#fff") + logo(838,806,1))

    # 08 tourisme = boarding pass from Marrakech (RAK) to the web
    f = lambda a,b: f'<div><div style="font:500 21px/1.3 Sa;color:#666">{a}</div><div style="font:700 29px/1.15 Sa;color:{K}">{b}</div></div>'
    bp = (f'<div style="position:absolute;inset:0;background:#fff;border-radius:30px;overflow:hidden"><div style="position:absolute;left:0;top:0;width:790px;height:78px;background:{K};color:#fff;font:700 30px/78px Sa;padding-left:42px">Carte d\'embarquement</div>'
      f'<div style="position:absolute;left:38px;top:112px;font:700 172px/1.02 Ph;color:{K};letter-spacing:-.03em">RAK</div><div style="position:absolute;left:404px;top:117px;font:700 163px/1.02 Ph;color:{B};letter-spacing:-.03em">WWW</div>'
      f'<svg width="790" height="440" style="position:absolute;left:0;top:0">{st("M322,202 H376 M352,177 L378,202 L352,227",C,14)}{bars(42,396,706,46,K)}</svg>'
      f'<div style="position:absolute;left:42px;top:302px;width:706px;display:flex;justify-content:space-between">{f("Passager","Votre agence")}{f("Départ","Marrakech")}{f("Arrivée","Le monde entier")}</div>'
      f'<div style="position:absolute;left:790px;top:0;width:330px;height:470px;overflow:hidden;border-left:5px dashed #0F0F0F"><img src="{SH["mq-m"]}" style="width:330px;margin-top:-20px"></div></div>')
    out["08-site-web-tourisme"] = (C, box(40,70,1120,470,"transform:rotate(-3deg)",bp) + h1("Site web tourisme",60,630,1080,K,132) + p("Circuits, activités et demandes de réservation",60,775,440,K) + logo(775,790,0,1))

    # 09 ecole = a page of Seyes ruled paper, marked by the teacher
    l = "".join(f'<path d="M0,{y} H1200" stroke="{B}" stroke-width="{2.4 if k%4==0 else 1}" opacity="{.55 if k%4==0 else .3}"/>' for k,y in enumerate(range(10,900,30))) + "".join(f'<path d="M{x},0 V900" stroke="{B}" stroke-width="1.6" opacity=".35"/>' for x in range(170,1200,120))
    out["09-site-web-ecole"] = ("#fff", svg(l, f'<path d="M150,0 V900" stroke="{C}" stroke-width="5"/>') + h1("Site web<br>pour école",185,112,590,K,128).replace('style="left','style="line-height:120px;left')
      + p("Programmes, inscriptions en ligne et espace étudiant",187,404,470,K) + '<div style="left:810px;top:70px;transform:rotate(6deg)"><div style="position:relative">'+tel("gls-m",0,0,330)+'</div></div>'
      + svg(f'<g transform="rotate(-9 420 660)"><path d="M300,560 C420,520 590,560 590,650 C590,745 430,775 320,745 C225,718 220,600 330,548" stroke="{C}" stroke-width="13" fill="none" stroke-linecap="round"/><text x="412" y="690" font-family="Ph" font-weight="700" font-size="104" fill="{C}" text-anchor="middle">20/20</text></g>') + logo(185,806,0))

    # 10 immobilier = a building where every window is a listing
    X0, Y0, ww, hh, gx, gy = 588, 60, 164, 190, 30, 34; pics = {(0,0):15,(1,1):2,(2,0):6,(0,2):11,(2,2):9,(1,3):4,(0,3):7,(2,3):0}
    win = ""
    for r in range(4):
        for c in range(3):
            x, y = X0+c*(ww+gx), Y0+r*(hh+gy)
            if (c,r) in pics: win += box(x,y,ww,hh,f"background:url('{ak(pics[(c,r)])}') center/cover")
            else:
                t, bg, fg = {(1,0):("À<br>louer",C,K),(0,1):("À<br>vendre","#fff",K),(2,1):("Visite<br>samedi","#2b2b2b","#8a8a8a"),(1,2):("Vendu",B,"#fff")}[(c,r)]
                win += box(x,y,ww,hh,f"background:{bg};color:{fg};font:700 41px/1 Ph;text-transform:uppercase;padding:16px 15px;display:flex;align-items:flex-end",f"<div>{t}</div>")
            win += box(x-8,y+hh,ww+16,9,"background:#3a3a3a")
    out["10-site-immobilier"] = (C, box(550,0,650,900,f"background:{K}") + win + h1("Site<br>immobilier",60,50,460,K,140) + p("Chaque bien a sa fenêtre&nbsp;: photos, détails et demande de visite.",60,340,420,K)
      + cap("Images : Akoubri, architecte",60,745,K) + logo(60,790,0,1))

    # 11 sante = a week of appointments; the booked slots draw the cross
    s, gp, x0, y0 = 122, 12, 508, 120; days = ("lun.","mar.","mer.","jeu.","ven."); hrs = ("9:00","10:00","11:00","14:00","15:00"); q = ""
    for j, d in enumerate(days): q += box(x0+j*(s+gp),y0-46,s,34,f"font:700 25px/1 Sa;text-align:center;color:{K}",d)
    for r in range(5):
        for c in range(5):
            on, mid = r==2 or c==2, r==2 and c==2
            q += box(x0+c*(s+gp),y0+r*(s+gp),s,s,f"border-radius:16px;padding:13px 14px;font:700 27px/1 Sa;background:{K if mid else C if on else '#fff'};color:{'#fff' if mid else K if on else '#9a9a9a'}",hrs[r]+('<br><span style="font:500 20px/1.9 Sa">Confirmé</span>' if mid else ""))
    out["11-site-web-sante"] = ("#E9F6FD", q + h1("Site web<br>santé",60,50,400,K,136) + p("Vos patients prennent rendez-vous en ligne, même quand le cabinet est fermé.",60,340,380,K) + logo(60,806,0))

    # 12 fiche google = the pin lands on a street plan drawn with the logo's slope
    S = "#4CC6F4"; rd = "".join(st(f"M{x},920 L{x+365},-20",S,w) for x,w in ((330,30),(520,58),(745,26),(960,44))) + "".join(st(f"M380,{y} L1240,{y-150}",S,w) for y,w in ((250,44),(480,24),(690,50),(900,28)))
    out["12-fiche-google-seo-local"] = (C, svg(rd, f'<ellipse cx="860" cy="826" rx="120" ry="26" fill="{K}" opacity=".22"/>', f'<path d="M860,820 C790,690 640,560 640,360 A220,220 0 0 1 1080,360 C1080,560 930,690 860,820 Z" fill="{K}"/>', '<circle cx="860" cy="358" r="150" fill="#fff"/>')
      + f'<img src="{u(v.HERE/"_work/mark.png")}" style="left:762px;top:{358-42}px;width:196px">' + h1("Fiche<br>Google<br>et SEO<br>local",60,50,520,K,138) + p("Être trouvé quand un client cherche tout près",60,610,400,K) + logo(60,790,0,1))

    # 13 audit = the verdict, line by line
    r = ""
    for i,(t,ok) in enumerate((("Titres",1),("Vitesse",0),("Mobile",1),("Sécurité",1),("Liens",0))):
        y = 34+i*170; r += f'<path d="M560,{y+163} H1160" stroke="#3a3a3a" stroke-width="3"/>' + (st(f"M1040,{y+88} L1066,{y+124} L1118,{y+36}",C,20) if ok else st(f"M1050,{y+38} L1112,{y+122} M1112,{y+38} L1050,{y+122}","#fff",20))
        r += f'<text x="560" y="{y+128}" font-family="Ph" font-weight="700" font-size="122" letter-spacing="-3" fill="{"#fff" if not ok else C}">{t.upper()}</text>'
    out["13-audit-seo-gratuit"] = (K, box(0,0,500,900,f"background:{B}") + svg(r) + h1("Audit<br>SEO<br>gratuit",60,50,390,"#fff",150) + p("Votre site vérifié en 30 secondes environ, avec les corrections à faire.",60,490,370,"#fff") + logo(60,790,0,1))
    return out
