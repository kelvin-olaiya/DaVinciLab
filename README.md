# DaVinciLab

A web app that lets teachers book the computer labs at the Liceo Scientifico Statale "Leonardo Da Vinci" in Jesi (AN), Italy. I built it as a high school project. The UI and code identifiers are in Italian.

## What it does

**For everyone (no login)**
- Browse the labs and see each lab's timetable: regular lessons, booked lessons, and lessons a class has given up (*cedute*).
- Look up a class and see which lessons it has in the labs.

**For teachers (login required)**
- Sign in with their school account. Authentication goes through the school's LDAP directory.
- Book a lab for a given day and hour.
- See their own bookings in a personal page (`#/doc`) and edit their profile (`#/doc/info`).

**For administrators (`/admin`)**
- Manage labs, classes, teachers and subjects.
- Manage the regular weekly lesson schedule.
- View a dashboard.

**Telegram bot**
- Students can ask a bot when their class has its next lab lesson. It is a work in progress and currently only offers a study-track (*indirizzo*) picker for `/notifiche` and echoes other messages back.

## Tech stack

| Layer | Technology |
|-------|------------|
| Front end | AngularJS 1.5 (`ngRoute`, `ngCookies`, `ngAnimate`), Bootstrap 3, SweetAlert2, Font Awesome |
| Back end | PHP, exposing a JSON API |
| Database | MySQL (via `mysqli`) |
| Auth | School LDAP server (teachers) |
| Hosting | Built for IIS on Azure (`web.config`, `MYSQLCONNSTR_localdb` connection string) |

## Project structure

```
index.html, app.js, config.js   Public single-page app (routes, bootstrap)
moduli/                         Front-end modules, one folder per feature
  main/ laboratorio/ classi/ docente/ authentication/
admin/                          Separate admin single-page app (same layout as above)
server/
  ws/                           HTTP endpoints (laboratori.php, lezioni.php, login.php, ...)
  *Mgr.php                      Data access classes (LezioniMgr, classiMgr, DocentiMgr, ...)
  config.php                    DB, LDAP and bot configuration
  api/                          Telegram webhook and bot messages
bot398940491/                   Telegram bot entry point
error/                          Custom 404 and 500 pages
assets/                         CSS, fonts, images, scripts
```

The front end talks to the back end through `server/ws/*.php`. Each endpoint takes an `action` parameter (for example `lezioni.php?action=tlpl&idLaboratorio=1`) and returns JSON. The base URL is set in `config.js` (and `admin/config.js` for the admin app).

## Running it locally

You need PHP with the `mysqli` and `ldap` extensions, and a MySQL server.

1. Create a MySQL database. The code expects the name `laboratorioStampo` (see `server/config.php`). No schema or dump is included in this repository, so the tables have to be recreated from the queries in the `*Mgr.php` files.
2. Edit `server/config.php` with your own database host, user and password. The original reads them from an Azure `MYSQLCONNSTR_localdb` environment variable.
3. Set your own LDAP server and credentials, and a Telegram bot token if you want the bot.
4. Serve the project root with a PHP-capable web server, for example:
   ```sh
   php -S localhost:8000
   ```
5. Open `http://localhost:8000/`. The admin app is at `http://localhost:8000/admin/`.

Note that `admin/config.js` uses the absolute path `/server/ws/`, so serve the project from the web root.

## Credits

Developed by Kelvin Olaiya for the Liceo Scientifico Statale "L. Da Vinci", Jesi.
