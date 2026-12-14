# Isolated User Management Starter (Laravel 10)

This archive is a clean, standalone extraction of the **User Management, Multi-Company/Branch Scoping, RBAC (Roles & Permissions), Auth/Sanctum API, and Activity Log** module. References to unrelated business modules (Jobs, Customers, Employees, Inventory, Quotations, Invoices, Payments, Reports) have been decoupled so you can start a new project directly from this codebase.

## What's Included
- **Authentication & Profile:** Web login/register/password reset (`routes/auth.php`, `ProfileController`, `App\Services\ThirdPartyMailService`) and Sanctum API auth (`POST /api/auth/login`, `/api/auth/me`, `/api/auth/logout`, `/api/auth/change-password`).
- **System Users:** `UserController` + `Api\UserController` + `resources/views/users/{index,create,edit}.blade.php` (includes company/branch assignment, active toggle, searchable Select2 dropdowns, direct permissions, soft deletes).
- **Companies & Branches:** `CompanyController`, `BranchController`, `Api\CompanyController`, `Api\BranchController`, `CompanyPolicy`, `BranchPolicy`, `resources/views/{companies,branches}/index.blade.php`.
- **Roles & Permissions (`spatie/laravel-permission`):** `RoleController`, `PermissionController`, API counterparts, `resources/views/{roles,permissions}/*`.
- **Audit / Activity Log (`spatie/laravel-activitylog`):** `ActivityLogController`, `resources/views/activity_log/index.blade.php`.
- **Migrations & Seeder:** All base Laravel/Sanctum/Spatie migrations plus `companies`, `branches`, and `users` tenant columns, and a ready-to-run `DatabaseSeeder`.

## Fresh Project Setup
1. Extract this zip into your project directory.
2. Install PHP dependencies:
   ```bash
   composer install
   ```
3. Create `.env` and generate the app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Configure your `DB_*` credentials in `.env` (create an empty MySQL database first).
5. Run migrations and seed starter roles, permissions, company/branch, and Super Admin account:
   ```bash
   php artisan migrate --seed
   ```
6. *(Optional)* If you modify CSS/JS assets, install Node dependencies and build with Vite (prebuilt `public/build/` assets are already included):
   ```bash
   npm install
   npm run build
   ```
7. Serve the application:
   ```bash
   php artisan serve
   ```

## Default Seeded Super Admin Credentials
- **Email:** `superadmin@example.com`
- **Password:** `Password@123`
- **Company:** `Head Office (MAIN)` *(Super Admin can also sign in without selecting a company)*
