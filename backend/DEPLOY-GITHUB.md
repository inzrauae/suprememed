# Deploying from GitHub with the cPanel Terminal

The code lives in `~/supra-code`, outside the public folder. A script installs it and copies only the public files into the domain's folder, `~/suprememed.net`. It does not touch `public_html`, which can belong to another website on the same account. To deploy by uploading a zip instead, see [DEPLOY-CPANEL.md](DEPLOY-CPANEL.md). Use one method or the other, not both.

## First installation

**1. Prepare cPanel**

- *Domains*: check that the document root of `suprememed.net` is `/suprememed.net`. If it is different, put that folder in front of every script command, for example `WEB=~/suprememed.net/public_html bash ...`.
- *MultiPHP Manager*: set `suprememed.net` to PHP 8.3 or 8.4, with `pdo_mysql`, `mbstring`, `gd`, `fileinfo`, `openssl` and `dom` on.
- *MySQL Databases*: create a database and a user, and add the user to the database with **All Privileges**. Note the full names, for example `account_supra`.
- *Email Accounts*: make sure `info@suprememed.net` exists and you know its password.
- *File Manager*: compress the `suprememed.net` folder and download the zip as a backup. Inside that folder only, remove the old site's files (the `.html` files, `assets`, `sw.js`, `sitemap.xml`, `robots.txt`, `site.webmanifest`). Keep `.htaccess` and anything that is not part of the website.

**2. Give the server read access to GitHub**

In cPanel > *Terminal*:

```sh
ssh-keygen -t ed25519 -f ~/.ssh/suprememed -N ""
printf 'Host github.com\n  IdentityFile ~/.ssh/suprememed\n  IdentitiesOnly yes\n' >> ~/.ssh/config
chmod 600 ~/.ssh/config
cat ~/.ssh/suprememed.pub
```

Copy the line that starts with `ssh-ed25519`. On GitHub, open the repository > *Settings* > *Deploy keys* > *Add deploy key*, paste it and leave **Allow write access** off. This keeps working when the repository is private.

**3. Download the code**

```sh
cd ~
git clone --branch backend-admin git@github.com:inzrauae/suprememed.git supra-code
```

Answer `yes` if asked about GitHub's fingerprint. After the branch is merged, use `--branch main`.

**4. Install**

```sh
bash ~/supra-code/backend/deploy/cpanel.sh install
```

The first run creates the settings file and stops. Fill it in:

```sh
nano ~/supra-code/backend/.env
```

Replace each `CHANGE_ME` (database name, user and password, email password). Keep the quotes around passwords. Save with Ctrl+O, Enter, then Ctrl+X. Run the install command again.

**5. Create your login**

The script prints the exact command at the end. Use your own email address, and choose a new password.

**6. Check**

- cPanel > *Domains*: turn on *Force HTTPS Redirect*.
- Log in at `https://suprememed.net/admin`, open *Settings* and press **Send test email**.
- Send yourself a request from the contact page.

## Updating later

On your computer, commit and push. Then in cPanel > *Terminal*:

```sh
bash ~/supra-code/backend/deploy/cpanel.sh
```

It gets the new code, updates the packages and the database, and copies the public files. Visitors see a short maintenance page meanwhile. Your `.env`, uploaded photos and data are kept. Back up the database in *phpMyAdmin* first when an update changes it.

Never edit code on the server: the next update would stop with a conflict. Edit on your computer and push.

## If something goes wrong

| What you see | What to do |
| --- | --- |
| `Permission denied (publickey)` | Repeat step 2 and check that the deploy key is on this repository |
| The connection to GitHub times out | Your host blocks port 22. Add these two lines under `Host github.com` in `~/.ssh/config`: `  HostName ssh.github.com` and `  Port 443` |
| Composer was not found | Install it from <https://getcomposer.org/download/> into your home folder, so that `~/composer.phar` exists |
| PHP 8.3 was not found | Ask your host for the path, then put it in front: `PHP=/path/to/php bash ~/supra-code/backend/deploy/cpanel.sh` |
| The website is in another folder | Put the folder in front each time: `WEB=~/folder bash ~/supra-code/backend/deploy/cpanel.sh` |
| `supra-app already exists` | The site was installed from a zip before. Follow the message. |
| Database access denied | Check the three `DB_` lines, including the account prefix |
| "Something went wrong" page | Read the newest file in `~/supra-code/backend/storage/logs` |
| Forgotten password | Run the `supra:admin` command from step 5 again |
