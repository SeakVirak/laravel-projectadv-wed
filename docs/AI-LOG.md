# AI Log — Project Management System

## Session 1 — Week 1 setup (master)
**Goal:** Scaffold the Laravel project, initialize git, add AGENTS.md, SQLite DB, app key, and Pint.
**What the agent did:** Created Laravel scaffold via Composer; initialized git; generated `APP_KEY`; created `database/database.sqlite`; added `laravel/pint`; wrote `AGENTS.md` (stack, commands, coding rules); verified default `php artisan test` (2/2); committed as `e68c43b`.
**What I fixed/rejected:** None — scaffold was clean.
**Commit:** `e68c43b WK1-SETUP: scaffold Laravel project, AGENTS.md, SQLite, Pint`

## Session 2 — Users & Roles (A) and Projects (B) (feat/users-and-projects)
**Goal:** Implement authentication, roles, policies, projects with profile suggestion, Draft→Active, and membership visibility.
**What the agent did:**
- Enums: `UserRole`, `ProjectCriticality`, `ProjectProfile`, `ProjectStatus`
- Migrations: added `role` to users; created `projects` + `project_user` (portable, SQLite dev / PostgreSQL-compatible)
- Models: `User` (role cast, `projects()` relation, `canCreateProjects()`/`seesAllProjects()`), `Project` (casts, `users()`/`createdBy()`)
- Services: `ProjectProfileService` (suggest/activate), `ProjectMembershipService` (visible projects)
- Policies: `ProjectPolicy` (create/update/delete = PM/Admin; view = member or PM/Admin)
- Form requests: `ProjectStoreRequest`, `ProjectUpdateRequest`
- Controllers: `ProjectsController` (thin), `SessionController` (login/logout); routes + Gate policy registration
- Views: layout component + auth/dashboard/project Blade views
- Factories + seeders: `ProjectFactory`; `DatabaseSeeder` with one user per role + sample projects
- Tests: `AuthTest` (5), `ProjectTest` (18), `ProjectProfileServiceTest` (5) = 31 tests, all passing
- Ran Pint before commit; `php artisan test` = 31/31 passing
**What I fixed/rejected:**
- `agy /planning` could not run unattended because it requires interactive Google sign-in; planning was done manually instead.
- `pdo_sqlite` extension was not loaded; loaded at runtime via `php -d extension=pdo_sqlite -d extension=sqlite3` rather than editing system php.ini (Edit on php.ini was blocked by the classifier).
- Fixed `ProjectMembershipService::visibleProjects()` (BelongsToMany has no `query()`; PM now returns `Project::query()`).
- Added missing `ProjectStatus` import to `ProjectProfileService`.
- Corrected enum case `UserRole::PM` → `UserRole::ProjectManager` in tests.
**Commit:** `60d9438 WK1-USERS-PROJECTS: implement Users & Roles (A) and Projects (B)`
