# API Endpoints

This document lists the API endpoints available in the application, their HTTP method, route name, and brief purpose.

## Authentication

- POST /api/register — `api.register` — Register a new user and return auth token and user resource.
- POST /api/login — `api.login` — Authenticate and return token + user resource.
- POST /api/logout — `api.logout` — (auth) Revoke current token / logout.

## Current user / profile

- GET /api/user — `api.user` — (auth) Return the authenticated user object.
- GET /api/profile — `api.profile.show` — (auth) Get the current user's profile.
- POST /api/profile — `api.profile.update` — (auth) Update profile fields.

## Photos / Media

- POST /api/profile/photo — `api.profile.photo.upload` — (auth) Upload a profile photo.
- DELETE /api/profile/photo/{id} — `api.profile.photo.delete` — (auth) Delete a profile photo.

## Swipes & Matches

- POST /api/swipe — `api.swipe` — (auth) Perform swipe action (like/pass/super_like).
- POST /api/swipe/rewind — `api.swipe.rewind` — (auth) Rewind last swipe.

## Messaging

- POST /api/messages — `api.messages.send` — (auth) Send a message to a match.
- GET /api/messages/{matchId} — `api.messages.list` — (auth) List messages for a match.

## Phone verification

- POST /api/phone/request — `api.phone.request` — Request a phone verification OTP.
- POST /api/phone/verify — `api.phone.verify` — Verify OTP and attach phone to user.

## Blocks / Unmatch

- POST /api/block/{id} — `api.block` — (auth) Block another user.
- DELETE /api/block/{id} — `api.block.unblock` — (auth) Unblock a user.
- POST /api/unmatch/{id} — `api.unmatch` — (auth) Unmatch another user without blocking.

## Reports

- POST /api/reports — `api.reports.create` — (auth) Submit a report about a user.

## Admin (optional / future)

- GET /api/admin/reports — `api.admin.reports.index` — (admin) List reports for moderation.
- POST /api/admin/reports/{id}/action — `api.admin.reports.action` — (admin) Take action on a report.

---

If you want this file converted into an OpenAPI spec (yaml/json) or exported to Postman collection, tell me and I will generate it.

---

## Detailed endpoint reference

Notes:

- All authenticated endpoints require an Authorization header with a Bearer token issued by the login/register endpoints:

  `Authorization: Bearer {token}`

- All request/response examples use JSON unless noted otherwise.

### POST /api/register

- Route name: `api.register`

- Auth: public

- Headers:

  - Content-Type: application/json

- Request body (application/json):

```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "secret-password",
  "password_confirmation": "secret-password",
  "phone": "+628123456789"
}
```

- Success Response (201 Created):

```json
{
  "user": { /* user object per UserResource */ },
  "token": "1|abc..."
}
```

- Errors:

  - 422 Unprocessable Entity: validation errors (missing fields, invalid email, password mismatch).

### POST /api/login

- Route name: `api.login`

- Auth: public

- Headers:

  - Content-Type: application/json

- Request body:

```json
{
  "email": "jane@example.com",
  "password": "secret-password"
}
```

- Success Response (200):

```json
{
  "user": { /* UserResource */ },
  "token": "1|abc..."
}
```

### POST /api/logout

- Route name: `api.logout`

- Auth: required

- Headers:

  - Authorization: Bearer {token}

- Success Response (200):

```json
{ "message": "Logged out" }
```

### GET /api/user

- Route name: `api.user`

- Auth: required

- Returns the authenticated user object.

### GET /api/profile

- Route name: `api.profile.show`

- Auth: required

- Headers: Authorization

- Success Response (200):

```json
{
  "data": {
    "id": 1,
    "name": "Jane Doe",
    "email": "jane@example.com",
    "bio": "...",
    "photos": [],
    "preferences": { "show_on_tinder": true, "is_paused": false }
  }
}
```

### POST /api/profile

- Route name: `api.profile.update`

- Auth: required

- Headers:

  - Authorization: Bearer {token}
  - Content-Type: application/json

- Request body (partial update allowed):

```json
{
  "name": "Jane New",
  "bio": "I love hiking",
  "gender": "female",
  "age": 28,
  "preferences": {
    "show_on_tinder": true,
    "is_paused": false
  }
}
```

- Success Response (200): updated `UserResource`.

### POST /api/profile/photo

- Route name: `api.profile.photo.upload`

- Auth: required

- Headers:

  - Authorization: Bearer {token}
  - Content-Type: multipart/form-data

- Form fields:

  - file: (binary) image file (jpg, png, webp)
  - alt: (optional) string description

- Notes:

  - Uses Spatie Media Library when installed; fallback stores metadata in `photos` table.
  - Returned object: `PhotoResource` with id and media URL.

- Success Response (201):

```json
{
  "data": {
    "id": 123,
    "url": "https://.../storage/avatars/123.jpg",
    "is_profile": true
  }
}
```

### DELETE /api/profile/photo/{id}

- Route name: `api.profile.photo.delete`

- Auth: required

- Path parameters:

  - id: photo id to delete

- Success Response (200):

```json
{ "deleted": true }
```

### POST /api/swipe

- Route name: `api.swipe`

- Auth: required

- Headers: Authorization, Content-Type: application/json

- Request body:

```json
{
  "target_user_id": 42,
  "action": "like"
}
```

- Success Response (200):

```json
{
  "swipe": { /* swipe details */ },
  "match_created": true,
  "match": { /* MatchResource when created */ }
}
```

### POST /api/swipe/rewind

- Route name: `api.swipe.rewind`

- Auth: required

- Headers: Authorization

- Request body: none

- Success Response: indicates whether last swipe was removed and any side-effects reversed.

### POST /api/unmatch/{id}

- Route name: `api.unmatch`

- Auth: required

- Path parameter:

  - id: other user's id to unmatch

- Success Response (200):

```json
{ "unmatched": true }
```

### POST /api/messages

- Route name: `api.messages.send`

- Auth: required

- Headers:

  - Authorization
  - Content-Type: application/json

- Request body:

```json
{
  "match_id": 77,
  "message": "Hi! Want to meet for coffee?",
  "metadata": { "client_version": "1.0.0" }
}
```

- Success Response (201): created `MessageResource`.

### GET /api/messages/{matchId}

- Route name: `api.messages.list`

- Auth: required

- Path param: matchId

- Query params (optional): page, per_page

- Success Response: paginated list of `MessageResource` items.

### POST /api/phone/request

- Route name: `api.phone.request`

- Auth: optional (accepts token or phone-only flow)

- Headers: Content-Type: application/json

- Request body:

```json
{
  "phone": "+628123456789"
}
```

- Success Response (200):

```json
{ "sent": true }
```

### POST /api/phone/verify

- Route name: `api.phone.verify`

- Auth: optional

- Request body:

```json
{
  "phone": "+628123456789",
  "otp": "123456"
}
```

- Success Response (200):

```json
{ "verified": true }
```

### POST /api/block/{id}

- Route name: `api.block`

- Auth: required

- Path param: id = user id to block

- Success Response (200):

```json
{ "blocked": true }
```

### DELETE /api/block/{id}

- Route name: `api.block.unblock`

- Auth: required

- Path param: id = user id to unblock

- Success Response (200):

```json
{ "unblocked": true }
```

### POST /api/reports

- Route name: `api.reports.create`

- Auth: required

- Headers: Authorization, Content-Type: application/json

- Request body:

```json
{
  "reported_id": 42,
  "category": "spam",
  "details": "This user sent repeated spam messages"
}
```

- Success Response (201):

```json
{ "report": { /* report object */ } }
```

### Admin endpoints (future)

- GET /api/admin/reports — `api.admin.reports.index` — (admin only): returns paginated reports with reporter and reported user relations.
- POST /api/admin/reports/{id}/action — `api.admin.reports.action` — (admin only): body: { action: "dismiss" | "warn" | "ban", reason: "..." }

---

If you'd like I can also generate a matching OpenAPI (Swagger) spec or example Postman collection from this doc. Tell me which format you prefer and I will generate it.
# API Endpoints

This document lists the API endpoints available in the application, their HTTP method, route name, and brief purpose.

## Authentication

- POST /api/register — `api.register` — Register a new user and return auth token and user resource.
- POST /api/login — `api.login` — Authenticate and return token + user resource.
- POST /api/logout — `api.logout` — (auth) Revoke current token / logout.

## Current user / profile

- GET /api/user — `api.user` — (auth) Return the authenticated user object.
- GET /api/profile — `api.profile.show` — (auth) Get the current user's profile.
- POST /api/profile — `api.profile.update` — (auth) Update profile fields.

## Photos / Media

- POST /api/profile/photo — `api.profile.photo.upload` — (auth) Upload a profile photo.
- DELETE /api/profile/photo/{id} — `api.profile.photo.delete` — (auth) Delete a profile photo.

## Swipes & Matches

- POST /api/swipe — `api.swipe` — (auth) Perform swipe action (like/pass/super_like).
- POST /api/swipe/rewind — `api.swipe.rewind` — (auth) Rewind last swipe.

## Messaging

- POST /api/messages — `api.messages.send` — (auth) Send a message to a match.
- GET /api/messages/{matchId} — `api.messages.list` — (auth) List messages for a match.

## Phone verification

- POST /api/phone/request — `api.phone.request` — Request a phone verification OTP.
- POST /api/phone/verify — `api.phone.verify` — Verify OTP and attach phone to user.

## Blocks / Unmatch

- POST /api/block/{id} — `api.block` — (auth) Block another user.
- DELETE /api/block/{id} — `api.block.unblock` — (auth) Unblock a user.
- POST /api/unmatch/{id} — `api.unmatch` — (auth) Unmatch another user without blocking.

## Reports

- POST /api/reports — `api.reports.create` — (auth) Submit a report about a user.

## Admin (optional / future)

- GET /api/admin/reports — `api.admin.reports.index` — (admin) List reports for moderation.
- POST /api/admin/reports/{id}/action — `api.admin.reports.action` — (admin) Take action on a report.

---

If you want this file converted into an OpenAPI spec (yaml/json) or exported to Postman collection, tell me and I will generate it.

---

## Detailed endpoint reference

Notes:
- All authenticated endpoints require an Authorization header with a Bearer token issued by the login/register endpoints: `Authorization: Bearer {token}`.
- All request/response examples use JSON unless noted otherwise.

### POST /api/register
- Route name: `api.register`
- Auth: public
- Headers:
	- Content-Type: application/json
- Request body (application/json):

```json
{
	"name": "Jane Doe",
	"email": "jane@example.com",
	"password": "secret-password",
	"password_confirmation": "secret-password",
	"phone": "+628123456789" // optional, can be verified later
}
```

- Success Response (201 Created):

```json
{
	"user": { /* user object per UserResource */ },
	"token": "1|abc..."
}
```

- Errors:
	- 422 Unprocessable Entity: validation errors (missing fields, invalid email, password mismatch)

### POST /api/login
- Route name: `api.login`
- Auth: public
- Headers:
	- Content-Type: application/json
- Request body:

```json
{
	"email": "jane@example.com",
	"password": "secret-password"
}
```

- Success Response (200):

```json
{
	"user": { /* UserResource */ },
	"token": "1|abc..."
}
```

### POST /api/logout
- Route name: `api.logout`
- Auth: required
- Headers:
	- Authorization: Bearer {token}

- Success Response (200):

```json
{ "message": "Logged out" }
```

### GET /api/user
- Route name: `api.user`
- Auth: required
- Returns the raw authenticated user object (same as UserResource but used for quick checks).

### GET /api/profile
- Route name: `api.profile.show`
- Auth: required
- Headers: Authorization
- Success Response (200):

```json
{
	"data": {
		"id": 1,
		"name": "Jane Doe",
		"email": "jane@example.com",
		"bio": "...",
		"photos": [ /* PhotoResource items */ ],
		"preferences": { /* show_on_tinder, is_paused, etc */ }
	}
}
```

### POST /api/profile
- Route name: `api.profile.update`
- Auth: required
- Headers:
	- Authorization: Bearer {token}
	- Content-Type: application/json
- Request body (partial update allowed):

```json
{
	"name": "Jane New",
	"bio": "I love hiking",
	"gender": "female",
	"age": 28,
	"preferences": {
		"show_on_tinder": true,
		"is_paused": false
	}
}
```

- Success Response (200): updated `UserResource`.

### POST /api/profile/photo
- Route name: `api.profile.photo.upload`
- Auth: required
- Headers:
	- Authorization: Bearer {token}
	- Content-Type: multipart/form-data
- Form fields:
	- file: (binary) image file (jpg, png, webp)
	- alt: (optional) string description

- Notes:
	- Uses Spatie Media Library when installed; fallback stores metadata in `photos` table.
	- Returned object: `PhotoResource` with id and media URL.

- Success Response (201):

```json
{
	"data": {
		"id": 123,
		"url": "https://.../storage/avatars/123.jpg",
		"is_profile": true
	}
}
```

### DELETE /api/profile/photo/{id}
- Route name: `api.profile.photo.delete`
- Auth: required
- Path parameters:
	- id: photo id to delete
- Success Response (200): { "deleted": true }

### POST /api/swipe
- Route name: `api.swipe`
- Auth: required
- Headers: Authorization, Content-Type: application/json
- Request body:

```json
{
	"target_user_id": 42,
	"action": "like" // one of ["like","pass","super_like"]
}
```

- Success Response (200):

```json
{
	"swipe": { /* swipe details */ },
	"match_created": true,
	"match": { /* MatchResource when created */ }
}
```

### POST /api/swipe/rewind
- Route name: `api.swipe.rewind`
- Auth: required
- Headers: Authorization
- Request body: none
- Success Response: indicates whether last swipe was removed and any side-effects reversed.

### POST /api/unmatch/{id}
- Route name: `api.unmatch`
- Auth: required
- Path parameter:
	- id: other user's id to unmatch
- Success Response (200):

```json
{ "unmatched": true }
```

### POST /api/messages
- Route name: `api.messages.send`
- Auth: required
- Headers:
	- Authorization
	- Content-Type: application/json
- Request body:

```json
{
	"match_id": 77,
	"message": "Hi! Want to meet for coffee?",
	"metadata": { "client_version": "1.0.0" }
}
```

- Success Response (201): created `MessageResource`.

### GET /api/messages/{matchId}
- Route name: `api.messages.list`
- Auth: required
- Path param: matchId
- Query params (optional): page, per_page
- Success Response: paginated list of `MessageResource` items.

### POST /api/phone/request
- Route name: `api.phone.request`
- Auth: optional (accepts token or phone-only flow)
- Headers: Content-Type: application/json
- Request body:

```json
{
	"phone": "+628123456789"
}
```

- Success Response (200): { "sent": true } (in dev the OTP may be returned in response for convenience)

### POST /api/phone/verify
- Route name: `api.phone.verify`
- Auth: optional
- Request body:

```json
{
	"phone": "+628123456789",
	"otp": "123456"
}
```

- Success Response (200): { "verified": true }

### POST /api/block/{id}
- Route name: `api.block`
- Auth: required
- Path param: id = user id to block
- Success Response (200): { "blocked": true }

### DELETE /api/block/{id}
- Route name: `api.block.unblock`
- Auth: required
- Path param: id = user id to unblock
- Success Response (200): { "unblocked": true }

### POST /api/reports
- Route name: `api.reports.create`
- Auth: required
- Headers: Authorization, Content-Type: application/json
- Request body:

```json
{
	"reported_id": 42,
	"category": "spam",
	"details": "This user sent repeated spam messages"
}
```

- Success Response (201): { "report": { /* report object */ } }

### Admin endpoints (future)
- GET /api/admin/reports — `api.admin.reports.index` — (admin only): returns paginated reports with reporter and reported user relations.
- POST /api/admin/reports/{id}/action — `api.admin.reports.action` — (admin only): body: { action: "dismiss" | "warn" | "ban", reason: "..." }

---

If you'd like I can also generate a matching OpenAPI (Swagger) spec or example Postman collection from this doc. Once you confirm the shape (or request changes) I'll mark the docs todo completed.
