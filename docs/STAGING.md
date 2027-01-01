# Staging environment & safety net

UI/UX work on SecurityZone must never change business logic. The safety net that
makes that enforceable has three parts:

| Part | What it is | Where |
|---|---|---|
| **Staging copy** | A separate copy of app + database you can break freely | `scripts/staging/bootstrap_local.sh` (local) or a server copy (below) |
| **Contract smoke test** | Automated: login → masters → purchase → accounting → pages. Fails if a UI change broke an action | `scripts/staging/smoke_test.sh` |
| **Click-through checklist** | Human check of everything the smoke test cannot see (layout, focus, messages) | `docs/QA_CHECKLIST.md` |

Rule of thumb for every UI change: **branch → change → run `smoke_test.sh` →
walk the relevant checklist section in a browser → merge.**

---

## Option A — staging on your server (recommended: faithful copy)

Run on the server. Replace paths and credentials with yours.

```bash
# 1. copy the application
cp -r /var/www/security_zone            /var/www/security_zone_staging
cd /var/www/security_zone_staging

# 2. clone the production database into a new one
mysql -u root -p -e "CREATE DATABASE securityzone_staging CHARACTER SET utf8mb4"
mysqldump -u root -p securityzone | mysql -u root -p securityzone_staging

# 3. point the copy at the clone (never leave it pointing at production)
cp dbconfig.json dbconfig.json.bak
cat > dbconfig.json <<'EOF'
{ "server": "127.0.0.1", "dbname": "securityzone_staging", "user": "your_db_user", "pass": "your_db_password" }
EOF
```

Serve `security_zone_staging` on a separate vhost / subdomain (e.g.
`staging.example.com`) with the same Apache rewrite rules as production. Protect
it with HTTP basic auth or an IP allow-list - it contains real business data.

Keep it current:

```bash
cd /var/www/security_zone_staging && git pull
mysqldump -u root -p securityzone | mysql -u root -p securityzone_staging   # refresh data
```

## Option B — portable local stack (no root, no Docker)

Linux x86_64 only. Downloads a static PHP 8.3 and MariaDB 10.11 into `/tmp/szenv`
(~1.5 GB, one time), creates an empty database from the reverse-engineered
`scripts/staging/staging_schema.sql`, and serves the app on port 8088.

```bash
scripts/staging/bootstrap_local.sh
#   App:     http://127.0.0.1:8088/   login: admin / admin123
#   Health:  http://127.0.0.1:8088/system_check.php
```

Useful variables: `SZ_PORT=8090`, `SZ_ADMIN_PASS=...`, `SZ_ENV=/path/to/dir`.
MySQL listens on **3306** because the app's DSN has no port option - stop any
other local MySQL first, or set `SZ_DB_PORT` and adjust `connect_me.php` locally.

The script backs up an existing `dbconfig.json` to `dbconfig.json.bak` before
writing its own. Restore it when you are done working against staging.

Stop everything:

```bash
pkill -f 'mariadb/bin/mysqld'; pkill -f 'php -d display_errors=1 -S'
```

The schema file is derived from the code's INSERT/UPDATE statements, so it is
complete for *writes*, but it has no business data and may miss columns used only
by some reports. For anything beyond UI verification, prefer Option A.

---

## The smoke test

```bash
scripts/staging/smoke_test.sh                                   # local stack
SMOKE_BASE_URL=https://staging.example.com SMOKE_USER=admin SMOKE_PASS=... \
  scripts/staging/smoke_test.sh                                 # server staging
```

It logs in, then checks, in order:

1. login + session (dashboard loads)
2. `system_check.php` (warns, never fails, if the schema has gaps)
3. create supplier, product, customer
4. purchase: add to cart, complete with Pay Now = 0, complete with payment,
   and that an empty supplier is rejected
5. accounting: expense (cash), bank-without-account rejected, customer receive, income
6. twelve key pages render without PHP fatal errors

Each check prints `PASS` / `FAIL` with the server response on failure. The script
exits non-zero if anything failed. It creates its own records (timestamped names)
and never deletes anything - run it against staging only.

What it **does not** cover: anything visual. That is the checklist's job.

---

## Branching convention for UI work

```
main
 └─ chore/staging-safety-net      this safety net
     └─ ui/phase1-theme           theme stylesheet (no PHP changes)
         └─ ui/phase2-shell       sidebar / top bar / toasts
             └─ ui/phase3-<page>  one branch per page or page group
```

One branch per phase or page keeps diffs reviewable and lets you abandon a page
without unwinding the others.
