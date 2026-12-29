# Şantiye fotoğraflarını galeri için kırpar (yalnız kırpma; konum bilgisi silinir). Gerekli: pillow, pillow-heif
import pillow_heif, sys
from PIL import Image, ImageOps
pillow_heif.register_heif_opener()
K='/mnt/project-files/tema/gorsel/kaynak/santiye/'; A='/home/user/cankaya-yapi-web/tema/cankaya/assets/galeri/'
# ad: (dosya, 0-1 arası sol, üst, sağ); yükseklik 16:9 oranından
KARE={
 'yapim-1-hafriyat':('hafriyat.png',.2,.0,.95),
 'yapim-2-temel':('temel.png',.0,.455,1),
 'yapim-3-beton':('temel-beton.heic',.30,.69,1),
 'yapim-3-usta':('temel-beton.heic',.0,.165,1),
 'yapim-4-doseme':('tabliye.jpg',.0,.0,.57),
 'yapim-4-dokum-gunu':('tabliye.jpg',.0,.0,1),
 'yapim-4-demir':('demir.heic',.0,.35,1),
 'yapim-4-yan-cephe':('yan-iskele.jpg',.0,.0,.97),
 'yapim-5-cephe':('cephe-iskele.heic',.0,.08,1),
 'yapim-6-on-iskele':('on-iskele.jpg',.038,.0,.858),
 'yapim-7-on-cephe':('on-cephe.heic',.08,.0,.98),
 'yapim-8-kose':('kose.jpg',.13,.0,.90),
}
for ad,(f,x,y,s) in KARE.items():
    i=ImageOps.exif_transpose(Image.open(K+f)).convert('RGB'); W,H=i.size; g=(s-x)*W; h=g*893/1600
    if y*H+h>H: y=max(0,(H-h)/H)
    k=i.crop((int(x*W),int(y*H),int(s*W),int(min(H,y*H+h)))).resize((1600,893),Image.LANCZOS)
    k.save(A+ad+'.webp','WEBP',quality=76,method=6); k.resize((640,357),Image.LANCZOS).save(A+ad+'-k.webp','WEBP',quality=72,method=6)
s=Image.new('RGB',(1640,1226),'#888')
for n,ad in enumerate(KARE): s.paste(Image.open(A+ad+'-k.webp').resize((540,301)),((n%3)*548,(n//3)*306))
s.save('/tmp/kg/san.png')

# hizmetler bölümünün koyu zemini
i=ImageOps.exif_transpose(Image.open(K+'yan-iskele.jpg')).convert('RGB'); W,H=i.size
i.crop((0,0,int(.97*W),int(.82*H))).resize((1600,int(1600*.82*H/(.97*W))),Image.LANCZOS).save(A+'../santiye.webp','WEBP',quality=72,method=6)
