
# 📌 Concept


The project is built using Domain-Driven Design (DDD) principles, where each Domain represents a specific business area and contains all related files (Models, Services, Repositories, Policies, Providers).
The goal is to keep the code organized, maintainable, and scalable.

📂 Project Structure

        `app/
        ├── Domains/
        │    ├── Documentation/
        │    │    ├── Models/           ← Models related to the domain
        │    │    ├── Services/         ← Business logic
        │    │    ├── Repositories/     ← Data access code
        │    │    │    ├── Contracts/   ← Interfaces for repositories
        │    │    ├── Policies/         ← Authorization rules
        │    │    ├── Providers/        ← Service Provider for dependency binding
        │    │
        │    ├── API/
        │    │    ├── Models/
        │    │    ├── Services/
        │    │    ├── Repositories/
        │    │    │    ├── Contracts/
        │    │    ├── Policies/
        │    │    ├── Providers/
        │    │
        │    ├── User/
        │    │    ├── Models/
        │    │    ├── Services/
        │    │    ├── Repositories/
        │    │    │    ├── Contracts/
        │    │    ├── Policies/
        │    │    ├── Providers/`

## 🛠 How to Add a New Feature
1-Choose the appropriate domain (Documentation / API / User).
2-Add the model to Models/.
3-Add the business logic to Services/.
4-Create an interface inside Repositories/Contracts/.
5-Create the implementation inside Repositories/ in the same domain.
6-Bind the interface to the implementation in the domain’s Service Provider.
7-If there are authorization rules, add them to Policies/.

# 🔗 Laravel Service Provider Registration
All domain-specific Service Providers are registered inside bootstrap/providers.php.
Example:

    return [
        App\Domains\Documentation\Providers\DocumentationServiceProvider::class,
        App\Domains\API\Providers\APIServiceProvider::class,
        App\Domains\User\Providers\UserServiceProvider::class,
    ];

# 🎯 Purpose of This Structure

* Organize code by business domain rather than technical layers.
* Improve maintainability and testability.
* Isolate domains to reduce direct dependencies.
* Make it easy to expand without affecting other parts of the project.

# 🧩 CQRS Implementation in User Domain

This module implements Command Query Responsibility Segregation (CQRS) for the User Domain.
The CQRS pattern separates write operations (commands) from read operations (queries) to improve scalability, maintainability, and testability.

## ⚙️ Architecture
    app/
    └── Domains/
        └── User/
            ├── Commands/
            │    ├── CreateUserCommand.php
            │    ├── UpdateUserCommand.php
            │    └── DeleteUserCommand.php
            │
            ├── Queries/
            │    ├── GetAllUsersQuery.php
            │    └── GetUserByIdQuery.php
            │
            ├── Handlers/
            │    ├── Command/
            │    │    ├── CreateUserCommandHandler.php
            │    │    ├── UpdateUserCommandHandler.php
            │    │    └── DeleteUserCommandHandler.php
            │    │
            │    └── Query/
            │         ├── GetAllUsersQueryHandler.php
            │         └── GetUserByIdQueryHandler.php
            │
            ├── Http/
            │    ├── Controllers/
            │    │    └── UserController.php
            │    │
            │    └── Requests/
            │         ├── CreateUserRequest.php
            │         ├── UpdateUserRequest.php
            │
            ├── Models/
            │    └── User.php
            │
            └── Services/ 


# 🔄 Flow

1- Request

    * UserController receives the request (e.g., POST to create a new user).

2- Command / Query Creation

    * Write operations → converted into a Command (e.g., CreateUserCommand).

    * Read operations → converted into a Query (e.g., GetAllUsersQuery).

3- Dispatch

    * The CommandBus dispatches the command to the appropriate handler.
    
    * The QueryBus dispatches the query to the appropriate handler.

4- Handler Execution

    * CommandHandler applies business rules and updates the database.
    
    * QueryHandler executes optimized read queries and returns data.

5- Response
    * The Controller returns the appropriate response (View or JSON).

* Purpose

Handles login attempts for multiple user types (User, Admin, Developer) from a single login form, switching guards automatically based on the email provided.

# Flow

1- User submits email & password via login form.

2- Controller checks which table (users, admins, developers) contains the email.

3- Calls the corresponding auth service:

    ##  UserAuthService → web guard
    
    ## AdminAuthService → admin guard
    
    ## DeveloperAuthService → developer guard

4- If authentication succeeds → redirect to dashboard.

5- If email not found or credentials invalid → redirect back with error.

# Auth Services

Each service uses a specific guard:

## // Attempt login using the correct guard
### $userAuthService->attemptLogin($credentials);       // web guard
### $adminAuthService->attemptLogin($credentials);      // admin guard
### $developerAuthService->attemptLogin($credentials);  // developer guard

## 📌 JWT Authentication System Documentation
### 📖 Overview

This task implements a JWT-based Authentication System for developers using Laravel.
The system ensures secure authentication, authorization, and rate-limiting with features 
like token blacklisting, refresh tokens, introspection, and cleanup jobs.

# Features Implemented

### JWT Authentication using tymon/jwt-auth package.

# Redis Integration

### Redis is used to store blacklisted tokens and rate-limiting counters.

# Endpoints

🔹 Authentication

## POST /developer/login → Generate JWT (requires email + password).
## POST /developer/logout → Invalidate current token (blacklist).
## POST /developer/refresh → Refresh expired token.
🔹 Debugging

## GET /developer/introspect → Inspect JWT (status, expiration, claims).
