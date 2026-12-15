# AGENTS.md — Peer2Product

## Deployment & Access

- The project is served by **Apache** (document root `/var/www/html` → symlink to this project root) at **http://127.0.0.1/**.
- `mod_rewrite` must be enabled (`install.sh` does the setup); `.htaccess` rewrites pretty URLs (`/checkout`, `/about`, `/category-<x>`, …) to the front controller `index.php`.
- **Back-end (admin panel): http://127.0.0.1/admin/** — log in with username `administrator`, password `password`.
- Requires PHP 8+ (`php libapache2-mod-php`). No composer dependencies; the framework is vendored (see below).

## Architecture

| Path | Role |
|---|---|
| `index.php` | Front controller for the **shop front-end**; includes `lib/init.php` + `lib/main.php`, wraps output in theme parts (`header/navbar/footer.htm`). |
| `lib/` | Front-end logic: `main.php` (shop pages/search/category), `checkout.php`, `email.php`, `functions.php` (the shared `functions` service class — JSON store helpers, stats, sorting, etc.), `init.php`, `paths.php`. |
| `lib/jcart/` | Shopping cart + payment gateway dispatch (`jcart.php`, `gateway.php`, `relay.php`). |
| `admin/` | **Back-office app**, its own front controller `admin/index.php` (~1550 lines of routes). |
| `admin/lib/` | Vendored **Fat-Free Framework (F3)** — `base.php` is the core; `db/jig` is the flat-file DB driver. Config: `admin/config.ini` (globals, sidebar, AUTH levels). |
| `admin/ui/*.htm` | Back-office templates (plain `.htm` with embedded PHP, rendered by F3's View). |
| `ui/`, `data/themes/` | Front-end theme parts; active theme in `data/settings.json` (`shoptheme`), fallback to built-in `ui/`. |
| `translations/` | Import/export files for the translation editor (e.g. `frontend-DUTCH.json`). |

### Data layer (flat files — this is the database)

Everything lives in `data/` as JSON flat files, F3-Jig style:

- `*.map` = field schema (types like `string-required`, `money`, `boolean`, `multiselect`), `*.def` = defaults, `*.json` = the live data.
- One directory per entity: `data/products/<id>/` (`product.json` + images + `stock.asc`/`sales.asc`), `data/orders/`, `data/users/`, `data/vendors/`, `data/settlements/`, `data/statistics/`.
- `data/settings.json`, `categories.json`, `countries.json`, `reporting.json`, `transportmath.json`, `modifiersmath.json` are **live data — do not overwrite** (see `create_update.sh`, which deliberately excludes them from update packages).
- Payment gateways are plugins in `data/gateways/<vendor>/` (`gateway.php`, `return.php`, `settings.php`, `gateway.json`+`.map`): stripe.com, mollie.nl, bankwire active; pay.nl deprecated.

### Authentication & roles

- Login: `sha256(password + SALT)` (SALT in `admin/config.ini`); session timeout `AUTOLOGOUT` seconds.
- Roles are numeric per user (`data/users/0admin/user.json`): **0 = administrator, 1 = manager, 2 = shop-level** (thresholds in the `AUTH[...]` section of `admin/config.ini`; routes are gated by `if ($AUTH[...] >= $SESSION['authrole'])`).
- The `administrator` account (`0admin`) is special: its role is forced to 0 and its password field shows `#####` (unchanged) on edit.

### Translations

- Back-office + front-end strings come from `$LANG`, merged from `data/translation.def` (defaults) over `data/translation.json` (customizations).
- **Templates reference keys that must exist in `translation.def`** — e.g. `delete-confirm` (used by `products.htm`, `orders.htm`, `categories.htm`). A missing key triggers a PHP warning which F3 (DEBUG=3) renders as an HTML block *inside the template output* — this silently breaks inline `<script>` blocks. Keep key names in sync.

## Tooling

- `install.sh` — installs PHP/Apache deps, enables `mod_rewrite` (needs `AllowOverride All` in the vhost).
- `create_update.sh` — builds the `UPDATE/` delivery package (copies code + selected data; keeps `data/themes` and `data/gateways`, excludes live JSONs).
- No test suite. Minimum verification: `php -l <file>` for syntax; manual smoke test in the browser (Selenium MCP is configured via `.mcp.json`).

## Conventions & Gotchas

- Codebase is legacy-style PHP (short `<?php` blocks, globals like `$f3`, `$FUNC`, `$LANG`, `$SESSION`); recent commits modernized it for PHP 8 — keep that direction.
- Many files are mode 755; `git status` may show mass mode changes — don't mix them into logic commits.
- Deletion routes use `GET /<entity>/delete/@id` with `shell_exec('rm -rf ...')` on the entity directory — destructive, no undo; the UI asks for JS confirmation via `clickDelete()` first.
- Stock +/- buttons and delete rely on jQuery (`$().load`) and XHR in the templates; the page must load jQuery for them to work.
