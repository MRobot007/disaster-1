# RescueRoute AI — Emergency Response Platform

RescueRoute AI is a tactile, civic-tech emergency response platform designed for high-stakes coordination during disasters.

## Tech Stack
- **Backend:** PHP 8.x + MySQL (or SQLite for local development)
- **Frontend:** Vanilla HTML/CSS/JS (Constrained Clay Design System)
- **Design:** Inter typography, tactile surfaces, accessibility-first.

## Setup Instructions

1. **XAMPP Environment:**
   - Clone this repository into `C:\xampp\htdocs\disaster`.
   - Ensure PHP and MySQL are running in XAMPP.

2. **Database Configuration:**
   - Edit `includes/config.php` to set `DB_TYPE` to `mysql` or `sqlite`.
   - If using MySQL, create a database named `disaster_db`.
   - The tables will be automatically migrated on the first request via `includes/db.php`.

3. **Portals:**
   - **Citizen:** `/user/report.php`
   - **Admin:** `/admin/index.php` (Default: `admin01` / `admin123`)
   - **Evacuator:** `/evacuator/index.php` (Default: `Team Alpha` / `team123`)

## Key Features
- **Idempotent Reporting:** Prevents duplicate emergency submissions.
- **Voice-to-Text:** Live transcription for fast reporting.
- **Direct Camera:** Native camera capture for situational awareness.
- **Auto-Assignment:** Intelligent dispatch algorithm with DB transaction locking.
- **Audit Logs:** Full traceability for critical actions.

## Design System: Constrained Clay
The UI follows a "Constrained Clay" aesthetic:
- **BG:** `#FAFAF8`
- **Primary:** `#9B1C1C` (Emergency Red)
- **Radius:** 12px surfaces, 10px buttons, 8px chips.
- **Shadows:** Soft outer drop + subtle inner emboss for tactile depth.

## Health Check
Monitor system status at `/api/health.php`.
