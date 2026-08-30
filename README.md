# Ghost Note 👻

<div align="center">

  <img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=1,11,20,30&height=200&section=header&text=Ghost%20Note%20%F0%9F%91%BB&fontSize=50&fontColor=ffffff&animation=fadeIn" alt="Ghost Note Banner" width="100%" />

  <p align="center">
    <strong>Drop a secret. Nobody knows it's you.</strong>
  </p>

  <p align="center">
    An anonymous, glassmorphic secret-sharing wall built with modern <strong>PHP</strong>, <strong>MySQL</strong>, <strong>Vanilla JS</strong>, and <strong>CSS3</strong>.
  </p>

  <p align="center">
    <a href="#features"><img src="https://img.shields.io/badge/UI-Glassmorphism-9d4db6?style=for-the-badge&logo=css3&logoColor=white" alt="Glassmorphism UI" /></a>
    <a href="#tech-stack"><img src="https://img.shields.io/badge/PHP-7.4%2B%20%2F%208.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" /></a>
    <a href="#tech-stack"><img src="https://img.shields.io/badge/MySQL-5.7%2B%20%2F%208.x-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL" /></a>
    <a href="#tech-stack"><img src="https://img.shields.io/badge/Frontend-Vanilla%20JS%20%2B%20CSS-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="Vanilla JS" /></a>
    <a href="#license"><img src="https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge" alt="License: MIT" /></a>
    <a href="#contributing"><img src="https://img.shields.io/badge/PRs-Welcome-brightgreen.svg?style=for-the-badge" alt="PRs Welcome" /></a>
  </p>

</div>

---

## 🌟 Highlights

**Ghost Note** is a minimalist, privacy-first web application where users can share untold secrets, confessions, or thoughts anonymously. Notes are displayed in a lively masonry-style interactive wall where readers can leave love reactions in real time without refreshing the page.

---

## ✨ Features

- 🎭 **100% Anonymous Sharing**: No logins, no tracking, no profiles—just pure expression.
- 💎 **Modern Glassmorphism UI**: Frosted-glass note cards with multi-hue pastel tints (`glass-blue`, `glass-pink`, `glass-green`, `glass-purple`) utilizing `backdrop-filter: blur()`.
- 🎲 **Playful Organic Layout**: Every note receives a subtle, randomized tilt on render that snaps upright with smooth depth scaling on hover.
- 🌌 **Aurora Floating Input**: A sleek floating action bar (FAB) illuminated with a multi-color animated aurora gradient glow.
- ❤️ **Asynchronous Likes**: Instant heart reaction counter powered by JavaScript `Fetch API` and backend PDO updates without reloading the page.
- 🛡️ **Built with Security in Mind**:
  - Parameterized database queries via **PHP PDO** to prevent SQL injection.
  - Sanitized message output using `htmlspecialchars()` to protect against Cross-Site Scripting (XSS).
- 📱 **Fully Responsive**: Adapts seamlessly to mobile phones, tablets, and desktop screens.

---

## 📸 Visual Showcase & UI Details

| Feature | Design Detail |
| :--- | :--- |
| **Theme** | Deep dark canvas with colorful radial mesh gradients (`#121212`) |
| **Typography** | Google Fonts ([Patrick Hand](https://fonts.google.com/specimen/Patrick+Hand)) for a handwritten, authentic sticky-note feel |
| **Note Cards** | Translucent frosted glass effect (`backdrop-filter: blur(10px)`) with subtle borders |
| **Micro-interactions** | Springy bounce animations on button press & active heart glow effects |

---

## 🛠️ Tech Stack

- **Backend**: [PHP](https://www.php.net/) (PDO Extension)
- **Database**: [MySQL](https://www.mysql.com/) / [MariaDB](https://mariadb.org/)
- **Frontend**: HTML5, CSS3 (Modern Flexbox, Keyframes, Custom Scrollbars), Vanilla JavaScript (ES6+ Fetch API)
- **Fonts**: [Google Fonts: Patrick Hand](https://fonts.google.com/specimen/Patrick+Hand)
- **Environment**: Compatible with [XAMPP](https://www.apachefriends.org/), [WampServer](https://www.wampserver.com/), [MAMP](https://www.mamp.info/), [Docker](https://www.docker.com/), or native PHP CLI server.

---

## 📁 Project Structure

```text
GHOST_NOTE/
├── .gitattributes      # Git line-ending normalization configuration
├── .gitignore          # Files and directories ignored by Git
├── db.php              # Database connection handler (PDO)
├── index.php           # Main landing page & interactive secret wall
├── like_note.php       # Async JSON API endpoint for handling likes
├── save_note.php       # Form submission handler for publishing secrets
├── schema.sql          # Database table schema and sample data
├── style.css           # Complete glassmorphic styling, animations, and layouts
└── README.md           # Project documentation and setup guide
```

---

## 🚀 Getting Started

Follow these steps to set up and run Ghost Note on your local machine.

### 1. Prerequisites

Make sure you have the following installed:
- [PHP](https://www.php.net/downloads) (v7.4 or higher recommended, including PHP 8.x)
- [MySQL](https://dev.mysql.com/downloads/) or [XAMPP](https://www.apachefriends.org/) (Apache + MySQL)
- [Git](https://git-scm.com/)

---

### 2. Clone the Repository

```bash
git clone https://github.com/your-username/ghost-note.git
cd ghost-note
```

> If using **XAMPP**, move or clone the folder into your `htdocs` directory (e.g., `C:/xampp/htdocs/ghost-note`).

---

### 3. Set Up the Database

You can import the schema via **phpMyAdmin** or your **MySQL CLI**:

#### Option A: Using MySQL CLI
```bash
mysql -u root -p < schema.sql
```

#### Option B: Using phpMyAdmin
1. Open [http://localhost/phpmyadmin](http://localhost/phpmyadmin).
2. Create a new database named `ghost_note`.
3. Click on the **Import** tab.
4. Choose the `schema.sql` file from the project directory and click **Go**.

#### Database Table Definition

```sql
CREATE DATABASE IF NOT EXISTS `ghost_note` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ghost_note`;

CREATE TABLE IF NOT EXISTS `notes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `message` TEXT NOT NULL,
    `color` VARCHAR(50) NOT NULL DEFAULT 'glass-blue',
    `likes` INT NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

### 4. Configure Database Credentials

Check [`db.php`](db.php) and update your database credentials if they differ from the default local environment:

```php
<?php
$host = 'localhost';
$db   = 'ghost_note';
$user = 'root'; // Your database username
$pass = '';     // Your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
```

---

### 5. Run the Application

#### Option A: Using Built-in PHP Server
```bash
php -S localhost:8000
```
Then visit [`http://localhost:8000`](http://localhost:8000) in your browser.

#### Option B: Using XAMPP / WAMP
1. Start the **Apache** and **MySQL** modules from the XAMPP Control Panel.
2. Navigate to [`http://localhost/ghost-note`](http://localhost/ghost-note) (or your configured folder name).

---

## ⚡ How It Works

```mermaid
sequenceDiagram
    autonumber
    actor User as 👤 User
    participant Frontend as 🌐 index.php (UI)
    participant SaveHandler as 📝 save_note.php
    participant LikeHandler as ❤️ like_note.php
    participant DB as 🗄️ MySQL Database

    %% Posting a note
    rect rgb(25, 25, 40)
    Note over User,DB: Posting a Secret
    User->>Frontend: Types secret & clicks "POST"
    Frontend->>SaveHandler: POST /save_note.php (message)
    SaveHandler->>SaveHandler: Sanitize text & pick random glass color
    SaveHandler->>DB: INSERT INTO notes (message, color)
    SaveHandler-->>Frontend: Redirect to index.php
    Frontend-->>User: Renders wall with new glass card
    end

    %% Liking a note
    rect rgb(35, 25, 35)
    Note over User,DB: Asynchronous Like Reaction
    User->>Frontend: Clicks Heart Button ❤️
    Frontend->>LikeHandler: fetch('like_note.php', { id: noteId })
    LikeHandler->>DB: UPDATE notes SET likes = likes + 1
    DB-->>LikeHandler: Return updated like count
    LikeHandler-->>Frontend: Returns new count (JSON/Text)
    Frontend->>Frontend: Update count badge & trigger glow animation
    end
```

---

## 🗺️ Roadmap & Future Enhancements

- [ ] 🏷️ Category/Mood tagging (e.g., *Confession*, *Dream*, *Secret*, *Gratitude*)
- [ ] 🔍 Search and filter notes by popularity or recent date
- [ ] 💬 Anonymous threaded replies / comments on notes
- [ ] 🎭 Emoji reaction picker (😂, 😢, 🔥, 👏, 👻)
- [ ] ⏳ Self-destructing notes with countdown timers
- [ ] 🌙 Custom theme picker

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/AmazingFeature`)
3. Commit your Changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the Branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

<div align="center">
  <sub>Crafted with ❤️ and a touch of mysterious magic 👻</sub>
</div>
