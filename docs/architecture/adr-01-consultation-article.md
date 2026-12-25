# ADR-01: Adoption of MVC + Service Layer Architecture

- **Project:** Blog des Lauréats
- **Decision:** Adopt MVC + Service Layer Architecture
- **Scope:** Article Consultation
- **Sprint:** Sprint 1 — US-01
- **Status:** Accepted

## 1. Context

During the development of the **Blog des Lauréats** project, particularly Sprint 1 and the implementation of US-01 (Article Consultation), we need to organize the application code in a clear and maintainable way.

In a traditional MVC architecture, Controllers can become overloaded when they directly handle database queries, calculations, and business logic.

This situation leads to an anti-pattern known as a **Fat Controller**, which makes the code difficult to understand, test, and maintain.

Therefore, we need an architecture that clearly separates the responsibilities of each application component.

## 2. Decision

We have decided to adopt the **MVC + Service Layer Architecture** for the Blog des Lauréats project.

This architecture keeps the three main MVC components (Model, View, and Controller) and introduces an additional Service Layer between the Controller and the Model to centralize business logic.

### Responsibilities of Each Layer

- **Controller:** Handles incoming HTTP requests, calls the required Services, and returns the appropriate response or View.
- **Service:** Contains business logic and coordinates the operations required to process application requests.
- **Model:** Handles data access and interactions with the database.
- **View:** Displays information to users through HTML pages.

### Architecture Diagram

```mermaid
flowchart LR
    USER["User / Browser"]
    CTRL["Controller"]
    SVC["Service Layer"]
    MODEL["Model"]
    DB[("Database")]
    VIEW["View"]

    USER --> CTRL
    CTRL --> SVC
    SVC --> MODEL
    MODEL --> DB
    CTRL --> VIEW
```

## 3. Consequences

### Advantages

- **Separation of Concerns:** Each layer has a clearly defined responsibility.
- **Maintainability:** The code becomes more organized and easier to modify.
- **Testability:** Business logic can be tested independently from Controllers.
- **Reusability:** Services can be reused by multiple Controllers.
- **Scalability:** The application can grow without making Controllers unnecessarily complex.

### Disadvantages and Trade-offs

- **More Files:** Adding a Service Layer increases the number of files in the project.
- **Initial Complexity:** Developers need to understand the responsibilities and relationships between layers.
- **Simple Operations:** Creating a Service for very simple operations may sometimes introduce unnecessary abstraction.

## Conclusion

Adopting the MVC + Service Layer architecture provides the Blog des Lauréats project with a clear, organized, and maintainable structure.

This decision aims to prevent Fat Controllers, separate business logic from HTTP request handling, and make the application easier to test, maintain, and extend.