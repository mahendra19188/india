**Link Fixer & Contact Handler - Quick Guide**

- **Files added**:

  - `link_fixer.php` — scanner / fixer script to place in `public_html/` (already added).
  - `contact/contact.php` — contact form backend handler (already added).
  - `contact/create_table.sql` — SQL to create the `contact_messages` table.

- **Where to place**:

  - `link_fixer.php` should be located in the `public_html/` folder. Run it from that folder.
  - `contact.php` is located at `public_html/contact/contact.php` and expects `public_html/db_config.php` to exist (already present in your project).
  - `create_table.sql` is placed in `public_html/contact/create_table.sql` — import it into your MySQL database.

- **Run the link scanner (dry-run)**:
  Open a terminal (PowerShell) and run from the `public_html` folder:

```powershell
php link_fixer.php
```

This prints suggested fixes and writes a `link_fixer_log.txt` file in `public_html`.

- **Apply fixes (make backups)**:

```powershell
php link_fixer.php --apply
```

Each modified file will be backed up as `<filename>.bak.YYYYMMDD_HHMMSS`.

- **Database setup**:
  1. Open `public_html/contact/create_table.sql` and run it against your MySQL database (use phpMyAdmin, MySQL CLI, or another client):

```sql
-- Example (MySQL CLI):
mysql -u youruser -p yourdb < create_table.sql
```

2. Confirm `public_html/db_config.php` has correct DB credentials. The handler expects `$conn` to be a mysqli connection.

- **Contact form**:

  - The existing `public_html/contact/contact.html` has been updated so the `<form>` uses `action="./contact.php"` and an `id="contactForm"`.
  - The frontend now sends the form via normal POST and expects JSON in response.

- **Email sending**:

  - `contact/contact.php` uses PHP `mail()` by default. If your server does not send mail, configure SMTP and use PHPMailer or another library. I can add a PHPMailer example if you want.

- **Safety & testing**:

  - Always run `link_fixer.php` without `--apply` first to inspect suggestions.
  - Backups are created automatically when `--apply` is used.

- **Notes & limitations**:
  - The link fixer uses heuristics to find best-match files by basename/partial match. It may not always pick the intended file; inspect `link_fixer_log.txt`.
  - The script updates basic `href` and `src` attributes in `.html`, `.htm`, `.php` files. It does not rewrite JS-based dynamic routes or CMS rewrites.

If you want, I can:

- Add a git-friendly dry-run output (e.g. unified diff)
- Add PHPMailer SMTP support for reliable email delivery
- Expand the fixer to process JS files and template engines
