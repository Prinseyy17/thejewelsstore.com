# Thread line removal, gentle: only pixels on the line's rows that are clearly brighter than the pixels 2-3 rows
# above and below (the clear thread catching light) are replaced by the blend of those pixels. Everything else is kept.
import sys,glob
from PIL import Image
L,out=sys.argv[1],sys.argv[2]
JOBS={'6015':('er503-studio-2',248,548,463,467),'6017':('er503-studio-4',243,550,456,459),'5995':('er-485-studio-2',628,892,385,388)}
lum=lambda p:.3*p[0]+.59*p[1]+.11*p[2]
sheet=[]
for k,(name,x0,x1,ya,yb) in JOBS.items():
  src=Image.open(glob.glob(L+'/*'+name+'.jpg')[0]).convert('RGB');S=src.load();im=src.copy();P=im.load();n=0
  for x in range(x0,x1):
    a,b=ya-2,yb+2
    for y in range(ya,yb+1):
      t=(y-a)/(b-a);v=[S[x,a][c]*(1-t)+S[x,b][c]*t for c in range(3)]
      d=lum(S[x,y])-lum(v)
      if d>4:
        w=min(1,(d-4)/8);P[x,y]=tuple(round(S[x,y][c]*(1-w)+v[c]*w) for c in range(3));n+=1
  im.save(f'{out}/{k}.jpg',quality=93);print(k,'pixels changed',n)
  bx=(x0-20,ya-45,x1+20,yb+45);pa=src.crop(bx);pb=im.crop(bx);pa=pa.resize((pa.width*2,pa.height*2));pb=pb.resize(pa.size)
  r=Image.new('RGB',(pa.width,pa.height*2+6),'white');r.paste(pa,(0,0));r.paste(pb,(0,pa.height+6));sheet.append(r)
H=sum(r.height+14 for r in sheet);W=Image.new('RGB',(max(r.width for r in sheet),H),'white');y=0
for r in sheet:W.paste(r,(0,y));y+=r.height+14
W.save('thread-ba2.jpg',quality=90)
