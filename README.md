# 📩 Laravel 12 Contact Form Application

A simple **Laravel 12 web application** with a contact form, image upload (with renaming), cookie handling, session flash messages, and logging.  
All submitted messages can be viewed in a **list table** and individual detail view.

---

## 🎥 Tasks Presentation Video
> ![Tasks Presentation Video]
> (https://youtu.be/gSzxPpGyarE)

---

## 📸 Screenshots
### User Input Form
> ![User Input Form](public/screenshots/user_input.png)

### Message Detail
> ![Message Detail](public/screenshots/message_detail.png)

### Messages List
> ![Messages List](public/screenshots/all_messages.png)
    
    ---

## 🚀 Features
- A provided bootstrap template converted into Laravel Blade layout 
- Contact form with:
  - Name
  - Email (unique)
  - Phone (unique)
  - Message
  - Image upload (renamed before storing)
- Uploaded images saved to `storage/app/public/uploaded`
- Image accessible via `/storage/uploaded/`
- Cookie set on successful upload (`file_upload=true`)
- All data logged in `storage/logs/laravel.log`
- Success message shown using **session flash**
- Submitted data displayed on a detail page
- Messages list page with a table of all submissions

---

## 🛠️ Installation

    1. Clone the repository:

    ```bash
    git clone https://github.com/your-username/laravel-contact-app.git
    cd laravel-contact-app

    2. Copy .env file and set up database name to project

    3. Run migrations
        php artisan migrate

    4. Create storage symlink for uploaded images:
        php artisan storage:link

    5. Start the development server:
        php artisan serve
        Visit: http://localhost:8000/

---

## 📂 Project Structure
    ```bash
    resources/views/layout/
    │── layout.blade.php   # Master layout

    resources/views/partials/
    │── footer.blade.php   # footer section
    │── js.blade.php  # bootstrap core JS and core theme JS
    │── nav.blade.php # nav ber section

    resources/views/portfolio/
    │── index.blade.php   # template landing page/view
    │── resume.blade.php    # template resume page/view
    │── projects.blade.php # template projects page/view
    │── contact.blade.php # template contact page/view
    │── userinput.blade.php   # Contact form page/view for user input
    │── message_display.blade.php    # Single message page/view
    │── messages_list_display.blade.php # All messages list page/view

    database/migrations/
    │── 2025_08_29_070450_create_messages_table.php

    app/Models/
    │── Message.php

    app/Http/Controllers/
    │── PortfolioController.php
    │── MessageController.php

---

## 🔑 Routes
    ```bash
    GET / → Display landing page of the given template
    GET /resume → Display resume page of the given template
    GET /projects → Display projects page of the given template
    GET /contact → Display contact page of the given template
    GET /user-input-form → Display contact form page for user input
    POST /user-input-form → Pass requested data from submission page to DB
    GET /message/{id} → Display single message details
    GET /messages → Display all messages in a table

---
