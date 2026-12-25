# Database Diagram

Entity-relationship diagram of the application schema, generated from the migrations in `database/migrations/` (`000000` through `000010`). SQLite by default; migrations are PostgreSQL-compatible.

```mermaid
erDiagram
    USERS ||--o{ PROJECTS : creates
    USERS ||--o{ PROJECT_USER : membership
    PROJECTS ||--o{ PROJECT_USER : has members
    PROJECTS ||--o{ BACKLOG_ITEMS : contains
    PROJECTS ||--o{ BOARD_COLUMNS : defines
    PROJECTS ||--o{ SPRINTS : plans
    PROJECTS ||--o{ BUG_REPORTS : logs
    BACKLOG_ITEMS ||--o{ BACKLOG_ITEMS : epic / children
    BACKLOG_ITEMS ||--o{ ITEM_STATUS_HISTORY : tracked in
    BACKLOG_ITEMS ||--o{ ITEM_BLOCKS : blocked in
    BACKLOG_ITEMS }o--|| USERS : assigned to
    BACKLOG_ITEMS }o--|| SPRINTS : scheduled in
    USERS ||--o{ ITEM_STATUS_HISTORY : changes status
    USERS ||--o{ ITEM_BLOCKS : owns block
    SPRINTS }o--o{ BACKLOG_ITEMS : contains items
    SPRINTS ||--o{ BUG_REPORTS : escalates S1 to
    BUG_REPORTS }o--|| BACKLOG_ITEMS : related to
    BUG_REPORTS }o--|| SPRINTS : assigned to sprint

    USERS {
        int id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string role "admin|pm|product_owner|developer|qa"
        string remember_token
        datetime created_at
        datetime updated_at
    }

    PROJECTS {
        int id PK
        string key UK
        string name
        text objective
        smallint team_size
        smallint duration_weeks
        boolean external_customer
        boolean contract
        string criticality
        string profile
        string status "draft|active|..."
        int created_by FK USERS
        datetime created_at
        datetime updated_at
    }

    PROJECT_USER {
        int id PK
        int user_id FK USERS
        int project_id FK PROJECTS
        unique(user_id, project_id)
        datetime created_at
        datetime updated_at
    }

    BACKLOG_ITEMS {
        int id PK
        int project_id FK PROJECTS
        int epic_id FK BACKLOG_ITEMS
        string type "epic|story|task|bug"
        string key
        string title
        text description
        text acceptance_criteria
        smallint story_points
        string priority
        string status "todo|in_progress|review|done"
        int assignee_id FK USERS
        unsigned int position
        timestamp started_at
        timestamp done_at
        smallint reopened_count
        int created_by FK USERS
        int sprint_id FK SPRINTS
        unique(project_id, key)
        datetime created_at
        datetime updated_at
    }

    BOARD_COLUMNS {
        int id PK
        int project_id FK PROJECTS
        string column "todo|in_progress|review|done"
        smallint wip_limit
        smallint position
        unique(project_id, column)
        datetime created_at
        datetime updated_at
    }

    ITEM_STATUS_HISTORY {
        int id PK
        int backlog_item_id FK BACKLOG_ITEMS
        string from_status
        string to_status
        int changed_by FK USERS
        timestamp changed_at
        datetime created_at
        datetime updated_at
    }

    ITEM_BLOCKS {
        int id PK
        int backlog_item_id FK BACKLOG_ITEMS
        text reason
        int owner_id FK USERS
        timestamp blocked_at
        timestamp unblocked_at
        datetime created_at
        datetime updated_at
    }

    SPRINTS {
        int id PK
        int project_id FK PROJECTS
        string name
        text goal
        date start_date
        date end_date
        string state "planned|active|completed"
        smallint capacity
        text capacity_note
        int created_by FK USERS
        timestamp completed_at
        datetime created_at
        datetime updated_at
    }

    SPRINT_BACKLOG_ITEM {
        int id PK
        int sprint_id FK SPRINTS
        int backlog_item_id FK BACKLOG_ITEMS
        unique(sprint_id, backlog_item_id)
        datetime created_at
        datetime updated_at
    }

    BUG_REPORTS {
        int id PK
        int project_id FK PROJECTS
        string title
        string severity "S1|S2|S3|S4"
        string where_found "staging|user_testing|production"
        text steps
        text expected_result
        text actual_result
        int related_item_id FK BACKLOG_ITEMS
        string status "open|in_progress|resolved|closed"
        int sprint_id FK SPRINTS
        int created_by FK USERS
        datetime created_at
        datetime updated_at
    }
```

### Convention

- All foreign keys cascade on delete; nullable FKs null on delete.
- `users.role`, sprint `state`, item `type`/`priority`/`status`, bug `severity`/`where_found`, and project `criticality`/`profile` are PHP-backed enums stored as strings.
- `sprint_backlog_item` is the many-to-many join between sprints and backlog items; `backlog_items.sprint_id` is additionally denormalized for quick sprint lookup.
- Laravel auth tables (`password_reset_tokens`, `sessions`) and cache/jobs tables are omitted for clarity.
