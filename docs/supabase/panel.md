# Supabase Panels – Complete CRUD API (REST)

This document defines a **complete CRUD API** for the `panels` table using **Supabase REST (PostgREST)**.

This is designed for:

* ✅ Local Supabase (Docker)
* ✅ Backend usage (Laravel, Postman, curl)
* ✅ Firebase-like REST access

---

## 🧱 Table Structure

```sql
panels
------
id           bigint (PK)
data         jsonb
created_at   timestamptz (default now())
```

---

## 🔐 Authentication

All requests use **Service Role Key** (backend only).

### Required Headers

```http
apikey: SERVICE_ROLE_KEY
authorization: Bearer SERVICE_ROLE_KEY
content-type: application/json
```

---

## 🌐 Base URL (Local Docker)

```text
http://localhost:8000/rest/v1
```

---

# 📘 CRUD APIs

---

## 1️⃣ Create Panel

### Endpoint

```http
POST /panels
```

### Request Body

```json
{
  "data": {
    "title": "Admin Panel",
    "status": "active",
    "layout": "grid"
  }
}
```

### curl

```bash
curl -X POST "http://localhost:8000/rest/v1/panels" \
  -H "apikey: SERVICE_ROLE_KEY" \
  -H "Authorization: Bearer SERVICE_ROLE_KEY" \
  -H "Content-Type: application/json" \
  -H "Prefer: return=representation" \
  -d '{
    "data": {
      "title": "Admin Panel",
      "status": "active",
      "layout": "grid"
    }
  }'
```

---

## 2️⃣ Get All Panels

### Endpoint

```http
GET /panels?select=*
```

### curl

```bash
curl "http://localhost:8000/rest/v1/panels?select=*" \
  -H "apikey: SERVICE_ROLE_KEY" \
  -H "Authorization: Bearer SERVICE_ROLE_KEY"
```

---

## 3️⃣ Get Panel by ID

### Endpoint

```http
GET /panels?id=eq.{id}
```

### curl

```bash
curl "http://localhost:8000/rest/v1/panels?id=eq.1" \
  -H "apikey: SERVICE_ROLE_KEY" \
  -H "Authorization: Bearer SERVICE_ROLE_KEY"
```

---

## 4️⃣ Filter Panels (JSON field)

### Example: status = active

```http
GET /panels?data->>status=eq.active
```

### curl

```bash
curl "http://localhost:8000/rest/v1/panels?data->>status=eq.active" \
  -H "apikey: SERVICE_ROLE_KEY" \
  -H "Authorization: Bearer SERVICE_ROLE_KEY"
```

---

## 5️⃣ Update Panel

### Endpoint

```http
PATCH /panels?id=eq.{id}
```

### Request Body

```json
{
  "data": {
    "title": "Updated Panel",
    "status": "inactive"
  }
}
```

### curl

```bash
curl -X PATCH "http://localhost:8000/rest/v1/panels?id=eq.1" \
  -H "apikey: SERVICE_ROLE_KEY" \
  -H "Authorization: Bearer SERVICE_ROLE_KEY" \
  -H "Content-Type: application/json" \
  -H "Prefer: return=representation" \
  -d '{
    "data": {
      "title": "Updated Panel",
      "status": "inactive"
    }
  }'
```

---

## 6️⃣ Partial JSON Update (merge)

```http
PATCH /panels?id=eq.{id}
```

```json
{
  "data": {
    "theme": "dark"
  }
}
```

---

## 7️⃣ Delete Panel

### Endpoint

```http
DELETE /panels?id=eq.{id}
```

### curl

```bash
curl -X DELETE "http://localhost:8000/rest/v1/panels?id=eq.1" \
  -H "apikey: SERVICE_ROLE_KEY" \
  -H "Authorization: Bearer SERVICE_ROLE_KEY"
```

---

## 8️⃣ Pagination

```http
GET /panels?limit=10&offset=0
```

```bash
curl "http://localhost:8000/rest/v1/panels?limit=10&offset=0" \
  -H "apikey: SERVICE_ROLE_KEY" \
  -H "Authorization: Bearer SERVICE_ROLE_KEY"
```

---

## 9️⃣ Sorting

```http
GET /panels?order=created_at.desc
```

---

## 🔁 Realtime (Auto-enabled)

Any **INSERT / UPDATE / DELETE** on `panels`:

* Emits realtime events
* Can be subscribed from React
* Requires replication enabled

---

## 🔐 Security Notes

* ❌ Never expose `SERVICE_ROLE_KEY` to frontend
* ✅ Frontend uses `ANON_KEY` + RLS
* ✅ Laravel / backend uses `SERVICE_ROLE_KEY`

---

## 🚀 Next Steps

* Enable Realtime on `panels`
* React WebSocket subscription
* Laravel service abstraction
* RLS policies

---

**Status:** Production-ready REST CRUD ✨
