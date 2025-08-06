# Call-Template Service

## Setup

1. `git clone https://github.com/sanjayJangir/multi-tenant-chat-ai`
2. `composer install`
3. `cp .env.example .env && php artisan key:generate`
4. Set up DB, run `php artisan migrate --seed`
5. `php artisan test`

## Features

-   Multi-tenant: Global scope on template queries
-   Secure validation: FormRequest + custom duplicate check
-   Cache: Per-tenant template cache (10m) with event-driven invalidation
-   HTML sanitization: HTMLPurifier (DOM XSS neutralization)
-   Event-driven audit + cache
-   Repository + Service + DTO

## Trade-offs & Improvements

-   Used HTMLPurifier for XSS. For complex rich text, consider Prosemirror or Tiptap validation on client.
-   Event listeners are synchronous; could be queued for heavy logging.
-   Could add SoftDeletes policy for restoring templates.

### Authentication

| Method | Endpoint    | Description                       | Auth Required |
| ------ | ----------- | --------------------------------- | ------------- |
| POST   | `/register` | Register a new user               | No            |
| POST   | `/login`    | Login and get access token        | No            |
| POST   | `/logout`   | Logout and revoke current token   | Yes           |
| GET    | `/user`     | Get details of authenticated user | Yes           |

### Call Templates

All routes below require `Authorization: Bearer {token}` header.

| Method    | Endpoint          | Description                           |
| --------- | ----------------- | ------------------------------------- |
| GET       | `/templates`      | List all templates for user’s company |
| POST      | `/templates`      | Create a new call template            |
| GET       | `/templates/{id}` | Show a specific template              |
| PUT/PATCH | `/templates/{id}` | Update a call template                |
| DELETE    | `/templates/{id}` | Delete a call template                |

---

## Request Headers

-   `Accept: application/json`
-   `Content-Type: application/json`
-   `Authorization: Bearer {token}` (for authenticated routes)

---

## Example: Register Request Payload

-   Authentication failures return HTTP 401 with clear JSON messages.
-   Proper JSON is returned when API requests contain `Accept: application/json`.
-   Soft deletes are implemented for call templates, allowing recovery if needed.

---

## Known Trade-offs & Improvements

-   Uses HTMLPurifier for server-side XSS sanitization; for complex rich text editing consider client-side editors like Prosemirror or Tiptap.
-   Events handling is synchronous and could be improved by queueing for heavy audit/log processing.
-   Enhancements can be made to add soft delete policies for restoring templates.
-   Further granular permission controls could be layered for advanced roles.

---

## Contact

For issues, questions, or contributions, please feel free to [open an issue](https://github.com/sanjayJangir/multi-tenant-chat-ai/issues) or submit a pull request.
