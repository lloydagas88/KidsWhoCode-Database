# KidsWhoCode Database System

A PHP and MySQL administration system created as a continuation of the KidsWhoCode website. The public website introduces the organisation and its learning resources; this database project manages the people, sessions and donations behind it.

## Project overview

The system brings several related areas of administration into one dashboard:

![KidsWhoCode admin dashboard](images/dashboard.webp)

- customers attending coding sessions
- volunteers supporting sessions
- schools hosting activities
- supporters and donations
- session capacity and attendance
- operational reports

The individual operations were manageable, but implementing consistent create, read, update and delete functionality across many related records created a substantial amount of work. Completing the project demonstrated how smaller components can come together to form a useful database-backed system.

## Technologies

- PHP 8
- MySQL or MariaDB
- PDO prepared statements
- HTML and CSS

## Features

- Dashboard totals for customers, volunteers, sessions and donations
- CRUD management for customers, volunteers, supporters, schools, sessions and donations
- Customer registration and volunteer assignment for sessions
- Attendance tracking
- Session-capacity, volunteer, donation and session reports
- Relational tables with foreign-key constraints
- Cascading updates and deletes where appropriate

## Local setup

1. Install a local PHP and MySQL environment such as XAMPP.
2. Place the project folder inside the server's web directory, such as `htdocs`.
3. Start Apache and MySQL.
4. Create a database named `kidswhocode`.
5. Import `database/kidswhocode.sql` using phpMyAdmin or the MySQL command line.
6. Open the project through the local server, for example `http://localhost/KidsWhoCode/`.

The default local connection uses:

- host: `localhost`
- database: `kidswhocode`
- user: `root`
- password: empty

These values can be overridden with the `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS` environment variables. Do not commit real production credentials.

## Sample data

All names and contact details in the SQL export are fictional demonstration data. Phone numbers use the UK `07700 900xxx` range intended for fictional examples.

## Project scope

This is an educational, locally hosted administration project. It does not currently include user authentication or CSRF protection and should not be deployed as a public production administration system without those controls being added.

## Related project

This system continues the work started in the [KidsWhoCode website](https://github.com/lloydagas88/KidsWhoCode), which is also available as a [live GitHub Pages site](https://lloydagas88.github.io/KidsWhoCode/).

## Author

Created by [Lloyd Agas](https://github.com/lloydagas88) as part of Access to HE Computing.
