# 🏠 PGLife — PG Accommodation Finder

PGLife is a full-stack web application that helps students and working professionals find Paying Guest (PG) accommodations in different cities. Users can browse available PGs, view detailed property information, and manage their profile through a personal dashboard.

🔗 **Live Demo:** [http://pglife-anshu.howto.rocks/](http://pglife-anshu.howto.rocks/)

## ✨ Features

- 🔍 Browse and search PG listings by city
- 🏘️ Detailed property pages with photos, amenities, and pricing
- 👤 User registration and login (modal-based, no page reload)
- 📊 Personal user dashboard
- ⭐ Interactive ratings and property details
- 📱 Responsive design that works on mobile and desktop

## 🛠️ Tech Stack

| Layer     | Technology                  |
|-----------|-----------------------------|
| Frontend  | HTML, CSS, Bootstrap, JavaScript, jQuery |
| Backend   | PHP                         |
| Database  | MySQL                       |
| Local Dev | XAMPP (Apache + MySQL)      |
| Hosting   | InfinityFree                |

## 📸 Screenshots

<!-- Add screenshots of your app here. Example:
![Homepage](screenshots/homepage.png)
![Property Listings](screenshots/listings.png)
-->

*Screenshots coming soon.*

## 📁 Project Structure

```
PGLife/
├── api/                  # Backend endpoints (login, signup, etc.)
├── css/                  # Stylesheets
├── img/                  # Images and media assets
├── includes/             # Reusable components (header, footer, DB connection, modals)
├── js/                   # JavaScript files
├── index.php             # Homepage
├── property_list.php     # PG listings page
├── property_detail.php   # Individual property page
├── dashboard.php         # User dashboard
└── logout.php            # Session logout
```

## 🚀 Run It Locally

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP + MySQL stack)
- A web browser

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR_USERNAME/PGLife.git
   ```
   Place the folder inside your XAMPP `htdocs` directory.

2. **Create the database**
   - Start Apache and MySQL from the XAMPP Control Panel
   - Open `localhost/phpmyadmin`
   - Create a new database (e.g. `pglife`)
   - Import the SQL file with the schema and sample data

3. **Configure the database connection**
   - Copy `includes/database_connect.example.php` and rename it to `includes/database_connect.php`
   - Fill in your local database credentials:
     ```php
     $con = mysqli_connect("localhost", "root", "", "pglife");
     ```

4. **Run the app**
   - Visit `http://localhost/PGLife` in your browser

## 🔐 Note on Configuration

The real `database_connect.php` is excluded from this repository via `.gitignore` to keep credentials private. Use the provided `database_connect.example.php` as a template.

## 🧭 Roadmap / Planned Improvements

- [ ] Migrate password hashing from SHA-1 to `password_hash()` / `password_verify()`
- [ ] Convert SQL queries to prepared statements to prevent SQL injection
- [ ] Add search filters (price range, amenities, gender preference)
- [ ] Owner accounts for posting new PG listings

## 👤 Author

**Your Name**

- GitHub: [@YOUR_USERNAME](https://github.com/YOUR_USERNAME)
- LinkedIn: [Your LinkedIn](https://linkedin.com/in/your-profile)

---

⭐ If you found this project helpful or interesting, consider giving it a star!
