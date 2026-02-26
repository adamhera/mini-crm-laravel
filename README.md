Mini CRM System - Internship Assessment
Built with Laravel 11, this system manages a lead distribution lifecycle with role-based access control and an automated Round-Robin assignment strategy.

**Technical Stack**
1.Framework: Laravel 11 (PHP 8.2+)
2.Database: SQLite 
3.Auth: Laravel Sanctum / Session-based authentication
4.Architecture: MVC with custom Artisan Commands for background tasks

**Quick Start Guide**
To verify the system from a fresh state, run these three commands:

1. Reset & Seed Database: php artisan migrate:fresh --seed (Creates 1 Admin, 3 Normal Users (Sales Team), and 50 Sample Leads.)
2. Execute Lead Distribution: php artisan leads:distribute (Triggers the Round-Robin logic to assign leads across the team.)
3. Verify using Tinker: php artisan tinker
App\Models\Lead::groupBy('assigned_user_id')->selectRaw('assigned_user_id, count(*) as total')->get();

**Implementation Highlights**
1.Authentication & Role Management
The system utilizes a dual-role hierarchy:
-Administrator: Can manage teams and trigger the bulk lead assignment process. Protected by AdminMiddleware.
-Normal User: Limited to viewing only the data specifically assigned to their User ID.

2.Lead Management
The Lead entity is fully defined with name, contact_info, description, and created_at timestamps.
-Auto-generation: Leveraging Laravel Factories and Seeders to generate high-volume test data instantly.

3.Team & Assignment Logic 
The core logic resides in a custom Artisan Command (leads:distribute).
-Strategy: I implemented a Round-Robin algorithm using the modulo operator (%).
-Fairness: The system ensures that leads are distributed equally across the available team members, preventing workload imbalance.

4. Data Isolation (Authorization)
Strict authorization rules are enforced at the query level. While the Administrator has a global view (Lead::all()), Normal Users are restricted through Eloquent scopes or controller-level filtering (Lead::where('assigned_user_id', $id)->get()).

**Key Files to Review**
1.app/Console/Commands/DistributeLeads.php (Round-Robin logic)
2.app/Http/Middleware/AdminMiddleware.php (Authorization protection)
3.database/migrations/..._create_leads_table.php (Data Modeling)
4.database/seeders/DatabaseSeeder.php (Auto-generation logic)