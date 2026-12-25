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

## Session 4 — Week 3: Sprints (E), Bug reports (F), Attention Feed extension (feat/sprints-bugs-extension)
**Goal:** Implement sprints with start/complete lifecycle and one active sprint per project, bug reports with severity-based routing, attention feed (blocked > 3 days, WIP exceeded, open S1 bugs), plus Blade views, seeders, and tests.
**What the agent did:**
- Enums: `SprintState`, `BugSeverity`, `BugWhereFound` (with labels/badge classes)
- Migrations: `sprints`, `sprint_backlog_item`, `bug_reports`, `add sprint_id to backlog_items` (SQLite dev / PostgreSQL-compatible)
- Models: `Sprint` (items pivot, bugReports, `totalPoints()`, `unassignedItems()`, `isReadOnly()`), `BugReport` (severity/where_found casts, `isS1/isS2/isS3OrS4/isOpen`); `Project` (`sprints()`, `bugReports()`, `activeSprint()`); `BacklogItem` (`sprint()` relation, `sprint_id` fillable)
- Services: `SprintService` (create/start/complete/delete/addItem/removeItem, no-overlap validation, start checklist), `BugReportService` (routeBug by severity, `notificationSummary()`), `AttentionFeedService` (blocked > 3 working days, WIP exceeded, open S1 bugs, cross-project feed)
- Policies: `SprintPolicy`, `BugReportPolicy`; notification: `BugReportNotification` (database channel)
- Form requests: `SprintStoreRequest`, `SprintUpdateRequest`, `BugReportStoreRequest`
- Controllers: `SprintsController`, `BugReportsController`, `AttentionFeedController` (thin; service exceptions surfaced as validation/session errors)
- Routes: sprints and bugs nested under `/projects/{project}`, plus `/attention-feed`
- Views: `sprints` (index/create/show/edit with start checklist, add/remove item, complete), `bugs` (index/create/show/edit with notification preview), `attention-feed/index`; layout badge styles
- Factories + seeders: `SprintFactory`, `BugReportFactory`; `DatabaseSeeder` extended with sprints and bug reports per project (`migrate:fresh --seed` verified)
- Tests: `SprintTest` (10), `BugReportTest` (9), `AttentionFeedTest` (8) = 28 new; total 73/73 passing
- Ran `migrate:fresh --seed` (OK), Pint (clean), full suite (73/73 passing)
**What I fixed/rejected:**
- `DatabaseSeeder` was missing `use App\Enums\BugWhereFound;` — seeder failed until the import was added.
- `SprintPolicy::create` / `BugReportPolicy::create` need a `$project` argument, so views/controllers now pass the project instance instead of the class string.
- `BugReportService::shiftPositionsDown()` was re-incrementing the item moved to position 1; now excludes it.
- `ValidationException` in `SprintService::start()` built with `withMessages()` instead of a raw array.
- `agy /planning` could not run unattended (interactive Google sign-in required); planning done manually.
- `pdo_sqlite` loaded at runtime via `php -d extension=pdo_sqlite -d extension=sqlite3`.
**Commit:** `7720092 WK4-SUBMISSION: README with install/demo docs, database ER diagram, finalized AI log`
