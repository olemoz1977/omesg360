#!/usr/bin/env python3
"""Build explicit additive staging package only, never connect to hosting."""
from pathlib import Path
import hashlib,json,zipfile,subprocess
root=Path.cwd()
paths=("index.html","assets/portfolio.js","assets/portfolio.css","portfolio/index.html","portfolio/common.php","portfolio/public.php","admin/index.php","admin/style.css","admin/editor.js")
out=root/"portfolio-release"
out.mkdir(exist_ok=True)
manifest={"commit":subprocess.check_output(["git","rev-parse","HEAD"],text=True).strip(),"scope":"isolated staging candidate only","files":[]}
with zipfile.ZipFile(out/"OMESG360-platform-v01-staging.zip","w",zipfile.ZIP_DEFLATED) as z:
    for name in paths:
        f=root/name
        assert f.is_file() and not f.is_symlink()
        data=f.read_bytes()
        manifest["files"].append({"path":name,"sha256":hashlib.sha256(data).hexdigest(),"bytes":len(data),"operation":"replace-after-backup" if name=="index.html" else "new-only-unless-approved"})
        z.writestr(name,data)
    z.writestr("RELEASE-MANIFEST.json",json.dumps(manifest,indent=2))
    z.write("docs/portfolio-schema.sql","INSTALL-ONLY/portfolio-schema.sql")
    z.write("docs/PORTFOLIO_DEPLOY_V01.md","INSTALL-ONLY/DEPLOY.md")
    z.write("docs/PORTFOLIO_STAGING_HANDOFF.md","INSTALL-ONLY/STAGING-HANDOFF.md")
print(json.dumps(manifest,indent=2))

# A distinct staging-only web archive: no installer, SQL, config or .htaccess.
# The production candidate above remains unchanged and is not authorized to deploy.
import re
stage_paths=paths+("assets/img/logo.svg","assets/img/favicon.svg","privacy.html")
def stage_html(name, data):
    text=data.decode("utf-8")
    text=re.sub(r'<meta\s+name=["\']robots["\'][^>]*>', '', text, flags=re.I)
    text=re.sub(r'<head>', '<head><meta name="robots" content="noindex,nofollow,noarchive">', text, count=1, flags=re.I)
    if name=="index.html":
        text=text.replace('href="/leadership-360/?lang=lt"', 'href="https://omesg360.eu/leadership-360/?lang=lt" target="_blank" rel="noopener noreferrer" title="Live OMESG360"')
        text=text.replace('leadership.href='+chr(96)+'/leadership-360/', 'leadership.href='+chr(96)+'https://omesg360.eu/leadership-360/')
        text=text.replace('</header>', '</header><div style="background:#263a45;color:#fff;text-align:center;padding:8px;font-size:13px;font-weight:600">TEST · OMESG360 · <a href="/admin/" style="color:inherit">ADMIN</a></div>',1)
        # Production metadata is not needed in a password-protected test site.
        text=re.sub(r'^\s*<(?:link\s+rel="(?:canonical|alternate)"|meta\s+property="og:)[^>]*>\s*$', '', text, flags=re.M)
    if name=="privacy.html":
        text=text.replace('href="/wave1/"','href="https://omesg360.eu/wave1/"')
    assert 'noindex,nofollow,noarchive' in text
    return text.encode("utf-8")
stage_manifest={"commit":manifest["commit"],"host":"test.omesg360.eu","scope":"staging-only; never deploy to production","files":[]}
with zipfile.ZipFile(out/"OMESG360-test-WEB-ONLY.zip","w",zipfile.ZIP_DEFLATED) as z:
    for name in stage_paths:
        f=root/name
        assert f.is_file() and not f.is_symlink()
        data=f.read_bytes()
        if name.endswith(".html"): data=stage_html(name,data)
        assert data
        stage_manifest["files"].append({"path":name,"sha256":hashlib.sha256(data).hexdigest(),"bytes":len(data)})
        z.writestr(name,data)
with zipfile.ZipFile(out/"OMESG360-test-WEB-ONLY.zip") as z:
    assert set(z.namelist())==set(stage_paths)
    for f in stage_manifest["files"]:
        assert hashlib.sha256(z.read(f["path"])).hexdigest()==f["sha256"]
    assert b'TEST' in z.read("index.html")
    assert b'https://omesg360.eu/leadership-360/' in z.read("index.html")
    assert not any(n.endswith(".htaccess") or "config" in n or n.endswith(".sql") for n in z.namelist())
(out/"TEST-MANIFEST.json").write_text(json.dumps(stage_manifest,indent=2),encoding="utf-8")
print("PASS: staging-only web archive contains exactly 12 allowlisted files; no credentials, installer or .htaccess")

# Incremental v0.2 patch for already-installed staging, no configuration/schema changes.
patch_paths=("index.html","assets/portfolio.js","assets/portfolio.css","portfolio/index.html","portfolio/common.php","admin/index.php")
with zipfile.ZipFile(out/"OMESG360-test-v02-PATCH.zip","w",zipfile.ZIP_DEFLATED) as z:
    for name in patch_paths:
        data=(root/name).read_bytes()
        if name.endswith(".html"): data=stage_html(name,data)
        info=zipfile.ZipInfo(name); info.create_system=3; info.external_attr=(0o100644 << 16); info.compress_type=zipfile.ZIP_DEFLATED
        z.writestr(info,data)
with zipfile.ZipFile(out/"OMESG360-test-v02-PATCH.zip") as z:
    assert set(z.namelist())==set(patch_paths)
    patch_manifest={"commit":manifest["commit"],"host":"test.omesg360.eu","files":[{"path":n,"sha256":hashlib.sha256(z.read(n)).hexdigest()} for n in z.namelist()]}
(out/"PATCH-V02-MANIFEST.json").write_text(json.dumps(patch_manifest,indent=2),encoding="utf-8")

# v0.3 incremental patch for v0.2 staging. No SQL or config changes.
patch03=("index.html","assets/portfolio.js","portfolio/index.html","portfolio/common.php","portfolio/public.php","admin/index.php","admin/style.css","admin/editor.js")
with zipfile.ZipFile(out/"OMESG360-test-v03-PATCH.zip","w",zipfile.ZIP_DEFLATED) as z:
    for name in patch03:
        data=(root/name).read_bytes()
        if name.endswith(".html"): data=stage_html(name,data)
        info=zipfile.ZipInfo(name); info.create_system=3; info.external_attr=(0o100644 << 16); info.compress_type=zipfile.ZIP_DEFLATED
        z.writestr(info,data)
with zipfile.ZipFile(out/"OMESG360-test-v03-PATCH.zip") as z:
    assert set(z.namelist())==set(patch03)
    patch_manifest={"commit":manifest["commit"],"host":"test.omesg360.eu","files":[{"path":n,"sha256":hashlib.sha256(z.read(n)).hexdigest()} for n in z.namelist()]}
(out/"PATCH-V03-MANIFEST.json").write_text(json.dumps(patch_manifest,indent=2),encoding="utf-8")
