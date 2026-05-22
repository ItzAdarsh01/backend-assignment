# Backend Assignment - Laravel 12
Created By - Adarsh Kasaudhan , 22 May 2026

This project is a mini backend system developed using Laravel 12 and MySQL.

Features:
- JWT Authentication
- Books CRUD API
- Search
- Pagination
- Soft Delete
- Image Upload
- Validation
- Secure APIs

---

# Installation Steps

## Clone Project

```bash
git clone https://github.com/ItzAdarsh01/backend-assignment.git
```

## Move to Project

```bash
cd backend-assignment
```

## Install Dependencies

```bash
composer install
```

## Copy Environment File

```bash
cp .env.example .env
```

## Generate App Key

```bash
php artisan key:generate
```

## Configure Database

Update .env file:

```env
DB_DATABASE=backend_assignment
DB_USERNAME=root
DB_PASSWORD=
```

---

# JWT Setup

Generate JWT Secret:

```bash
php artisan jwt:secret
```

---

# Run Migration

```bash
php artisan migrate
```

---

# Run Server

```bash
php artisan serve
```

---

# API Documentation

## Register API

POST

```txt
/api/auth/register
```

## Login API

POST

```txt
/api/auth/login
```

## Profile API

GET

```txt
/api/auth/profile
```

## Books APIs

GET

```txt
/api/books
```

POST

```txt
/api/books
```

GET

```txt
/api/books/{id}
```

PUT

```txt
/api/books/{id}
```

DELETE

```txt
/api/books/{id}
```

---

# Search API

```txt
/api/books?search=php
```

---

# Pagination API

```txt
/api/books?page=1
```

---

# Postman Collection

Import:

```txt
Backend_Assignment_Postman_Collection.json
```

---

# SQL Dump

Import:

```txt
backend_assignment.sql
```