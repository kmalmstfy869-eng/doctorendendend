# Runbook - Bena Tabib (part 1)

Rule: never paste passwords or .env content into any chat.

## 1) SSH
    ssh -p 65002 u137505370@<server IP from hPanel>
    cd ~/binatabib-app
App: ~/binatabib-app. Public files: ~/domains/binatabib.com/public_html. Server clock is UTC.

## 2) Deploy an update (site stays up, no artisan down)
1. Local: run build_deploy, build_vendor, finalize_deploy (in %TEMP%), diff the new deploy_out against the previous one, pack the changed files into <name>.tgz on the Desktop.
2. Upload the tgz via File Manager to /home/u137505370/ and compare size + hash:
       cd ~ && ls -l <name>.tgz && sha256sum <name>.tgz
3. On the server: list (tar -tzf), back up the existing files (cp .bak_<date> or tar -T), extract (tar -xzf <name>.tgz -C ~), then php -l on every changed file.
4. From binatabib-app:
       php artisan config:clear && php artisan route:clear && php artisan view:clear && php artisan config:cache && php artisan route:cache && php artisan view:cache
5. Verify: curl -s -o /dev/null -w '%{http_code}' https://binatabib.com/ (also /login and the changed page), then tail the newest file in storage/logs.
6. vendor is built locally with --no-scripts (proc_open is in disable_functions, composer scripts do not run on the server). Never remove anything from disable_functions.

## 3) Migrations, safely
1. Take a database dump first (section 5).
2. Preview only: php artisan migrate --pretend
3. Status (read only): php artisan migrate:status | grep -i pending
4. Real run after reading the pretend output: php artisan migrate --force (no artisan down, doctors work at night).
5. If a migration drops or alters an existing column, read it fully and understand the risk before running.

## 4) Rollback
- Files: put back the .bak copy taken before extracting, then run the cache commands from section 2 step 4.
- Database: restoring a dump discards everything written after it. Only do it if a migrate ran and broke something, from the correct before_update dump.

# Runbook - part 2

## 5) Backup and restore
Database (name on the server: u137505370_binatabib). Template, same defaults-extra-file method used before update dumps; test it once and restore into a scratch database before relying on it:
    mkdir -p ~/db_backups && mysqldump --defaults-extra-file=$HOME/.my_dump.cnf --single-transaction --no-tablespaces u137505370_binatabib > ~/db_backups/before_update_$(date +%Y%m%d_%H%M%S).sql && ls -l ~/db_backups | tail -3
.my_dump.cnf is chmod 600 with a [client] section (user, password, host); delete it after use.
Restore only with explicit owner approval:
    mysql --defaults-extra-file=$HOME/.my_dump.cnf u137505370_binatabib < ~/db_backups/<file>.sql
Patient files: default path storage/app/medical-files (unless MEDICAL_FILES_ROOT is set). Automatic daily backup at 04:00 Cairo (patient-files:backup) into the backup disk. Admin panel: Storage > backups. Restore missing files: php artisan patient-files:restore --dry-run first, then without --dry-run (options: --path for one file, --include-deleted). Hostinger also keeps its own backups in hPanel.

## 6) Reading the right log on the server
Logs are daily files: storage/logs/laravel-YYYY-MM-DD.log (there is no laravel.log).
    cd ~/binatabib-app && ls -lat storage/logs | head -5
    f=$(ls -t storage/logs/*.log | head -1); grep -n 'production.ERROR' "$f" | tail -3 | cut -c1-400
If a page returns 500: read the newest ERROR line and the first app/ frame in the stacktrace. If the message starts with SQLSTATE, suspect the query on MySQL first (SQLite locally accepts things MySQL rejects, e.g. error 1463 HAVING on a non-grouped alias). Then check: php artisan migrate:status | grep -i pending
Before sharing a log anywhere, strip emails and tokens. Any password-reset link: delete the token first.

## 7) Moving patient files to R2
1. Create two separate buckets/accounts (primary and backup) with different keys in Cloudflare.
2. In the server .env (edit via File Manager, never paste it in a chat): MEDICAL_FILES_DRIVER=s3 with MEDICAL_FILES_KEY, _SECRET, _BUCKET, _ENDPOINT, and the same set for MEDICAL_BACKUP_*.
3. Do not flip the driver before copying. The command copies disk to disk and never deletes the source:
       php artisan patient-files:migrate-disk <from> <to> --dry-run
   then the same without --dry-run. Disk names come from config/filesystems.php, check them before running.
4. After the copy compare copied/skipped/failed, open one patient file from the site, and only then flip the driver and run config:clear then config:cache.
5. Limits come from .env: CLINIC_PATIENT_FILE_MAX_MB (default 25) and CLINIC_PATIENT_FILES_STORAGE_GB (default 25 per doctor).

## 8) Rebuilding clinic-tw.css (local Tailwind for the clinic layout)
After adding new classes in views/doctor, views/components or public/js/clinic:
    node_modules\.bin\tailwindcss.cmd -c tailwind.clinic.config.cjs -i resources\css\clinic-tw.css -o public\css\clinic-tw.css --minify
    php vendor\bin\pest tests\Feature\ClinicLocalTailwindTest.php
Then upload public/css/clinic-tw.css with the normal deploy steps. The caniuse-lite warning is harmless. .npmrc has ignore-scripts=true.

# Runbook - part 3

## 9) .env keys (names only)
- APP_ENV, APP_DEBUG, APP_KEY, APP_URL: mode (production, false), encryption key (never change it: sessions and encrypted data break), domain.
- DB_*: MySQL connection. SESSION_DRIVER, CACHE_STORE, QUEUE_CONNECTION: all database.
- LOG_CHANNEL, LOG_STACK, LOG_LEVEL: log destination and level.
- MAIL_*: email (Hostinger SMTP).
- MEDICAL_FILES_*, MEDICAL_BACKUP_*: patient files and their backup disk.
- CLINIC_*: storage limits and extra-storage prices.
- AWS_*: not used currently.
After any .env change run: php artisan config:clear && php artisan config:cache

## 10) Scheduled tasks
Hostinger cron runs schedule:run every 5 minutes. Tasks: expire pending emails (every 5 min), old BlockedSlot rows (02:00 Cairo), old clinic messages (03:00), patient-files:sync-storage (03:30), patient-files:backup (04:00), storage:expire-extra (hourly).

## 11) Monitoring and dates
- UptimeRobot: 4 monitors (/, /contact, /login, /register). Pending: confirm one monitor targets /up.
- Domain expires 2027-10-15 (auto-renew off, remind one month before). Hosting ends 2028-10-15.
- HSTS is max-age=86400 for now. Raising it to 31536000 is the owner's decision; no includeSubDomains, no preload.
