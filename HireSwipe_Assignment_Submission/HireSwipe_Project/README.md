# HireSwipe — Phase 1 Web Application

A responsive PHP 8 + MySQL job-matching application based on the supplied HireSwipe Client Requirements.

## Technology
- PHP 8 (plain PHP)
- MySQL / MariaDB
- HTML, CSS and JavaScript
- XAMPP for local development

## Run locally with XAMPP
1. Install and open XAMPP. Start **Apache** and **MySQL**.
2. Copy this folder into `C:\xampp\htdocs\HireSwipe_Project`.
3. Open `http://localhost/phpmyadmin`.
4. Import `database.sql`. It creates `hireswipe_db`, tables and local demo records.
5. Check the database settings in `config/config.php`. Default XAMPP settings are host `localhost`, user `root`, blank password. Change these to match your local MySQL setup.
6. Open `http://localhost/HireSwipe_Project/`.

## Local demo accounts
Both accounts use the password `HireSwipe@123`.

| Role | Email | Password |
|---|---|---|
| Employer | `employer.demo@hireswipe.local` | `HireSwipe@123` |
| Job Seeker | `jobseeker.demo@hireswipe.local` | `HireSwipe@123` |

These are sample local credentials only. Do not reuse them on a public deployment.

## Suggested demo journey
1. Sign in as the demo employer and inspect the company dashboard and sample jobs.
2. Open Search and invite the demo candidate.
3. Sign out and sign in as the demo job seeker.
4. Open Apply → Invited and accept or decline the invitation.
5. Open Interviews and test the external meeting link if an interview has been created.
6. Create fresh accounts to demonstrate registration, role selection and profile setup.

## Included modules
- Registration, sign-in and sign-out with password hashing
- Employer and job-seeker profile setup
- Job posting, editing and soft deletion
- Job browsing, interest, reject and apply actions
- Candidate search and employer invitations
- Invitation accept/decline
- Interview list with external meeting links
- In-app notifications and master notification setting
- Profile editing, role switching and plan selection (no payment gateway)
- Responsive CSS layout

## Known gaps — must be addressed before claiming full acceptance
This codebase is a working starter implementation, not yet verified against every acceptance scenario in the client document. In particular:
- Employer and job-seeker setup are forms, not the required one-question-per-screen wizards.
- Map selection is not integrated; address and optional coordinate fields are present.
- Employer Home does not yet provide one-candidate-at-a-time Accept/Reject matching and a full Applied/Invited search experience.
- Job seeker keyword search, complete ticket attachment workflow, image cropping, and full per-category notification switches need completion.
- Mutual-interest interview creation and full notification triggers need end-to-end testing.
- Google OAuth and OTP are Should-priority integrations and are not configured.
- Actual screenshots and a recorded two-journey demo must be captured after running the application locally.

## Before submission
- Run through the acceptance checklist in `SUBMISSION_CHECKLIST.md`.
- Capture real screenshots from your local running app and add them to `docs/screenshots/`.
- Complete the user guide using those screenshots.
- Record a short demo of the employer and job-seeker journeys.
- Push the source to your GitHub repository and include the repository URL in your submission.
