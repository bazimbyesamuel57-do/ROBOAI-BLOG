## Course
- Course: Project: Getting Started in Web Programming (DLBITPEWP01_E)
- Student: Bazimbye Samuel | ID: 10746591
- Tutor: Andrew Adjah Sai

## Project Phases
- Phase 1: Concept document
- phase 2:Development
- phase 3: Finalization

# PHASE 1:CONCEPTION PHASE
# ROBOAI-BLOG
A blog for robotics and AI trends, articles and research, built with PHP and MYSQL.
## Purpose
RoboAI is a tech blog focused on Robotics and Artificial Intelligence trends. 
It provides articles and insights on the fast-growing influence of AI and Robotics 
in everyday life — exploring both their positive and negative implications. 
The blog targets developers, computer scientists, students and researchers.

## Features

### Visitor
- View a list of posts on the homepage
- Search for posts using the search bar
- Filter and browse posts by category
- View full post content on the Post Detail page
- Like a post
- Leave a comment on a post
- View blog information on the About Us page
- View contact information on the Contact page

### Admin
- Log in with secure credentials
- Create, edit and delete posts
- Manage categories and tags
- View, flag and delete comments
- View blog stats from the dashboard
- Log out to end the admin session

## Tech Stack
| Backend | PHP |
| Database | MySQL |
| Frontend | Server-Side Rendering (PHP renders HTML) |
| Styling | Bootstrap + custom CSS |
| File Storage | Server File System (uploaded images) |
Used plain text as a design Choice.


## Security
- Single hard-coded admin account (no user registration)
- Admin password stored hashed in server-side config
- Admin panel accessible only after successful login
- All forms protected against SQL injection

## Data Model

### Admin
| admin_id | INT (PK) |
| username | VARCHAR |
| password | VARCHAR (hashed) |

### Post
| post_id | INT (PK) |
| admin_id | INT (FK → Admin) |
| category_id | INT (FK → Category) |
| title | VARCHAR |
| excerpt | TEXT |
| body | TEXT |
| author | VARCHAR |
| date | DATETIME |
| likes_count | INT |
| image_path | VARCHAR |
| status | ENUM('draft','published') |

### Comment
| comment_id | INT (PK) |
| post_id | INT (FK → Post) |
| body | TEXT |
| author_name | VARCHAR |
| date | DATETIME |
| is_flagged | TINYINT(1) |
| likes_count | INT |

### Category
| category_id | INT (PK) |
| name | VARCHAR |

### Tag
| tag_id | INT (PK) |
| tag_name | VARCHAR |

### POST_TAGS (Junction Table)

| post_id | INT (FK → Post) |
| tag_id | INT (FK → Tag) |

## Relationships
| Admin → Post | 1-to-many |
| Category → Post | 1-to-many |
| Post → Comment | 1-to-many |
| Post ↔ Tag | Many-to-many (via POST_TAGS) |

## README DURING DEVELOPMENT AND FINALIZATION(DEVELOPMENT PHASE(2))

## ROBOAI: ROBOTICS AND AI TECH BLOG

## TITLE AND OVERVIEW
ROBOAI is a tech blog that focuses on Robotics and AI trends and information. It provides articles and insights on the fast-growing influence of AI and Robotics in everyday life, exploring positive and negative implications. The blog targets the public, students, researchers, developers, computer scientists and software staff. It demonstrates a full-stack, content-driven web app.

## FEATURES 
## 1. Visitor features
- View home posts with the slide show and latest posts as cards
- View posts on the post detail page
- Search and filter on the post categories page.
- Contact the team on the contact us page
- Comment on a post and load more comments
- View the blog information on the about us page

## 2. Admin features
- Login to start a session and logout to end a session.
- Manage posts (filter, view, edit, add, delete)
- Add a new author and a new admin account (only a logged in admin can add a new admin). 
- Read visitor messages in the contact feed.
- View dates on which posts were made on the calendar.
- View latest published and draft posts on the dashboard.
- View visitor site either logged in or logged out.
- View both published and draft posts on the post detail page where drafts are only visible to an admin.

## TECH STACK
|TECH STACK LAYER |TECHNOLOGY  | NOTES |
|Backend | PHP 8.0.30 |• Use PHP version 8.0 or higher.|
|Database | MySQL/MariaDB via XAMPP |•Managed with phpMyAdmin. • MariaDB bundled with XAMPP.|
|Server	Apache via XAMPP | • Apache/XAMPP used as the local server. HTTPS with XAMPP’s self-signed certificate|
|File storage | File system  | • Images stored on the server file system |
|Frontend|Server rendering with PHP plus JavaScript | • The calendar and slideshow are built manually with JavaScript and PHP. • The post cards rendered by PHP from database queries. • Load comments with the Fetch API (AJAX)|
|Styling | Bootstrap plus custom CSS | • The website requires internet to load Bootstrap 5.0.2  from a CDN.|

Since this was my first web application, I preferred using plain PHP over a framework. I wanted to learn the fundamentals such as sessions, SQL, escaping and form handling first. This was simple to follow, with every step visible and easy to understand. This approach means repeated code between pages, no routing and security handled by hand. In addition, there was no need for a separate API for a content site. For example, the comment feature uses Fetch API, but everything else reloads the page. In the future, I plan to try a framework such as Laravel and to add local Bootstrap files for the pages.

## PROJECT STRUCTURE
ROBOAI/
├── home.php, post_categories.php, post_details.php
├── contact.php, about_us.html
├── script.php, load_comments.php   (comments with AJAX)
├── connect.php                     (database connection)
├── style.css
├── .htaccess                       (redirects HTTP to HTTPS)
├── README.md
├── roboai_db/
│   ├── backup_db.bat, restore_db.bat
│   ├── roboai_blog_db.sql             (first export)
│   └── roboai_db/
│       └── database.sql             (latest backup, import this one)
├── images/
│   ├── authors/                    (author photos)
│   └── ...                         (post images, logo)
└── admin/
    ├── admin_login.php, admin_logout.php, auth.php
    ├── admin_dashboard.php, admin_posts.php, admin_contactfeed.php
    ├── create.php, edit.php, delete.php
    ├── add_author.php, admin_register.php
    └── admin.css, nocache.js

## STEPS FOR SETTING THE PROJECT

1. Install XAMPP in C:\xampp.  If you do not have it, download from the official XAMPP website first.
2. Open the XAMPP Control Panel as administrator and start Apache and MySQL. Both should turn green to show they are running.
3. Open http://localhost/ to see the XAMPP dashboard. You should see the XAMPP welcome page, for example XAMPP for Windows 8.0.30.
4. Copy the ROBOAI folder into C:\xampp\htdocs\. The folder name must be ROBOAI .
5. Open connect.php and set $port to your MySQL port, the default is 3306, and this project is set to 3307.
6. Open http://localhost/phpmyadmin , click import tab, choose  roboai_db/roboai_db/database.sql and click Import.
7. Open http://localhost/ROBOAI/home.php to access the visitor’s pages. The .htaccess file redirects you to https://localhost/ROBOAI/home.php .
8. Your browser should warn that the certificate is not trusted, because XAMPP uses a self-signed certificate. This is expected on a local computer. Click Advanced and continue to localhost.
9. Open http://localhost/ROBOAI/admin/admin_login.php and log in with the demo admin account from demo section below. 

Open the site through XAMPP’s Apache. Tools such as Live Server do not pass query strings to PHP.

## The troubleshooting:
MySQL: If MySQL does not start because the port is in use, then change the port from the default 3306 to 3307 in XAMPP’s my.ini , and set the same port in connect.php . I used 3307 for this reason. If the port changes, backup_db.bat and restore_db.bat also use --port=3307 , so change it there too.
If Apache will not start because the port is in use, change Listen 80 to Listen 8080 in httpd.conf  and use http://localhost:8080/ROBOAI/home.php . I did not run into this myself, but it can happen.
If Apache does not start because port 443 is in use, HTTPS needs port 443. Another program, such as Skype or VMware, may use it. Close that program or change Listen 443 in httpd-ssl.conf and adjust the redirect in .htaccess to the same port.
If the site does not open over HTTPS, check that Apache is running. If you cannot use HTTPS, remove the redirect lines from .htaccess and use plain HTTP.

## DATABASE, ADDRESSES AND DEMO ADMIN
Database: roboai_blog_db . The connection is set in connect.php (host localhost, user root, empty password, port 3307).
Visitor site: http://localhost/ROBOAI/home.php .
Admin login: http://localhost/ROBOAI/admin/admin_login.php .
phpMyAdmin: http://localhost/phpmyadmin .
Images: the database stores image paths only. The picture files are in images/ and images/authors/ , so keep these folders when you copy the project.
Backup and restore ( Windows with XAMPP)
roboai_db/backup_db.bat: double-click to save the current database to roboai_db/roboai_db/database.sql
roboai_db/restore_db.bat: double-click to replace the current database with that file. This overwrites the current data.
Requirements: MySQL is running on port 3307 and XAMPP is installed in C:\xampp .

## Demo Admin
Email: demo.roboai@gmail.com
Password: roboai@123456
This account is for testing only.
Steps for adding a first post
Step 1. Log in as the demo admin.
Step 2. Click Create in the side bar on the dashboard, or open Manage posts and click the button Add a post.
Step 3. Fill in the title, excerpt and content, choose an author or click New author to add a new author where you can add their name, bio and image. Then choose or add a category and upload an image.
Step 4. To add a subheading inside the content, start a line with ## followed by a space. 
Step 5. Choose Published  to show the post on the visitor site side, or Draft to keep it hidden from visitors.
Step 6. Save. The post appears on the home page if it is published.

## SECURITY
Accounts: admin accounts are stored in the database. There are no visitor accounts, and only a logged-in admin can create a new admin account.
Passwords: hashed with password_hash() and checked with password_verify() .
Access Control: every admin page starts with the auth.php guard. Logout destroys the session.
Session cookie: It is set with the HttpOnly flag, the secure flag when HTTPS is used and SameSite=Lax . Logout deletes the cookie with the same settings.
HTTPS: Apache serves the site over HTTPS with XAMPP’s self-signed certificate, and .htaccess redirects HTTP to HTTPS.
Drafts: visible only to a logged-in admin. The comment form, comment saver and comment loader do not appear on drafts.
SQL: Prepared statements  are used in all pages that take user input.
Output: User text is escaped, with htmlspecialchars , and comments are inserted into the page with textContent  .

## CALLENGES AND SOLUTIONS

| Challenge	| Cause	|   Solution    |
| Images and links broke after moving pages into admin/ |  Relative paths resolved against the new folder	|Root-relative URLs for display (/ROBOAI/images/… ), ../ for disk paths and public links |
| Login accepted any password, and passwords were stored as plain text  | The first version never compared the password	| password_hash() when registering, password_verify() at login, prepared statements used. |
| Forms did nothing when submitted    |   The submit button had no name, so isset($_POST['submit']) was never true.	| Added name=“submit”. |
| The comment AJAX call returned a page instead of JSON	| The X-Requested-With header differed from what PHP checked    | Used the exact header X-Requested-With: XMLHttpRequest on both sides. |
| “Read more” repeated the same comments    |   The offset never changed	| The offset is the live number of comments on the page |
| Admin pages were still visible after logout, using the back button	| Some Logout links pointed to the login page, and Edge restored pages from its cache	| All links go to admin_logout.php , auth.php sends no-cache headers, and a script reloads cached pages through the nocache.js. |
| Admins could not see drafts, and a draft could be reached by guessing its ID.	| AND / OR precedence in the SQL and a wrong bound admin flag	| Parentheses, a numeric flag, and a published check in load_comments.php and script.php before the INSERT |
| The session cookie was not removed correctly on logout	| The cookie settings used an empty array key ($p['']) instead of ($p['secure'])	| Used $p['secure'] , and set the same cookie parameters before session_start() on every page that starts a session |
| The first database backup never changed	| A .sql file does not update by itself, the script wrote to another folder, and errors were invisible	| Used backup_db.bat and restore_db.bat with cd /d "%~dp0" , --databases and success or failure messages |

## KNOWN LIMITATIONS
1.	No password reset or password change for admin accounts. I plan to try it as a future improvement.
2.	No limit on login attempts.
3.	No tokens against forged form submissions (CSRF) in the forms.
4.	Self-signed certificate: the browser shows a warning on first visit. A real certificate would be needed for a public server.
5.	Roles: there is only one role, admin. There are no visitor accounts.
6.	Post body is stored and displayed as plain text by design choice. Line breaks are kept, HTML is escaped, and a line starting with ## becomes a subheading.
7.	Not built: Likes, tags, comment moderation and blog statistics from the original plan were not built because of time and lower priority.
8.	Internet needed: Bootstrap 5.0.2 is loaded from a CDN, so the pages need an internet connection to look correct.

