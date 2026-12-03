#!/usr/bin/env python3
"""Build explicit additive staging package only, never connect to hosting."""
from pathlib import Path
import hashlib,json,zipfile,subprocess
root=Path.cwd()
paths=("index.html","assets/portfolio.js","assets/portfolio.css","portfolio/index.html","portfolio/common.php","portfolio/public.php","admin/index.php","admin/style.css")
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
