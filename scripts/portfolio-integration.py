#!/usr/bin/env python3
"""Isolated loopback HTTP integration; synthetic data only. Never run against production."""
import json,re,urllib.parse,urllib.request,urllib.error,http.client
HOST="127.0.0.1"; PORT=8765
cookie=""
def req(path, data=None, auth=True):
    global cookie
    c=http.client.HTTPConnection(HOST,PORT,timeout=10)
    headers={}
    if auth and cookie: headers["Cookie"]=cookie
    body=None
    if data is not None:
        body=urllib.parse.urlencode(data)
        headers["Content-Type"]="application/x-www-form-urlencoded"
    c.request("POST" if data is not None else "GET",path,body,headers)
    r=c.getresponse(); out=r.read().decode(); hs=dict(r.getheaders())
    if auth and r.getheader("Set-Cookie"): cookie=r.getheader("Set-Cookie").split(";")[0]
    c.close()
    return r.status,out,hs
def csrf(page): return re.search(r'name="csrf" value="([a-f0-9]+)"',page).group(1)
def revision(page): return int(re.search(r'name="revision" value="(\d+)"',page).group(1))
def public(lang="lt"):
    s,p,_=req("/portfolio/public.php?lang="+lang,auth=False)
    assert s==200,(s,p)
    return json.loads(p)["records"]
def data(token, action, id="", rev=0, title="SYNTHETIC CASE", **kw):
    d={"csrf":token,"action":action,"id":id,"revision":rev,"kind":"case","category":"improvement","status":"verified","order":5,"featured":"1","lt[title]":title,"lt[highlight]":"12 %","lt[summary]":"Synthetic <script>alert(1)</script>","lt[problem]":"Test problem","lt[contribution]":"Test role","lt[change]":"Test change","lt[result]":"Test result","lt[basis]":"Test comparison","lt[sustainability]":"Test standard"}
    d.update(kw);return d
s,p,h=req("/admin/");assert s==200 and "Prisijungimas" in p
assert "; secure" in h.get("Set-Cookie","").lower() and "; httponly" in h.get("Set-Cookie","").lower()
assert req("/admin/",{"csrf":csrf(p),"action":"save"})[0]==403
assert req("/admin/",{"csrf":"wrong","action":"login","password":"ci-only-demo-password"})[0]==403
s,p,h=req("/admin/",{"csrf":csrf(p),"action":"login","password":"ci-only-demo-password"});assert s==303,(s,p)
s,p,_=req("/admin/");assert s==200; t=csrf(p)
assert public()==[]
s,p,h=req("/admin/",data(t,"preview"));assert s==200 and "Juodraščio peržiūra" in p and "&lt;script&gt;" in p
assert public()==[]
s,p,h=req("/admin/",data(t,"save"));assert s==303,(s,p)
loc=h["Location"]; id=re.search(r"id=([a-f0-9]{32})",loc).group(1); path="/admin/?id="+id
s,p,_=req(path); rev=revision(p); assert public()==[]
s,p,_=req(path,data(t,"publish",id,rev)); assert s==200 and "Patvirtink faktus" in p
s,p,_=req(path,data(t,"publish",id,rev,approve="1",**{"lt[basis]":""})); assert s==200 and "matavimo pagrindo" in p
s,p,h=req(path,data(t,"publish",id,rev,approve="1"));assert s==303,(s,p)
assert len(public())==1 and public()[0]["content"]["title"]=="SYNTHETIC CASE";assert public("en")==[]
s,p,_=req(path); rev=revision(p)
s,p,h=req(path,data(t,"save",id,rev,title="PRIVATE DRAFT")); assert s==303
assert public()[0]["content"]["title"]=="SYNTHETIC CASE"
s,p,h=req(path,data(t,"save",id,rev,title="STALE DRAFT"));assert s==200 and "pasikeitė kitame lange" in p
s,p,_=req(path,data(t,"preview",id,rev,title="STALE PREVIEW"));assert "pasikeitė kitame lange" in p and "STALE PREVIEW" not in p
s,p,_=req(path,data(t,"publish",id,rev,title="STALE INVALID"));assert "pasikeitė kitame lange" in p and "STALE INVALID" not in p
s,p,_=req(path);rev=revision(p);assert "PRIVATE DRAFT" in p and "STALE DRAFT" not in p
s,p,h=req(path,data(t,"publish",id,rev,title="UPDATED",approve="1",**{"en[title]":"English title","en[summary]":"English summary","en[problem]":"Problem","en[contribution]":"Role","en[change]":"Change","en[result]":"Result","en[basis]":"Basis"}));assert s==303,(s,p)
assert public()[0]["content"]["title"]=="UPDATED" and public("en")[0]["content"]["title"]=="English title"
s,p,_=req(path); rev=revision(p)
s,p,h=req(path,{"csrf":t,"id":id,"revision":rev,"action":"unpublish"});assert s==303 and public()==[]
s,p,_=req(path);rev=revision(p)
assert req(path,{"csrf":t,"id":id,"revision":rev,"action":"archive"})[0]==303
s,p,_=req(path);rev=revision(p);assert "Atkurti kaip juodraštį" in p
assert req(path,{"csrf":t,"id":id,"revision":rev,"action":"restore"})[0]==303
assert public()==[]
s,p,_=req(path);assert "Redaguoti įrašą" in p
assert req("/admin/",{"csrf":t,"action":"logout"})[0]==303
s,p,_=req("/admin/");assert "Prisijungimas" in p and "UPDATED" not in p
assert req("/portfolio/public.php",{})[0]==405
# Credential management: independent authenticated sessions invalidated; one-use recovery.
s,p,_=req("/admin/");t=csrf(p)
assert req("/admin/",{"csrf":t,"action":"login","password":"ci-only-demo-password"})[0]==303
s,p,_=req("/admin/");t=csrf(p)
s,p,_=req("/admin/",{"csrf":t,"action":"change_password","current_password":"ci-only-demo-password","new_password":"ci-new-password-long","repeat_password":"ci-new-password-long"})
assert s==200 and "Vienkartinis atkūrimo kodas" in p
code=re.search(r'<code>([a-f0-9]{64})</code>',p).group(1)
s,p,_=req("/admin/");assert code not in p;t=csrf(p)
assert req("/admin/",{"csrf":t,"action":"logout"})[0]==303
s,p,_=req("/admin/");t=csrf(p)
s,p,_=req("/admin/",{"csrf":t,"action":"login","password":"ci-only-demo-password"});assert "Neteisingas slaptažodis" in p
assert req("/admin/",{"csrf":t,"action":"recover","recovery_code":code,"new_password":"ci-only-demo-password","repeat_password":"ci-only-demo-password"})[0]==303
s,p,_=req("/admin/");t=csrf(p)
s,p,_=req("/admin/",{"csrf":t,"action":"recover","recovery_code":code,"new_password":"ci-other-password-long","repeat_password":"ci-other-password-long"});assert "jau panaudotas" in p
# The browser suite logs in with the restored initial password. Keep the global rate limit isolated from further tests.
print("PASS: login, CSRF, preview escaping, draft isolation, approval, validation, publish, LT/EN, stale edit, unpublish, archive, restore, logout, API method")
