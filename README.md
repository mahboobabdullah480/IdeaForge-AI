# 🚀 IdeaForge AI

## 📌 Overview

IdeaForge AI is a smart web platform designed to help users generate innovative technology project ideas instantly.

The system creates unique project ideas across multiple domains such as:

* Artificial Intelligence (AI)
* Cyber Security
* Web Development
* Mobile Applications
* Networking
* Cloud Computing
* Data Science
* Information Technology

Users can generate ideas, save favorites, compare projects, analyze opportunities, and manage their idea portfolio through an intuitive dashboard.

---

## ✨ Features

### 👤 User System

* User Registration
* User Login
* Session Management
* Personal Profile

### 💡 Smart Idea Generator

* Dynamic Project Generation
* Millions of Possible Combinations
* Multiple Technology Domains
* Project Difficulty Estimation
* Budget Estimation
* Duration Estimation
* Success Rate Analysis

### ⭐ Favorites System

* Save Ideas
* Delete Ideas
* Search Ideas
* View Details

### 📚 History Tracking

* Automatic Idea History
* User-specific Records

### 🆚 Idea Comparison

* Compare Two Project Ideas
* Profitability Analysis
* Market Size Analysis
* Execution Difficulty Analysis
* Best Idea Recommendation

### 📊 Dashboard Analytics

* Total Saved Ideas
* Average Success Rate
* Average Profitability
* Market Analysis
* Interactive Charts

### 👑 Admin Panel

* User Management
* Promote Administrators
* Remove Administrators
* Delete Users
* Delete Saved Ideas
* Platform Statistics

### ⚙️ Site Settings

* Platform Name
* Logo Management
* Global Configuration

---

## 🛠️ Technologies Used

### Backend

* PHP
* MySQL

### Frontend

* HTML5
* CSS3
* Bootstrap 5
* JavaScript

### Database

* MySQL Database

---

## 🗄️ Database Tables

Main Tables:

* users
* favorites
* history
* ratings
* settings
* idea_fields
* idea_targets
* idea_models
* idea_features
* idea_keywords
* idea_levels
* idea_problems

---

## 🚀 Installation

1. Clone the repository.

2. Import the SQL database.

3. Configure database credentials:

```php
includes/db.php
```

4. Start Apache and MySQL.

5. Open:

http://localhost/project-folder

---

## 🔐 Default Admin

Set any user as administrator:

```sql
UPDATE users
SET is_admin = 1
WHERE id = 1;
```

---

## 📈 Project Statistics

The platform generates project ideas dynamically using multiple database tables.

Current idea generation capacity:

More than 182 Million Possible Project Ideas.

---

## 🎯 Future Improvements

* AI Integration (OpenAI / Gemini)
* Project Business Plans
* AI Logo Generator
* AI Project Reports
* Project Roadmaps
* Team Collaboration
* Public Project Marketplace

---

## 👨‍💻 Developer

Mahboob Abdullah

Information Technology Engineer

Built with ❤️ using PHP & MySQL.
