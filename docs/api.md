# Job Portal API v1

Base URL: `{{base_url}}/api/v1`. Send `Accept: application/json`, and `Authorization: Bearer {{token}}` on every endpoint except login.

## Endpoints

| Method | Path | Who | Success | Errors |
|---|---|---|---|---|
| POST | `/auth/login` | anyone | 200 | 401, 422, 429 |
| POST | `/auth/logout` | logged in | 200 | 401 |
| GET | `/opportunities` | logged in | 200 (paginated) | 401 |
| GET | `/opportunities/{id}` | active: anyone logged in; else owner | 200 | 401, 403, 404 |
| POST | `/opportunities` | employer with a company | 201 | 401, 403, 422 |
| PUT | `/opportunities/{id}` | owner | 200 | 401, 403, 404, 422 |
| DELETE | `/opportunities/{id}` | owner | 204 | 401, 403, 404 |
| GET | `/candidate/profile` | candidate | 200 | 401, 403, 404 |
| PUT | `/candidate/profile` | candidate | 200 (201 first time) | 401, 403, 422 |
| POST | `/opportunities/{id}/apply` | candidate | 201 | 401, 403, 404, 409 |
| GET | `/applications` | candidate: own; employer: for own jobs | 200 (paginated) | 401 |

## Request bodies

- Login: `email`, `password`
- Opportunity (POST and PUT): `title`*, `description`*, `status`* (`draft`, `active`, `closed`), `location`
- Profile: `headline`, `bio`, `education[]`, `experience[]`, `skills[]` (all optional)

## Response envelopes

Responses are shaped by Laravel API Resources.

```json
{ "data": { "id": 1, "title": "Junior Developer A", "status": "active" } }
```

```json
{ "data": [], "links": { "next": null }, "meta": { "current_page": 1, "per_page": 15, "total": 0 } }
```

Errors:

```json
{ "message": "You have already applied to this opportunity." }
```

```json
{ "message": "The title field is required.", "errors": { "title": ["The title field is required."] } }
```

## Security

- Sanctum bearer tokens expire after 7 days and are revoked on logout.
- Employer tokens: `opportunities:write`. Candidate tokens: `profile:write`, `applications:create`.
- Policies also check ownership. Login is limited to 10 requests per minute.

## Run the verification

```
php artisan migrate:fresh --seed
php artisan serve
npx newman run docs/postman/ocms-v1.postman_collection.json
```

The collection can also be imported into Postman and run from the Collection Runner.
