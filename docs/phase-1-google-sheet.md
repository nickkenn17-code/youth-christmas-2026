# Phase 1 — Google Sheet + Apps Script webhook

Goal: create the spreadsheet, deploy the webhook, and prove that one test RSVP can be appended before touching Laravel.

---

## 1. Create the spreadsheet

1. Sign in with **multimedia.dcb@gmail.com**.
2. Open <https://sheets.new>.
3. Rename it to **Youth 2026 RSVP**.
4. Create two tabs:
   - `RSVPs`
   - `Summary`
5. Delete any extra default sheet.

### RSVPs tab

Put these headers in **row 1** exactly:

| A | B | C | D | E | F | G | H | I | J |
|---|---|---|---|---|---|---|---|---|---|
| Timestamp | Pass Number | Full Name | WhatsApp | Attendance | Guest Count | Total Headcount | Status | Source | Notes |

Then:

- Bold row 1.
- Freeze row 1: **View → Freeze → 1 row**.
- Add a filter: select row 1 → **Data → Create a filter**.
- Set column widths so names and WhatsApp numbers are readable.
- Leave the `Notes` column for you and your friend.

### Summary tab

Put labels in column A and formulas in column B:

| A | B |
|---|---|
| Total RSVPs | `=COUNTA(RSVPs!B2:B)` |
| Confirmed | `=COUNTIF(RSVPs!E2:E,"yes")` |
| Tentative | `=COUNTIF(RSVPs!E2:E,"maybe")` |
| Total Guests | `=SUM(RSVPs!F2:F)` |
| Confirmed Headcount | `=SUMIF(RSVPs!E2:E,"yes",RSVPs!G2:G)` |
| Tentative Headcount | `=SUMIF(RSVPs!E2:E,"maybe",RSVPs!G2:G)` |
| Total Headcount | `=SUM(RSVPs!G2:G)` |

`Total Headcount` assumes the RSVP guest is included: `1 + Guest Count`.

---

## 2. Create the webhook secret

Run this in PowerShell:

```powershell
[guid]::NewGuid().ToString('N') + [guid]::NewGuid().ToString('N')
```

Copy the result. Keep it private. You will need it in:

- Apps Script **Script Properties**
- Laravel `.env`
- Vercel environment variables

Do not put it in GitHub.

---

## 3. Add the Apps Script

1. In the spreadsheet: **Extensions → Apps Script**.
2. Delete the default `myFunction` code.
3. Open `docs/google-sheet-webhook.gs` from this repo.
4. Copy all of it into the Apps Script editor.
5. Save the project as **Youth RSVP Webhook**.
6. Go to **Project Settings** (gear icon) → **Script Properties** → **Add script property**:
   - Property: `WEBHOOK_SECRET`
   - Value: the long random string from step 2
7. Save.

---

## 4. Deploy the webhook

1. Click **Deploy → New deployment**.
2. Select type **Web app**.
3. Fill in:
   - **Description:** `Youth 2026 RSVP webhook`
   - **Execute as:** `Me`
   - **Who has access:** `Anyone`
4. Click **Deploy**.
5. Authorize the script with your Google account.
6. Copy the **Web app URL**. It ends with `/exec`.

The URL is public, but the secret is required in the JSON body, so random callers cannot add rows.

---

## 5. Test the webhook

Replace the two placeholders below with your real URL and secret, then run in PowerShell:

```powershell
$url = 'https://script.google.com/macros/s/AKfycbzW35HAXczodYIR8m8IwbeuEXwPIZd07Nm04-gTItsT5rNMrogD7FYpO7PwakoWEkFh/exec'
$secret = '862e6f0311a345f287be721b64cfe16ea1376f3601d848e4997dd228e18d4603'

$body = @{
    secret        = $secret
    pass_number   = 'Youth-2026-TEST'
    full_name     = 'Webhook Test'
    whatsapp      = '+62 812 0000 0000'
    attendance    = 'yes'
    guest_count   = 2
} | ConvertTo-Json

Invoke-RestMethod -Uri $url -Method Post -ContentType 'application/json' -Body $body
```

Expected response:

```json
{
  "ok": true,
  "duplicate": false,
  "row": 2
}
```

Check the `RSVPs` tab. You should see one row:

```text
Timestamp | GIM-2026-TEST | Webhook Test | +62 812 0000 0000 | yes | 2 | 3 | Terkonfirmasi | Website |
```

Run the same command again. It should return `"duplicate": true` and not add a second row.

### Test with a wrong secret

Change only the secret to something wrong. Expected:

```json
{
  "ok": false,
  "error": "unauthorized"
}
```

No row should be added.

---

## 6. Clean up the test row

Delete the `GIM-2026-TEST` row from the `RSVPs` tab after the test.

---

## 7. Share the sheet

Share it only with your friend's Google account:

- **Viewer** if they only need to see it.
- **Editor** if they need to write in the `Notes` column.

Recommended: protect columns `A:I` so only you can change the data, and leave `J` open for notes.

**Data → Protect sheets and ranges** → select `A1:I1000` → **Set permissions** → restrict editing.

---

## 8. What to send back

When Phase 1 is working, tell me:

- “Webhook test passed”
- The spreadsheet URL (optional)
- Whether you want me to continue to Phase 2 (Supabase)

**Do not paste the secret here.** Put it in `.env` when we wire Laravel.
