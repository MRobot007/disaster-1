# RescueRoute AI — Emergency Response Platform (PHP Edition)

RescueRoute AI is a production-grade civic-tech system designed for rapid emergency reporting and authority dispatch management.

## Tech Stack
- **Backend**: Native PHP 8+
- **Database**: SQLite (Production-ready for local/low-traffic civic nodes)
- **Frontend**: Vanilla HTML5, CSS3, JavaScript (Inter Typography)
- **Auth**: PHP Native Sessions with HTTP-only cookies

## Features
- **Public Reporting**: Citizens can sign up and report emergencies with location and voice transcription.
- **Dispatch Portal**: Secure admin dashboard for authority responders to track and update emergency statuses.
- **Microphone Integration**: Real-time voice transcription using the Web Speech API.
- **Location Awareness**: Automatic coordinate capture via the Geolocation API.
- **Multi-Level Security**: Password hashing, session protection, and prepared SQL statements.

## Setup Instructions

1. **Requirements**: PHP 8+ and SQLite extension enabled.
2. **Database Initialization**:
   The database is automatically initialized, but you can run the app directly. Default admin is `admin01` / `admin123`.
3. **Run Server**:
   Start the built-in PHP server in the project root:
   ```bash
   php -S localhost:8000
   ```

## Directory Structure
- `/user`: Citizen signup, login, and reporting pages.
- `/admin`: Authority dispatch portal.
- `/api`: Server-side JSON endpoints.
- `/includes`: Database connection and authentication logic.
- `/data`: Contains the SQLite database.
- `/uploads`: Stores user-submitted photos.

---
Built by Antigravity for Advanced Agentic Coding.
