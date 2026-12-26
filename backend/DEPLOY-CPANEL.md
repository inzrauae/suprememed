# Putting the site on cPanel

You need: PHP **8.3 or newer**, one MySQL database and one email account. No terminal is required.

The files to upload are in `deploy/out/`:

| File | What it is |
| --- | --- |
| `supra-cpanel.zip` | The website and the application |
| `env.txt` | Private settings: app key, setup token, database and email passwords. Do not share it or commit it. |

If they are missing, create them with `php deploy/build.php https://suprememed.net`.

## First installation

1. **PHP version.** cPanel > *MultiPHP Manager* (or *Select PHP Version*): choose 8.3 or 8.4 for the domain. Make sure these extensions are on: `pdo_mysql`, `mbstring`, `gd`, `fileinfo`, `openssl`, `dom`.
2. **Database.** cPanel > *MySQL Databases*: create a database and a user, then add the user to the database with **All Privileges**. cPanel adds your account name in front, for example `account_supra`.
3. **Email.** cPanel > *Email Accounts*: make sure `info@suprememed.net` exists and you know its password.
4. **Back up the current site.** In *File Manager*, compress `public_html` and download the zip. Then remove the old site's files from `public_html` (the `.html` files, `assets`, `sw.js`, `sitemap.xml`, `robots.txt`, `site.webmanifest`). Leave anything that is not part of the website.
5. **Upload.** Upload `supra-cpanel.zip` to your **home folder** (the folder that contains `public_html`, not inside it) and extract it there. You now have `supra-app` next to `public_html`. Turn on *Settings > Show Hidden Files* to see `.htaccess` and `.env`.
6. **Settings.** Open `env.txt` on your computer and replace each `CHANGE_ME`: database name, database user, database password, email password. Keep the quotes around passwords. Upload it into `supra-app` and rename it to `.env`.
7. **Install.** Visit `https://suprememed.net/setup`, enter the `SETUP_TOKEN` from the `.env` file and create your administrator account.
8. **Close the installer.** Empty the token line in `.env` so it reads `SETUP_TOKEN=`. (The installer also locks itself once an account exists.)
9. **Check.** Log in at `https://suprememed.net/admin`, open *Settings* and press **Send test email**. Then send yourself a request from the contact page.
10. **HTTPS.** cPanel > *Domains*: turn on *Force HTTPS Redirect*. Delete the uploaded zip.

**Domain not in `public_html`?** (Addon domains and subdomains.) Extract as above, then move everything in the extracted `public_html` into that domain's folder. `supra-app` is found one or two levels above it.

## Updating later

1. Run `php deploy/build.php` and back up the database in *phpMyAdmin*.
2. Upload the new zip to the home folder and extract it over the old files. Your `.env`, uploaded photos and database are not in the zip, so they are kept.
3. In File Manager, delete the files inside `supra-app/storage/framework/views` and any `.php` files in `supra-app/bootstrap/cache`.
4. Only if the release adds files to `database/migrations`: in cPanel > *Terminal* run `php ~/supra-app/artisan migrate --force`. Without a terminal, add that command as a *Cron Job*, let it run once, then remove it. Use the full path to PHP 8.3+, for example `/opt/cpanel/ea-php83/root/usr/bin/php`.

## If something goes wrong

| What you see | What to do |
| --- | --- |
| "Something went wrong" page | Read the newest file in `supra-app/storage/logs` |
| "supra-app folder was not found" | `supra-app` must be next to `public_html`, not inside it |
| Error about the PHP version | Repeat step 1 for this domain |
| Setup cannot connect to the database | Check the three `DB_` lines, including the account prefix. `DB_HOST` stays `localhost`. |
| Test email fails | Check `MAIL_HOST` (cPanel > *Email Accounts > Connect Devices*) and the password. If port 465 is blocked, use `MAIL_PORT=587` and `MAIL_SCHEME=smtp`. |
| Forgotten password with no email | Terminal: `php ~/supra-app/artisan supra:admin you@example.com` |
| Old design still showing | Reload twice: the site keeps an offline copy in the browser |
