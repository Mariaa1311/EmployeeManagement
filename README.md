# Employee Management System

A Laravel-based HR administration application for a two-member midterm project.

## Modules
- Authentication and account profile management
- Dashboard with employee, department, position, attendance and payroll summaries
- Employee CRUD, search and pagination
- Department and position CRUD with relationship protection
- Attendance CRUD, employee/date/status filters, and duplicate-date validation
- Salary CRUD with allowance, deduction, net salary, paid/pending status, and duplicate monthly payroll validation

## Requirements
- PHP 8.2+
- Composer
- Node.js and npm
- MySQL or MariaDB

## Installation
1. Extract the project.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Create a database named `employee_management` (or update `DB_DATABASE`).
5. Run `php artisan key:generate`.
6. Run `php artisan migrate`.
7. Run `npm install` and `npm run build`.
8. Run `php artisan serve`.
9. Open the local URL shown by Artisan.

For local development, configure database credentials in `.env`. Never commit or submit your real `.env` file.

## Updating an existing installation
Run `php artisan migrate` to apply the compatibility migration. Back up your database first.

## Important implementation notes
- Resource routes are protected by the `auth` middleware.
- Controllers validate incoming data before writing to the database.
- Employee positions are validated against the selected department.
- Attendance is unique per employee per date.
- Salary is unique per employee per month and year.
- Net salary is calculated as basic salary + allowance - deduction.
- Foreign keys prevent deleting parent records while dependent records exist.

## Suggested two-member presentation split
- Member 1: requirements, UI, authentication, dashboard, employee, department and position modules.
- Member 2: database relationships, attendance, salary, validation, payroll calculation and testing.

Both members should be able to explain the complete system and demonstrate its main workflows.

## Additional management features

### Roles and access
- `admin`: full access to HR and payroll features.
- `hr`: employees, departments, positions, attendance and attendance reports.
- `accountant`: salary records and salary exports.

The role migration promotes existing accounts to `admin` so the current project owner retains access. Public self-registration is disabled. Create additional accounts from Tinker, for example:

```bash
php artisan tinker
```

```php
$user = App\Models\User::create([
    'name' => 'HR Staff',
    'email' => 'hr@example.com',
    'password' => Illuminate\Support\Facades\Hash::make('ChangeThisPassword123!'),
    'role' => 'hr',
]);
```

Use `role` = `accountant` for payroll staff. Change the sample password immediately after first login.

### Employee import
Download **CSV Template** from Employees, open it in Excel, add employee rows, and save as **CSV UTF-8**. The provided template uses department and position names. Names must match the existing records; each position must belong to the selected department. Legacy CSV files with department_id and position_id columns are also accepted. Upload the CSV on the Employees page. Invalid rows are skipped and reported; valid rows are imported.

### Reports
Employee and salary exports are UTF-8 CSV files that open in Microsoft Excel. Salary export respects the month, year and status filters on the Salary page. Attendance Report supports a date range and status totals.

### Automated tests
Run:

```bash
php artisan test
```

The feature tests cover employee creation, bulk import, role restrictions, duplicate attendance prevention, duplicate monthly salary prevention, attendance reporting and CSV export.

### First administrator on a fresh installation

After running migrations, create the first administrator securely from Tinker (choose your own email and a strong password):

```bash
php artisan tinker
```

```php
App\Models\User::create([
    'name' => 'System Administrator',
    'email' => 'your-email@example.com',
    'password' => Illuminate\Support\Facades\Hash::make('UseYourOwnStrongPassword!'),
    'role' => 'admin',
]);
```

Do not use the example password literally. Public self-registration is disabled so visitors cannot create privileged accounts.
