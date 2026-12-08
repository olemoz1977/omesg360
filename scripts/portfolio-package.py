#!/usr/bin/env python3
"""Build a test-only v0.4 incremental patch. No connection to hosting."""
from pathlib import Path
import hashlib,json,zipfile,subprocess,re
root=Path.cwd()
out=root/"portfolio-release";out.mkdir(exist_ok=True)
paths=("index.html","assets/portfolio.js","assets/portfolio.css","portfolio/index.html","portfolio/common.php","portfolio/public.php","portfolio/media-lib.php","portfolio/media.php","portfolio/owner-lib.php","admin/index.php","admin/style.css","admin/editor.js","admin/media.php")
def stage_html(name,data):
    text=data.decode("utf-8")
    text=re.sub(r'<meta\s+name=["\']robots["\'][^>]*>', '',text,flags=re.I)
    text=re.sub(r'<head>', '<head><meta name="robots" content="noindex,nofollow,noarchive">',text,count=1,flags=re.I)
    if name=="index.html":
        text=text.replace('href="/leadership-360/?lang=lt"', 'href="https://omesg360.eu/leadership-360/?lang=lt" target="_blank" rel="noopener noreferrer" title="Live OMESG360"')
        text=text.replace('leadership.href='+chr(96)+'/leadership-360/','leadership.href='+chr(96)+'https://omesg360.eu/leadership-360/')
        text=text.replace('</header>','</header><div style="background:#263a45;color:#fff;text-align:center;padding:8px;font-size:13px;font-weight:600">TEST · OMESG360 · <a href="/admin/" style="color:inherit">ADMIN</a></div>',1)
        text=re.sub(r'^\s*<(?:link\s+rel="(?:canonical|alternate)"|meta\s+property="og:)[^>]*>\s*$', '',text,flags=re.M)
    return text.encode("utf-8")
manifest={"commit":subprocess.check_output(["git","rev-parse","HEAD"],text=True).strip(),"host":"test.omesg360.eu","scope":"v0.4 incremental patch, after additive DB migration; never production","files":[]}
with zipfile.ZipFile(out/"OMESG360-test-v04-PATCH.zip","w",zipfile.ZIP_DEFLATED) as z:
    for name in paths:
        f=root/name;assert f.is_file() and not f.is_symlink()
        data=f.read_bytes()
        if name.endswith(".html"):data=stage_html(name,data)
        info=zipfile.ZipInfo(name);info.create_system=3;info.external_attr=0o100644<<16;info.compress_type=zipfile.ZIP_DEFLATED
        z.writestr(info,data)
        manifest["files"].append({"path":name,"sha256":hashlib.sha256(data).hexdigest(),"bytes":len(data)})
with zipfile.ZipFile(out/"OMESG360-test-v04-PATCH.zip") as z:
    assert set(z.namelist())==set(paths)
    assert b'TEST' in z.read("index.html")
    for item in manifest["files"]:assert hashlib.sha256(z.read(item["path"])).hexdigest()==item["sha256"]
(out/"PATCH-V04-MANIFEST.json").write_text(json.dumps(manifest,indent=2),encoding="utf-8")
# Migration separately packaged, never into public_html.
(out/"portfolio-v04-migration.sql").write_bytes((root/"docs/portfolio-v04-migration.sql").read_bytes())
print("PASS: exact 13-file staging patch, separate additive SQL migration")
