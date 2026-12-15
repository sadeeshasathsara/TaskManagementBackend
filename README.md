# Task Management Backend (Laravel 10)

Laravel 10 backend providing Multi-Company/Branch User Management, RBAC (`spatie/laravel-permission`), Activity Logging (`spatie/laravel-activitylog`), Sanctum API Authentication, and the Task Management CRUD API.

## Requirements

- **Laravel** `^10.10` (`10.x`)
- **PHP** `^8.1` (8.2 recommended) with `pdo_mysql`, `mbstring`, `openssl`, `curl`, `fileinfo`, `zip` extensions
- **Composer** `2.x`
- **MySQL** `8.0+`

---

## Local Setup

### 1. Clone and install PHP dependencies
```bash
composer install
```

### 2. Configure environment
Copy `.env.example` to `.env` and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```
*(On Windows PowerShell: `copy .env.example .env`)*

### 3. Configure database
Create an empty MySQL database (e.g. `user_management_starter`) and update the `DB_*` values in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=user_management_starter
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Run database migrations
```bash
php artisan migrate
```

### 5. Seed baseline data
Seed base roles, permissions, default company, and Super Admin account:
```bash
php artisan db:seed
```

Seed baseline Task Management roles (`Supervisor`, `Employee`) and permissions (`tasks.*`):
```bash
php artisan db:seed --class=TaskManagementSeeder
```

*(Optional — for local testing only)* Seed sample company, branches, supervisor, and 10 employees per branch:
```bash
php artisan db:seed --class=TestBusinessDataSeeder
```

### 6. Start the development server
```bash
php artisan serve
```

- **Web Admin Panel:** `http://127.0.0.1:8000`
- **API Base URL:** `http://127.0.0.1:8000/api` *(Android Emulator: `http://10.0.2.2:8000/api`)*

#### Testing from a Physical Android Device (Same Wi-Fi)
To connect the mobile APK from a real phone on the same Wi-Fi network, bind the server to all network interfaces:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```
1. Find your computer's local Wi-Fi IPv4 address (`ipconfig` on Windows, e.g. `192.168.1.10`).
2. Allow inbound TCP port `8000` in Windows Firewall if prompted.
3. In the mobile app Login screen, tap **Server** at the bottom and enter `192.168.1.10:8000`.

---

## Default Admin Credentials

- **Email:** `superadmin@example.com`
- **Password:** `Password@123`

Log in at `http://127.0.0.1:8000/login` to manage companies, branches, users, roles, and permissions.

---

## Task Management API Endpoints

All protected routes require `Authorization: Bearer <token>` (obtained from `/api/auth/login`). Task endpoints are restricted to `Super Admin`, `Company Admin`, and `Supervisor` roles.

| Method | Endpoint | Description |
| :--- | :--- | :--- |
| `POST` | `/api/auth/login` | Authenticate user and return Sanctum token, roles, company, and branch |
| `GET` | `/api/auth/me` | Get authenticated user profile |
| `POST` | `/api/auth/logout` | Revoke current access token |
| `GET` | `/api/tasks` | Paginated task list (`page`, `per_page`, `search`, `status`, `allocation_mode`) with `summary` aggregates |
| `GET` | `/api/tasks/lookups` | Active employees in the supervisor's branch with `active_tasks_count` (excludes self) |
| `POST` | `/api/tasks` | Create a task with `rate`, `quantity`, `comment`, `status`, and `employee_ids[]` (single or team) |
| `GET` | `/api/tasks/{task}` | Get task details |
| `PUT` | `/api/tasks/{task}` | Update task details and allocated employees |
| `PATCH` | `/api/tasks/{task}/status` | Update task status (`pending`, `in_progress`, `completed`) |
| `DELETE` | `/api/tasks/{task}` | Soft-delete a task |

### Access & Allocation Rules
- Supervisors can only view and allocate **active employees belonging to their own branch**.
- Supervisors cannot allocate themselves to a task.
- All task changes are automatically recorded in the Activity Log.
