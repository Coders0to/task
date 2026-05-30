# This project follows the Repository Pattern to separate business logic from controllers and improve code maintainability.

# Laravel JWT Authentication & Books CRUD API

## Overview

This project is a RESTful API built with Laravel that provides:

* User Registration
* User Login using JWT Authentication
* User Profile 
* Books CRUD Operations APIS
* Image Upload for Book Cover
* Soft Delete Support
* Protected Routes using JWT Token

---

# Requirements

* PHP 8.2
* Composer
* MySQL
* Laravel 10/11
* JWT Auth Package


## Authentication APIs

### Register User

**POST**

```text
/api/register
```

Request:

```json
{
    "name": "Dev",
    "email": "dev@gmail.com",
    "password": "123456"
}
```

---

### Login User

**POST**

```text
/api/login
```

Request:

```json
{
    "email": "dev@gmail.com",
    "password": "123456"
}
```

Response:

```json
{
    "token": "JWT_TOKEN"
}
```

---

## Authorization

Add JWT Token in request header:

```http
Authorization: Bearer JWT_TOKEN
```

---

## Profile API

### Get Profile

**GET**

```text
/api/getProfile
```

---

## Book APIs

### Create Book

**POST**

```text
/api/books
```

Form Data:

```text
title
author
price
published_date
cover_image
---

### Get All Books

**GET**

```text
/api/books
```

---

### Get Single Book

**GET**

```text
/api/book/{bookId}
```

Example:

```text
/api/book/1
```

---

### Update Book

**PUT**

```text
/api/book/{bookId}
```

Example:

```text
/api/book/1
```

---

### Delete Book

**DELETE**

```text
/api/book/{bookId}
```

Example:

```text
/api/book/1
```

---

## Image Upload

Book cover images are stored in:

```text
public/uploads/books
```

---

## Soft Deletes

Books use Laravel Soft Deletes.

Deleted records are not permanently removed.

---

## Technologies Used

* Laravel
* JWT Authentication
* MySQL
* Repository Pattern
* REST API
* Eloquent ORM

---

## Author

Developed by Vishal Kumar Singh
