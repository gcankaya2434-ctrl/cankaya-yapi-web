"""30 günlük serinin kapakları: her konuya kendi çizimimiz (SVG); şantiye ve proje yazılarında kendi fotoğraflarımız."""
import subprocess, pathlib, re, html
from PIL import Image
R = pathlib.Path(__file__).resolve().parent.parent
F = R / 'tema/cankaya/assets/font'
LOGO = '/mnt/project-files/tema/logo/cankaya-logo-yatay.png'
metin = (R / 'eklenti/cankaya-ilan/blog-yazilar.php').read_text()
K = [[x.strip() for x in s.split('|')] for s in re.findall(r'^=== (.*)$', metin, re.M)]

O, A, W, D, G = 'url(#o)', '#ffc27f', '#f6efe8', '#2a1a10', '#8a5a36'
def r(x, y, w, h, f, rx=10, ek=''): return f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="{rx}" fill="{f}" {ek}/>'
def c(x, y, rr, f, ek=''): return f'<circle cx="{x}" cy="{y}" r="{rr}" fill="{f}" {ek}/>'
def p(d, f='none', s='', w=0): return f'<path d="{d}" fill="{f}"' + (f' stroke="{s}" stroke-width="{w}" stroke-linecap="round" stroke-linejoin="round"' if s else '') + '/>'
def yazi(x, y, t, b=70, f=D): return f'<text x="{x}" y="{y}" font-family="H" font-weight="700" font-size="{b}" fill="{f}" text-anchor="middle">{t}</text>'
def tik(x, y, k=1): return c(x, y, 46*k, '#2fa05a') + p(f'M{x-22*k} {y}l{16*k} {17*k}l{30*k} {-33*k}', s='#fff', w=13*k)
def ev(x=60, y=90, k=1):
    return f'<g transform="translate({x} {y}) scale({k})">' + p('M0 190L220 10L440 190Z', O) + r(50, 180, 340, 250, W, 8) + r(175, 290, 90, 140, G) + r(85, 225, 72, 66, '#7fb4d6') + r(283, 225, 72, 66, '#7fb4d6') + '</g>'
def bina(x=130, y=30, kat=5):
    s = r(x, y, 270, kat*82+40, W) + r(x-15, y-22, 300, 36, O)
    for i in range(kat-1):
        for j in range(3): s += r(x+25+j*82, y+40+i*82, 56, 54, '#7fb4d6')
    return s + r(x+105, y+kat*82-48, 60, 88, G)
def belge(x=110, y=40, baslik=''):
    s = r(x, y, 320, 430, W, 18) + r(x+40, y+45, 240, 26, O, 13)
    for i in range(5): s += r(x+40, y+115+i*46, 240 if i % 2 == 0 else 180, 18, '#cdbfb2', 9)
    return s + (yazi(x+160, y+390, baslik, 64, '#a34700') if baslik else '')
def mercek(x, y): return c(x, y, 105, 'rgba(160,205,235,.35)', f'stroke="{A}" stroke-width="30"') + p(f'M{x+78} {y+78}l90 90', s=A, w=46)
def anahtar(x, y): return c(x, y, 80, 'none', f'stroke="{O}" stroke-width="48"') + r(x+80, y-22, 230, 44, O, 22) + r(x+235, y+10, 34, 74, O) + r(x+180, y+10, 34, 52, O)
def dukkan():
    s = r(80, 190, 400, 280, W) + r(60, 110, 440, 90, O, 16)
    for i in range(6): s += p(f'M{60+i*73.4} 195q36.7 58 73.4 0Z', A if i % 2 else O)
    return s + r(115, 275, 210, 150, '#7fb4d6') + r(360, 275, 90, 195, G)
def arsa(etiket=''):
    s = p('M40 340L280 220L520 340L280 460Z', '#6f9a4a') + p('M150 340L280 275L410 340L280 405Z', 'none', W, 9)
    for x, y in [(150, 340), (280, 275), (410, 340), (280, 405)]: s += r(x-7, y-52, 14, 52, G, 4) + p(f'M{x+7} {y-52}l46 14l-46 16Z', O)
    return s + (r(180, 60, 200, 100, O, 18) + yazi(280, 135, etiket) if etiket else '')
def musluk(): return r(70, 120, 230, 70, W, 30) + r(230, 120, 70, 170, W, 30) + r(130, 60, 40, 70, O) + r(90, 40, 120, 34, O, 17) + p('M265 330q-52 70 0 100q52-30 0-100Z', '#5aa9e6')
def kamera(): return r(60, 160, 440, 290, W, 46) + r(170, 110, 180, 80, W, 30) + c(280, 305, 112, D) + c(280, 305, 76, '#7fb4d6') + c(312, 272, 22, '#fff') + r(415, 195, 55, 36, O, 12)
def petek(): return ''.join(r(90+i*66, 170, 48, 270, W, 24) for i in range(6)) + r(70, 215, 430, 26, O, 13) + r(70, 375, 430, 26, O, 13) + p('M180 130q-30-40 0-70M290 130q-30-40 0-70M400 130q-30-40 0-70', s=A, w=18)
def kalkan(): return p('M280 30L480 100V260Q470 400 280 480Q90 400 80 260V100Z', O) + yazi(280, 290, 'DASK', 108, '#fff')
def hesap(): return r(130, 50, 300, 430, W, 34) + r(165, 85, 230, 90, D) + yazi(330, 152, '%', 66, A) + ''.join(r(165+j*82, 205+i*86, 64, 64, O if j == 2 else '#cdbfb2', 16) for i in range(3) for j in range(3))
def pasta(a, b): return c(280, 260, 200, W) + p('M280 260V60A200 200 0 0 1 480 260Z', O) + yazi(360, 210, a, 66) + yazi(210, 360, b, 66, '#a34700')
def cetvel(): return ev(75, 0, .93) + r(30, 410, 500, 74, O, 12) + ''.join(r(55+i*38, 410, 7, 44 if i % 3 == 0 else 26, D, 2) for i in range(13))
def kutu(): return r(90, 250, 190, 190, G, 8) + r(165, 250, 40, 190, A, 2) + r(290, 300, 180, 140, '#a86f45', 8) + r(360, 300, 40, 140, A, 2) + r(150, 110, 170, 140, '#c08554', 8) + r(215, 110, 40, 140, A, 2) + p('M440 90L360 220h55l-30 90l110-140h-58Z', O)
def otobus(): return r(40, 130, 480, 270, O, 44) + ''.join(r(75+i*105, 170, 85, 100, '#cfe6f5') for i in range(4)) + r(40, 300, 480, 30, W, 0) + c(145, 410, 55, D, f'stroke="{W}" stroke-width="18"') + c(415, 410, 55, D, f'stroke="{W}" stroke-width="18"') + yazi(280, 100, '16-A · 79-A · 125-A', 54, A)
def telefon(): return r(160, 20, 240, 480, W, 44) + r(180, 70, 200, 370, D, 14) + tik(280, 190, 1.3) + yazi(280, 340, 'EİDS', 72, A) + c(280, 470, 16, '#cdbfb2')
def takvim(): return r(80, 90, 400, 380, W, 30) + r(80, 90, 400, 100, O, 30) + r(150, 55, 30, 80, A, 15) + r(380, 55, 30, 80, A, 15) + yazi(280, 290, 'MART · MAYIS', 46) + yazi(280, 385, 'KASIM', 72, '#a34700')
def liste(): return belge() + ''.join(tik(120, 155+i*92, .7) for i in range(4))

CIZIM = [
    ev(20, 20, .85) + anahtar(170, 440), bina(60, 40) + mercek(350, 300) , ev() + tik(460, 140, 1.3), liste() + mercek(400, 380),
    dukkan() + anahtar(160, 75), arsa('TAPU'), ev() + r(330, 30, 210, 100, O, 20) + yazi(435, 105, 'SATILIK', 48), arsa('İMAR'),
    belge() + anahtar(90, 450), bina(30, 90, 4) + p('M330 90h180v180h-180z', 'none') + c(430, 170, 110, W) + p('M430 170V60A110 110 0 0 1 540 170Z', O),
    belge(baslik='%2 + %2') + tik(440, 90), kamera(), belge() + r(330, 250, 170, 140, O, 22) + p('M365 260v-50a50 50 0 0 1 100 0v50', s=A, w=26) + c(415, 320, 24, D),
    bina() + tik(420, 90, 1.5), pasta('%4', '+KDV'), cetvel(),
    bina(40, 40) + c(420, 360, 105, O) + yazi(420, 388, '₺', 96, '#fff'), petek(), kalkan(), hesap(),
    pasta('½', '½') + p('M280 60V460', s=D, w=12), dukkan() + p('M430 20a70 70 0 0 1 70 70c0 55-70 120-70 120s-70-65-70-120a70 70 0 0 1 70-70Z', O) + c(430, 88, 26, W), kutu(), otobus(),
    telefon(), bina(20, 80, 4) + belge(250, 100, 'TAPU').replace('width="320"', 'width="250"'), None, None,
    bina(40, 40) + mercek(380, 330) + tik(460, 100), takvim(),
]
FOTO = {27: '/mnt/project-files/tema/gorsel/kaynak/santiye/on-iskele.jpg', 28: '/mnt/project-files/tema/gorsel/ana-gorsel-3b-bina.jpg'}
assert len(K) == len(CIZIM) == 30
for i, (adres, baslik, ozet, etiket, ust, turuncu, alt) in enumerate(K, 1):
    if i in FOTO:
        sag = f'<div class=f style="background-image:url(file://{FOTO[i]})"></div>'
    else:
        sag = f'<svg viewBox="0 0 560 520"><defs><linearGradient id=o x1=0 y1=0 x2=0 y2=1><stop offset=0 stop-color="#ffab57"/><stop offset=1 stop-color="#e86f05"/></linearGradient></defs>{CIZIM[i-1]}</svg>'
    pathlib.Path(f'/tmp/hb/k{i}.html').write_text(f"""<!doctype html><meta charset=utf-8><style>
@font-face{{font-family:H;src:url(file://{F}/hind-madurai-Bold.woff2);font-weight:700}}@font-face{{font-family:H;src:url(file://{F}/hind-madurai-SemiBold.woff2);font-weight:600}}
*{{margin:0}}body{{width:1500px;height:1000px;font-family:H;color:#fff;background:radial-gradient(900px 700px at 74% 55%,#7a3a08 0,#2a1a10 55%,#171411 100%);position:relative;overflow:hidden}}
svg{{position:absolute;right:50px;top:250px;width:700px;height:650px;filter:drop-shadow(0 26px 24px rgba(0,0,0,.5))}}
.f{{position:absolute;right:60px;top:260px;width:700px;height:640px;border-radius:36px;background-size:cover;background-position:center;box-shadow:0 30px 40px rgba(0,0,0,.5);border:6px solid #f27a0c}}
h1{{position:absolute;left:84px;top:270px;width:640px;font-size:92px;line-height:1.14}}h1 em{{font-style:normal;color:#ff9a3d;display:block}}
p{{position:absolute;left:84px;top:640px;width:600px;font-size:42px;line-height:1.35;font-weight:600;color:#ebe5df}}
.k{{position:absolute;left:84px;top:90px;font-weight:600;font-size:34px;background:linear-gradient(#ffab57,#f27a0c);color:#171411;padding:10px 26px 6px;border-radius:12px;box-shadow:0 7px 0 #a34700}}
.a{{position:absolute;left:84px;bottom:80px;font-size:34px;font-weight:600;color:#ffb469}}img{{position:absolute;right:80px;top:80px;height:110px}}
</style><div class=k>Emlak rehberi</div><img src="file://{LOGO}"><h1 id=h>{ust}<em>{turuncu}</em></h1><p id=a>{alt}</p><div class=a>Alakova, Meram / Konya</div>{sag}
<script>document.fonts.ready.then(()=>{{const h=document.getElementById('h');let s=92;while((h.scrollWidth>h.clientWidth||h.offsetHeight>340)&&s>48)h.style.fontSize=(s-=4)+'px';document.getElementById('a').style.top=(h.offsetTop+h.offsetHeight+34)+'px';window.hazir=1}})</script>""")
js = "const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1500,height:1000}});for(let i=1;i<=30;i++){await p.goto('file:///tmp/hb/k'+i+'.html');await p.waitForFunction('window.hazir');await p.screenshot({path:'/tmp/hb/k'+i+'.png'})}await b.close()})()"
subprocess.run(['node', '-e', js], check=True, cwd='/tmp/wp')
tabaka = Image.new('RGB', (2000, 1600))
for i in range(1, 31):
    g = Image.open(f'/tmp/hb/k{i}.png').convert('RGB')
    g.save(R / f'eklenti/cankaya-ilan/hazir/blog-{i}.webp', quality=78)
    g.resize((720, 480), Image.LANCZOS).save(R / f'eklenti/cankaya-ilan/hazir/blog-{i}-k.webp', quality=76)
    tabaka.paste(g.resize((400, 267)), (((i-1) % 5) * 400, ((i-1)//5) * 267))
tabaka.save('/tmp/hb/tabaka.png')
tabaka.save('/mnt/project-files/blog/kapaklar.jpg', quality=85)
