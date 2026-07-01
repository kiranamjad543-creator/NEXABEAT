# SOUND Group - Full-Stack Entertainment Platform

A premium full-stack entertainment streaming platform inspired by Spotify, Apple Music, and Netflix, featuring a modern, visually stunning neon cyberpunk user interface.

## 🚀 Features

- **Cyberpunk UI**: Dark backdrop with neon purple (`#8B5CF6`) & neon pink (`#EC4899`) gradients, glassmorphism cards, glowing buttons, and smooth CSS transitions.
- **Background Sound Waves**: Interactive canvas-based animated sound waves in the background across all pages.
- **Audio & Video Support**: HTML5 media players for song listings (MP3) and videos (MP4) with custom cyberpunk wrappers.
- **Flashing "NEW" Badges**: Automated visual badge triggers for recently added media content.
- **Search Engine**: Advanced filtering options including name, artist, album, language, genre, and year.
- **Secure Downloads**: Tracks file download counts, protects original file paths, and logs client IPs.
- **Ratings & Reviews**: 1-5 star user rating system (with AJAX average counters) and user reviews CRUD.
- **Favorites Page**: Dedicated user playlist/favorites dashboard.
- **Fully Featured Admin Dashboard**: Manage Categories (Artists, Albums, Genres, Languages, Years), media library files, users (block/activate status), site details, and testimonials/reviews.

---

## 🛠 Setup & Installation on XAMPP

1. **Move Codebase**:
   Copy the `MUSICS` directory into your XAMPP installation directory:
   `C:\xampp\htdocs\MUSICS`

2. **Configure Database**:
   - Start **Apache** and **MySQL** from your XAMPP Control Panel.
   - Open your browser and head to: `http://localhost/phpmyadmin/`
   - Create a new database named **`sound_group`**.
   - Select the database, click the **Import** tab, browse to `C:\xampp\htdocs\MUSICS\database\sound_group.sql`, and click **Import**.

3. **Verify Settings**:
   - Database credentials can be configured inside `includes/config.php`.
   - By default, it uses `root` with no password.

4. **Verify Directories & Files**:
   Make sure you have file uploading support configured. The folders `uploads/music`, `uploads/videos`, `uploads/thumbnails`, and `uploads/artists` will contain media uploads.

5. **Credentials**:
   - **Admin Access**:
     - URL: `http://localhost/MUSICS/admin/login.php`
     - Username: `admin`
     - Password: `admin123`
   - **Demo User Account**:
     - Username: `alexj`
     - Password: `password123`

---

## 📂 Project Structure Overview

```
MUSICS/
├── index.php                    # Public landing home page
├── music.php                    # Music catalog browser
├── videos.php                   # Videos library
├── albums.php / album-detail.php
├── artists.php / artist-detail.php
├── genres.php / genre-detail.php
├── languages.php / language-detail.php
├── years.php
├── latest.php                   # Latest releases list
├── favorites.php                # Private user playlist
├── profile.php                  # User settings profile
├── contact.php                  # Contact and feedback form
├── download.php                 # Safe download gateway
│
├── includes/
│   ├── config.php               # PDO database settings
│   ├── functions.php            # Security & helper methods
│   ├── header.php               # Front-end navigation headers
│   └── footer.php               # Front-end footer & script libraries
│
├── ajax/
│   ├── favorite.php             # Toggle favorites
│   ├── rating.php               # Submit ratings
│   ├── review.php               # Write reviews
│   └── search.php               # Live suggestions query
│
├── assets/
│   ├── css/style.css            # Cyberpunk core stylesheet
│   ├── css/admin.css            # Control panel styling
│   ├── js/main.js               # Canvas animations, AJAX
│   └── js/admin.js              # Admin UI handlers
│
└── admin/
    ├── index.php                # Stats & metrics dashboard
    ├── login.php                # Admin login portal
    ├── music.php / music-add.php / music-edit.php
    ├── videos.php / video-add.php / video-edit.php
    └── ...
```

---

## 🔒 Security Measures

- **SQL Injection Prevention**: All queries run through PDO prepared statements with parameter binding.
- **XSS Mitigation**: User inputs are sanitized using `htmlspecialchars()` before outputting on the page.
- **Password Protection**: Hashed passwords using secure `password_hash()` and verified with `password_verify()`.
- **Role-Based Routing**: Restricts administrative folders to verified sessions (`admin/includes/auth.php`).
