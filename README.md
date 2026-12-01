<!-- README.md -->
# PlaytestHub

Internal tool for a game studio: QA and production staff publish **playtest sessions** (title, platform, date, seats), and colleagues browse them and **sign up**. Built as a full-stack practice project on the stack of a WordPress · PHP · Angular role.

## Architecture

| Folder | What it is | Stack |
| --- | --- | --- |
| `playtest-core/` | Domain library: sessions, testers, sign-up rules. No WordPress inside, fully unit-tested. *(planned: Tiers 1–2)* | PHP 8.3, Composer, PHPUnit |
| `playtest-hub/` | WordPress plugin: custom post type, custom table, REST API, role-based menu, shortcode that mounts the UI. *(planned: Tiers 3–4)* | WordPress 6.5+, PHP 8.3 |
| `playtest-ui/` | Single-page app for browsing sessions and signing up. | Angular 22 (standalone, signals, zoneless) |
| `dev/mu-plugins/` | Local-only WordPress helpers (update checks disabled, sample REST route). | PHP |
| `docker-compose.yml` | Local WordPress + MariaDB. | Docker |

```text
playtest-ui (Angular)  ──REST──▶  playtest-hub (WordPress plugin)  ──uses──▶  playtest-core (PHP domain)
                                         │
                                         ▼
                                  MariaDB (posts, meta, sign-ups)
```

## Prerequisites

- Docker Desktop
- Node.js ≥ 24.15 (or ≥ 22.22.3 / ≥ 26) and Angular CLI 22: `npm install -g @angular/cli@22`
- Git

PHP and Composer are **not** installed locally: they run through Docker images (`php:8.3-cli`, `composer:2`).

## Run it

**1. WordPress**

```powershell
docker compose up -d; docker compose ps
```

Open http://localhost:8080, complete the installer (site title `PlaytestHub — Studio Intranet`, user `admin`), and log in at http://localhost:8080/wp-admin.

**2. PHP and Composer shortcuts (once, in your PowerShell profile)**

```powershell
Add-Content $PROFILE 'function composer { docker run --rm -v "${PWD}:/app" -w /app composer:2 @args }'; Add-Content $PROFILE 'function php83 { docker run --rm -v "${PWD}:/app" -w /app php:8.3-cli php @args }'; . $PROFILE
```

Check: `composer --version; php83 -v`

**3. Angular app**

```powershell
cd playtest-ui; npm install; ng serve
```

Open http://localhost:4200.

## Local URLs

| What | URL |
| --- | --- |
| WordPress site | http://localhost:8080 |
| WordPress admin | http://localhost:8080/wp-admin |
| Sample REST route (mu-plugin) | http://localhost:8080/wp-json/hello/v1/ping |
| Angular dev server | http://localhost:4200 |

## Development notes

- `WP_ENVIRONMENT_TYPE` is `local`, so Application Passwords work over plain HTTP (needed for the Angular dev proxy).
- Debug output goes to the log, not the screen. Follow it with: `docker compose exec wordpress tail -F /var/www/html/wp-content/debug.log`
- Stop without losing data: `docker compose stop`. `docker compose down -v` **deletes** the database.
- Git flow: one branch per tier (`feat/tier-01-php-core`), conventional commits.

## Roadmap

- [x] Tier 0 — Setup: WordPress in Docker, PHP via Docker, Angular 22 scaffold
- [ ] Tier 1 — PHP 8 domain core + PHPUnit
- [ ] Tier 2 — Repositories, PDO, SQL, security
- [ ] Tier 3 — WordPress plugin storage
- [ ] Tier 4 — REST API + role-based menu
- [ ] Tier 5 — Angular list and detail pages
- [ ] Tier 6 — Forms, RxJS, embedding in WordPress
- [ ] Tier 7 — Caching, tests, CI
- [ ] Capstone

## Author

Istrate Mihai — [github.com/istrate-mihai](https://github.com/istrate-mihai)
