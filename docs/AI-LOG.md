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

## Session 3 — Week 2: Backlog (C) and Board (D) (feat/backlog-board)
**Goal:** Implement backlog items with Epic/Story/Task/Bug types, drag-and-drop reordering, Kanban board with WIP limits, status transition timestamps, status history, and item blocking.
**What the agent did:**
- Enums: `ItemType`, `ItemPriority`, `ItemStatus`
- Migrations: `backlog_items` (key, type, title, story_points, status, assignee, position, started_at, done_at, reopened_count), `board_columns` (wip_limit), `item_status_history`, `item_blocks`
- Models: `BacklogItem` (epic/children/assignee/activeBlock relations, `ageInStatusWorkingDays()`, `daysBlocked()`), `ItemStatusHistory`, `ItemBlock`, `BoardColumn`; added `backlogItems()`/`boardColumns()` to `Project`
- Services: `ItemOrderService` (reorder), `BoardService` (moveToStatus with started_at/done_at/reopened_count, WIP limit checks), `ItemBlockingService` (block/unblock)
- Policy: `BacklogItemPolicy` (create/update = PM/Admin; view = project member; updateStatus = member for board drag)
- Form requests: `BacklogItemStoreRequest`, `BacklogItemUpdateRequest`, `ItemOrderRequest`, `ItemMoveRequest`, `ItemBlockRequest`, `ItemUnblockRequest`
- Controllers: `BacklogItemsController` (thin, CRUD + reorder + move + block/unblock), `BoardController`
- Routes: backlog and board routes nested under `/projects/{project}`
- Views: backlog index/create/show/edit (HTML5 drag-drop reorder), board Kanban (columns with WIP limit highlighting)
- Factory + seeder: `BacklogItemFactory`; `DatabaseSeeder` extended with board columns + sample items per project
- Tests: `BacklogTest` (8), `BoardTest` (7) = 14 new tests; total 45/45 passing
- Ran Pint before commit; `php artisan test` = 45/45 passing; Pint clean
**What I fixed/rejected:**
- `agy /planning` could not run unattended (interactive Google sign-in required); planning done manually.
- Merged `feat/users-and-projects` into `feat/backlog-board` since Week 2 builds on Week 1 code.
- Fixed missing `type` column in `backlog_items` migration; added to model fillable/casts.
- Changed `ItemBlock` from polymorphic (`MorphOneOrMany`/`blockable_id`) to standard FK (`backlog_item_id`/`HasOne`/`HasMany`) since blocks only apply to backlog items.
- Added `$table->timestamps()` to `item_blocks` and `item_status_history` migrations (Eloquent requires them).
- Used `Rule::unique()->where('project_id', ...)` instead of string-based unique rule (string format caused parsing errors).
- Converted string status from form request to `ItemStatus` enum via `ItemStatus::from()` in controller.
- `ItemStatus::from()` in controller.
**Commit:** `WK2-BACKLOG-BOARD: implement Backlog (C) and Board (D)` (36 files, +2247/-42)
