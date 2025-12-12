# Laboratory Work #3 — Symfony API (Users, Posts, Comments)

## Overview

This project implements a RESTful API using **Symfony**, following the requirements of Laboratory Work #3. The API includes CRUD operations, validation, services, repositories, and correct structuring of business logic.

### Implemented Entities

The project contains multiple entities, but for Laboratory Work #3 the focus is on:

* **User**
* **Post**
* **Comment**

These entities include:

* Doctrine ORM mapping
* Relations between entities
* Validation rules
* Required fields and constraints

---

## 1. USER Module

### Implemented features:

* Get all users
* Get a single user
* Create user
* Update user
* Delete user

### Structure used:

* **Controller:** `UserController`
* **Service:** `UserService`
* **Validator:** `UserValidator`
* **Repository:** `UserRepository`

Password **is now hashed** via `UserPasswordHasherInterface`.

---

## 2. POST Module

### Implemented features:

* Get all posts
* Get single post
* Create post
* Update post
* Delete post

### Structure used:

* **Controller:** `PostController`
* **Service:** `PostService`
* **Validator:** `PostValidator`
* **Repository:** `PostRepository`

Posts belong to a **User** via ManyToOne.

---

## 3. COMMENT Module

### Implemented features:

* Get all comments
* Get single comment
* Create comment
* Update comment
* Delete comment

### Structure used:

* **Controller:** `CommentController`
* **Service:** `CommentService`
* **Validator:** `CommentValidator`
* **Repository:** `CommentRepository`

Comments belong to:

* A **User** (author)
* A **Post** (target)

---

## Project Architecture

```
src/
 ├── Controller/
 │    ├── UserController.php
 │    ├── PostController.php
 │    └── CommentController.php
 │
 ├── Service/
 │    ├── UserService.php
 │    ├── PostService.php
 │    └── CommentService.php
 │
 ├── Validator/
 │    ├── UserValidator.php
 │    ├── PostValidator.php
 │    └── CommentValidator.php
 │
 ├── Repository/
 │    ├── UserRepository.php
 │    ├── PostRepository.php
 │    └── CommentRepository.php
 │
 └── Entity/
      ├── User.php
      ├── Post.php
      └── Comment.php
```

---

## Installation

### Requirements:

* PHP 8.2+
* Composer
* Symfony CLI
* MySQL / MariaDB

### Steps:

```bash
composer install
symfony console doctrine:database:create
symfony console doctrine:migrations:migrate
symfony serve -d
```

API will be available at:

```
http://localhost:8000/api
```

---

## Example Requests

### Create User

```json
POST /api/users/create
{
  "email": "test@example.com",
  "password": "secret123",
  "fullName": "John Doe"
}
```

### Create Post

```json
POST /api/posts/create
{
  "title": "My post",
  "content": "Content here",
  "userId": 1
}
```

### Create Comment

```json
POST /api/comments/create
{
  "text": "Nice post!",
  "postId": 2,
  "userId": 1
}
```

---

## Status

✅ All required modules for Lab #3 are implemented – **User**, **Post**, **Comment**.

If needed, I can generate the **OpenAPI/Swagger**, **ERD Diagram**, or **Postman Collection**.
