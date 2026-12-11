# ClassMate – Role-Based Access Control (RBAC) Report

- **Project Location**: `C:\xampp\htdocs\classmate_final\`
- **Database**: `classmate_final_db`
- **Authentication & RBAC Engine**: `config/auth.php` + `includes/access.php`

---

## 1. Actual Roles Found in `classmate_final_db`

| Role ID | Role Name | Login Account (Email / Username) | Linked Staff / Code |
|---|---|---|---|
| 1 | Administrator | `admin@gmail.com` (`admin`) | — |
| 2 | Academic Staff | `academic@classmate.edu` (`academic`) | — |
| 3 | Teacher | `amit.shah@classmate.edu` (`amit.shah`) | `staff_id=8`, `TCH-001` (`BAT-001`, `BAT-004`) |
| 4 | Accountant | `accountant@classmate.com` (`accountant`) | `staff_id=7` |
| 5 | Staff Manager | `staffmanager@classmate.com` (`staffmanager`) | `staff_id=1` |
| 6 | Support Staff | `support@classmate.edu` (`support`) | `staff_id=4` |

*(No Student role exists in `roles` or `users` in `classmate_final_db`.)*

---

## 2. Granular Role-Wise Permissions Matrix (`view`, `add`, `edit`, `delete`, `print`, `export`)

| Module | Admin (1) | Academic Staff (2) | Teacher (3) | Accountant (4) | Staff Manager (5) | Support Staff (6) |
|---|---|---|---|---|---|---|
| `dashboard` | V | V | V | V | V | V |
| `courses` | V,A,E,D,P,X | V,A,E,D,P,X | V | V | — | — |
| `batches` | V,A,E,D,P,X | V,A,E,D,P,X | V *(Assigned)* | — | — | — |
| `inquiries` / `followups` / `admissions` | V,A,E,D,P,X | V,A,E,D,P,X | — | — | — | — |
| `students` | V,A,E,D,P,X | V,A,E,D,P,X | V *(Assigned)* | V | — | — |
| `teachers` | V,A,E,D,P,X | V,A,E,D,P,X | V | — | V | — |
| `tests` | V,A,E,D,P,X | V,A,E,D,P,X | V | — | — | — |
| `marks` | V,A,E,D,P,X | V,A,E,D,P,X | V,A,E *(Assigned)* | — | — | — |
| `results` | V,A,E,D,P,X | V,A,E,D,P,X | V,P | — | — | — |
| `reports` (Academic) | V,A,E,D,P,X | V,A,E,D,P,X | V,X | — | — | — |
| `fee_structures` | V,A,E,D,P,X | — | — | V,A,E | — | — |
| `installments` | V,A,E,D,P,X | — | — | V,A,D | — | — |
| `fee_collection` | V,A,E,D,P,X | — | — | V,A | — | — |
| `receipts` / `pending_fees` | V,A,E,D,P,X | — | — | V,P,X | — | — |
| `dues_followup` | V,A,E,D,P,X | — | — | V,A,E | — | — |
| `expense_categories` | V,A,E,D,P,X | — | — | V,A,E,D | — | — |
| `expenses` | V,A,E,D,P,X | — | — | V,A,E,D,P,X | — | — |
| `staff` | V,A,E,D,P,X | — | — | — | V,A,E,P,X | V *(No Export)* |
| `designations` | V,A,E,D,P,X | — | — | — | V,A,D | — |
| `attendance` | V,A,E,D,P,X | — | — | — | V,A,P,X | V *(Own Only)* |
| `salary_setup` / `salary_payment_record` | V,A,E,D,P,X | — | — | V,A,E *(Pay only)* | V,A,E | — |
| `salary_deduction` / `salary_calculation` | V,A,E,D,P,X | — | — | — | V,A | — |
| `salary_slip` | V,A,E,D,P,X | — | — | — | V,P | — |
| `salary_report` | V,A,E,D,P,X | — | — | V,P,X | V,P,X | — |
| `finance_reports` | V,A,E,D,P,X | — | — | V,P,X | — | — |

*(Legend: V=View, A=Add, E=Edit, D=Delete, P=Print, X=Export)*

---

## 3. Accessible vs Restricted Modules Summary
- **Administrator (1)**: All Team A + Team B modules.
- **Academic Staff (2)**: All Team A academic modules; restricted from Team B Finance/Staff/Payroll.
- **Teacher (3)**: Assigned batches (`BAT-001`, `BAT-004`), students in assigned batches, marks entry/edit, printable results, academic reports (excluding Inquiries); restricted from deleting marks, unassigned batches, inquiries, admissions, and all Team B modules.
- **Accountant (4)**: Fee Structures, Installments, Fee Collection, Receipts, Pending Fees, Dues Follow-up, Expenses, Salary Payment Record, Salary Report, Financial Reports, and read-only Students/Courses; restricted from Student CSV export, Staff/Attendance/Salary Setup, and Academic write operations.
- **Staff Manager (5)**: Staff Forms/Directory, Designations, Attendance, Salary Setup/Deductions/Calculation/Slip/Payment/Report, and read-only Teachers; restricted from Fees, Expenses, and Academic modules.
- **Support Staff (6)**: Common Dashboard, read-only Staff Directory (no Edit/Export), and own Attendance view (`staff_id=4`, no Export/Add); restricted from other staff attendance, Salaries, Fees, Expenses, and Academic modules.

---

## 4. Protected PHP Files
- **Core Auth**: `config/auth.php`, `includes/access.php`, `includes/sidebar.php`, `dashboard.php`, `login.php`, `logout.php`
- **Team B (`admin/`, `fee_collection/`, `expenses/`)**: All 28 PHP files converted from coarse `checkRole()` to granular `requireAccess(module, action)` across View, Add, Edit, Delete, Print, and Export handlers.
- **Team A (`modules/`)**: All 29 PHP files enforce `requireAccess(module, action)` + `requireAccess(..., 'delete')` on delete actions, `requireAccess(..., 'export')` on CSV exports, and `requireTeacherBatchAccess($pdo, ...)` for Teacher batch scoping.

---

## 5. Security Improvements Implemented
1. Granular 6-action RBAC matrix (`view`, `add`, `edit`, `delete`, `print`, `export`) in `config/auth.php`.
2. Backend enforcement on every GET page, POST Add/Edit/Delete handler, and `?export=csv` endpoint.
3. Cross-role data scoping:
   - Teacher (`role_id=3`) scoped to assigned batches (`BAT-001`, `BAT-004`) across `batches/students.php`, `students/index.php`, `students/profile.php`, `marks/entry.php`, `marks/bulk.php`, `marks/edit.php`.
   - Support Staff (`role_id=6`) scoped to `staff_id = currentUserStaffId()` on `admin/monthly_attendance.php`.
4. Session security (`session_regenerate_id(true)`, 30-min idle timeout), CSRF tokens on all state-changing forms, PDO/MySQLi prepared statements, and friendly `403` Access Restricted pages.

---

## 6. Actual RBAC Test Results (`rbac_verification_suite.php`)
- **Total Assertions Run**: **36 / 36 PASS (0 FAIL)**
- Verified: Unauthenticated redirect (`302`), Login/Logout for all 6 roles, Sidebar visibility per role, Direct URL `403` blocks, Teacher assigned vs unassigned batch (`BAT-001` `200` vs `BAT-002` `403`), Teacher `delete_mark` `403` block, Accountant `students?export=csv` `403` block vs `collection_report?export=csv` `200`, Staff Manager `staff_list?export=csv` `200` vs `add_expense` `403`, Support Staff `staff_list` view-only + `export=csv` `403` + `monthly_attendance` own-record scoping (`staff_id=1` blocked).

---

## 7. Bugs Fixed During RBAC Audit
1. Replaced coarse `checkRole()` calls in Team B with granular `requireAccess(module, action)` so Support Staff (`role_id=6`) can view `staff_list.php` and `monthly_attendance.php` without `403` while blocking Export/Add/Edit/Delete.
2. Added `salary_report` permission for Accountant in `config/auth.php` to match `admin/salary_report.php`.
3. Blocked Teacher (`role_id=3`) from deleting marks in `modules/marks/edit.php` and from accessing unassigned batch `BAT-002` in `modules/batches/students.php`.
4. Blocked Support Staff (`role_id=6`) from exporting Staff/Attendance CSVs and viewing other staff members' attendance on `admin/monthly_attendance.php`.

---

## 8. Remaining Issues
- **None (0 remaining RBAC issues)**.
