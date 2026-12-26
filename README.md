# Project Management System
admin@example.com
Laravel group project — backlog, Kanban board, sprints, bug reports, and an attention feed. Built by a 4–5 student team over 4 weeks.

```
Week 1: Users & Roles (A) + Projects (B)        [done]
Week 2: Backlog (C) + Board (D)                 [done]
Week 3: Sprints (E) + Bug reports (F) + Attention Feed  [done]
Week 4: Submission prep (README, diagram, tag)  [done]
```

## Stack

- **Framework:** Laravel 11, PHP 8.6
- **Database:** SQLite (dev/demo), PostgreSQL-compatible migrations (no raw SQL; set `DB_CONNECTION=pgsql` for PostgreSQL)
- **Frontend:** Blade templates + Vite
- **Testing:** PHPUnit, factories + seeders
- **Code style:** Laravel Pint

## Requirements

- PHP 8.6+
- Composer
- PHP extensions: `pdo_sqlite` (SQLite dev, default) or `pdo_pgsql` (PostgreSQL), plus the usual Laravel extensions (`mbstring`, `xml`, `ctype`, `fileinfo`, `tokenizer`)

## Install (5 commands)

```sh
# 1. Install PHP dependencies
composer install

# 2. Copy environment config (no secrets committed; see .env.example)
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Reset the database and seed a ready demo (one user per role)
php artisan migrate:fresh --seed

# 5. Start the dev server
php artisan serve
```

For PostgreSQL instead of SQLite, edit `.env` before step 4:

```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=123456789
```

All migrations use portable column types and run unchanged on SQLite or PostgreSQL.

## Demo login credentials

One user per role is seeded by `php artisan migrate:fresh --seed`. Every account uses password `password`:

| Role | Email | Can |
|------|-------|-----|
| Admin | admin@example.com | Create/see all projects, sprints, bugs |
| Project Manager | pm@example.com | Create/see all projects, sprints, bugs |
| Product Owner | po@example.com | View projects they belong to |
| Developer | developer@example.com | View projects they belong to, board drag |
| QA | qa@example.com | View projects they belong to, report bugs |

## Commands

```sh
# Serve the app
php artisan serve

# Run the full test suite (73 tests)
php artisan test

# Format code (run before every commit/PR)
./vendor/bin/pint

# Pint in test/dry-run mode
./vendor/bin/pint --test

# Reset DB and seed a ready demo
php artisan migrate:fresh --seed

# Clear config/cache
php artisan optimize:clear
```

## Database

See `docs/database-diagram.md` for the Mermaid ER diagram of all 11 domain tables plus Laravel auth tables (`users`, `project_user`, `backlog_items`, `board_columns`, `item_status_history`, `item_blocks`, `sprints`, `sprint_backlog_item`, `bug_reports`).

## Testing

`php artisan test` must pass (73 tests, covering auth, projects, backlog, board, sprints, bug reports, and the attention feed). Run `./vendor/bin/pint` before any commit.

## License

MIT — group assignment, not for production use.
