"""Günlük yazı kapakları: aynı kalıp, farklı başlık. Logo olduğu gibi kullanılır."""
import subprocess, pathlib, io, base64
from PIL import Image
R = pathlib.Path(__file__).resolve().parent.parent
LOGO = R / 'tema/cankaya/assets'
K = [('Kiralık daire<br><em>ararken</em>', 'Nelere bakılır?'), ('Nem, küf<br><em>ve tesisat</em>', 'Daire gezerken kontrol'), ('Kiraya<br><em>vermeden önce</em>', 'Ev ve dükkan hazırlığı'),
     ('Satılık daire<br><em>alırken</em>', 'Kontrol listesi'), ('Dükkan<br><em>kiralarken</em>', 'Dikkat edilecekler'), ('Arsa<br><em>alırken</em>', 'İmar, tapu ve yerinde kontrol'), ('Satışa<br><em>hazırlık</em>', 'Ev ve dükkan için')]
logo = pathlib.Path('/mnt/project-files/tema/logo/cankaya-logo-yatay.png')
F = R / 'tema/cankaya/assets/font'
js = "const {chromium}=require('playwright');(async()=>{const b=await chromium.launch();const p=await b.newPage({viewport:{width:1500,height:1000}});for(let i=1;i<=7;i++){await p.goto('file:///tmp/hb/k'+i+'.html');await p.evaluate(()=>document.fonts.ready);await p.screenshot({path:'/tmp/hb/k'+i+'.png'})}await b.close()})()"
for i, (b, alt) in enumerate(K, 1):
    pathlib.Path(f'/tmp/hb/k{i}.html').write_text(f"""<!doctype html><meta charset=utf-8><style>
@font-face{{font-family:H;src:url(file://{F}/hind-madurai-Bold.woff2);font-weight:700}}@font-face{{font-family:H;src:url(file://{F}/hind-madurai-SemiBold.woff2);font-weight:600}}
*{{margin:0}}body{{width:1500px;height:1000px;font-family:H;color:#fff;background:radial-gradient(900px 700px at 78% 70%,#7a3a08 0,#2a1a10 55%,#171411 100%);position:relative;overflow:hidden}}
h1{{position:absolute;left:96px;top:300px;font-size:124px;line-height:1.1}}em{{font-style:normal;color:#ff9a3d}}
p{{position:absolute;left:96px;top:640px;font-size:46px;font-weight:600;color:#ebe5df}}
.k{{position:absolute;left:96px;top:90px;font-weight:600;font-size:34px;background:linear-gradient(#ffab57,#f27a0c);color:#171411;padding:10px 26px 6px;border-radius:12px;box-shadow:0 7px 0 #a34700}}
.a{{position:absolute;left:96px;bottom:80px;font-size:34px;font-weight:600;color:#ffb469}}img{{position:absolute;right:90px;top:80px;height:110px}}
</style><div class=k>Emlak rehberi</div><img src="file://{logo}"><h1>{b}</h1><p>{alt}</p><div class=a>Alakova, Meram / Konya</div>""")
subprocess.run(['node', '-e', js], check=True, cwd='/tmp/wp')
for i in range(1, 8):
    g = Image.open(f'/tmp/hb/k{i}.png').convert('RGB')
    g.save(R / f'eklenti/cankaya-ilan/hazir/blog-{i}.webp', quality=82)
    g.resize((720, 480), Image.LANCZOS).save(R / f'eklenti/cankaya-ilan/hazir/blog-{i}-k.webp', quality=80)
