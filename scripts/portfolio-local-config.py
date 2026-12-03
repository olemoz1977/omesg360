#!/usr/bin/env python3
"""Local-only helper. Never run on a shared/work computer or in CI with real credentials.
Requires Python 3 and bcrypt installed locally. No network calls.
Creates a new private PHP config file in a local directory selected by the owner.
"""
import base64, getpass, os
from pathlib import Path
import bcrypt

def ask(prompt, default=""):
    return input(prompt + (f" [{default}]" if default else "") + ": ").strip() or default

def secret(prompt):
    s=getpass.getpass(prompt+": ")
    if not s: raise SystemExit("Empty secret; no file written.")
    return s

def php64(value):
    return "base64_decode('" + base64.b64encode(value.encode("utf-8")).decode("ascii") + "', true)"

def main():
    print("TEST ONLY — test.omesg360.eu. No existing configuration is overwritten.")
    host=ask("MySQL host confirmed in Hostinger","localhost")
    database=ask("Full staging database name")
    user=ask("Full staging database username")
    if not host or not database or not user or any(x in host+database for x in ";\r\n"):
        raise SystemExit("Invalid database settings.")
    dbpw=secret("Staging database password")
    admin=secret("New independent ADMIN password (minimum 16 characters, max 72 UTF-8 bytes)")
    if len(admin)<16 or len(admin.encode("utf-8"))>72 or admin!=secret("Repeat ADMIN password"):
        raise SystemExit("Password requirements or confirmation failed; no file written.")
    if admin==dbpw:
        raise SystemExit("Use independent passwords.")
    hashed=bcrypt.hashpw(admin.encode("utf-8"),bcrypt.gensalt(rounds=12)).decode("ascii")
    # PHP PASSWORD_BCRYPT uses the equivalent $2y$ prefix.
    hashed="$2y$"+hashed[4:]
    dsn=f"mysql:host={host};dbname={database};charset=utf8mb4"
    out=Path(ask("Private local directory (not synced/shared or public)"))/"omesg360-content-config.php"
    content="<?php\nreturn [\n    'dsn' => "+php64(dsn)+",\n    'user' => "+php64(user)+",\n    'password' => "+php64(dbpw)+",\n    'admin_hash' => "+php64(hashed)+",\n];\n"
    fd=os.open(str(out),os.O_WRONLY|os.O_CREAT|os.O_EXCL,0o600)
    with os.fdopen(fd,"w",encoding="utf-8") as f: f.write(content)
    print("Created:",out)
    print("Contains a real database secret (base64 is NOT encryption). Keep private; upload only outside every web root, never to Git or chat.")
if __name__=="__main__": main()
