# Firmanın bina görsellerinden site görselleri türetir (yalnız kırpma, zemin ve ışık; bina değişmez).
from PIL import Image, ImageFilter
import numpy as np
K='/mnt/project-files/tema/gorsel/kaynak/'; A='/home/user/cankaya-yapi-web/tema/cankaya/assets/'
kay=lambda i,ad,q=82:i.convert('RGB').save(A+ad,'WEBP',quality=q,method=6)
g=Image.open(K+'bina-gunduz.png').convert('RGB')
a=Image.open(K+'bina-aksam-seffaf.png')
def gok(w,y,ust,orta,alt):
    t=np.linspace(0,1,y)[:,None]; u,o,l=[np.array(c,float) for c in (ust,orta,alt)]
    c=np.where(t<.6,u+(o-u)*(t/.6),o+(l-o)*((t-.6)/.4)); return Image.fromarray(np.repeat(c[:,None,:],w,1).astype('uint8'))
s=gok(*a.size,(24,30,48),(96,84,98),(214,150,102)); s.paste(a,(0,0),a)
# iç sayfa başlığı: koyu zemin, bina sağda, sola doğru erir
W,H=2000,640; b=gok(W,H,(13,12,14),(24,24,32),(23,20,17)); r=a.resize((1290,720),Image.LANCZOS); m=np.array(r.split()[3]).astype(float)
x=np.arange(1290); m*=np.clip(x/420,0,1)[None,:]; b.paste(r,(740,-20),Image.fromarray(m.astype('uint8'))); kay(b,'baslik-zemin.webp',74)
t=Image.open(K+'cankaya-aksam-stil-1.png').convert('RGB')
kay(t.resize((1640,720),Image.LANCZOS),'cankaya-aksam.webp',84)
o=t.crop((290,0,290+2743,1440)).resize((1200,630),Image.LANCZOS); o.save(A+'paylasim.jpg','JPEG',quality=84,optimize=True,progressive=True)

# galeri: dört açı, gündüz ve akşam
import os; os.makedirs(A+'galeri',exist_ok=True)
def aksam(f):
    q=Image.open(K+f); z=gok(*q.size,(24,30,48),(96,84,98),(214,150,102)); z.paste(q,(0,0),q); return z
kare={'sol-gunduz':g,'sol-aksam':aksam('bina-aksam-seffaf.png')}
for n in ('on','sag','arka'):
    kare[n+'-gunduz']=Image.open(K+n+'-gunduz.png').convert('RGB'); kare[n+'-aksam']=aksam(n+'-aksam-seffaf.png')
for n,i in kare.items():
    kay(i.resize((1600,893),Image.LANCZOS),f'galeri/{n}.webp',78); kay(i.resize((640,357),Image.LANCZOS),f'galeri/{n}-k.webp',74)
kay(kare['on-aksam'].crop((890,0,1880,1500)).resize((792,1200),Image.LANCZOS),'bina-aksam-dik.webp')

# ana sayfa üst görseli: binanın tamamı, gökyüzü saydam. Zemin, ağaç ve araçlar yanlara ve alta doğru yumuşakça kaybolur; binaya dokunulmaz.
from PIL import ImageEnhance
yum=lambda t:(lambda t:t*t*(3-2*t))(np.clip(t,0,1))
# (kaynak, çıktı adı, sol ve sağ yumuşama payı)
for kaynak,cikti,sol,sag in (('bina','vitrin',.17,.055),('on','vitrin-on',.2,.15),('sag','vitrin-sag',.055,.17)):
    v=Image.open(K+kaynak+'-aksam-seffaf.png'); al=np.array(v.split()[3],float)
    Y,X=np.mgrid[0:v.height,0:v.width]; X=X/v.width; Y=Y/v.height
    yan=np.minimum(yum(X/sol),yum((1-X)/sag)); alt_kisim=yum((Y-.6)/.08)
    al*=(1-alt_kisim*(1-yan))*yum((1-Y)/.2)
    v=ImageEnhance.Contrast(ImageEnhance.Brightness(v.convert('RGB')).enhance(1.32)).enhance(1.04); v.putalpha(Image.fromarray(al.astype('uint8')))
    for w,ek in ((1600,''),(800,'-k')): v.resize((w,round(1500*w/2688)),Image.LANCZOS).save(A+cikti+ek+'.webp','WEBP',quality=80,method=6)
