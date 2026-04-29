# Event Management Web Application

## Objective
This project is a fully functional web application demonstrating good coding practices, responsive design, and core web functionalities. It allows users to register, log in, manage their profiles, view events, and book events. Administrators can manage users and events.

## Technology Stack
*   **Frontend:** HTML, CSS, JavaScript
*   **Backend:** PHP
*   **Database:** MySQL (using `project.sql` for schema)

## Core Features
*   **User Management:** Registration, Login, Authentication, Profile Management (for both users and admins).
*   **Event Management:** CRUD operations for events (create, read, update, delete) by administrators.
*   **Booking Management:** Users can book events; administrators can view and manage bookings.
*   **Interactive Interface:** Responsive and user-friendly design with navigation menus.
*   **Security:** Implemented measures against common web vulnerabilities.
*   **Data Handling:** Input validation, error handling, and robust database integration.

## Setup Instructions

1.  **Prerequisites:**
    *   Web server with PHP support (e.g., Apache with XAMPP/WAMP)
    *   MySQL database server

2.  **Database Setup:**
    *   Create a MySQL database (e.g., `evm_db`).
    *   Import the `project.sql` file into your newly created database. This will set up the necessary tables and initial data.

3.  **Clone the Repository:**
    ```bash
    git clone <your-github-repo-url>
    cd EVM
    ```

4.  **Configure Database Connection:**
    *   Open `db.php` and update the database connection details (hostname, username, password, database name) to match your MySQL setup.

    ```php
    <?php
    // db.php example
    $servername = "localhost";
    $username = "root"; // Your MySQL username
    $password = "";     // Your MySQL password
    $dbname = "evm_db"; // Your database name

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    ?>
    ```

5.  **Place Project Files:**
    *   Place the entire `EVM` project folder into your web server's document root (e.g., `htdocs` for Apache).

## How to Run the Application

1.  Start your web server (Apache) and MySQL database server.
2.  Open your web browser and navigate to `http://localhost/EVM/` (or the appropriate URL if you placed it elsewhere).
3.  You can register a new user or log in with existing credentials. The `project.sql` might contain initial admin credentials (check the SQL file for details).

## Important Notes
*   Ensure proper error reporting is configured during development and disabled in production.
*   Regularly back up your database.
*   For production deployment, always use HTTPS and strong password policies.
