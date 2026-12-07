# Content Management System (CMS)

A simple Content Management System built with **Laravel** and **SQLite**. It allows users to create, view, edit, delete, and manage content in multiple languages.

## Features

- Create new content in Arabic.
- Support multiple translations for each content.
- Support Arabic, English, and Italian languages.
- View original content and its translations.
- Add new translations to existing content.
- Edit original content and translations.
- Delete content and its translations.
- Filter content by language.
- Validate user input.

## Technologies Used

- PHP
- Laravel
- SQLite
- HTML
- CSS
- Blade Templates

## Database Structure

The project uses two main tables:

### 1. Languages

Stores the available languages.

| Column | Description |
|---|---|
| id | Language ID |
| name | Language name |

### 2. Contents

Stores original content and its translations.

| Column | Description |
|---|---|
| id | Content ID |
| name | Content name |
| name_ar | Arabic content name |
| description | Content description |
| description_ar | Arabic description |
| language_id | Related language ID |
| translated_id | Original content ID (NULL for original content) |

### Translation Relationship

The Arabic content is the original (parent) content.

Each translation is stored as a separate record in the `contents` table.

The `translated_id` column connects each translation to its original Arabic content.

**Example:**

| ID | Name | Language | Translated ID |
|---|---|---|---|
| 1 | مرحباً | Arabic | NULL |
| 2 | Hello | English | 1 |
| 3 | Ciao | Italian | 1 |

This structure allows one original content to have multiple translations without creating an additional translations table.

## Installation

### 1. Clone the Repository

```bash
git clone YOUR_REPOSITORY_URL
```

### 2. Navigate to the Project

```bash
cd task_content
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Create Environment File

```bash
cp .env.example .env
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Configure Database

Configure SQLite in your `.env` file:

```env
DB_CONNECTION=sqlite
```

Create the database file if it does not exist:

```bash
touch database/database.sqlite
```

### 7. Run Migrations

```bash
php artisan migrate
```

### 8. Start the Development Server

```bash
php artisan serve
```

Open your browser:

```text
http://127.0.0.1:8000
```

## Project Structure

```text
task_content/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── ContentController.php
│   │
│   └── Models/
│       ├── Content.php
│       └── Language.php
│
├── database/
│   └── migrations/
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       │
│       └── contents/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
│
└── routes/
    └── web.php
```

## Author

**Mahmoud Saeed Mansour**

- GitHub: [Mahmoud3301](https://github.com/Mahmoud3301)

---

Built as a Laravel Content Management System project.
