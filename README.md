🚀 BOS Mini Module – Project & Task Management (Laravel 12)

This is a mini-module built in Laravel 12 as part of a technical assessment.
It implements a small Project & Task Management module with:

Project Add and view(API)
Projects are assign to task
Authorization using Policies
Sending Emails to user when task is create

📦 Features Implemented

✅ Authentication

Login Api
Logout Api


✅ Project Management

Create project
Show single project with tasks (eager loaded)

✅ Task Management
Add tasks to a project

Assign user to task
Load assigned user in API

✅ Policies / Authorization

Only project owners can:
View a project
Add tasks to their project

✅ Queued Email Notification
When a task is created, a queue job is dispatched
Job sends an email notification to the assigned user


🛠️ Tech Stack

Laravel 12
MySQL
Laravel Policies
Laravel Mail
Laravel Queue (database driver)
Mailtrap (SMTP)

📥 Installation Guide

1️⃣ Clone the Repository
git clone <your-repo-url>
cd bos-management

2️⃣ Install Dependencies
composer install
