Day-1 (CCIP) Laravel
create all tables in database using migration
create admin login page
create admin Dashboard page
add login authentication with validation
add middleware in Dashboard
add dynamic case details show page
add new case in database 
view single case page


Day-2 (CCIP)
-dynamic dashboard
-add parties in cases
-add hearings
-add old hearing notes
-show all parties with details
-show all hearings with details
-show all party's separately 
-show 10 recent cases on dashboard
-add and show case-type 


Day-3 (CCIP)
-add judges table and model
-add courts table and model
-add view to show judges and courts
-add seeder to assign judges to courts
-show all judges with their courts
-show all courts with their judges
-edit judge and court details
-delete judge and court
-add pagination in all reqiered pages
-add new court
-add new judge


perfectly running with court and judges

Day 4 (CCIP)
1. client login and registration done
2. client dashboard basic done
3. client can view all cases with case case-type
4. client can see all avilable court with judge detail DONE
5. client can view hearings of case
admin
-modify judge and court tables logic
-make all tables to datatable

Day-5 (CCIP)
1. design improvement - [BY Km done]
2. add search functionality in all tables
3. add filtering functionality in all tables
4. list out all hearings in hearings page
5. assign judges to courts
6. all hearings shoud be hide and when click on view button show sepcific hearing details
7. add court&judges in cases


Day-6 (CCIP)
1. design improvement 
2. add edit button and delete button in case details 
3. is_public change by switch button in cases table
4. solve year and date 
5. client fatch all cases in normal table
6. assign judges to cases

-learn Laravel from youtube 
CRUD 
Validations
Form Request
File Storage (Upload a file)
Introduction to Relationships
One to one relationship
one to many relationship
Many to many relationship
Has one through
Has many through
Polymorphic relationship


Day-7 
-learn Laravel from youtube 
Middleware in Laravel  
Middleware Group in Laravel  
Assign Middleware in Laravel  
MySQL DB Connection with Laravel  
Display DB Data on UI  
Eloquent Model in Laravel  
Inspecting Models  
HTTP Client in Laravel  
Query Builder in Laravel  
Eloquent Query Builder  
Route Methods in Laravel  
Any & Match Route Methods  
HTTP Request Class  
Session in Laravel  
Flash Session  
File Upload & Display  
Localization in Laravel  
Advanced Localization  
Insert Data into MySQL  
Display Data from MySQL  
Delete Record from MySQL  
Populate Form with DB Data  
Update Data in MySQL  
Search in MySQL  
Pagination in Laravel  



pending tasks:

admin panel improvements:
7. add juggement in cases
9. list out all judgements in judgements page


client panel:
4. client can SEE judgements of cases


datatable
div hide unhide 




******************************for installation steps*******************************
composer install
php artisan migrate
php artisan migrate:fresh
php artisan db:seed

*missing key encryprion
-php artisan key:generate

*for install yajrabox
composer require yajra/laravel-datatables:"^12.0"

*Open the file bootstrap/providers.php for Laravel 12 then add following service provider.
-Yajra\DataTables\DataTablesServiceProvider::class,


and after that -run this
php artisan vendor:publish --tag=datatables




=============================================================================================
by Krupal
| Part                                    | What We Added                                   | Why / Purpose                              | Method / Concept Used                |
| --------------------------------------- | ----------------------------------------------- | ------------------------------------------ | ------------------------------------ |
| **Sidebar Layout**                      | Fixed Left Navigation                           | So admin can navigate between pages easily | HTML + CSS + Bootstrap Icons         |
| **Collapsible Sidebar**                 | Sidebar expands/collapses                       | Better UI on small screens and clean look  | `classList.toggle()` in JS           |
| **Active Menu Highlight**               | Link becomes highlighted based on current route | User knows where they are                  | JS check: `window.location.pathname` |
| **Header with Search Bar**              | Top navigation with search and user profile     | Common dashboard pattern                   | Bootstrap Styling                    |
| **User Dropdown Menu**                  | Shows settings/logout on click                  | Better user experience                     | JS toggle dropdown                   |
| **Responsive Design**                   | Works on mobile/tablet/desktop                  | Modern dashboard behavior                  | CSS `@media query`                   |
| **Card UI on Content Area**             | Shadow, spacing, clean view                     | Professional look                          | CSS modern UI rules                  |
| **Button Styling (Add Admin / Logout)** | Styled action buttons                           | Clear actions for user                     | Gradient buttons using CSS           |
| **Breadcrumb Navigation**               | Shows current page path                         | Easy navigation understanding              | Bootstrap Breadcrumb                 |
| **Modular Content Using Blade**         | `@yield('content')` inside layout               | Makes layout reusable across pages         | Laravel Blade Template System        |


Learn ::
Impliment Auth For Admin and client login.
uuid
publish/unpublish switch in all data table.

🔥 PART 1 — The Basics (Foundation)
1. Installation & Configuration
Installing Laravel (Composer, Herd, Laravel Installer)
Directory structure
Environment files (.env)
Config files (config/*.php)
Debug modes & logging
Environment types (local / staging / production)

2. Routing (Very Important)
Basic GET/POST routes
Route parameters
Optional parameters
Regular expression constraints
Named routes
Route groups
Route prefixes
Route middleware
Route fallback
Route caching

3. HTTP Controllers
Basic controllers
Resource controllers
API resource controllers
Invokable controllers
Constructor injection
Controller middleware

4. Requests & Input Handling
Request object
Input retrieval methods
Query parameters
JSON input
Uploading files
Form validation

5. Responses
Basic responses
JSON responses
Response headers
File downloads
File responses
Blade view responses

6. Views (Blade Templating Engine)
Blade syntax
Blade components
Layouts
@extends, @yield, @section, @include
Blade loops & conditions
Inline blade
Anonymous components
Slots

🔥 PART 2 — The Database Layer (Core Laravel Skill)
7. Database: Getting Started
DB connection
Running raw queries
Query builder basics
Chunking
Pagination

8. Migrations
Creating migrations
Updating migrations
Rolling back
Foreign keys
Indexes
Soft deletes

9. Seeding
Faker library
Model factories
Database seeder
Factory states

10. Eloquent ORM (Master Section)
This is the biggest topic in Laravel.
🔹 Eloquent Basics
Models
Mass assignment
Timestamps
Hidden & visible attributes
Accessors & mutators
Casting attributes
🔹 Eloquent Relationships
One to One
One to Many
Many to One
Many to Many
Has One Through
Has Many Through
Polymorphic Relations (one-to-one, one-to-many)
Many-to-many polymorphic
🔹 Relationship Advanced Topics
Eager loading
Lazy loading
Constraining relationships
Pivot tables
Attach / detach / sync
Morph maps

11. Eloquent Collections
Higher order messages
Map, filter, reduce
Useful collection methods

12. Pagination
Paginator
Cursor pagination
API pagination

🔥 PART 3 — Advanced Backend Topics
13. Authentication
Laravel Breeze / UI / Jetstream
Login, register, password reset
Email verification
Middleware: auth, guest
Guards & Providers

14. Authorization
Gates
Policies
Permissions
Controlling access on routes & controllers

15. Middleware (Deep Understanding)
Global middleware
Route middleware
Terminable middleware
Custom middleware
Logging middleware

16. File Storage
Storage facade
Public vs private disks
Storing files
Deleting files
Downloading files
S3 storage

17. Mail
Mailables
Markdown mail
Attaching files
Queueing mails
SMTP configuration

18. Notifications
Email notifications
Database notifications
SMS
Slack
Notification channels

19. Queues
Jobs
Workers
Dispatching
Queue connections
Failed jobs
Redis queues

20. Events & Listeners
Event service provider
Event broadcasting
Real-time events

21. Task Scheduling
Cron setup
Scheduling commands
Scheduled closures
Maintenance mode handling

🔥 PART 4 — API Development
22. API Basics
API routes
JSON responses
Throttle middleware

23. API Authentication — Sanctum
Token creation
Token abilities
Protecting routes
Mobile/web authentication

24. API Resources
Resource classes
Resource collections
Transformation layers

25. API Validation
Form requests
Inline validation
Custom rules

🔥 PART 5 — Frontend Integration
26. Vite
Installing node modules
Compiling CSS/JS
Hot reload
Tailwind CSS

27. Blade + React / Vue
React starter kit
Vue starter kit
API integration

🔥 PART 6 — Laravel Architecture & Deep Concepts
28. Service Container
Dependency injection
Binding interfaces
Resolving classes

29. Service Providers
Bootstrapping services
Register method
Boot method

30. Facades
How facades work
Behind the scenes

31. Localization
Multilingual support
Translation strings
32. Logging
Channels
Stack logging
Daily logs

33. Testing
Feature tests
Unit tests
HTTP tests
Database testing

34. Deployment
Env setup
Cache commands
Config caching
Route caching
Queue workers
Storage linking