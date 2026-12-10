# Phase 2 — Supabase Postgres

Goal: create the production database, connect Laravel to it, and run the migrations. Local SQLite stays as the development database.

---

## 1. Create the Supabase project

1. Sign in at <https://supabase.com> with **multimedia.dcb@gmail.com**.
2. Click **New project**.
3. Use:
   - **Name:** `gim-2026`
   - **Database password:** generate a strong password and save it in your password manager.
   - **Region:** **Southeast Asia (Singapore)** — closest to Indonesia.
   - **Plan:** Free
4. Wait for the project to finish provisioning.

### Password tip

Use letters, numbers, `-`, and `_` only. Avoid `#`, `$`, `@`, `%`, `/`, and `:` so the password does not need URL encoding in `.env`.

Example shape:

```text
Gim2026-Rsvp-9xK4mQ2vT7pL8sN3
```

Do not reuse your Google password.

---

## 2. Get the connection details

In Supabase:

1. Open **Project Settings → Database**.
2. Find **Connection string**.
3. Choose **URI**.
4. Select **Session pooler** — port `5432`.
5. Copy the string. It looks like:

```text
postgresql://postgres.abcdefghijklmnop:YOUR-PASSWORD@aws-0-ap-southeast-1.pooler.supabase.com:5432/postgres
```

Break it into these values:

| Laravel variable | Value |
|---|---|
| `DB_CONNECTION` | `pgsql` |
| `DB_HOST` | `aws-0-ap-southeast-1.pooler.supabase.com` |
| `DB_PORT` | `5432` |
| `DB_DATABASE` | `postgres` |
| `DB_USERNAME` | `postgres.abcdefghijklmnop` |
| `DB_PASSWORD` | your database password |
| `DB_SSLMODE` | `require` |

The `abcdefghijklmnop` part is your **project ref**.

Use **Session pooler**, not the direct `db.<ref>.supabase.co` host, unless you know your network supports IPv6. The session pooler works over IPv4.

---

## 3. Enable the PostgreSQL driver in Laragon

Your current PHP does not have `pdo_pgsql` enabled. Check:

```powershell
php -m | Select-String pgsql
```

If it prints nothing, enable it.

### Option A — permanent (recommended)

1. Open `C:\laragon\bin\php\php-8.4.17-Win32-vs17-x64\php.ini`.
2. Find the extension section.
3. Add or uncomment:

```ini
extension=pdo_pgsql
```

4. Save.
5. Restart Laragon or reopen your terminal.
6. Check again:

```powershell
php -m | Select-String pdo_pgsql
```

You should see `pdo_pgsql`.

### Option B — temporary

Add this to every migration command:

```powershell
php -d extension=pdo_pgsql artisan migrate --force
```

---

## 4. Run the migrations against Supabase

Open a PowerShell terminal in the project folder:

```powershell
cd C:\laragon\www\youth-christmas-2026
```

Set the connection values for **this terminal only**. Replace the placeholders:

```powershell
$env:DB_CONNECTION = 'pgsql'
$env:DB_HOST       = 'aws-0-ap-southeast-1.pooler.supabase.com'
$env:DB_PORT       = '5432'
$env:DB_DATABASE   = 'postgres'
$env:DB_USERNAME   = 'postgres.abcdefghijklmnop'
$env:DB_PASSWORD   = 'YOUR-PASSWORD'
$env:DB_SSLMODE    = 'require'
```

Then:

```powershell
php artisan config:clear
php -d extension=pdo_pgsql artisan migrate --force
```

If you enabled `pdo_pgsql` permanently, you can omit `-d extension=pdo_pgsql`:

```powershell
php artisan migrate --force
```

Expected migrations include:

```text
0001_01_01_000000_create_users_table
0001_01_01_000001_create_cache_table
0001_01_01_000002_create_jobs_table
2026_12_07_083530_create_rsvps_table
```

---

## 5. Verify the table

In Supabase:

1. Open **Table Editor**.
2. Select the `public` schema.
3. You should see:
   - `rsvps`
   - `users`
   - `cache`
   - `jobs`

Open `rsvps` and confirm these columns:

```text
id
full_name
whatsapp
attendance
guest_count
created_at
updated_at
```

Optional SQL test in **SQL Editor**:

```sql
insert into public.rsvps
    (full_name, whatsapp, attendance, guest_count, created_at, updated_at)
values
    ('Supabase Test', '+62 812 0000 0000', 'yes', 1, now(), now());

select * from public.rsvps;
```

Delete the test row afterward:

```sql
delete from public.rsvps where full_name = 'Supabase Test';
```

---

## 6. Important Supabase free-tier note

Free Supabase projects pause after a period of inactivity. Before the event:

- Open the Supabase dashboard and run a query to wake the project.
- Do a test RSVP.
- Keep the project active during the week of the event.

If the project is paused, RSVPs will fail until it is restored. For a one-night event, add this to your checklist.

---

## 7. Security rules

- Never commit the database password.
- `.env` stays local and is ignored by Git.
- Vercel will get the same values as **Environment Variables**, not in code.
- The Supabase `anon` and `service_role` keys are **not** needed for this app. We only use the Postgres connection.
- Do not share the database password in chat.

---

## 8. What to send back

When the migration passes, tell me:

- “Supabase migrated”
- The migration output (optional)
- Whether you used Session pooler

Do **not** send the password.

Then we start **Phase 3**: connect Laravel to the Google Sheet webhook and add the `.env` settings.
