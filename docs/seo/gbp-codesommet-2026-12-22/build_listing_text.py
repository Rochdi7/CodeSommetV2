"""Writes LISTING_TEXT.md for the CodeSommet Google listing and refuses text over the limits."""
import pathlib, sys
sys.stdout.reconfigure(encoding="utf-8")
HERE = pathlib.Path(__file__).resolve().parent; S = "https://codesommet.com"
UTM = "?utm_source=google&utm_medium=organic&utm_campaign="
BIO = ("CodeSommet est une agence web à Marrakech, active depuis 2018. Nous faisons la création de sites web au Maroc : site vitrine, site e-commerce, "
 "boutique Shopify, application web et plateforme SaaS sur mesure. Notre agence SEO travaille le référencement naturel de votre site et votre fiche Google, "
 "pour les recherches faites à Marrakech, Casablanca, Rabat, Tanger ou Agadir. Parmi nos réalisations : un cabinet d'architecture, des agences de voyage, "
 "une école de langues et une boutique de matériel dentaire. Un site vitrine est livré en 2 à 5 jours après validation du périmètre. Devis gratuit sous 24 heures, en français, arabe ou anglais.")
# num, name, description, keyword, ma volume, page
SV = [
("01","Création de site web à Marrakech","Création de site web à Marrakech pour entreprises, commerces et indépendants. Design, développement, version mobile et SEO de base inclus. Site vitrine livré en 2 à 5 jours après validation du périmètre.","création site web marrakech","590","/creation-site-web-marrakech"),
("02","Création de site e-commerce au Maroc","Site e-commerce sur mesure au Maroc : catalogue, variantes, stock, commandes et livraison. Paiement par carte marocaine via le CMI (contrat avec votre banque), Stripe ou PayPal.","e-commerce maroc","480","/services/creation-site-ecommerce-maroc"),
("03","Agence SEO à Marrakech : référencement naturel","Référencement naturel sur Google : audit technique, mots-clés, contenu et liens. Vous voyez chaque mois ce qui a été fait et ce que cela a produit.","agence seo marrakech (agence seo maroc : 880)","320","/services/agence-seo-maroc"),
("04","Création de site vitrine","Site vitrine pour présenter votre activité, vos services et vos coordonnées, et recevoir des appels et des demandes de devis. Livré en 2 à 5 jours, ou en 2 jours avec la formule express.","site vitrine","140","/creation-site-web-marrakech"),
("05","Boutique Shopify","Création de boutique Shopify au Maroc : thème, fiches produits, collections et SEO technique. Nous vous montrons comment gérer vos produits et vos commandes.","shopify maroc","320","/services/creation-site-ecommerce-maroc"),
("06","Développement d'application web et SaaS","Application web sur mesure : tableau de bord, portail client, CRM, outil de devis ou plateforme SaaS avec abonnements. Nous avons conçu Hssabek (facturation) et Mon Asso (associations).","developpement application web","30","/services/developpement-saas"),
("07","Refonte de site web","Refonte de votre site actuel : nouveau design, version mobile et vitesse. Un plan de redirection protège les pages déjà bien classées sur Google.","refonte site web","20","/devis-site-web"),
("08","Site web pour agence de voyage","Site web pour agence de voyage, guide ou tour-opérateur au Maroc : circuits, activités, demandes de réservation, WhatsApp et plusieurs langues.","non mesuré","–","/realisations/morocco-quest"),
("09","Site internet pour école et centre de formation","Site internet pour école, centre de langues ou de formation : programmes, inscriptions en ligne, espace étudiant et tableau de bord de gestion.","non mesuré","–","/services/creation-site-internet-ecole"),
("10","Création de site immobilier","Site immobilier pour agences et promoteurs : recherche de biens, annonces, espace agents et suivi des demandes.","site immobilier maroc","170","/services/creation-site-immobilier"),
("11","Site web pour cabinet médical et clinique","Site web pour cabinet, clinique ou centre médical : présentation des soins, horaires et prise de rendez-vous en ligne.","non mesuré","–","/services/agence-web-sante"),
("12","Fiche Google Business Profile et SEO local","Optimisation de votre fiche Google : catégories, services, description, photos et posts, avec des informations identiques sur votre site. Travail sur les recherches « service + ville ».","fiche google my business","140","/services/agence-seo-maroc"),
("13","Audit SEO de site web","Audit SEO de votre site : balises, vitesse, sécurité et données structurées. L'analyse automatique est gratuite sur notre site ; l'audit complet est livré sous 5 jours.","audit seo","110","/outils/analyseur-site-web"),
]
POSTS = [
("mer. 23 déc.","01","Un site vitrine à Marrakech en 2 à 5 jours, c'est possible quand le périmètre est clair. Préparez votre logo, la liste de vos services et quelques photos. Nous nous occupons du design, du développement, de la version mobile et du SEO de base. Devis gratuit sous 24 heures.","/creation-site-web-marrakech"),
("sam. 26 déc.","13","Votre site est-il prêt pour 2027 ? Notre analyseur vérifie le SEO, la vitesse et la sécurité en 30 secondes environ, puis explique comment corriger chaque point. C'est gratuit et sans inscription.","/outils/analyseur-site-web"),
("mer. 30 déc.","02","Vous voulez encaisser par carte marocaine sur votre boutique en ligne ? Il faut d'abord un contrat de vente à distance avec votre banque, puis des conditions de vente, une politique de retour et des mentions légales sur le site. Ensuite, nous connectons le paiement CMI.","/services/creation-site-ecommerce-maroc"),
("sam. 2 janv.","12","Quand un client cherche un service près de lui, Google montre d'abord des fiches. Vérifiez trois choses sur la vôtre : la catégorie principale, des horaires à jour et des photos récentes. Nous optimisons votre fiche Google et la relions à votre site.","/services/agence-seo-maroc"),
("mer. 6 janv.","08","Morocco Quest et Authentic Morocco Adventures vendent des circuits à des voyageurs du monde entier. Leurs sites montrent les circuits, les activités et une demande de réservation simple. Voir le projet Morocco Quest.","/realisations/morocco-quest"),
("sam. 9 janv.","03","Aucune agence sérieuse ne garantit la première place sur Google. Nous nous engageons sur une méthode : audit technique, mots-clés vérifiés pour le Maroc, pages améliorées et un suivi clair. Les premiers mouvements apparaissent souvent entre le deuxième et le quatrième mois.","/services/agence-seo-maroc"),
("mer. 13 janv.","06","Quand un tableur ne suffit plus, une application web prend le relais. Hssabek gère les devis, factures et stocks des TPE et PME. Mon Asso gère les membres et cotisations d'une association. Nous avons conçu et développé les deux.","/services/developpement-saas"),
("sam. 16 janv.","09","GLS Sprachenzentrum enseigne l'allemand au Maroc. Nous avons réalisé son site et son tableau de bord de gestion, avec vérification des certificats par QR code.","/realisations/gls-sprachenzentrum"),
]
L=[];w=L.append;bad=[]
def ck(n,t,m):
    if len(t)>m: bad.append((n,len(t)))
    return len(t)
f=lambda n:"posts/"+next(p.name for p in (HERE/"posts").glob(n+"-*.jpg"))
w("# CodeSommet : textes de la fiche Google, 22 décembre 2026\n\nGénéré par `build_listing_text.py`. Les faits viennent des pages du site. Volumes : recherches mensuelles moyennes au Maroc, Semrush (relevés d'octobre à décembre 2026).\n")
w(f"## 1. Description (bio)\n\n{ck('bio',BIO,750)} caractères sur 750.\n\n```\n{BIO}\n```\n")
w("""## 2. Informations

| Champ | Valeur |
|---|---|
| Nom | `CodeSommet`, sans mot-clé ajouté (risque de suspension) |
| Catégorie principale | Concepteur de sites Web |
| Catégories secondaires | Service de marketing sur Internet ; Éditeur de logiciels |
| Téléphone | +212 632 58 20 96 |
| Site web | `https://codesommet.com/creation-site-web-marrakech?utm_source=google&utm_medium=organic&utm_campaign=fiche` |
| Lien de rendez-vous | `https://codesommet.com/devis-site-web?utm_source=google&utm_medium=organic&utm_campaign=fiche-devis` |
| Année d'ouverture | 2018 |
| Zone desservie | Marrakech, Casablanca, Rabat, Tanger, Agadir |
| Adresse | Afficher seulement si vous recevez des clients sur place. Sinon, masquer l'adresse et garder la zone desservie. |
| Horaires | Lundi à vendredi, 9 h à 18 h (comme sur la page Contact du site) |

Choisir l'intitulé Google le plus proche si une catégorie porte un nom légèrement différent.
""")
w("## 3. Services\n\nModifier le service s'il existe déjà avec le même sens. L'ajouter seulement s'il manque.\n")
for n,a,d,k,v,url in SV: w(f"### {n}. {a}\n\n```\n{d}\n```\n{ck(a,d,300)} caractères · mot-clé : {k} · {v}\n")
w("## 4. Produits\n\nLa section Produits accepte une image et un lien : c'est la meilleure place pour ces visuels. Même nom et même texte que le service, sans prix, bouton « En savoir plus ».\n\n| Produit | Image | Lien |\n|---|---|---|")
for n,a,d,k,v,url in SV: w(f"| {a} | `{f(n)}` | {S}{url}{UTM}fiche-produit |")
w("\n## 5. Posts\n\nDeux par semaine pendant quatre semaines. Bouton « En savoir plus ». Pas de téléphone dans le texte.\n")
for day,n,x,url in POSTS: w(f"### {day} : `{f(n)}`\n\n```\n{x}\n```\nLien : {S}{url}{UTM}fiche-post\n"); ck("post"+n,x,1500)
w("""## 6. Demande d'avis

À envoyer par WhatsApp à chaque client livré, sans rien offrir en échange (Google l'interdit).

```
Bonjour [prénom], merci pour votre confiance. Si vous avez deux minutes, un avis Google nous aide beaucoup : [lien avis]. Dites quel projet nous avons fait ensemble et ce que cela a changé pour vous. Merci, l'équipe CodeSommet
```""")
if bad: sys.exit(f"over limit: {bad}")
(HERE/"LISTING_TEXT.md").write_text("\n".join(L)+"\n",encoding="utf-8",newline="\n")
print("\n".join(sorted({S+x[-1] for x in SV+POSTS}|{S+"/devis-site-web"}))); print("bio",len(BIO),file=sys.stderr)
