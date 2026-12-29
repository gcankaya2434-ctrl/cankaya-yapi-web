# Sosyal medyada yayınlanan görsel ve videoyu eklentinin hazir/ klasörüne site ölçüsünde koyar. Gerekli: pillow, ffmpeg
import subprocess
from PIL import Image, ImageEnhance
K='/mnt/project-files/tema/gorsel/kaynak/paylasim/'; H='/home/user/cankaya-yapi-web/eklenti/cankaya-ilan/hazir/'
def kay(i,ad,en=1080,q=76):
    i=i.convert('RGB'); 
    for w,ek in ((en,''),(600,'-k')): i.resize((w,round(i.height*w/i.width)),Image.LANCZOS).save(H+ad+ek+'.webp','WEBP',quality=q,method=6)
for n in range(1,10): kay(Image.open(K+f'rehber-{n}.jpg'),f'rehber-{n}',q=80)
kay(Image.open(K+'haber-gonderi.jpg'),'haber',q=80)
kay(Image.open(K+'yeni-1-gonderi.jpg'),'kiralik',q=80)
for n,f in enumerate(('2-salon','4-hol','3-mutfak'),1):   # alttaki yazı bandı kesilir, fotoğraf kalır
    kay(Image.open(K+f'instagram-{f}.jpg').crop((0,0,1080,1140)),f'daire-{n}')
kay(Image.open(K+'dukkan-2-net.jpg'),'dukkan-1')
kay(ImageEnhance.Brightness(Image.open(K+'dukkan-1-net.jpg')).enhance(1.12),'dukkan-2')
subprocess.run(['ffmpeg','-v','error','-y','-i',K+'yeni-2-reels.mp4','-vf','scale=720:-2','-c:v','libx264','-preset','slow','-crf','27','-pix_fmt','yuv420p','-c:a','aac','-b:a','96k','-movflags','+faststart',H+'kiralik-reels.mp4'],check=True)
