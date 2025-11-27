Phone Number Generator & Lookup API

This project provides a system to:

Generate phone numbers for multiple prefixes and store their SHA-256 hashes in a database.

Provide a secure API endpoint to look up the original phone number by its hash.

Use multiple API keys for secure access.

🗂️ File Structure
/yourproject/
 ├─ generate.php      # Generates phone numbers, stores hashed values, resumes from last pointer
 ├─ lookup.php        # GET API endpoint to retrieve phone numbers by hash
 ├─ db.php            # Database connection configuration
 └─ database.txt      # Optional: previously used to store DB credentials (not needed if using db.php)

⚡ Features
1. Phone Number Generator (generate.php)

Generates numbers for predefined prefixes:
110, 111, 112, … 799

Stores phone number and SHA-256 hash in MySQL database.

Uses a pointer file to resume generation if interrupted.

Can run for long periods (set_time_limit(0) in CLI recommended).

2. Lookup API (lookup.php)

GET API endpoint:

lookup.php?hash=<sha256_hash>&key=<api_key>


Returns original phone number if hash exists.

Supports multiple API keys for access control.

Returns proper HTTP codes for errors:

401 – Missing API key

403 – Invalid API key

404 – Hash not found

3. Database Connection (db.php)

Hosts MySQL database credentials:

$host = "localhost";
$user = "root";
$pass = "";
$db   = "your_database";


Provides a $conn variable for use in scripts.

🛠️ Installation & Setup

Database Setup
Create table for storing phone numbers:

CREATE TABLE phone_numbers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone_number VARCHAR(20),
    hash VARCHAR(64),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


Place the files in your web server directory:

/var/www/html/yourproject/


Edit db.php
Update credentials for your MySQL server.

Run the generator (CLI recommended):

php generate.php


Resumes automatically from last pointer (last_position.txt).

Generates and hashes all phone numbers for all prefixes.

Use the API
Example:

https://yourdomain.com/yourproject/lookup.php?hash=<sha256_hash>&key=api_7e4c92f1b3ac4e79a28d54fae6db2a16

🔑 API Key Management

API keys are defined in lookup.php:

$VALID_API_KEYS = [
    "api_7e4c92f1b3ac4e79a28d54fae6db2a16",
    "api_92bd40dfe87942f3a54d6c62f96e07b9"
];


Add or remove keys as needed.

Keys should be kept secret.

⚙️ Notes

Prefer running generate.php in CLI to avoid web timeout.

lookup.php supports multiple keys and returns JSON.

You can enhance security with HTTPS, IP filtering, or logging.

📝 Optional Improvements

Logging API usage per key.

Rate-limiting per API key.

Store API keys in the database.

Encrypt phone numbers in resp