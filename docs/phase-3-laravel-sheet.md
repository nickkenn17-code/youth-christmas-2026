# Phase 3 — Connect Laravel to the Google Sheet

Goal: every new RSVP is saved to the database **and** mirrored to the Google Sheet. A sheet failure must never lose an RSVP.

---

## What was added

| File | Purpose |
|---|---|
| `app/Services/RsvpSheet.php` | Sends one RSVP to the Apps Script webhook |
| `app/Console/Commands/SyncRsvpsToSheet.php` | Re-sends RSVPs after a failure |
| `tests/Feature/RsvpSheetTest.php` | Tests the mirror, failure fallback, skip, and command |
| `config/services.php` | Reads `RSVP_SHEET_URL` and `RSVP_SHEET_SECRET` |
| `.env.example` | Documents the two new variables |
| `phpunit.xml` | Keeps tests from calling the real sheet |

The RSVP controller now saves the row first, then calls `RsvpSheet::sync()`. If the sheet call fails, the error is logged and the guest still gets their receipt.

---

## 1. Fill in `.env`

Open `.env` and fill the two empty values:

```env
RSVP_SHEET_URL=https://script.google.com/macros/s/YOUR_DEPLOYMENT_ID/exec
RSVP_SHEET_SECRET=YOUR_LONG_RANDOM_SECRET
```

Use the same secret you put in Apps Script **Script Properties**.

Do not commit `.env`. It is already ignored by Git.

Then clear the config cache:

```powershell
php artisan config:clear
```

---

## 2. Test it locally

### Option A — through the website

1. Start the app.
2. Submit a real RSVP.
3. Check the `RSVPs` tab.
4. Delete the test row from both the sheet and the local database afterward.

### Option B — resend an existing RSVP

Find the RSVP id in HeidiSQL, then:

```powershell
php artisan rsvp:sync-sheet 1
```

Expected output:

```text
Synced Light-2026-0001

Synced: 1
```

The pass-number prefix depends on `passNumber()` in `app/Models/Rsvp.php`.

### Option C — resend everything

```powershell
php artisan rsvp:sync-sheet
```

This is safe to re-run: the Apps Script skips pass numbers that already exist in the sheet.

---

## 3. If the sheet call fails

The RSVP is still saved in the database. Check:

```text
storage/logs/laravel.log
```

Look for `RSVP sheet sync failed` or `RSVP sheet sync connection failed`.

Common causes:

| Symptom | Fix |
|---|---|
| Google login HTML returned | Web app access is not **Anyone** |
| `unauthorized` | `RSVP_SHEET_SECRET` does not match Script Properties |
| `missing_sheet` | Rename the tab to exactly `RSVPs` |
| Timeout | Check the deployment URL and internet connection |

After fixing it:

```powershell
php artisan rsvp:sync-sheet
```

---

## 4. Vercel environment variables later

When we deploy, add these in Vercel → Project → Settings → Environment Variables:

```text
RSVP_SHEET_URL
RSVP_SHEET_SECRET
```

Never put them in `vercel.json` or GitHub.

---

## 5. Privacy note

The spreadsheet contains names and WhatsApp numbers. Keep it shared only with you and your friend, and protect columns `A:I`.
