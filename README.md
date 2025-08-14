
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
