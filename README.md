# Laravel JSONPlaceholder API

This Laravel app fetches data from [JSONPlaceholder](https://jsonplaceholder.typicode.com/) and exposes a RESTful API with authentication.

## Features

- Fetch and store `users`, `posts`, and `comments` from JSONPlaceholder
- RESTful API endpoints to view stored data
- Authentication using Laravel Sanctum
- Dockerized for easy local setup

---

## Requirements

- Docker Desktop installed (Mac, Windows, Linux)
- Docker Compose
- Git (optional, for cloning)

---

## Setup Instructions

### 1. Clone the repository

### 2. Run using Docker

- docker-compose up -d --build

### 3. Access Container

- docker exec -it app bash

### 4. Install Dependencies

- composer install 
- cp .env.example .env 
- php artisan key:generate

### 5. Configure Database

- edit .env file

### 6. Run Migrations
- php artisan migrate

### 7. Fetch External Data
- php artisan app:fetch-json-data


## Authentication Guide

## Register

POST /core/api/register

{
        "name": "Admin 1",
        "email": "admin1@example.com",
        "password": "password.123",
        "password_confirmation": "password.123"
}

## Login

POST /core/api/login

{
   "email": "admin1@example.com",
    "password": "password.123",
}

Copy Token if succesfull

## Use Token

Add header in requests:

## API Endpoints
Protected Routes (require token)
GET /core/api/posts
GET /core/api/posts/{id}

GET /core/api/users
GET /core/api/users/{id}