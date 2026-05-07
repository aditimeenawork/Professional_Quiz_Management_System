# Professional Quiz System

A Laravel-based quiz management and quiz attempt platform with separate admin and student areas, published quiz visibility rules, timed attempts, answer review, and responsive navigation across public, admin, and user pages.

## Project Overview

### What the project does

This project allows an administrator to create quizzes, add questions, publish quizzes, and review quiz results. Students can sign up, log in, view published quizzes, attempt them within a time limit, and review their results after submission.

### Who it is for

- Teachers and trainers who want to publish quizzes
- Students or learners who need a simple online quiz portal
- Beginners learning Laravel through a real CRUD + authentication project
- Small internal teams building a role-based quiz workflow

### Main purpose of the project

The main goal of the project is to provide a structured quiz system with:

- Admin-side quiz and question management
- Student-side access to only published and available quizzes
- Timed quiz attempts with stored answers and result review
- A clean Blade-based interface with responsive headers, navbars, and dashboards

## Features

### Authentication and access control

- Admin login at `/admin/login`
- Student login at `/user/login`
- Student sign up at `/user/signup`
- Single `users` table with `admin` and `student` roles
- Protected admin routes with `auth` + custom role middleware
- Protected student routes with `auth` + custom role middleware
- Guests trying to access protected routes are redirected to the correct login page

### Admin features

- Admin dashboard with:
  - total quizzes
  - total students
  - attempts today
  - average score
  - pass rate
  - recent quizzes
  - recent attempts
- Quiz creation
- Quiz editing
- Draft/published quiz workflow
- Quiz availability settings (`available_from`, `available_until`)
- Quiz pass percentage
- Quiz max attempts
- Question order randomization
- Option order randomization
- Review enable/disable setting
- Quiz result reporting
- CSV export for quiz results
- User listing page in the admin panel

### Question management

- Add questions to a quiz
- Edit questions
- Delete questions
- Supported question types:
  - Binary
  - Single Choice
  - Multiple Choice
  - Number Input
  - Text Input
- Per-question points
- Image uploads for questions
- Image uploads for options
- Optional video URL support
- YouTube embed handling for question videos
- Validation for correct option indexes

### Student features

- View only published quizzes
- View only quizzes within their availability window
- Attempt timed quizzes
- Resume a live attempt if it is still in progress
- Max-attempt protection
- Automatic expiry handling for stale attempts
- Result page with:
  - score
  - percentage
  - pass/fail
  - time taken
  - submitted answers
  - correct answers
  - points per question
- Profile page with recent attempts and unattempted quizzes

### UI and usability

- Responsive public header/navbar
- Responsive admin header/navbar
- Responsive student header/navbar
- Mobile dropdown navigation for compact headers
- Sidebar-based admin and student dashboards
- Tailwind-based dark UI

## Tech Stack

### Frontend

- Laravel Blade templates
- HTML
- Tailwind CSS v4
- Vite
- Small vanilla JavaScript interactions for menu toggles

### Backend

- PHP 8.2+
- Laravel 12

### Database

- SQLite by default in `.env.example`
- MySQL can also be used by changing `.env` database settings

### Frameworks and libraries used

- `laravel/framework`
- `laravel-vite-plugin`
- `@tailwindcss/vite`
- `tailwindcss`
- `axios`
- `concurrently`
- `phpunit`
- `laravel/pint`

## Project Structure

Below is the main structure used by this project:

```text
app/
  Http/
    Controllers/
      AdminController.php
      QuestionController.php
      QuizController.php
      UserController.php
    Middleware/
      EnsureUserRole.php
  Models/
    User.php
    Quiz.php
    Question.php
    QuizAttempt.php
    AttemptAnswer.php

bootstrap/
  app.php

database/
  factories/
  migrations/
  seeders/

resources/
  css/
    app.css
  js/
    app.js
  views/
    components/
    layouts/
    admin_*.blade.php
    user_*.blade.php
    welcome.blade.php

routes/
  web.php

tests/
  Feature/
  Unit/

public/

vite.config.js
composer.json
package.json
README.md
```

### Important files to know

- `routes/web.php`  
  Main web routes for public, admin, and student sections

- `app/Http/Controllers/AdminController.php`  
  Admin login, logout, dashboard, and user listing

- `app/Http/Controllers/QuizController.php`  
  Quiz CRUD, publish flow, quiz attempts, results, and exports

- `app/Http/Controllers/QuestionController.php`  
  Question create, update, and delete logic

- `app/Http/Middleware/EnsureUserRole.php`  
  Role-based route protection for `admin` and `student`

- `resources/views/components/`  
  Shared headers, navbars, and sidebars

- `resources/views/layouts/`  
  Shared page shells for public, admin, and student pages

## Installation and Setup

### Required software

Make sure the following are installed:

- PHP 8.2 or later
- Composer
- Node.js and npm
- SQLite or MySQL
- Git (optional, if cloning from a repository)

### 1. Clone or open the project

If you are cloning from a repository:

```bash
git clone https://github.com/aditimeenawork/Professional-Quiz-System
cd quiz_assignment
```

If you already have the project as a ZIP or local folder, just open it in your editor and terminal.

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Install frontend dependencies

```bash
npm install
```

### 4. Configure the environment file

Create a local environment file:

```bash
cp .env.example .env
```

If you are on Windows PowerShell and `cp` is not available, you can copy it manually or run:

```powershell
Copy-Item .env.example .env
```

### 5. Configure database settings in `.env`

The sample `.env.example` is configured for SQLite:

```env
DB_CONNECTION=sqlite
```

If you want to use SQLite, create the database file:

```powershell
New-Item -ItemType File database/database.sqlite -Force
```

If you want to use MySQL instead, update these values in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

### 6. Generate the application key

```bash
php artisan key:generate
```

### 7. Run migrations and seed demo users

```bash
php artisan migrate --seed
```

This project uses database-backed sessions, cache, and queue defaults in the sample environment, so migrations are important for login/session behavior.

### 8. Create the storage symlink

Question and option images are stored on the public disk. Create the symlink so uploaded media can be displayed correctly:

```bash
php artisan storage:link
```

### 9. Start the project locally

Start the Laravel server:

```bash
php artisan serve
```

Start Vite for frontend assets:

```bash
npm run dev
```

Then open:

```text
http://127.0.0.1:8000
```

### Optional: one-command development mode

The project also includes a Composer development script:

```bash
composer run dev
```

This starts:

- Laravel server
- queue listener
- Laravel Pail logs
- Vite dev server

## Database Setup

### Important tables and models

| Table | Model | Purpose |
|---|---|---|
| `users` | `User` | Stores both admins and students using a `role` column |
| `quizzes` | `Quiz` | Stores quiz title, description, timing, status, availability, and settings |
| `questions` | `Question` | Stores quiz questions, question type, points, options JSON, answers JSON, and media |
| `quiz_attempts` | `QuizAttempt` | Stores each quiz attempt, timing state, score, status, and user snapshot fields |
| `attempt_answers` | `AttemptAnswer` | Stores submitted answers and scoring snapshots per question |
| `sessions` | — | Database session storage |
| `cache` / `cache_locks` | — | Database cache tables |
| `jobs` / `job_batches` / `failed_jobs` | — | Queue infrastructure tables |

### How quizzes, questions, and users are stored

#### Users and admins

- Both admins and students are stored in the `users` table.
- Access is controlled by the `role` column:
  - `admin`
  - `student`

#### Quizzes

Each quiz record stores:

- title
- description
- number of required questions
- time allotted in minutes
- `status` (`draft` or `published`)
- availability dates
- pass percentage
- max attempts
- randomization flags
- review visibility flag

#### Questions

Questions belong to a quiz and can store:

- question text
- question type
- points
- options as JSON
- correct answers as JSON
- image path
- optional video URL

#### Attempts

Each attempt stores:

- linked quiz
- linked user
- live/submitted/expired state
- start time
- expiry time
- submission time
- score
- total questions
- total points
- question order
- option order

#### Attempt answers

Each submitted answer stores:

- question text snapshot
- question type snapshot
- options snapshot
- correct answer snapshot
- submitted answer snapshot
- correctness
- points awarded
- points possible

## Usage Guide

### Default seeded accounts

After running `php artisan migrate --seed`, you can use:

- Admin  
  - Email: `admin@example.com`
  - Password: `password`

- Student  
  - Email: `test@example.com`
  - Password: `password`

### Admin workflow

#### 1. Log in as admin

- Visit `/admin/login`
- Use the seeded admin account or your own admin user

#### 2. Open the admin dashboard

After login, the admin can access:

- `/admin/dashboard`
- `/admin/quizzes`
- `/admin/users`

#### 3. Create a quiz

- Open `/admin/create_quiz`
- Enter quiz title, description, number of questions, and time limit
- Configure:
  - availability window
  - pass percentage
  - max attempts
  - question randomization
  - option randomization
  - review setting

#### 4. Add questions

After quiz creation, the admin is redirected to the question creation flow.

Question types available:

- Binary
- Single Choice
- Multiple Choice
- Number Input
- Text Input

The admin can also:

- upload images
- add video URLs
- assign points
- edit or delete questions later

#### 5. Publish the quiz

From the quizzes list:

- quizzes start as `draft`
- the admin can publish only when the quiz is ready
- readiness checks make sure required questions and answer configuration are valid

#### 6. View results

The admin can:

- open quiz results
- see submitted attempts
- check pass rate and average score
- export CSV result files

### Student workflow

#### 1. Register or log in

- Sign up at `/user/signup`
- Log in at `/user/login`

#### 2. Browse quizzes

Students can view quizzes from:

- `/user/dashboard`
- `/user/quizzes`

Only quizzes that are:

- published
- inside the availability window
- already containing questions

are visible on the student side.

#### 3. Attempt a quiz

- Open a quiz card
- Start the attempt
- Complete the quiz before the timer ends

If an in-progress attempt still exists and has not expired, the student resumes that attempt instead of starting a new one.

#### 4. Review results

After submission, the student can review:

- score
- percentage
- pass/fail status
- time taken
- submitted answers
- correct answers
- points per question

#### 5. View profile

The profile page shows:

- attempted quizzes
- recent scores
- best attempt data
- unattempted published quizzes

## Common Issues and Fixes

### 1. Vite manifest not found

Error example:

```text
Vite manifest not found
```

Fix:

```bash
npm install
npm run build
```

For active local development, you can also run:

```bash
npm run dev
```

### 2. Missing app key

Error example:

```text
No application encryption key has been specified
```

Fix:

```bash
php artisan key:generate
```

### 3. Database connection error

Possible causes:

- wrong `DB_CONNECTION`
- wrong MySQL credentials
- missing SQLite file
- database server not running

Fix:

- check `.env`
- confirm the database exists
- if using SQLite, create `database/database.sqlite`
- re-run:

```bash
php artisan migrate
```

### 4. Migration errors

Fix:

```bash
php artisan migrate
```

If you are in a development environment and it is safe to reset the database:

```bash
php artisan migrate:fresh --seed
```

Warning: `migrate:fresh` deletes existing data.

### 5. 500 server error

Try these steps:

```bash
php artisan optimize:clear
php artisan config:clear
php artisan cache:clear
```

Then check:

- `storage/logs/laravel.log`
- terminal output from `php artisan serve`

### 6. Uploaded images are not showing

Fix:

```bash
php artisan storage:link
```

## Future Improvements

This project already includes a solid admin/student split, timed attempts, and result review. Good next improvements would be:

- Better authentication:
  - password reset
  - email verification
  - remember-me support
- More detailed user result tracking:
  - progress trends
  - attempt history filters
  - downloadable certificates
- Enhanced timer-based attempt features:
  - autosave
  - warning prompts before expiry
  - reconnect handling
- Quiz analytics:
  - question difficulty reports
  - topic-level performance
  - leaderboard or cohort comparison
- More granular role-based access control:
  - permissions/policies beyond the current `admin` vs `student` split
- Stronger validation and security:
  - stricter media validation
  - audit logs
  - rate limiting
  - more authorization policies
- Bulk question import/export
- REST API or SPA frontend integration

## Testing

Run the backend test suite:

```bash
php artisan test
```

Build frontend assets for production:

```bash
npm run build
```

## Author / Developer

Project type:

- Laravel quiz system project

Developer:

- Aditi Meena
- https://github.com/aditimeenawork
