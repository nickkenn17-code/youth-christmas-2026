/**
 * GIM 2026 RSVP — Google Sheets webhook
 * -------------------------------------
 * Receives JSON from Laravel and appends one row to the "RSVPs" tab.
 *
 * Required Script Property:
 *   WEBHOOK_SECRET = a long random string
 *
 * Deployment:
 *   Deploy > New deployment > Web app
 *   Execute as: Me
 *   Who has access: Anyone
 *
 * The secret is checked inside the JSON body. It is never stored in the sheet.
 */

const SHEET_NAME = 'RSVPs';
const TIMEZONE = 'Asia/Jakarta';
const MAX_GUESTS = 10;

function doPost(e) {
  const lock = LockService.getScriptLock();

  try {
    if (!lock.tryLock(30000)) {
      return json({ ok: false, error: 'busy' });
    }

    const payload = parsePayload(e);
    if (!payload) {
      return json({ ok: false, error: 'invalid_json' });
    }

    const expected = PropertiesService.getScriptProperties().getProperty('WEBHOOK_SECRET');
    if (!expected || String(payload.secret || '') !== String(expected)) {
      return json({ ok: false, error: 'unauthorized' });
    }

    const passNumber = clean(payload.pass_number, 30);
    const fullName = clean(payload.full_name, 100);
    const whatsapp = clean(payload.whatsapp, 25);
    const attendance = String(payload.attendance || '').toLowerCase();
    const guestCount = Math.min(
      MAX_GUESTS,
      Math.max(0, parseInt(payload.guest_count || 0, 10) || 0)
    );

    if (!passNumber || !fullName || !whatsapp) {
      return json({ ok: false, error: 'missing_required_fields' });
    }

    if (attendance !== 'yes' && attendance !== 'maybe') {
      return json({ ok: false, error: 'invalid_attendance' });
    }

    const sheet = SpreadsheetApp.getActiveSpreadsheet().getSheetByName(SHEET_NAME);
    if (!sheet) {
      return json({ ok: false, error: 'missing_sheet' });
    }

    // Safe retry: if this pass number is already present, do not append again.
    const existingRow = findPassRow(sheet, passNumber);
    if (existingRow > 0) {
      return json({ ok: true, duplicate: true, row: existingRow });
    }

    const timestamp = Utilities.formatDate(new Date(), TIMEZONE, 'yyyy-MM-dd HH:mm:ss');
    const totalHeadcount = 1 + guestCount;
    const status = attendance === 'yes' ? 'Terkonfirmasi' : 'Tentatif';

    sheet.appendRow([
      timestamp,
      passNumber,
      safeCell(fullName),
      safeCell(whatsapp),
      attendance,
      guestCount,
      totalHeadcount,
      status,
      'Website',
      '', // Notes — manual column
    ]);

    return json({ ok: true, duplicate: false, row: sheet.getLastRow() });
  } catch (err) {
    return json({
      ok: false,
      error: String(err && err.message ? err.message : err),
    });
  } finally {
    try {
      lock.releaseLock();
    } catch (ignore) {
      // Nothing to do.
    }
  }
}

function doGet() {
  return json({ ok: true, service: 'gim-rsvp-sheet' });
}

function parsePayload(e) {
  if (!e) {
    return null;
  }

  if (e.postData && e.postData.contents) {
    try {
      return JSON.parse(e.postData.contents);
    } catch (err) {
      // Fall through to form parameters.
    }
  }

  if (e.parameter && Object.keys(e.parameter).length) {
    return e.parameter;
  }

  return null;
}

function findPassRow(sheet, passNumber) {
  const lastRow = sheet.getLastRow();
  if (lastRow < 2) {
    return 0;
  }

  const values = sheet.getRange(2, 2, lastRow - 1, 1).getValues();
  for (let i = 0; i < values.length; i++) {
    if (String(values[i][0]) === String(passNumber)) {
      return i + 2;
    }
  }

  return 0;
}

function clean(value, maxLength) {
  return String(value == null ? '' : value).trim().slice(0, maxLength);
}

function safeCell(value) {
  const text = String(value == null ? '' : value);
  // Stop a name or number from being treated as a spreadsheet formula.
  return /^[=+\-@]/.test(text) ? "'" + text : text;
}

function json(obj) {
  return ContentService
    .createTextOutput(JSON.stringify(obj))
    .setMimeType(ContentService.MimeType.JSON);
}
