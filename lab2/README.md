# Laboratory Work #2 — Symfony + MySQL Social Network Project

This project is an implementation of Laboratory Work #2.  
The goal was to build a Symfony application connected to MySQL, design a database with at least 10 tables, implement CRUD operations, add a service layer, validators, and fixtures.

---

## 1. Requirements

- PHP 8.2+
- Composer
- MySQL Server
- Symfony CLI (optional)

---

## 2. MySQL Configuration

Create database and user:

sql
CREATE DATABASE lab2_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lab2_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON lab2_db.* TO 'lab2_user'@'localhost';
FLUSH PRIVILEGES;
Configure .env:

ini

DATABASE_URL="mysql://lab2_user:your_password@127.0.0.1:3306/lab2_db"
## 3. Project Description
Selected topic: Social Network System

Implements users, posts, comments, likes, media files, messages, notifications, friendships, groups, and group members.

Database contains 10+ tables with correct relationships.

## 4. Implemented Entities
All Doctrine ORM entities located in src/Entity:

User

Post

Comment

PostLike

Media

Message

Notification

Friendship

GroupEntity

GroupMember

Entities include fields, relations, getters/setters, and Doctrine annotations.

## 5. CRUD Controllers (JSON API)
Each entity has a CRUD controller under src/Controller/.

Examples:

UserController

PostController

CommentController

MessageController

MediaController

NotificationController

FriendshipController

GroupEntityController

GroupMemberController

LikeController (like/unlike toggle)

Controllers return JSON responses and use the Service Layer.

## 6. Service Layer
Business logic moved to dedicated services:

UserService

PostService

CommentService

MessageService

MediaService

FriendshipService

GroupService

GroupMemberService

PostLikeService

Services create, update, delete, and manage relations between entities.

## 7. Validators
Custom validators to validate incoming request data:

UserValidator

PostValidator

CommentValidator

MessageValidator

Controllers call validators before creating or updating objects.

## 8. Database Fixtures
All data is generated using Faker.

Run:



php bin/console doctrine:fixtures:load
Fixtures implemented for:

UserFixtures

PostFixtures

CommentFixtures

MessageFixtures

NotificationFixtures

FriendshipFixtures

MediaFixtures

GroupFixtures

GroupMemberFixtures

PostLikeFixtures

Database becomes fully populated with realistic data.

## 9. Migrations
After entity changes:



php bin/console make:migration
php bin/console doctrine:migrations:migrate
Old Like table removed and replaced with PostLike.

## 10. API Endpoints (Examples)
Users


GET /api/users
POST /api/users/create
GET /api/users/{id}
PUT /api/users/{id}/update
DELETE /api/users/{id}/delete
Posts


GET /api/posts
POST /api/posts/create
POST /api/posts/{id}/like
Messages


POST /api/messages/send
Groups
sql

POST /api/groups/create
POST /api/group-members/add
## 11. How to Run the Project
Install dependencies:

nginx

composer install
Run migrations:



php bin/console doctrine:migrations:migrate
Load fixtures:



php bin/console doctrine:fixtures:load
Start server:

nginx

symfony serve
Conclusion
All requirements of Laboratory Work #2 have been completed:

MySQL installed and configured

Database schema with 10+ tables designed and implemented

CRUD controllers added

Service layer implemented

Validators created

Fixtures generated

JSON API created

Relations between entities fully functional

The project follows Symfony best practices and clean architecture principles.
