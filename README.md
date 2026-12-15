# <img src="https://api.iconify.design/lucide/clapperboard.svg?color=%23f59e0b" width="28" height="28" align="absmiddle" alt="Movie App" /> MP0613_RA4RA5_Laravel — Movie Catalog Web Application

[![Laravel](https://img.shields.io/badge/Laravel-10.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com/)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-4.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![Composer](https://img.shields.io/badge/Composer-Dependency%20Manager-885630?style=for-the-badge&logo=composer&logoColor=white)](https://getcomposer.org/)
[![STUCOM Pelai](https://img.shields.io/badge/STUCOM%20Pelai-DAW%202%20%7C%20MP0613-E2001A?style=for-the-badge)](https://www.stucom.com/)
[![Status](https://img.shields.io/badge/Status-Completed-2EA44F?style=for-the-badge)](#)

> **Stucom Pelai · DAW 2 (Web Application Development, 2nd Year) · Module MP0613 (RA4 / RA5)**  
> My **first Laravel project**, built to gain hands-on experience with **MVC architecture**, **routing**, **custom middleware**, **controllers**, **Blade templating**, **Bootstrap**, and server-side **JSON persistence**.  
> Developed on top of the starter project of the same name provided by **Stucom Pelai**: [`Stucom-Pelai/MP0613_RA4RA5_Laravel`](https://github.com/Stucom-Pelai/MP0613_RA4RA5_Laravel).

---

<a id="table-of-contents"></a>
## <img src="https://api.iconify.design/lucide/compass.svg?color=%233b82f6" width="22" height="22" align="absmiddle" alt="Navigation" /> Table of Contents

1. [About the Project & Learning Objectives](#1-about-the-project)
2. [Architecture & HTTP Request Lifecycle](#2-architecture)
3. [Core Laravel Concepts Practiced](#3-concepts-practiced)
4. [Route Map & Custom Middleware](#4-routes-and-middleware)
5. [Blade Views & Responsive Bootstrap UI](#5-views-and-ui)
6. [Repository Structure](#6-repository-structure)
7. [Step-by-Step Installation & Local Setup](#7-installation)
8. [Author & Academic Attribution](#8-author-and-attribution)

---

<a id="1-about-the-project"></a>
## <img src="https://api.iconify.design/lucide/lightbulb.svg?color=%23f59e0b" width="22" height="22" align="absmiddle" alt="About" /> 1. About the Project & Learning Objectives

This repository marks my **first step into the Laravel ecosystem**, developed during the second year of the **CFGS in Web Application Development (DAW 2)** at **Stucom Pelai (Barcelona)** for the server-side development module **MP0613 (RA4 & RA5)**.

The application is a server-rendered **Movie Catalog Management** web app that lets users browse, filter, sort, count, and add films persisted in a structured JSON datasource (`films.json`). Rather than relying on scaffolding shortcuts, the project focuses on mastering Laravel's core request lifecycle from scratch:

- Organizing endpoints cleanly with **route groups**, **URL prefixes** (`filmout`, `filmin`), **named routes**, and **optional parameters**.
- Intercepting and validating incoming HTTP requests using **custom middleware** registered in `Http\Kernel`.
- Encapsulating business logic inside a dedicated **controller** (`FilmController`) with reusable filtering helpers and duplicate prevention.
- Building an accessible, responsive **Bootstrap 4** interface using **Blade master layouts**, template inheritance, CSRF-protected forms, and flash session feedback.

> [!NOTE]
> **Starter Repository Attribution:**  
> This project starts from the base repository of the same name created by **Stucom Pelai** ([`Stucom-Pelai/MP0613_RA4RA5_Laravel`](https://github.com/Stucom-Pelai/MP0613_RA4RA5_Laravel)) and extends it with full film filtering, sorting, counting, movie creation, custom URL validation middleware, and a redesigned responsive Bootstrap layout.

---

<a id="2-architecture"></a>
## <img src="https://api.iconify.design/lucide/layers.svg?color=%238b5cf6" width="22" height="22" align="absmiddle" alt="Architecture" /> 2. Architecture & HTTP Request Lifecycle

Every user interaction follows Laravel's standard MVC and middleware pipeline, keeping routing, validation, domain logic, persistence, and presentation cleanly decoupled:

```mermaid
flowchart LR
    CLIENT["Browser / Client<br/>GET & POST Requests"]

    subgraph ROUTING["Routing Layer (routes/web.php)"]
        direction TB
        R_HOME["GET /<br/>Home & Add Form"]
        R_OUT["Prefix: /filmout/*<br/>6 GET Catalog Endpoints"]
        R_IN["Prefix: /filmin/film<br/>POST Create Endpoint"]
    end

    subgraph MIDDLEWARE["Custom Middleware (app/Http/Middleware)"]
        direction TB
        MW_YEAR["ValidateYear ('year')<br/>Ensures numeric {year}"]
        MW_URL["ValidateUrl ('url')<br/>Validates HTTP/HTTPS img_url"]
    end

    subgraph CONTROLLER["Controller Layer (app/Http/Controllers)"]
        CTRL["FilmController<br/>read · filter · sort · count · create · isFilm"]
    end

    subgraph STORAGE["Data Persistence"]
        JSON["storage/app/public/films.json<br/>Laravel Storage Facade"]
    end

    subgraph VIEWS["Presentation Layer (Blade + Bootstrap 4)"]
        direction TB
        V_MASTER["layouts/master.blade.php"]
        V_PAGES["welcome · films/list · films/counter"]
    end

    CLIENT --> ROUTING
    R_HOME --> V_PAGES
    R_OUT --> MW_YEAR --> CTRL
    R_IN --> MW_URL --> CTRL
    MW_YEAR -. "Invalid year: redirect('/')" .-> CLIENT
    MW_URL -. "Invalid URL: redirect with error" .-> CLIENT
    CTRL <--> JSON
    CTRL --> V_PAGES
    V_MASTER --> V_PAGES
    V_PAGES --> CLIENT
```

---

<a id="3-concepts-practiced"></a>
## <img src="https://api.iconify.design/lucide/code-2.svg?color=%2306b6d4" width="22" height="22" align="absmiddle" alt="Concepts" /> 3. Core Laravel Concepts Practiced

| Area | Laravel Feature Practiced | Implementation in This Repository |
|---|---|---|
| <img src="https://api.iconify.design/lucide/route.svg?color=%233b82f6" width="16" height="16" align="absmiddle" alt="Routing" /> **Routing** | Route groups, prefixes, named routes, optional parameters (`{year?}`, `{genre?}`) | [`routes/web.php`](routes/web.php) organizes read endpoints under `/filmout` and write endpoints under `/filmin`. |
| <img src="https://api.iconify.design/lucide/shield-check.svg?color=%2310b981" width="16" height="16" align="absmiddle" alt="Middleware" /> **Middleware** | Custom request guards & kernel alias registration | [`ValidateYear.php`](app/Http/Middleware/ValidateYear.php) (`year`) and [`ValidateUrl.php`](app/Http/Middleware/ValidateUrl.php) (`url`), registered in [`Kernel.php`](app/Http/Kernel.php). |
| <img src="https://api.iconify.design/lucide/cpu.svg?color=%236366f1" width="16" height="16" align="absmiddle" alt="Controller" /> **Controllers** | Action methods, reusable private helpers, request handling, redirects with flash state | [`FilmController.php`](app/Http/Controllers/FilmController.php) handles catalog queries, UTF-8 case-insensitive matching, duplicate detection, and film creation. |
| <img src="https://api.iconify.design/lucide/layout-template.svg?color=%237952b3" width="16" height="16" align="absmiddle" alt="Views" /> **Blade & Bootstrap** | Master layout inheritance (`@extends`, `@section`, `@yield`, `@stack`), CSRF (`@csrf`), `old()` input | [`master.blade.php`](resources/views/layouts/master.blade.php) styled with **Bootstrap 4.3.1**, CSS custom properties, ARIA landmarks, and responsive container queries. |
| <img src="https://api.iconify.design/lucide/file-json.svg?color=%23f59e0b" width="16" height="16" align="absmiddle" alt="Storage" /> **JSON Storage** | Reading and writing structured JSON via Laravel's `Storage` facade | Reads and persists movie records in [`storage/app/public/films.json`](storage/app/public/films.json) with UTF-8 pretty-printed encoding. |

---

<a id="4-routes-and-middleware"></a>
## <img src="https://api.iconify.design/lucide/network.svg?color=%2314b8a6" width="22" height="22" align="absmiddle" alt="Routes" /> 4. Route Map & Custom Middleware

### 4.1 <img src="https://api.iconify.design/lucide/route.svg?color=%233b82f6" width="18" height="18" align="absmiddle" alt="Route Map" /> Complete Route Reference

| Method | URI | Route Name | Middleware | Controller Action | Description |
|:---:|---|---|---|---|---|
| `GET` | `/` | — | `web` | Closure (`welcome`) | Displays the catalog navigation panel and the "Add Film" form. |
| `GET` | `/filmout/oldFilms/{year?}` | `oldFilms` | `web`, `year` | `FilmController@listOldFilms` | Lists films released before `{year}` (defaults to `2000`). |
| `GET` | `/filmout/newFilms/{year?}` | `newFilms` | `web`, `year` | `FilmController@listNewFilms` | Lists films released in or after `{year}` (defaults to `2000`). |
| `GET` | `/filmout/filmsByYear/{year?}` | `filmsByYear` | `web`, `year` | `FilmController@listFilmsByYear` | Lists all films, or filters to an exact release year when `{year}` is provided. |
| `GET` | `/filmout/filmsByGenre/{genre?}` | `filmsByGenre` | `web`, `year` | `FilmController@listFilmsByGenre` | Lists all films, or filters case-insensitively by `{genre}`. |
| `GET` | `/filmout/sortFilms` | `sortFilms` | `web`, `year` | `FilmController@sortFilms` | Lists all films sorted by release year descending (newest first). |
| `GET` | `/filmout/countFilms` | `countFilms` | `web`, `year` | `FilmController@countFilms` | Renders the total count of films currently stored in the catalog. |
| `POST` | `/filmin/film` | `createFilm` | `web`, `url` | `FilmController@createFilm` | Checks for duplicate titles, appends the new film to `films.json`, and displays the updated catalog. |

### 4.2 <img src="https://api.iconify.design/lucide/shield-check.svg?color=%2310b981" width="18" height="18" align="absmiddle" alt="Middleware" /> Custom Middleware Pipeline

| Alias (`Kernel.php`) | Middleware Class | Applied Route Group | Validation Rule | Failure Behavior |
|---|---|---|---|---|
| `year` | [`App\Http\Middleware\ValidateYear`](app/Http/Middleware/ValidateYear.php) | `/filmout/*` | Checks that optional route parameter `{year}` is numeric when present. | Redirects safely back to `/`. |
| `url` | [`App\Http\Middleware\ValidateUrl`](app/Http/Middleware/ValidateUrl.php) | `/filmin/*` | Validates `img_url` via `FILTER_VALIDATE_URL` and enforces `http` or `https` scheme. | Redirects to `/` preserving form input (`withInput()`) and flashing a session error message. |

---

<a id="5-views-and-ui"></a>
## <img src="https://api.iconify.design/lucide/monitor-smartphone.svg?color=%23ec4899" width="22" height="22" align="absmiddle" alt="UI" /> 5. Blade Views & Responsive Bootstrap UI

All templates extend a unified cinema-themed master layout built with **Bootstrap 4.3.1** and modern CSS practices (custom properties, sticky table headers, keyboard focus outlines, ARIA attributes, and CSS `@container` queries for mobile table cards):

| View File | Extends | Purpose & UI Highlights |
|---|---|---|
| [`resources/views/layouts/master.blade.php`](resources/views/layouts/master.blade.php) | — | Base HTML shell with cinema navy/gold theme, responsive Bootstrap navbar (`aria-current="page"`), header banner, and footer. |
| [`resources/views/welcome.blade.php`](resources/views/welcome.blade.php) | `layouts.master` | Two-column dashboard combining quick catalog filter links and a CSRF-protected film creation form with flash error alerts. |
| [`resources/views/films/list.blade.php`](resources/views/films/list.blade.php) | `layouts.master` | Reusable catalog table with lazy-loaded movie posters, empty-state alert, and responsive card transformation on narrow screens. |
| [`resources/views/films/counter.blade.php`](resources/views/films/counter.blade.php) | `layouts.master` | Centered summary card displaying the total number of films in the catalog with navigation actions. |

---

<a id="6-repository-structure"></a>
## <img src="https://api.iconify.design/lucide/folder-tree.svg?color=%230ea5e9" width="22" height="22" align="absmiddle" alt="Structure" /> 6. Repository Structure

```text
MP0613_RA4RA5_Laravel/
├── app/
│   └── Http/
│       ├── Controllers/
│       │   └── FilmController.php              # Catalog queries, filtering, sorting, counting & creation
│       ├── Middleware/
│       │   ├── ValidateYear.php                # Route parameter guard for numeric {year}
│       │   └── ValidateUrl.php                 # Form payload guard for HTTP/HTTPS image URLs
│       └── Kernel.php                          # Registers 'year' and 'url' route middleware aliases
├── routes/
│   └── web.php                                 # Web routes grouped under /filmout and /filmin prefixes
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── master.blade.php                # Shared Bootstrap 4 layout, navigation & cinema theme
│       ├── films/
│       │   ├── list.blade.php                  # Reusable movie catalog table view
│       │   └── counter.blade.php               # Total movies counter view
│       └── welcome.blade.php                   # Home dashboard & Add Film form
├── storage/
│   └── app/
│       └── public/
│           └── films.json                      # JSON movie catalog datasource
├── public/
│   └── img/                                    # Header & footer brand assets
├── composer.json                               # PHP 8.1+ & Laravel 10 dependencies
└── README.md                                   # Project documentation
```

---

<a id="7-installation"></a>
## <img src="https://api.iconify.design/lucide/terminal.svg?color=%2322c55e" width="22" height="22" align="absmiddle" alt="Setup" /> 7. Step-by-Step Installation & Local Setup

### Prerequisites

- **PHP 8.1 or higher** (e.g., via XAMPP, Laragon, or a native PHP installation)
- **Composer**

### Local Setup

```bash
# 1. Clone the repository and enter the project directory
git clone https://github.com/Ignaciobrenas/MP0613_RA4RA5_Laravel.git
cd MP0613_RA4RA5_Laravel

# 2. Install PHP / Laravel dependencies
composer install

# 3. Create the local environment file and generate the application key
cp .env.example .env
php artisan key:generate

# 4. Launch the local Laravel development server
php artisan serve
```

Once running, open **`http://127.0.0.1:8000`** in your browser to explore the catalog and test all routes and middleware validations.

---

<a id="8-author-and-attribution"></a>
## <img src="https://api.iconify.design/lucide/graduation-cap.svg?color=%23f59e0b" width="22" height="22" align="absmiddle" alt="Academic Context" /> 8. Author & Academic Attribution

| Field | Details |
|---|---|
| **Author** | **Ignacio Breñas** — [@Ignaciobrenas](https://github.com/Ignaciobrenas) |
| **Institution** | **STUCOM Pelai** (Barcelona, Spain) |
| **Program** | CFGS in Web Application Development (**DAW 2**, 2nd Year) |
| **Module** | **MP0613** — Server-Side Web Development (**RA4 / RA5**) |
| **Base Repository** | Built from the official Stucom starter project [`Stucom-Pelai/MP0613_RA4RA5_Laravel`](https://github.com/Stucom-Pelai/MP0613_RA4RA5_Laravel) |
