# HeadlineCore Implementation Plan

## Goal Description
Build "HeadlineCore", a Laravel-based CMS designed for news management with a structured editorial workflow. The system will support Authors, Editors, and Admins, with a focus on article lifestyle management (Draft -> Review -> Publish).

## User Review Required
> [!IMPORTANT]
> **Tech Stack**: We are proceeding with **Laravel + React** (using Inertia.js for seamless integration) + **Sanctum** for Authentication.
> **Database Configuration**: Please ensure your `.env` file is correctly configured with your local database credentials (DB_DATABASE, DB_USERNAME, DB_PASSWORD).

## Proposed Changes

### System Setup
#### [NEW] Authentication & Frontend
- Install **Laravel Breeze** with **React** (Inertia).
- Configure **Laravel Sanctum** (included in Breeze).
- Install `spatie/laravel-permission` for Role Management.

### Database Schema

#### [NEW] [create_categories_table.php](file:///c:/laragon/www/CMS/database/migrations/xxxx_create_categories_table.php)
- schema: `id`, `name`, `slug`, `description`, `timestamps`

#### [NEW] [create_tags_table.php](file:///c:/laragon/www/CMS/database/migrations/xxxx_create_tags_table.php)
- schema: `id`, `name`, `slug`, `timestamps`

#### [NEW] [create_articles_table.php](file:///c:/laragon/www/CMS/database/migrations/xxxx_create_articles_table.php)
- columns:
    - `user_id` (foreign key)
    - `category_id` (foreign key)
    - `title` (string)
    - `slug` (unique)
    - `content` (longText)
    - `excerpt` (text)
    - `featured_image` (string, nullable)
    - `status` (enum: 'draft', 'submitted', 'in_review', 'approved', 'published', 'archived', 'rejected')
    - `published_at` (timestamp, nullable)
    - `timestamps`

#### [NEW] [create_article_tag_table.php](file:///c:/laragon/www/CMS/database/migrations/xxxx_create_article_tag_table.php)
- Pivot table for Articles <-> Tags

#### [NEW] [create_editorial_comments_table.php](file:///c:/laragon/www/CMS/database/migrations/xxxx_create_editorial_comments_table.php)
- columns: `id`, `article_id`, `user_id`, `comment`, `created_at`

### Features & Logic

#### [NEW] Models
- `Article`, `Category`, `Tag`, `EditorialComment`.
- Setup relationships (Article belongsTo User/Category, belongsToMany Tags).

#### [NEW] Controllers
- `ArticleController`: CRUD for Authors.
- `EditorialController`: Review workflow for Editors.
- `PublicController`: Frontend display.

## Verification Plan

### Automated Tests
- Run `php artisan test` to check basic app health.
- We will add unit tests for the Workflow State transitions (e.g., ensure an Author cannot move directly to "Published").

### Manual Verification
1. **Setup**: Run `php artisan migrate --seed`.
2. **Author Flow**: Login as Author -> Create Article -> Save Draft -> Submit.
3. **Editor Flow**: Login as Editor -> View "Submitted" Articles -> Approve/Reject.
4. **Public Flow**: Visit Homepage -> Verify "Published" articles appear, "Drafts" do not.
