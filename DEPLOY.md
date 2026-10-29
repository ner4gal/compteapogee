# Deploying compteapogee (cPanel)

Production runs the `production-view-fixes` branch on cPanel shared hosting.
The site needs **PHP 8.2 or newer** (`composer.json` requires `"php": "^8.2"`).
On this server the PHP 8.2 binary is:

```bash
PHP=/opt/cpanel/ea-php82/root/usr/bin/php
COMPOSER=/opt/cpanel/composer/bin/composer   # check with: which composer
```

All commands below run over SSH (or cPanel › Terminal) **from the application folder**
(the folder that contains `artisan`).

## 1. Before deploying

1. **Back up the database**: cPanel › phpMyAdmin › select the database › Export (Quick, SQL),
   or over SSH:
   ```bash
   mysqldump -u DB_USER -p DB_NAME > ~/backup_$(date +%F_%H%M).sql
   ```
2. **Back up `.env`**: `cp .env ~/env_backup_$(date +%F)`.
3. Note the commit currently deployed, in case you need to roll back: `git log -1 --oneline`.

## 2. Deploy

```bash
$PHP artisan down                       # shows resources/views/errors/503.blade.php

git pull origin production-view-fixes

$PHP $COMPOSER install --no-dev --optimize-autoloader

$PHP artisan migrate --force            # additive migrations only, see below

$PHP artisan config:cache
$PHP artisan view:clear
$PHP artisan view:cache

$PHP artisan up
```

Always run `view:clear` after a deploy. The hosting malware scanner has already rewritten
compiled views in `storage/framework/views` (it replaced the PDF preview iframe with `XXXX`),
and Laravel keeps serving those altered copies until they are cleared.

Run `config:cache` again after **every** `.env` change. With a cached config, Laravel
ignores `.env` until the cache is rebuilt.

### Migrations in this release

All of them are additive. They don't drop or rename anything.

| Migration | Effect |
|---|---|
| `2026_10_29_000001_widen_student_columns_to_text` | `resultat_etudiants` and `suppression_note_etudiants`: `NomPrenom` and `NumApogee` go from VARCHAR(255) to TEXT (fixes "Data too long"). Existing values are kept. |
| `2026_10_29_000002_add_resultat_verrouillage_to_verrouillage_compte_apogees` | Adds the nullable `resultat_verrouillage` column to `verrouillage_compte_apogees` if it is missing. |

Check what ran: `$PHP artisan migrate:status`.

## 3. `.env` settings to check on the server

Edit `.env` in cPanel › File Manager, then run `$PHP artisan config:cache`.

```dotenv
APP_ENV=production
APP_DEBUG=false                 # true would show stack traces with personal data

# Admin access (/admindashboard and every /admin route). Comma-separated.
ADMIN_EMAILS=karim.elalkaoui1@uit.ac.ma

# Logs: one file per day, kept 14 days, warnings and errors only.
LOG_CHANNEL=stack
LOG_STACK=daily
LOG_DAILY_DAYS=14
LOG_LEVEL=warning

# E-mail (notifications sent when an admin grants or refuses APOGEE access).
# With MAIL_MAILER=log the e-mails are only written to the log, never sent.
MAIL_MAILER=smtp
MAIL_SCHEME=smtps
MAIL_HOST=mail.your-domain.ma   # cPanel › Email Accounts › Connect Devices
MAIL_PORT=465
MAIL_USERNAME=noreply@your-domain.ma
MAIL_PASSWORD="the mailbox password"
MAIL_FROM_ADDRESS=noreply@your-domain.ma
MAIL_FROM_NAME="Portail APOGEE UIT"
```

To test the mail settings after `config:cache`:

```bash
$PHP artisan tinker --execute="Mail::raw('Test portail APOGEE', fn (\$m) => \$m->to('you@uit.ac.ma')->subject('Test'));"
```

If a notification can't be sent, the status change is still saved. The admin sees a
warning, and the error is written to the log.

## 4. One-time cleanup (personal data)

1. **Old log file.** `storage/logs/laravel.log` is very large and contains personal data.
   Download it if you need it, then empty it:
   ```bash
   : > storage/logs/laravel.log
   ```
   After switching to `LOG_STACK=daily`, new logs go to `storage/logs/laravel-YYYY-MM-DD.log`
   and files older than `LOG_DAILY_DAYS` are deleted automatically.
2. **Old doctorate PDF.** Earlier versions saved each doctorate PDF to
   `storage/app/public/doctorat-inscription.pdf`. That file contains a student's personal data,
   and it's public if `public/storage` exists. Delete it:
   ```bash
   rm -f storage/app/public/doctorat-inscription.pdf
   ```
   The PDF is now sent directly to the browser and no longer written to disk.

## 5. Check after deploying

- [ ] Log in with Google; the home page opens.
- [ ] Open a form (for example "Inscription Administrative"), submit it empty, then with one
      field missing: the errors appear in French in the preview window.
- [ ] Submit a complete form: the PDF appears in the preview, and **Télécharger** saves it with
      a dated file name.
- [ ] As admin: `/admindashboard` shows the tables with search and export buttons.
- [ ] As a normal user: `/admindashboard` returns 403.
- [ ] `storage/logs/` contains a `laravel-YYYY-MM-DD.log` file with no new errors.

## 6. Rolling back

```bash
$PHP artisan down
git checkout <previous commit noted in step 1>
$PHP $COMPOSER install --no-dev --optimize-autoloader
$PHP artisan config:cache && $PHP artisan view:clear
$PHP artisan up
```

You can leave the new migrations in place: the old code works with the wider columns and
the extra nullable column. Don't run `migrate:rollback` on the TEXT migration once
longer names have been saved; MySQL would refuse to shrink the columns.

## 7. Rules for future changes

- **Never hide an `<iframe>` with an inline `style="display: none"`.** The hosting malware
  scanner treats it as malware and strips it from the compiled views. Use the Bootstrap
  `d-none` class (see `resources/views/components/pdf-preview-modal.blade.php`).
- Database changes go through additive, reversible migrations only (new nullable column,
  wider column). Never drop or rename columns that hold production data.
- Run the tests before deploying: `$PHP artisan test`. They use an in-memory SQLite
  database and never touch the real one.
