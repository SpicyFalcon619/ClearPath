<h1 align="center">ClearPath</h1>

<p align="center">
  <b>University clearance without the walk from office to office.</b><br>
  Students apply once, every department signs off online, and the certificate unlocks by itself.
</p>

<p align="center">
  <img alt="PHP 8" src="https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white">
  <img alt="MySQL or MariaDB" src="https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white">
  <img alt="Vanilla JavaScript" src="https://img.shields.io/badge/JavaScript-vanilla-F7DF1E?logo=javascript&logoColor=black">
  <img alt="No framework" src="https://img.shields.io/badge/framework-none-ea580c">
</p>

<p align="center">
  <a href="#run-it-locally"><b>Run it locally</b></a> ·
  <a href="#how-a-clearance-moves">How it works</a> ·
  <a href="Demo-Clearance-Certificate.pdf">Sample certificate (PDF)</a>
</p>

![A student's dashboard: four of six departments have approved, and Finance is waiting for a fee](docs/student.jpg)

---

## Contents

- [Why](#why)
- [Who uses it](#who-uses-it)
- [How a clearance moves](#how-a-clearance-moves)
- [A look inside](#a-look-inside)
- [Run it locally](#run-it-locally)
- [Database](#database)
- [Project structure](#project-structure)
- [Security](#security)
- [Limits](#limits)
- [Author](#author)

---

## Why

Before graduating or leaving, a student needs a signature from the library, the hostel, finance and several other offices. On paper that means one form, carried by hand.

| On paper | In ClearPath |
|---|---|
| Visit each office to learn where the form stands | One page shows every department's decision |
| Find out about a fine at the counter | Dues are listed with their amount and due date |
| Come back later with a missing document | Ask and answer in a chat inside the application |
| Nobody sees which office is slow | The registrar sees where requests pile up |
| Collect the certificate in person | A PDF unlocks when the last department approves |

## Who uses it

| Role | What they do |
|---|---|
| **Student** | Applies, uploads documents (PDF, JPG or PNG, up to 5 MB each), follows each decision, chats with reviewers, downloads the certificate |
| **Department admin** | Works through one department's queue, records dues, messages students, approves or denies one application or many at once |
| **Master admin** | Manages departments and roles, sees the bottlenecks, and can override a decision |

The six starting departments are Library, Hostel, Finance, Examination, Sports and Lab. The master admin can add more.

## How a clearance moves

```mermaid
flowchart LR
    A[Student applies] --> B[One request per department]
    B --> C{Department reviews}
    C -->|dues or questions| D[Dues list and chat]
    D --> C
    C -->|denied| E[Action required]
    E --> C
    C -->|approved| F{All approved?}
    F -->|not yet| B
    F -->|yes| G[PDF certificate]
```

A department cannot approve while a due is outstanding: it has to be cleared or waived first. Adding a new due to an approved application sends that department back to pending.

## A look inside

**The review window.** Documents, dues and the conversation with the student are in one place.

![A finance officer's review window with a document, a fee of BDT 1,500 and a message to the student](docs/review.jpg)

**The registrar's overview.** Totals, and the departments with the most waiting requests.

![The overview page with totals and a list of departments by pending requests](docs/overview.jpg)

| The conversation, from the student's side | All six approved |
|---|---|
| ![The Finance window with its due and two chat messages](docs/messages.jpg) | ![A completed clearance with the download button](docs/completed.jpg) |

<p align="center"><img src="docs/certificate.jpg" alt="The clearance certificate" width="640"></p>

People and data in these pictures are made up.

## Run it locally

You need PHP 8 and MySQL or MariaDB. [XAMPP](https://www.apachefriends.org/) has both.

1. Start **Apache** and **MySQL**.
2. Put this folder in `htdocs` with the name `clearpath`. The links inside the app expect that name.
3. In phpMyAdmin, create a database named `clearpath_db` and import [`database.sql`](database.sql).
4. Check [`config.php`](config.php). It is set for XAMPP: user `root`, empty password.
5. Open `http://localhost/clearpath/` and register. **New accounts are always students.**
6. To see the other sides, open the `users` table in phpMyAdmin and set an account's `role` to `master_admin`, or to `dept_admin` together with a `department_id`.

There are no built-in accounts and no default passwords.

## Database

Nine tables. One application has one `department_status` row per department, and the chat hangs on that row.

```mermaid
erDiagram
    users ||--o{ applications : submits
    departments ||--o{ department_status : decides
    applications ||--|{ department_status : "has one per department"
    department_status ||--o{ messages : "is discussed in"
    applications ||--o{ clearance_items : "has dues"
    applications ||--o{ documents : "has files"
    applications ||--o{ audit_log : "is recorded in"
    users ||--o{ notifications : receives
```

## Project structure

```text
auth/       sign-up, login, logout
student/    application form, progress, certificate
dept/       department queue, bulk actions, review window
admin/      overview, departments, users, one student's details
api/        marks notifications and updates as read
includes/   database connection, access checks, header, footer, FPDF
assets/     the stylesheet
uploads/    students' documents (never committed)
docs/       the pictures on this page
```

Queries go through PDO. There is no build step: the only outside script is the Lucide icon set, loaded from a CDN.

## Security

- **Access:** every page checks the role on the server. A student can open only their own applications and conversations.
- **Uploads:** the type is read from the file's content, files get random names and a fixed extension, and `uploads/.htaccess` refuses to run scripts.
- **Passwords:** stored with `password_hash`, checked with `password_verify`.
- **Sessions:** cookies are `HttpOnly` and `SameSite=Lax`, the session ID changes at login, and a POST from another website is refused.
- **Record:** department and admin decisions are written to an audit log.

## Limits

This is a database-course project, not a system in use at a university.

- Login attempts are not limited.
- There is no email, so no password reset.
- Dues are recorded, not paid: there is no payment service.
- `uploads/.htaccess` protects the folder on Apache only. Another server needs the same rule.

## Author

**Ahmad Maruf Hossain** ([@SpicyFalcon619](https://github.com/SpicyFalcon619)), United International University.

PDF certificates use [FPDF](http://www.fpdf.org/). Icons are from [Lucide](https://lucide.dev/).
