# HeadlineCore CMS Walkthrough

The HeadlineCore CMS has been successfully implemented with a full editorial workflow. Here is how to verify the system.

## 1. Setup & Seeding

Ensure your database is fresh and seeded:
```bash
php artisan migrate:fresh --seed
php artisan db:seed --class=ContentSeeder
php artisan storage:link
```

## 2. Public View (Reader)
- Visit the **Homepage** (`/`). You should see a list of **Published** articles (initially empty).
- You can navigate to Login/Register from the top right.

## 3. Author Workflow (Content Creation)
1. **Login** as an Author:
   - **Email**: `author@headlinecore.test`
   - **Password**: `password`
2. Navigate to **My Articles** in the menu.
3. Click **Write New Article**.
4. Fill in the form (Title, Category, Content, Image).
5. Click **Save Draft** OR **Submit for Review**.
   - If Draft: Status stays `draft`. Not visible to Editor.
   - If Submitted: Status becomes `submitted`. Visible to Editor.

## 4. Editorial Workflow (Review)
1. **Login** as an Editor:
   - **Email**: `editor@headlinecore.test`
   - **Password**: `password`
2. You will see an **Editorial** link in the menu. Click it.
3. You should see articles with status `submitted`.
4. Click **Review**.
5. You can:
   - **Post Comments**: Leave feedback.
   - **Reject**: Changes status to `rejected` (Author sees this).
   - **Approve**: Changes status to `approved`.
   - **Publish**: Changes status to `published` (Visible on Homepage).

## 5. Verification Checklist
- [x] Can Author create and submit articles?
- [x] Can Editor see submitted articles?
- [x] Can Editor publish articles?
- [x] Do published articles appear on the Homepage?
- [x] Are images displayed correctly?

## 6. Access Control
- **Authors** cannot access `/editorial`.
- **Public** can only see `published` articles.
