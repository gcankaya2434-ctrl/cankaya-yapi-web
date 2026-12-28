# Özgün 3B ev maketi ve anahtar (saydam zemin)
import bpy, math, sys
from mathutils import Vector
W,H,S,OUT=int(sys.argv[1]),int(sys.argv[2]),int(sys.argv[3]),sys.argv[4]; MOD=sys.argv[5] if len(sys.argv)>5 else ''
bpy.ops.wm.read_factory_settings(use_empty=True); sc=bpy.context.scene; col=sc.collection
def mat(n,c,r=.45,m=0,coat=0):
    a=bpy.data.materials.new(n); a.use_nodes=True; b=a.node_tree.nodes['Principled BSDF']; b.inputs['Base Color'].default_value=(*c,1); b.inputs['Roughness'].default_value=r; b.inputs['Metallic'].default_value=m; b.inputs['Coat Weight'].default_value=coat; return a
BE=mat('beyaz',(.86,.83,.78)); KA=mat('kahve',(.27,.1,.04),.35,0,.4); TU=mat('turuncu',(.86,.17,.01),.35,0,.5); SI=mat('siyah',(.02,.017,.015),.3,0,.4); AL=mat('altin',(.85,.52,.2),.22,1); YE=mat('yesil',(.12,.24,.04),.8)
CA=bpy.data.materials.new('cam'); CA.use_nodes=True; b=CA.node_tree.nodes['Principled BSDF']; b.inputs['Base Color'].default_value=(.95,.6,.3,1); b.inputs['Emission Color'].default_value=(1,.55,.2,1); b.inputs['Emission Strength'].default_value=1.6; b.inputs['Roughness'].default_value=.1
def bev(o,w=.03,s=4):
    m=o.modifiers.new('b','BEVEL'); m.width=w; m.segments=s; 
    for p in o.data.polygons: p.use_smooth=True
    m.harden_normals=True; return o
def kutu(c,b,m,w=.03):
    bpy.ops.mesh.primitive_cube_add(size=1,location=c); o=bpy.context.object; o.scale=b; bpy.ops.object.transform_apply(scale=True,location=False); o.data.materials.append(m); return bev(o,w)
def prizma(pts,y0,y1,m,w=.03):
    n=len(pts); v=[(x,y0,z) for x,z in pts]+[(x,y1,z) for x,z in pts]; f=[tuple(range(n)),tuple(range(2*n-1,n-1,-1))]+[(i,n+i,n+(i+1)%n,(i+1)%n) for i in range(n)]
    me=bpy.data.meshes.new('p'); me.from_pydata(v,[],f); me.materials.append(m); o=bpy.data.objects.new('p',me); col.objects.link(o)
    bpy.context.view_layer.objects.active=o; o.select_set(True); bpy.ops.object.mode_set(mode='EDIT'); bpy.ops.mesh.select_all(action='SELECT'); bpy.ops.mesh.normals_make_consistent(inside=False); bpy.ops.object.mode_set(mode='OBJECT'); o.select_set(False); return bev(o,w)
kutu((0,0,.12),(4.6,3.8,.24),SI,.1); kutu((0,0,.27),(4.3,3.5,.1),YE,.05); kutu((.55,-1.2,.33),(.8,1.1,.06),BE,.02)
prizma([(-1.4,.3),(1.4,.3),(1.4,2.05),(0,3.25),(-1.4,2.05)],-.95,1.1,BE,.03)
for s in(-1,1):   # çatı kanatları
    a=math.atan2(1.2,1.4); o=kutu((s*.83,.075,2.74),(2.28,2.6,.16),KA,.04); o.rotation_euler=(0,s*a,0)
kutu((-.75,.5,3.15),(.36,.36,1.0),TU,.03); kutu((-.75,.5,3.68),(.48,.48,.1),SI,.03)
kutu((.55,-.98,.98),(.72,.1,1.36),TU,.03); kutu((.78,-1.05,.95),(.05,.08,.2),AL,.02); kutu((.55,-1.2,1.78),(1.0,.55,.08),SI,.03)
def pencere(x,z,w,h):
    kutu((x,-.96,z),(w+.16,.1,h+.16),SI,.02); kutu((x,-1.0,z),(w,.06,h),CA,.01); kutu((x,-1.04,z),(.045,.05,h),SI,.008); kutu((x,-1.04,z),(w,.05,.045),SI,.008); kutu((x,-1.06,z-h/2-.12),(w+.3,.22,.07),BE,.02)
pencere(-.6,1.15,.78,.78); pencere(0,2.3,.5,.5)
kutu((1.42,.1,1.2),(.08,1.0,.85),SI,.02); kutu((1.46,.1,1.2),(.05,.86,.7),CA,.01)
for x,y,r in((-1.75,-1.2,.3),(-1.35,-1.4,.22),(1.7,-1.3,.27),(1.85,1.1,.42)):
    bpy.ops.mesh.primitive_ico_sphere_add(subdivisions=4,radius=r,location=(x,y,.32+r*.75)); o=bpy.context.object; o.data.materials.append(YE)
    t=bpy.data.textures.new('t','CLOUDS'); t.noise_scale=.14; d=o.modifiers.new('d','DISPLACE'); d.texture=t; d.strength=.12
    for p in o.data.polygons: p.use_smooth=True
# anahtar
def silindir(loc,r,d,rot,m):
    bpy.ops.mesh.primitive_cylinder_add(vertices=64,radius=r,depth=d,location=loc,rotation=rot); o=bpy.context.object; o.data.materials.append(m); return bev(o,.02)
bpy.ops.object.empty_add(location=(0,0,0)); E=bpy.context.object; P=[]
bpy.ops.mesh.primitive_torus_add(major_radius=.42,minor_radius=.12,major_segments=80,minor_segments=24,location=(0,0,0)); o=bpy.context.object; o.data.materials.append(AL); [setattr(p,'use_smooth',True) for p in o.data.polygons]; P.append(o)
P+= [silindir((1.3,0,0),.095,1.75,(0,math.pi/2,0),AL),kutu((1.95,-.23,0),(.16,.36,.12),AL,.02),kutu((1.65,-.19,0),(.13,.28,.12),AL,.02),silindir((.55,0,0),.16,.12,(0,math.pi/2,0),AL)]
for o in P: o.parent=E
E.location=(-1.55,-2.75,.13); E.rotation_euler=(0,0,math.radians(9)); 
bpy.ops.mesh.primitive_plane_add(size=60,location=(0,0,0)); g=bpy.context.object; g.is_shadow_catcher=True
def al(loc,hed,s,e,c):
    l=bpy.data.lights.new('a','AREA'); l.size=s; l.energy=e; l.color=c; o=bpy.data.objects.new('a',l); o.location=loc; o.rotation_euler=(Vector(hed)-Vector(loc)).to_track_quat('-Z','Y').to_euler(); col.objects.link(o)
al((-5,-6,8),(0,0,1.2),4,900,(1,.93,.84)); al((7,-3,4),(0,0,1.5),3,330,(1,.8,.6)); al((1,7,6),(0,0,2),3,500,(.85,.92,1))
w=bpy.data.worlds.new('w'); sc.world=w; w.use_nodes=True; w.node_tree.nodes['Background'].inputs[0].default_value=(1,.97,.93,1); w.node_tree.nodes['Background'].inputs[1].default_value=.45
if MOD=='ev':
    g.hide_render=True
    for o in P: o.hide_render=True
if MOD=='anahtar':
    for o in list(bpy.data.objects):
        if o.type=='MESH' and o not in P: o.hide_render=True
    E.location=(-1.05,-.6,2.5); E.rotation_euler=(math.radians(80),math.radians(42),math.radians(-12)); E.scale=(1.75,)*3
c=bpy.data.cameras.new('k'); c.lens=62; o=bpy.data.objects.new('k',c); o.location=(-7.2,-12.2,5.6); o.rotation_euler=(Vector((-.05,-.35,1.55))-Vector(o.location)).to_track_quat('-Z','Y').to_euler(); col.objects.link(o); sc.camera=o
r=sc.render; r.engine='CYCLES'; sc.cycles.samples=S; sc.cycles.use_denoising=True; r.film_transparent=True; r.resolution_x=W; r.resolution_y=H; sc.view_settings.view_transform='AgX'; sc.view_settings.look='AgX - Medium High Contrast'; sc.view_settings.exposure=.3
r.image_settings.file_format='PNG'; r.image_settings.color_mode='RGBA'; r.filepath=OUT; bpy.ops.render.render(write_still=True); print('bitti')
