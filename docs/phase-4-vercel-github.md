# Phase 4 — GitHub + Vercel (official container setup)

Goal: push the project to GitHub, deploy it to Vercel with the official container-based Laravel setup, and connect it to Supabase and the Google Sheet.

---

## What was added

| File | Purpose |
|---|---|
| `Dockerfile.vercel` | FrankenPHP image; installs PHP deps, builds Vite assets, enables `pdo_pgsql` |
| `Caddyfile` | Serves only `public/` and follows Vercel's `PORT` |
| `vercel.json` | Declares the container service and routes all traffic to it |
| `.dockerignore` | Keeps `.env`, SQLite, `vendor`, `node_modules`, tests, and build output out of the image |

`.gitignore` now also excludes:

```text
.env.*
/database/*.sqlite*
/.vercel
```

`.env.example` is still allowed.

---

## 1. Check what Git will track

From the project root:

```powershell
git init
git add -A
git status --short
```

Before committing, confirm these are **not** listed:

- `.env`
- `database/database.sqlite`
- `node_modules/`
- `vendor/`
- `public/build/`
- `storage/logs/*.log`
- `.vercel/`

You can verify specific files:

```powershell
git check-ignore -v .env database/database.sqlite .vercel
```

Each should report the matching ignore rule.

If Git has no identity yet:

```powershell
git config --global user.name "Your Name"
git config --global user.email "you@example.com"
```

Commit:

```powershell
git commit -m "Initial commit: Glory in the Manger invitation"
```

---

## 2. Create the GitHub repository

Recommended: **private** repository.

1. Open <https://github.com/new>.
2. Name: `youth-christmas-2026`.
3. Visibility: **Private**.
4. Do **not** add a README, `.gitignore`, or license (the project already has them).
5. Create the repository.

Then connect and push:

```powershell
git branch -M main
git remote add origin https://github.com/YOUR-USERNAME/youth-christmas-2026.git
git push -u origin main
```

Git Credential Manager may open a browser to sign in. That is expected.

Optional: install GitHub CLI instead of using the website:

```powershell
winget install --id GitHub.cli
gh auth login
gh repo create youth-christmas-2026 --private --source=. --remote=origin --push
```

---

## 3. Create the Vercel project

1. Sign in at <https://vercel.com> with GitHub.
2. Click **Add New → Project**.
3. Import the `youth-christmas-2026` repository.
4. Settings:
   - **Framework Preset:** Container (Vercel detects `Dockerfile.vercel`)
   - **Root Directory:** `./`
   - **Build Command:** leave empty
   - **Output Directory:** leave empty
5. Do not deploy yet. Add the environment variables first.

---

## 4. Vercel environment variables

Add these under **Project → Settings → Environment Variables** for **Production** (and Preview if you want previews to work).

### App

| Name | Value |
|---|---|
| `APP_NAME` | `Glory in the Manger` |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_KEY` | generate below |
| `APP_URL` | `https://your-project.vercel.app` |
| `APP_LOCALE` | `id` |
| `APP_FALLBACK_LOCALE` | `en` |
| `SESSION_SECURE_COOKIE` | `true` |

Generate a **production** key:

```powershell
php artisan key:generate --show
```

Copy the `base64:...` output into `APP_KEY`. Use a different key from your local `.env`, and keep it stable after the first deployment.

### Database (Supabase)

| Name | Value |
|---|---|
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `aws-0-ap-southeast-1.pooler.supabase.com` |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres.YOUR_PROJECT_REF` |
| `DB_PASSWORD` | your Supabase database password |
| `DB_SSLMODE` | `require` |

Use the **Session pooler** values from Supabase → Project Settings → Database.

### Google Sheet

| Name | Value |
|---|---|
| `RSVP_SHEET_URL` | the Apps Script `/exec` URL |
| `RSVP_SHEET_SECRET` | the same secret stored in Apps Script properties |

### Runtime defaults

These are already set in `Dockerfile.vercel`, but setting them explicitly in Vercel is clearer:

| Name | Value |
|---|---|
| `LOG_CHANNEL` | `stderr` |
| `CACHE_STORE` | `array` |
| `SESSION_DRIVER` | `cookie` |
| `QUEUE_CONNECTION` | `sync` |
| `VIEW_COMPILED_PATH` | `/tmp` |

Never put any of these in `vercel.json` or GitHub.

---

## 5. Deploy

Click **Deploy** in Vercel, or push a commit:

```powershell
git push
```

Vercel builds the Docker image in the cloud. The first build takes longer because it installs Node, Composer, and PHP dependencies.

---

## 6. Migrations

The Supabase schema is already migrated. Do **not** run migrations at container startup.

For future schema changes, run them from your machine against Supabase. Create a local `.env.production` (ignored by Git) with the Supabase values, then:

```powershell
php artisan migrate --env=production --force
```

Or use the terminal environment variables from `docs/phase-2-supabase.md`.

---

## 7. Test the deployment

1. Open the Vercel URL.
2. Submit one test RSVP.
3. Confirm:
   - The receipt appears.
   - The row exists in Supabase → Table Editor → `rsvps`.
   - The row appears in the Google Sheet.
4. Delete the test row from Supabase and the sheet.

Also check the Vercel **Runtime Logs** for errors.

---

## 8. Supabase free-tier warning

Free projects pause after inactivity. Before the event:

- Open Supabase and run a query to wake it.
- Submit a test RSVP.
- Keep it active during the event week.

If it is paused, RSVPs will fail until it is restored.

---

## 9. Optional: custom domain

Later, in Vercel → Project → Settings → Domains:

1. Add your domain or subdomain.
2. Follow the DNS instructions.
3. Update `APP_URL` to the final domain.
4. Redeploy.

---

## Troubleshooting

| Symptom | Likely fix |
|---|---|
| `502 Bad Gateway` | `Caddyfile` must keep `:{$PORT:80}`; check container logs |
| `No application encryption key` | `APP_KEY` missing in Vercel |
| Database connection error | Check Session pooler host, username with project ref, password, and `DB_SSLMODE=require` |
| Sheet stays empty | Check `RSVP_SHEET_URL`/secret; run `php artisan rsvp:sync-sheet` locally |
| Styles/JS missing | Check the Vercel build logs for the `npm run build` stage |
| Sheet has duplicates | The Apps Script dedupes by pass number; check the `RSVPs` tab |

---

## Local Docker note

Docker Desktop is installed but was not running while these files were created, so the image was not built locally. Start Docker Desktop if you want to test:

```powershell
docker build -f Dockerfile.vercel -t gim-2026 .
```

Vercel will build the same file during deployment.
