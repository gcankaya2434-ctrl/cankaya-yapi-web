# Özgün, işlemsel olarak modellenmiş konut binası. Başka bir binanın kopyası değildir.
import bpy, math, random, sys
import numpy as np
from mathutils import Vector
W,H,S=int(sys.argv[1]),int(sys.argv[2]),int(sys.argv[3]); OUT=sys.argv[4]
random.seed(7); rng=np.random.default_rng(7)
bpy.ops.wm.read_factory_settings(use_empty=True)
sc=bpy.context.scene; col=sc.collection

def mat(name,color=(.8,.8,.8),rough=.6,metal=0,**k):
    m=bpy.data.materials.new(name); m.use_nodes=True; n=m.node_tree.nodes; l=m.node_tree.links
    b=n.get('Principled BSDF'); b.inputs['Base Color'].default_value=(*color,1); b.inputs['Roughness'].default_value=rough; b.inputs['Metallic'].default_value=metal
    if 'emit' in k:
        b.inputs['Emission Color'].default_value=(*k['emit'],1); b.inputs['Emission Strength'].default_value=k['guc']
    if 'bump' in k:
        t=n.new('ShaderNodeTexNoise'); t.inputs['Scale'].default_value=k['bump'][0]; t.inputs['Detail'].default_value=8
        co=n.new('ShaderNodeTexCoord'); l.new(co.outputs['Object'],t.inputs['Vector'])
        bu=n.new('ShaderNodeBump'); bu.inputs['Strength'].default_value=k['bump'][1]; bu.inputs['Distance'].default_value=.02
        l.new(t.outputs['Fac'],bu.inputs['Height']); l.new(bu.outputs['Normal'],b.inputs['Normal'])
        if 'c2' in k:
            r=n.new('ShaderNodeValToRGB'); r.color_ramp.elements[0].color=(*color,1); r.color_ramp.elements[1].color=(*k['c2'],1)
            r.color_ramp.elements[0].position=.35; r.color_ramp.elements[1].position=.65
            l.new(t.outputs['Fac'],r.inputs['Fac']); l.new(r.outputs['Color'],b.inputs['Base Color'])
    return m
def wood():
    m=mat('ahsap',(.3,.14,.06),.5); n=m.node_tree.nodes; l=m.node_tree.links; b=n['Principled BSDF']
    co=n.new('ShaderNodeTexCoord'); mp=n.new('ShaderNodeMapping'); mp.inputs['Scale'].default_value=(7,7,.6)
    t=n.new('ShaderNodeTexNoise'); t.inputs['Scale'].default_value=3; t.inputs['Detail'].default_value=10; t.inputs['Distortion'].default_value=.6
    r=n.new('ShaderNodeValToRGB'); r.color_ramp.elements[0].color=(.13,.052,.02,1); r.color_ramp.elements[1].color=(.42,.2,.085,1); r.color_ramp.elements[0].position=.3; r.color_ramp.elements[1].position=.72
    l.new(co.outputs['Object'],mp.inputs['Vector']); l.new(mp.outputs['Vector'],t.inputs['Vector']); l.new(t.outputs['Fac'],r.inputs['Fac']); l.new(r.outputs['Color'],b.inputs['Base Color'])
    return m
def cam_mat(tint=(.9,.95,.97),yans=.13):
    m=bpy.data.materials.new('cam'); m.use_nodes=True; n=m.node_tree.nodes; l=m.node_tree.links; n.clear()
    o=n.new('ShaderNodeOutputMaterial'); mx=n.new('ShaderNodeMixShader'); tr=n.new('ShaderNodeBsdfTransparent'); gl=n.new('ShaderNodeBsdfGlossy'); f=n.new('ShaderNodeLayerWeight')
    tr.inputs['Color'].default_value=(*tint,1); gl.inputs['Roughness'].default_value=.015; f.inputs['Blend'].default_value=yans
    ad=n.new('ShaderNodeMath'); ad.operation='ADD'; ad.inputs[1].default_value=.07; ad.use_clamp=True
    l.new(f.outputs['Fresnel'],ad.inputs[0]); l.new(ad.outputs[0],mx.inputs['Fac']); l.new(tr.outputs[0],mx.inputs[1]); l.new(gl.outputs[0],mx.inputs[2]); l.new(mx.outputs[0],o.inputs['Surface'])
    return m
SIVA=mat('siva',(.78,.76,.72),.75,bump=(60,.12)); TAS=mat('tas',(.05,.045,.04),.55,bump=(9,.5),c2=(.11,.1,.09)); AH=wood()
MET=mat('metal',(.018,.017,.016),.35,.7); CAM=cam_mat(); KORK=cam_mat((.93,.97,.97),.22); BET=mat('beton',(.42,.4,.37),.8,bump=(5,.3),c2=(.5,.48,.45))
ASF=mat('asfalt',(.035,.035,.037),.42,bump=(26,.35),c2=(.06,.06,.06)); IC=mat('ic',(.72,.6,.46),.8); ZEM=mat('zemin',(.33,.2,.11),.4); PERDE=mat('perde',(.8,.75,.66),.9)
TOP=mat('toprak',(.035,.06,.014),.95,bump=(14,.6),c2=(.06,.1,.025)); KABUK=mat('kabuk',(.09,.06,.04),.95,bump=(20,.8))
def yaprak(name,c1,c2):
    m=bpy.data.materials.new(name); m.use_nodes=True; n=m.node_tree.nodes; l=m.node_tree.links; n.clear()
    o=n.new('ShaderNodeOutputMaterial'); mx=n.new('ShaderNodeMixShader'); d=n.new('ShaderNodeBsdfDiffuse'); t=n.new('ShaderNodeBsdfTranslucent'); g=n.new('ShaderNodeNewGeometry'); r=n.new('ShaderNodeValToRGB')
    r.color_ramp.elements[0].color=(*c1,1); r.color_ramp.elements[1].color=(*c2,1); l.new(g.outputs['Random Per Island'],r.inputs['Fac'])
    l.new(r.outputs['Color'],d.inputs['Color']); l.new(r.outputs['Color'],t.inputs['Color']); mx.inputs['Fac'].default_value=.4
    l.new(d.outputs[0],mx.inputs[1]); l.new(t.outputs[0],mx.inputs[2]); l.new(mx.outputs[0],o.inputs['Surface']); return m
Y1=yaprak('y1',(.06,.12,.02),(.17,.25,.05)); Y2=yaprak('y2',(.045,.1,.025),(.12,.2,.045)); CIM=yaprak('cim',(.05,.11,.018),(.13,.21,.04))

boxes={}
def box(x0,x1,y0,y1,z0,z1,m): boxes.setdefault(m.name,(m,[]))[1].append((x0,x1,y0,y1,z0,z1))
def flush():
    for nm,(m,bs) in boxes.items():
        for i,(a,b,c,d,e,f) in enumerate(bs):
            v=[(x,y,z) for x in(a,b) for y in(c,d) for z in(e,f)]
            fc=[(0,1,3,2),(4,6,7,5),(0,4,5,1),(2,3,7,6),(0,2,6,4),(1,5,7,3)]
            me=bpy.data.meshes.new(nm); me.from_pydata(v,[],fc); me.materials.append(m); me.update()
            o=bpy.data.objects.new(nm,me); col.objects.link(o)
            if min(b-a,d-c,f-e)>.05 and nm in('siva','tas','beton','ahsap'):
                bv=o.modifiers.new('b','BEVEL'); bv.width=.015; bv.segments=2
# ---- bina: x 0..17 (ön cephe y=0), derinlik 12, 5 normal kat + çekme kat
KAT=3.15; Z0=4.1; L=17; D=12
def isik(x,y,z,w,d,guc,c=(1,.62,.3)):
    li=bpy.data.lights.new('i','AREA'); li.shape='RECTANGLE'; li.size=w; li.size_y=d; li.energy=guc; li.color=c
    o=bpy.data.objects.new('i',li); o.location=(x,y,z); col.objects.link(o)
def cam_cephe_x(x0,x1,y,z0,z1,bol):      # y düzleminde cam ve doğrama
    box(x0,x1,y,y+.02,z0,z1,CAM)
    w=(x1-x0)/bol
    for i in range(bol+1): box(x0+i*w-.035,x0+i*w+.035,y-.05,y+.07,z0,z1,MET)
    for z in(z0,z1): box(x0,x1,y-.05,y+.07,z-.04,z+.04,MET)
def cam_cephe_y(x,y0,y1,z0,z1,bol):
    box(x,x+.02,y0,y1,z0,z1,CAM)
    w=(y1-y0)/bol
    for i in range(bol+1): box(x-.05,x+.07,y0+i*w-.035,y0+i*w+.035,z0,z1,MET)
    for z in(z0,z1): box(x-.05,x+.07,y0,y1,z-.04,z+.04,MET)
def korkuluk_x(x0,x1,y,z):
    box(x0,x1,y,y+.015,z+.05,z+1.0,KORK); box(x0,x1,y-.025,y+.04,z+1.0,z+1.05,MET)
def korkuluk_y(x,y0,y1,z):
    box(x,x+.015,y0,y1,z+.05,z+1.0,KORK); box(x-.025,x+.04,y0,y1,z+1.0,z+1.05,MET)
# zemin kat: vitrinli dükkan ve giriş
box(-.2,L+.2,-.1,D,-.02,.12,BET)
box(0,L,D-.3,D,0,Z0,TAS); box(L-.3,L,0,D,0,Z0,TAS)
for x in(0,5.6,11.3,L-.6): box(x,x+.6,.4,1.0,0,Z0,TAS)
for y in(5.5,11.4): box(0,.6,y,y+.6,0,Z0,TAS)
cam_cephe_x(.6,5.6,.7,.15,3.5,3); cam_cephe_x(6.2,11.3,.7,.15,3.5,3)
box(11.9,L-.6,1.6,1.8,.1,3.5,AH); cam_cephe_x(13.1,14.9,1.55,.12,2.75,2)
cam_cephe_y(.3,1.0,5.5,.15,3.5,3); cam_cephe_y(.3,6.1,11.4,.15,3.5,3)
box(.2,L-.1,.5,D-.2,3.5,Z0,SIVA)
box(.6,L-.4,D-1.2,D-1,.1,3.5,IC); box(11.6,11.75,1.8,D-1,.1,3.5,IC)
for x in(1.6,4.6,7.6,10): isik(x,4,3.42,1.4,5,150)
isik(14,1.1,3.44,3,.4,55)
for x in(2,3.6,7.4,9.4): box(x,x+1.0,5,6,.12,.95,ZEM)
box(-.9,L+.5,-1.0,D+.1,Z0,Z0+.34,SIVA)                       # geniş saçak
# normal katlar: kaydırmalı balkonlar
desen=[(-1.9,0,9.6),(-1.7,7.2,17.4),(-1.9,0,9.6),(-1.7,7.2,17.4)]
for k,(by,bx0,bx1) in enumerate(desen):
    z=Z0+.34+k*KAT; zt=z+KAT-.34
    box(0,L,.0,D,zt,zt+.34,SIVA)                              # döşeme
    box(0,L,D-.25,D,z,zt,SIVA); box(L-.25,L,0,D,z,zt,SIVA)
    # taşıyıcı duvar parçaları, ahşap paneller
    box(0,.35,0,.35,z,zt,SIVA)
    a,b=(5.1,6.9) if k%2==0 else (10.2,12.0)
    box(a,b,-.06,.22,z,zt,AH)
    for i in range(int((b-a)/.15)): box(a+.03+i*.15,a+.10+i*.15,-.11,-.05,z,zt,AH)
    box(15.2,L,0,.3,z,zt,SIVA)
    if k%2==0:
        cam_cephe_x(.35,5.1,.12,z+.04,zt-.04,3); cam_cephe_x(6.9,11.2,.12,z+.04,zt-.04,3); box(11.2,12.4,0,.3,z,zt,SIVA); cam_cephe_x(12.4,15.2,.12,z+.04,zt-.04,2)
    else:
        cam_cephe_x(.35,3.6,.12,z+.04,zt-.04,2); box(3.6,4.8,0,.3,z,zt,SIVA); cam_cephe_x(4.8,10.2,.12,z+.04,zt-.04,4); cam_cephe_x(12,15.2,.12,z+.04,zt-.04,2)
    # yan cephe (x=0)
    cam_cephe_y(.12,.35,3.6,z+.04,zt-.04,2); box(-.05,.25,3.6,5.6,z,zt,AH if k%2 else SIVA)
    cam_cephe_y(.12,5.6,7.6,z+.9,zt-.04,1); box(0,.25,5.6,7.6,z,z+.86,SIVA); box(0,.25,7.6,9.2,z,zt,SIVA)
    cam_cephe_y(.12,9.2,11.2,z+.9,zt-.04,1); box(0,.25,9.2,11.2,z,z+.86,SIVA); box(0,.25,11.2,D,z,zt,SIVA)
    # balkon
    box(bx0-.0,bx1,by,.0,z-.34,z-.02,SIVA); korkuluk_x(bx0+.05,bx1-.05,by+.06,z); korkuluk_y(bx0+.05,by+.06,0,z); korkuluk_y(bx1-.08,by+.06,0,z)
    box(bx1-.28 if k%2 else bx0,bx1 if k%2 else bx0+.28,by,.0,z,zt,SIVA)
    box(bx0,bx1,by,.0,zt+.0,zt+.3,SIVA)
    # içeride bölme, perde, mobilya, ışık
    box(.3,L-.3,6.2,6.35,z,zt,IC); box(.26,L-.3,.2,6.2,z,z+.03,ZEM)
    for x in(5.9,11.6): box(x,x+.12,.35,6.2,z,zt,IC)
    for (x0,x1) in((.4,5.6),(6.2,11.4),(11.9,16.5)):
        acik=random.random()<.88
        if acik: isik((x0+x1)/2,2.8,zt-.05,2.4,2.2,random.uniform(120,230),random.choice([(1,.6,.28),(1,.68,.38),(1,.55,.24)]))
        for q in range(random.randint(5,11)):
            px=x0+.05+q*.09; box(px,px+.055,.36,.40+.05*(q%2),z+.03,zt,PERDE)
        for q in range(random.randint(4,9)):
            px=x1-.1-q*.09; box(px-.055,px,.36,.40+.05*(q%2),z+.03,zt,PERDE)
        box(x0+1.2,x1-1.4,3.4,4.3,z+.03,z+.5,PERDE); box(x0+1.2,x1-1.4,4.2,4.4,z+.03,z+.9,PERDE)
        box((x0+x1)/2-.6,(x0+x1)/2+.6,6.13,6.2,z+1.3,z+2.1,AH)
    isik(1.2,9.5,zt-.05,1.2,2.5,45)
    isik((bx0+bx1)/2,by/2-.1,zt-.02,.5,.14,26)               # balkon spotu
# çekme kat ve pergola
z=Z0+.34+4*KAT; zt=z+2.95
box(0,L,.0,D,z-.34,z,SIVA); korkuluk_x(.1,L-.1,.1,z); korkuluk_y(.1,.1,D-.2,z)
box(6.2,L-1,D-.6,D-.4,z,zt,SIVA); box(L-1.2,L-1,3.4,D-.4,z,zt,SIVA); box(6.2,6.4,3.4,D-.4,z,zt,AH)
cam_cephe_x(6.4,L-1.2,3.4,z+.03,zt,5); box(5.4,L-.4,2.0,D,zt,zt+.3,SIVA); box(6.4,L-1.2,7,7.1,z,zt,IC)
isik(8.5,5,zt-.05,2.5,2,110); isik(13,5,zt-.05,2.5,2,110)
for x in(.9,5.3): 
    for y in(1.0,6.6): box(x,x+.16,y,y+.16,z,zt,AH)
box(.7,5.7,1.0,1.16,zt,zt+.24,AH); box(.7,5.7,6.6,6.76,zt,zt+.24,AH)
for i in range(17): box(.75+i*.3,.75+i*.3+.07,.7,7.0,zt+.24,zt+.42,AH)
isik(3,3.6,zt-.1,1,1,22)
flush()
# ---- çevre
def duzlem(x0,x1,y0,y1,z,m):
    me=bpy.data.meshes.new('d'); me.from_pydata([(x0,y0,z),(x1,y0,z),(x1,y1,z),(x0,y1,z)],[],[(0,1,2,3)]); me.materials.append(m); o=bpy.data.objects.new('d',me); col.objects.link(o); return o
duzlem(-220,220,-90,-9.5,-.17,ASF); duzlem(-220,220,-9.5,260,-.03,TOP)
boxes.clear()
box(-60,60,-9.6,-9.3,-.17,.02,BET); box(-60,60,-9.3,-6.4,-.05,0,BET)                   # kaldırım
for i in range(-40,40): box(i*1.5,i*1.5+.012,-9.3,-6.4,0,.003,MET)
box(12.3,16.2,-6.4,1.5,-.04,.03,BET)                                                  # giriş yolu
for i in range(9): box(12.4,16.1,-6.2+i*.85,-6.2+i*.85+.72,.03,.05,BET)
box(-.4,11.4,-3.6,.6,-.04,.04,BET)
for (a,b,c,d) in((-.4,11.4,-4.35,-3.75),(-2.2,-1.5,-4,10)): box(a,b,c,d,0,.5,TAS)      # çiçeklik
flush()
def yapraklar(ad,merkezler,adet,boy,m):
    v=[];f=[]
    P=[]
    for (c,r) in merkezler:
        n=int(adet*(r[0]*r[1]*r[2])**(2/3)); u=rng.normal(size=(n,3)); u/=np.linalg.norm(u,axis=1)[:,None]
        P.append(np.array(c)+u*np.array(r)*(rng.random((n,1))**.35)*(1+rng.normal(0,.06,(n,1))))
    P=np.concatenate(P); n=len(P)
    a=rng.normal(size=(n,3)); a/=np.linalg.norm(a,axis=1)[:,None]; b=np.cross(a,rng.normal(size=(n,3))); b/=np.linalg.norm(b,axis=1)[:,None]
    s=boy*(rng.random((n,1))*.7+.6)
    V=np.stack([P-a*s,P+b*s*.45,P+a*s,P-b*s*.45],1).reshape(-1,3)
    me=bpy.data.meshes.new(ad); me.vertices.add(n*4); me.vertices.foreach_set('co',V.ravel()); me.loops.add(n*4); me.loops.foreach_set('vertex_index',np.arange(n*4)); me.polygons.add(n); me.polygons.foreach_set('loop_start',np.arange(0,n*4,4)); me.update(); me.validate(); me.materials.append(m)
    return me
def koy(me,loc,rot=0,sc_=1):
    o=bpy.data.objects.new(me.name,me); o.location=loc; o.rotation_euler=(0,0,rot); o.scale=(sc_,)*3; col.objects.link(o); return o
def agac_mesh(ad,h,m):
    cl=[]
    for i in range(26):
        t=random.random(); an=random.random()*6.28; R=(1-abs(t-.38)*1.25)*h*.27*random.random()**.5; r=h*random.uniform(.075,.13)
        cl.append(((R*math.cos(an),R*math.sin(an),h*(.42+.52*t)),(r,r,r*.75)))
    return yapraklar(ad,cl,2600,.075,m),cl
def dal(p,q,r0,r1):
    p,q=Vector(p),Vector(q); d=q-p
    bpy.ops.mesh.primitive_cone_add(vertices=10,radius1=r0,radius2=r1,depth=d.length,location=(p+q)/2,rotation=d.to_track_quat('Z','Y').to_euler()); o=bpy.context.object; o.data.materials.append(KABUK); return o
agac=[]
for i,(h,m) in enumerate(((8,Y1),(7,Y2),(9.5,Y2))):
    me,cl=agac_mesh(f'agac{i}',h,m); g=[]
    ob=[dal((0,0,0),(0.1,0,h*.5),h*.02,h*.013)]+[dal((0.05,0,h*random.uniform(.28,.48)),c,h*.008,h*.002) for c,_ in cl[::2]]
    for o in ob: o.select_set(True)
    bpy.context.view_layer.objects.active=ob[0]
    with bpy.context.temp_override(active_object=ob[0],selected_editable_objects=ob,selected_objects=ob): bpy.ops.object.join()
    tr=ob[0].data; tr.transform(ob[0].matrix_world); bpy.data.objects.remove(ob[0]); agac.append((me,tr))
def agac_koy(i,x,y,rot,s):
    for me in agac[i]: koy(me,(x,y,-.03),rot,s)
agac_koy(0,-6.2,-2.2,.4,.92); agac_koy(1,-10.5,5,2,1.05); agac_koy(2,-6.5,13,1,1.1); agac_koy(1,21,-4.6,3,.95); agac_koy(0,24,3,5,1.15); agac_koy(2,29,9,.3,1.1)
for i in range(26): agac_koy(i%3,-55+i*5.4+random.uniform(-1.5,1.5),34+random.uniform(-5,10),random.random()*6,random.uniform(.8,1.25))
for i in range(6): agac_koy(i%3,-22-i*5,8+i*3,i,1.05)
# ufuk: alçak tepeler
SIS=mat('sis',(.2,.18,.19),1); SIS2=mat('sis2',(.28,.235,.23),1)
for (yy,hh,mm,fz) in((190,15,SIS,0),(240,26,SIS2,2)):
    xs=np.linspace(-500,900,160); zs=hh*(.55+.28*np.sin(xs/47+fz)+.17*np.sin(xs/19+fz*2)); vv=[(x,yy,-1) for x in xs]+[(x,yy,z) for x,z in zip(xs,zs)]
    me=bpy.data.meshes.new('t'); me.from_pydata(vv,[],[(i,i+1,161+i,160+i) for i in range(159)]); me.materials.append(mm); koy(me,(0,0,0))
# çalılar
cali=yapraklar('cali',[((random.uniform(-.55,.55),random.uniform(-.22,.22),random.uniform(.15,.5)),(.34,.26,.26)) for _ in range(12)],7000,.042,Y2)
for i in range(11): koy(cali,(.3+i*1.03,-4.05,.42),random.choice([0,3.14]),random.uniform(.9,1.05))
for i in range(12): koy(cali,(-1.85,-3.5+i*1.1,.42),1.57,random.uniform(.9,1.1))
for i in range(12): koy(cali,(17.2+i*1.2,-5.7,0),0,1.25)
for k in(1,3): 
    zz=Z0+.34+k*KAT
    for x in(8.2,9.5): box(x,x+.9,-1.5,-1.2,zz,zz+.35,TAS); koy(cali,(x+.45,-1.35,zz+.3),0,.55)
boxes_={k:v for k,v in boxes.items()}; boxes.clear()
for k in(1,3):
    zz=Z0+.34+k*KAT
    for x in(8.2,9.5): box(x,x+.9,-1.5,-1.2,zz,zz+.35,TAS)
flush()
# çim
n=150000; X=rng.uniform(-24,34,n); Yy=rng.uniform(-6.35,9,n)
ok=~(((X>-.5)&(X<17.3)&(Yy>-3.7))|((X>12.2)&(X<16.3)&(Yy<1.6))|((X>-.5)&(X<11.5)&(Yy>-4.4)))
X,Yy=X[ok],Yy[ok]; n=len(X); hh=rng.uniform(.05,.12,n); an=rng.uniform(0,6.28,n); eg=rng.normal(0,.035,(n,2)); w=.008
V=np.stack([np.stack([X-w*np.cos(an),Yy-w*np.sin(an),np.full(n,-.03)],1),np.stack([X+w*np.cos(an),Yy+w*np.sin(an),np.full(n,-.03)],1),np.stack([X+eg[:,0],Yy+eg[:,1],hh-.03],1)],1).reshape(-1,3)
me=bpy.data.meshes.new('cim'); me.vertices.add(n*3); me.vertices.foreach_set('co',V.ravel()); me.loops.add(n*3); me.loops.foreach_set('vertex_index',np.arange(n*3)); me.polygons.add(n); me.polygons.foreach_set('loop_start',np.arange(0,n*3,3)); me.update(); me.validate(); me.materials.append(CIM); koy(me,(0,0,0))
# ---- gökyüzü, güneş
w_=bpy.data.worlds.new('w'); sc.world=w_; w_.use_nodes=True; n_=w_.node_tree.nodes; l_=w_.node_tree.links; n_.clear()
co=n_.new('ShaderNodeTexCoord'); sp=n_.new('ShaderNodeSeparateXYZ'); rp=n_.new('ShaderNodeValToRGB'); bg=n_.new('ShaderNodeBackground'); ou=n_.new('ShaderNodeOutputWorld')
e=rp.color_ramp.elements; e[0].position=0; e[0].color=(.95,.5,.27,1); e[1].position=1; e[1].color=(.055,.12,.27,1)
for p,c in((.07,(.85,.52,.36,1)),(.2,(.42,.42,.5,1)),(.45,(.16,.25,.42,1))): q=e.new(p); q.color=c
mp=n_.new('ShaderNodeMapping'); mp.inputs['Scale'].default_value=(1.3,1.3,5.5); ns=n_.new('ShaderNodeTexNoise'); ns.inputs['Scale'].default_value=2.1; ns.inputs['Detail'].default_value=9; ns.inputs['Roughness'].default_value=.58
cr=n_.new('ShaderNodeValToRGB'); cr.color_ramp.elements[0].position=.5; cr.color_ramp.elements[1].position=.74
mx=n_.new('ShaderNodeMix'); mx.data_type='RGBA'; mx.inputs['B'].default_value=(.9,.6,.45,1)
mu=n_.new('ShaderNodeMath'); mu.operation='MULTIPLY'; mu.inputs[1].default_value=.62
l_.new(co.outputs['Generated'],sp.inputs[0]); l_.new(sp.outputs['Z'],rp.inputs['Fac']); l_.new(co.outputs['Generated'],mp.inputs['Vector']); l_.new(mp.outputs[0],ns.inputs['Vector']); l_.new(ns.outputs['Fac'],cr.inputs['Fac']); l_.new(cr.outputs['Color'],mu.inputs[0]); l_.new(mu.outputs[0],mx.inputs['Factor'])
l_.new(rp.outputs['Color'],mx.inputs['A']); l_.new(mx.outputs['Result'],bg.inputs['Color']); bg.inputs['Strength'].default_value=1.0; l_.new(bg.outputs[0],ou.inputs['Surface'])
su=bpy.data.lights.new('gunes','SUN'); su.energy=3.4; su.angle=.03; su.color=(1,.66,.42); so=bpy.data.objects.new('gunes',su); so.rotation_euler=(math.radians(68),0,math.radians(-52)); col.objects.link(so)
# ---- kamera
c=bpy.data.cameras.new('k'); c.lens=31; c.shift_y=.19; o=bpy.data.objects.new('k',c); o.location=(-12.5,-25.5,1.75)
d=Vector((7.6,2,1.75))-Vector(o.location); o.rotation_euler=d.to_track_quat('-Z','Y').to_euler(); col.objects.link(o); sc.camera=o
r=sc.render; r.engine='CYCLES'; sc.cycles.samples=S; sc.cycles.use_denoising=True; sc.cycles.max_bounces=7; sc.cycles.transparent_max_bounces=24; sc.cycles.sample_clamp_indirect=6
r.resolution_x=W; r.resolution_y=H; r.resolution_percentage=100; sc.view_settings.view_transform='AgX'; sc.view_settings.look='AgX - Medium High Contrast'; sc.view_settings.exposure=.75
r.image_settings.file_format='PNG'; r.filepath=OUT; bpy.ops.render.render(write_still=True); print('bitti')
