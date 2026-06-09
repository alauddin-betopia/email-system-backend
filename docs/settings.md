
---

# ⚙️ Settings Reference – Voting Software

This document describes **all system settings**, their scopes, value formats, and usage rules.

---

## 🔑 Common Structure (Applies to All Settings)

Every setting follows this base JSON structure:

```json
{
  "active_status": true,
  "selected": "string | array",
  "option": [
    {
      "key": "string",
      "name": "string",
      "is_editable": boolean,
      "config": {},
      "columns": [],
      "algorithm": "string"
    }
  ],
  "strategy": "on_write | dynamic_load",
  "description": "string",
  "metadata": {
    "created_by": "admin",
    "created_at": "YYYY-MM-DD HH:mm:ss"
  }
}
```

---

## 1️⃣ `external_voter_registration`

**Scope:** `global`
**Purpose:** Toggle external voter self-registration

```json
{
  "active_status": true,
  "selected": "enabled",
  "option": [
    { "key": "enabled", "name": "Enabled", "is_editable": false },
    { "key": "disabled", "name": "Disabled", "is_editable": true }
  ],
  "strategy": "on_write",
  "description": "Toggle for external voter registration"
}
```

**Usage**

* Backend blocks registration routes when disabled
* Frontend hides registration UI

---

## 2️⃣ `tables_encryption`

**Scope:** `global`
**Purpose:** Enable encryption for specific database tables (excluding IDs & FKs)

```json
{
  "active_status": true,
  "selected": ["voter_registrations", "candidates"],
  "option": [
    {
      "key": "voter_registrations",
      "name": "Voter Registrations",
      "columns": ["email", "phone_number", "national_id"],
    //   "algorithm": "AES-256-GCM",
      "is_editable": true
    },
    {
      "key": "candidates",
      "name": "Candidates",
      "columns": null,
      "algorithm": "AES-256-GCM",
      "is_editable": true
    },
    {
      "key": "votes",
      "name": "Votes",
      "columns": null,
      "algorithm": null,
      "is_editable": true
    }
  ],
  "strategy": "on_write",
  "description": "Table-level encryption toggle for sensitive tables"
}
```

**Rules**

* IDs & foreign keys are **never encrypted**
* `columns = null` → encrypt all non-key columns
* Applied during **write/update only**

---

## 3️⃣ `system_maintenance`

**Scope:** `global`
**Purpose:** Enable maintenance mode

```json
{
  "active_status": true,
  "selected": "enabled",
  "option": [
    { "key": "enabled", "name": "Enabled", "is_editable": false },
    { "key": "disabled", "name": "Disabled", "is_editable": true }
  ],
  "strategy": "dynamic_load",
  "description": "Maintenance mode configuration"
}
```

**Usage**

* Middleware blocks non-admin access
* Frontend shows maintenance screen

---

## 4️⃣ `ui.themes`

**Scope:** `global`
**Purpose:** System-wide theme configuration

```json
{
  "active_status": true,
  "selected": "dark",
  "option": [
    {
      "key": "dark",
      "name": "Dark Mode",
      "config": {
        "primary_color": "#1E1E1E",
        "secondary_color": "#FF9800",
        "font_family": "Roboto"
      },
      "is_editable": false
    },
    {
      "key": "light",
      "name": "Light Mode",
      "config": {
        "primary_color": "#FFFFFF",
        "secondary_color": "#1E90FF",
        "font_family": "Arial"
      },
      "is_editable": false
    },
    {
      "key": "solarized",
      "name": "Solarized",
      "config": {
        "primary_color": "#002B36",
        "secondary_color": "#B58900",
        "font_family": "Ubuntu"
      },
      "is_editable": true
    }
  ],
  "strategy": "dynamic_load",
  "description": "UI theme configuration with selectable option"
}
```

---

## 5️⃣ `auth_external_registration_active_status`

**Scope:** `tenant`
**Purpose:** Tenant-level override for external registration

```json
{
  "active_status": true,
  "selected": "enabled",
  "option": [
    { "key": "enabled", "name": "Enabled", "is_editable": false },
    { "key": "disabled", "name": "Disabled", "is_editable": true }
  ],
  "strategy": "dynamic_load",
  "description": "Toggle for external registration portal"
}
```

**Precedence**

```
tenant > global
```
---

## 6️⃣ `ui_theme`

**Scope:** `user`
**Purpose:** User-specific UI override

```json
{
  "active_status": true,
  "selected": "dark",
  "option": [
    {
      "key": "dark",
      "name": "Dark Mode",
      "config": {
        "primary_color": "#1E90FF",
        "secondary_color": "#000000",
        "font_family": "Roboto"
      },
      "is_editable": true
    },
    {
      "key": "light",
      "name": "Light Mode",
      "config": {
        "primary_color": "#FFFFFF",
        "secondary_color": "#1E90FF",
        "font_family": "Arial"
      },
      "is_editable": true
    }
  ],
  "strategy": "dynamic_load",
  "description": "User interface theme settings"
}
```

---

## 🧠 Final Notes for Developers

* **Frontend** must rely only on `option` + `selected`
* **Backend** enforces `is_editable`
* **No schema changes needed** for new settings
* Supports **feature flags, themes, encryption, performance tuning**

---