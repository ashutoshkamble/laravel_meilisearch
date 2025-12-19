# Laravel + Meilisearch Integration

A Laravel application demonstrating full-text search capabilities using **Meilisearch** with the **Post** model. This project includes a complete setup guide, search interface, and all necessary configuration.

## 📋 Table of Contents

- [Overview](#overview)
- [Getting Meilisearch Binary](#getting-meilisearch-binary)
- [Directory Structure](#directory-structure)
- [Environment Variables](#environment-variables)
- [Installation & Setup](#installation--setup)
- [Database Migration & Seeding](#database-migration--seeding)
- [Meilisearch Indexing](#meilisearch-indexing)
- [Running the Application](#running-the-application)
- [Using the Search Feature](#using-the-search-feature)

## 🎯 Overview

This project integrates **Laravel Scout** with **Meilisearch** to provide fast, full-text search on the `Post` model. The implementation includes:

- ✅ Post Model with Searchable trait
- ✅ PostFactory for generating test data
- ✅ Database seeder with 100 posts
- ✅ PostController with search functionality
- ✅ Beautiful search interface (Blade template)
- ✅ Routes for search page and results
- ✅ Meilisearch integration via Laravel Scout

## 🔍 Getting Meilisearch Binary

### Option 1: Download from Official Website

1. Visit [Meilisearch Releases](https://github.com/meilisearch/meilisearch/releases)
2. Download the latest binary for your operating system:
   - **Windows**: Download `meilisearch-windows-amd64.exe`
   - **macOS**: Download `meilisearch-macos-amd64`
   - **Linux**: Download `meilisearch-linux-amd64`

### Option 2: Using Homebrew (macOS)

```bash
brew install meilisearch
```

### Option 3: Using Package Managers (Linux)

**Ubuntu/Debian:**
```bash
curl -L https://install.meilisearch.com | sh
```

### Option 4: Using Docker

```bash
docker run -it -p 7700:7700 getmeili/meilisearch:latest
```

### Windows Setup (Recommended for Development)

1. Download `meilisearch-windows-amd64.exe` from the releases page
2. Create a folder: `C:\meilisearch`
3. Place the executable in that folder
4. Create `data` folder inside `C:\meilisearch`
5. Rename `meilisearch-windows-amd64.exe` to `meilisearch.exe` (optional, for convenience)

## 📁 Directory Structure

```
laravel_meilisearch/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Controller.php
│   │       └── PostController.php          ← Search controller
│   ├── Models/
│   │   ├── Post.php                        ← Searchable model
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── config/
│   ├── scout.php                           ← Scout configuration
│   └── ...
├── database/
│   ├── factories/
│   │   ├── UserFactory.php
│   │   └── PostFactory.php                 ← Generates fake posts
│   ├── migrations/
│   │   └── 2025_12_19_112741_create_posts_table.php
│   └── seeders/
│       └── DatabaseSeeder.php              ← Runs PostFactory
├── resources/
│   └── views/
│       └── posts/
│           └── search.blade.php            ← Search interface
├── routes/
│   └── web.php                             ← Search routes
├── .env                                    ← Environment file
├── composer.json
└── phpunit.xml
```

## ⚙️ Environment Variables

Add these variables to your `.env` file:

```env
# Scout Configuration
SCOUT_DRIVER=meilisearch
SCOUT_PREFIX=

# Meilisearch Configuration
MEILISEARCH_HOST=http://127.0.0.1:7700
MEILISEARCH_KEY=

# Database Configuration
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# Application
APP_NAME="Laravel Meilisearch"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
```

### Explanation:

- `SCOUT_DRIVER=meilisearch`: Uses Meilisearch as the search driver
- `MEILISEARCH_HOST`: URL where Meilisearch server is running (default: `http://127.0.0.1:7700`)
- `MEILISEARCH_KEY`: API key for Meilisearch (leave empty for development, or set a master key)
- `DB_DATABASE=database/database.sqlite`: SQLite database file location

## 🚀 Installation & Setup

### Step 1: Clone/Setup Project

```bash
cd e:\xampp\htdocs\laravel_meilisearch
```

### Step 2: Install Dependencies

```bash
composer install
npm install
```

### Step 3: Copy Environment File

```bash
cp .env.example .env
# or on Windows
copy .env.example .env
```

### Step 4: Generate Application Key

```bash
php artisan key:generate
```

### Step 5: Create SQLite Database

```bash
# Create the database file
echo "" > database/database.sqlite
```

Or ensure `database/database.sqlite` exists in the database folder.

## 🗄️ Database Migration & Seeding

### Step 1: Run Migrations

```bash
php artisan migrate
```

This creates the `posts` table with:
- `id` (Primary Key)
- `title` (String)
- `content` (Text, nullable)
- `timestamps` (created_at, updated_at)

### Step 2: Run Seeders

```bash
php artisan db:seed
```

This creates:
- 1 test user
- 100 fake posts with random titles and content using `PostFactory`

## 🔎 Meilisearch Indexing

### Step 1: Start Meilisearch Server

**Windows:**
```powershell
cd C:\meilisearch
.\meilisearch.exe
```

**macOS/Linux:**
```bash
./meilisearch
```

The server will run on `http://127.0.0.1:7700`

### Step 2: Import Posts to Meilisearch

```bash
php artisan scout:import "App\Models\Post"
```

This indexes all 100 posts into Meilisearch for full-text search.

### Step 3: (Optional) Flush Index

To clear the Meilisearch index:

```bash
php artisan scout:flush "App\Models\Post"
```

### Step 4: (Optional) Re-import After Changes

If you add more posts:

```bash
php artisan scout:import "App\Models\Post"
```

## 🏃 Running the Application

### Option 1: Using PHP Built-in Server

```bash
php artisan serve
```

Server runs on: `http://127.0.0.1:8000`

### Option 2: Using XAMPP

1. Place project in `E:\xampp\htdocs\laravel_meilisearch`
2. Start Apache and MySQL from XAMPP Control Panel
3. Access: `http://localhost/laravel_meilisearch/public`

### Required Services Running:

Before accessing the search feature, ensure:

1. ✅ **Meilisearch Server** is running on `http://127.0.0.1:7700`
2. ✅ **Laravel Application** is running (via `php artisan serve` or XAMPP)
3. ✅ **Database** is migrated and seeded

## 🔍 Using the Search Feature

### Access the Search Page

Navigate to:
```
http://localhost:8000/search
```

Or if using XAMPP:
```
http://localhost/laravel_meilisearch/public/search
```

### Search Interface

The search page provides:

- 🔍 **Search Input**: Type keywords to search posts
- 📊 **Results Display**: Shows matching posts with:
  - Post title
  - Content preview (3 lines max)
  - Post ID and creation date
- ✨ **Beautiful UI**: Responsive design with gradient background
- ⚡ **Fast Search**: Powered by Meilisearch's full-text search engine

### Example Search Queries

- Search by title keyword
- Search by content keyword
- Partial word matching (e.g., "lore" finds "lorem")
- Multi-word phrases

## 📝 Key Files & Their Purposes

| File | Purpose |
|------|---------|
| `app/Models/Post.php` | Post model with `Searchable` trait |
| `app/Http/Controllers/PostController.php` | Handles search requests |
| `resources/views/posts/search.blade.php` | Search interface template |
| `routes/web.php` | Search routes |
| `database/factories/PostFactory.php` | Generates fake post data |
| `database/seeders/DatabaseSeeder.php` | Seeds database with posts |
| `config/scout.php` | Scout configuration |
| `.env` | Environment variables |

## 🛠️ Troubleshooting

### Meilisearch Connection Error

**Error**: `Connection refused` or `Could not connect to Meilisearch`

**Solution**:
1. Ensure Meilisearch server is running
2. Check `MEILISEARCH_HOST` in `.env`
3. Verify port `7700` is available

### No Search Results

**Error**: Searching returns no results despite posts existing

**Solution**:
1. Run `php artisan scout:import "App\Models\Post"`
2. Verify posts exist in database: `php artisan tinker` → `Post::count()`
3. Check Meilisearch dashboard at `http://127.0.0.1:7700`

### Database Errors

**Error**: `database/database.sqlite` not found

**Solution**:
```bash
echo "" > database/database.sqlite
php artisan migrate
php artisan db:seed
```

## 📚 Additional Commands

```bash
# Clear application cache
php artisan cache:clear

# View Meilisearch stats
php artisan scout:stats

# Access Laravel Tinker shell
php artisan tinker

# Run tests
php artisan test
```

## 🔗 Resources

- [Laravel Scout Documentation](https://laravel.com/docs/scout)
- [Meilisearch Documentation](https://docs.meilisearch.com)
- [Meilisearch GitHub](https://github.com/meilisearch/meilisearch)
- [Laravel Documentation](https://laravel.com/docs)

## 📄 License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
