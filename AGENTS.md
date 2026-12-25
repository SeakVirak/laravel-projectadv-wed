# AGENTS.md — Project Management System (Laravel)

## Stack
- **Framework:** Laravel (latest), PHP 8.6
- **Database:** SQLite (dev/demo), MySQL compatible (migrations only — no raw SQL in app code)
- **Frontend:** Blade templates + Vite
- **Testing:** PHPUnit (pest-style not used), factories + seeders
- **Code style:** Laravel Pint (`./vendor/bin/pint`)
- **CLI proxy:** rtk (token-optimized bash output) — transparent hook rewrites; use `rtx proxy <cmd>` for raw output when debugging

## Commands (run from project root)
```bash
# Serve the app
php artisan serve

# Run the full test suite
php artisan test

# Run a single test file
php artisan test tests/Feature/ExampleTest.php

# Reset DB and seed a ready demo (one user per role)
php artisan migrate:fresh --seed

# Format code (run before every pull request)
./vendor/bin/pint

# Pint in test/dry-run mode
./vendor/bin/pint --test

# Clear config/cache
php artisan optimize:clear
```

## Coding rules
- **Thin controllers:** all business rules (profile suggestion, sprint rules, bug routing) live in dedicated service/action classes, not controllers.
- **Eloquent relationships + Enums + Form Requests + Policies** required by the assignment.
- **No N+1 queries** on the board and backlog — eager-load with `with()`.
- **Migrations only** for schema — no direct DB edits in app code.
- **Factories & seeders:** `php artisan migrate:fresh --seed` must produce a ready demo with exactly one user per role (Admin, PM, Product Owner, Developer, QA).
- **At least 25 automated tests.** Test every rule. `php artisan test` must pass.
- **No secrets in Git:** `.env` is gitignored; provide `.env.example` with no real values.
- **Run Pint before each pull request.**
- **One ticket per session:** branch → `agy` + `/planning` → review plan → code → run tests → `/diff` → commit → AI-LOG → pull request. Never push to `main`; every PR needs one teammate review.
- **AI log:** write every session to `docs/AI-LOG.md` (goal, prompt, what the agent did, what you fixed/rejected). At least 3 entries per person per week.
- **Explain every line you submit.** Never copy other groups' work. No real/personal data in prompts.

## Antigravity CLI (`agy`)
- Run `agy` only inside this project folder. Never use `--dangerously-skip-permissions`.
- Read each command before approving it.
- Start big tasks with `/planning`, read and fix the plan, then let the agent code.
- Keep `docs/AI-LOG.md` updated with each session.
