# RESTful API 2 - Petitions & Authors

A clean Laravel 13 REST API for managing petitions and authors.

This project demonstrates:
- RESTful routing with resource controllers
- Eloquent model relationships (`Petition` belongs to `Author`)
- API Resource and Resource Collection responses
- Seeded test data with model factories

## Tech Stack

- PHP 8.3
- Laravel 13
- MySQL (or any Laravel-supported SQL database)
- Eloquent ORM + Migrations + Factories

## Project Structure

- `app/Models/Petition.php` - petition model and author relationship
- `app/Models/Author.php` - author model
- `app/Http/Controllers/PetitionController.php` - CRUD for petitions
- `app/Http/Controllers/AuthorController.php` - read-only endpoints for authors
- `app/Http/Resources/*` - API response shaping
- `routes/api.php` - API route definitions

## API Endpoints

Base URL:

```text
http://127.0.0.1:8000/api
```

### Petitions

- `GET /petitions` - list petitions
- `POST /petitions` - create petition
- `GET /petitions/{id}` - get one petition
- `PUT/PATCH /petitions/{id}` - update petition
- `DELETE /petitions/{id}` - delete petition

### Authors

- `GET /authors` - list authors
- `GET /authors/{id}` - get one author

## Sample Petition Payload

```json
{
  "title": "Save the City Park",
  "description": "Protect green space for the local community.",
  "category": "Environment",
  "author_id": 1,
  "signees": 3200
}
```

## Quick Start

1. Clone the repository
2. Install dependencies
3. Configure environment
4. Run migrations and seeders
5. Start the server

```bash
git clone <your-repo-url>
cd restfull_api_2
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Notes

- Petition list responses are wrapped via `PetitionCollection` (includes metadata + `data`).
- Single resource responses use `PetitionResource` and `AuthorResource`.
- This API is currently focused on petitions/authors only.

## Future Improvements

- Add request validation classes
- Add feature tests for API endpoints
- Add pagination/filtering/sorting for list endpoints
- Add OpenAPI/Swagger documentation

## License

MIT
