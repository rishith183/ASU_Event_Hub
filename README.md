

````markdown
# ASU Event Hub - Group 14

**ASU Event Hub** is a unified event aggregation and visualization system designed for Arizona State University. It serves as a central platform where students can discover and register for events across different campuses and departments, while administrators can propose and manage event listings.

This project was developed as part of **CSE 412: Database Management** (Fall 2025).

## 🚀 Features

* **Public Event Feed:** Browse approved events with details on time, location, and department.
* **Role-Based Access:** Toggle between **Student** and **Admin** views instantly.
* **Admin Dashboard:**
    * **Create (INSERT):** Propose new events to the database.
    * **Approve (UPDATE):** Review and approve pending event proposals.
    * **Delete:** Remove events from the system.
* **Student Portal:**
    * **Register (TRANSACTION):** Sign up for events (checks capacity).
    * **My Schedule:** View personal registrations.
    * **Cancel:** Remove registrations from the schedule.
* **Database Integration:** Fully connected to a **PostgreSQL** backend with cascading deletes and referential integrity.

## 🛠️ Technology Stack

* **Frontend:** HTML5, CSS3, Bootstrap 5 (Responsive Design)
* **Backend:** PHP 8.0+
* **Database:** PostgreSQL 15+
* **Server:** Apache (via XAMPP/MAMP)

---

## ⚙️ Setup Instructions

Follow these steps to run the application locally.

### 1. Prerequisites
Ensure you have the following installed:
* **XAMPP** (Windows) or **MAMP** (Mac) with PHP and Apache enabled.
* **PostgreSQL** (and pgAdmin 4 for management).
* **Git** (optional, for cloning).

### 2. Clone the Repository
Navigate to your local server directory (e.g., `C:\xampp\htdocs\` or `/Applications/XAMPP/xamppfiles/htdocs/`) and clone this repository:

```bash
git clone [https://github.com/rishith183/ASU_Event_Hub.git](https://github.com/rishith183/ASU_Event_Hub.git)
cd ASU_Event_Hub
````

### 3\. Database Setup

1.  Open **pgAdmin 4**.
2.  Create a new database named `asu_event_hub`.
3.  Open the **Query Tool** for this new database.
4.  Open the `schema.sql` file provided in this repository.
5.  Copy the contents of `schema.sql` and run it in the Query Tool. This will:
      * Create all necessary tables (`User`, `Event`, `Department`, `Location`, `Registration`).
      * Insert sample dummy data for testing.

### 4\. Configure Connection

1.  Open the `db.php` file in a text editor (VS Code, Notepad, etc.).
2.  Update the `$user` and `$pass` variables with your local PostgreSQL credentials:

<!-- end list -->

```php
$host = "127.0.0.1";
$db = "asu_event_hub";
$user = "postgres";  // Change to your postgres username
$pass = "your_password"; // Change to your postgres password
```

*Note: If you are on Mac and face connection issues, ensure `$host` is set to `127.0.0.1` instead of `localhost`.*

### 5\. Enable PostgreSQL Driver

If using XAMPP, ensure the PostgreSQL driver is enabled in your `php.ini` file:

1.  Locate `php.ini`.
2.  Uncomment (remove the `;`) from these lines:
    ```ini
    extension=pgsql
    extension=pdo_pgsql
    ```
3.  Restart the Apache server.

### 6\. Run the Application

Open your web browser and navigate to:
`http://localhost/ASU_Event_Hub/`

-----

## 📸 Usage Guide

1.  **Home Page:** View the list of active events.
2.  **Admin Mode:** Click **"Login as Admin"** in the navbar.
      * Go to the dashboard to add a new event.
      * Approve the event to see it appear on the home page.
      * Use the red trash icon on event cards to delete them.
3.  **Student Mode:** Click **"Login as Student"** in the navbar.
      * Click "Register" on any event card.
      * View your "My Registrations" page.
      * Click "Cancel" to remove a registration.

```
```
