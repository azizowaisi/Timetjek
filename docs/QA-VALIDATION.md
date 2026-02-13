# QA: Validation Review

## Summary

Validation has been audited across API and web entry points. Gaps were fixed and optional improvements applied.

---

## Fixes Applied

| Area | Change |
|------|--------|
| **UpdateTimeEntryRequest** | Added conditional rule: `clock_out` must be `after:clock_in` when both fields are present (via `withValidator`). Service still enforces this; validation now returns 422 with standard error shape when violated. |
| **UpdateProfileRequest (API)** | Added `min:1` for `name` so empty string is rejected when name is sent. |
| **ProfileController::destroy (web)** | Replaced inline `$request->validate([...])` with **DestroyProfileRequest** for consistency and testability. |
| **RegisteredUserController::store** | Replaced inline validation with **RegisterRequest**; controller uses `$request->validated()`. |

---

## Validation Coverage (Current)

### API

| Endpoint | Request / validation |
|----------|------------------------|
| `GET /time-entries` | No input; no validation. |
| `POST /time-entries/clock-in` | **ClockInRequest** – gps_lat, gps_lng (optional, numeric, bounds). |
| `POST /time-entries/clock-out/{timeEntry}` | **ClockOutRequest** – gps_lat, gps_lng (optional). |
| `POST /time-entries` | **StoreTimeEntryRequest** – clock_in (required, date), clock_out (nullable, date, after:clock_in), gps, note (max 1000). |
| `PUT /time-entries/{timeEntry}` | **UpdateTimeEntryRequest** – clock_in (sometimes), clock_out (nullable), clock_out > clock_in when both present, gps, note. |
| `DELETE /time-entries/{timeEntry}` | Authorization only (policy); no body. |
| `GET /profile`, `PUT /profile` | **UpdateProfileRequest** – name (sometimes, min:1, max:255), personal_identity_number (sometimes, max:20, unique), password (sometimes, confirmed, Password::defaults()), current_password when password present. |

### Web

| Action | Request / validation |
|--------|------------------------|
| Profile update | **ProfileUpdateRequest** – name (required), email (nullable, unique), personal_identity_number (nullable, unique). |
| Profile destroy | **DestroyProfileRequest** – password (required, current_password). |
| Register | **RegisterRequest** – name, email, password (required, confirmed, Password::defaults()). |
| Login / password reset / etc. | Existing auth request classes or inline validation. |

---

## Optional / Future Considerations

- **StoreTimeEntryRequest – future dates**: `clock_in` / `clock_out` use `date` only. If business rules should disallow future manual entries, add e.g. `before_or_equal:now` (or a custom rule) for `clock_in`.  
- **API profile – email**: API profile update does not allow changing `email` (only name, personal_identity_number, password). If email should be editable via API, add email rules to **UpdateProfileRequest** and handle it in **ProfileService**.  
- **Registration – personal_identity_number**: Not collected at signup. Add to **RegisterRequest** and `User::create()` if required.  
- **Time entries index**: If pagination or filters are added later (e.g. `page`, `per_page`, `from`, `to`), add a Form Request or `validate()` for those query parameters.

---

## Files Touched

- `app/Http/Requests/Api/UpdateTimeEntryRequest.php` – conditional `clock_out` > `clock_in`.
- `app/Http/Requests/Api/UpdateProfileRequest.php` – `name` min:1.
- `app/Http/Requests/DestroyProfileRequest.php` – new.
- `app/Http/Requests/Auth/RegisterRequest.php` – new.
- `app/Http/Controllers/ProfileController.php` – use DestroyProfileRequest.
- `app/Http/Controllers/Auth/RegisteredUserController.php` – use RegisterRequest.

No validation checks are known to be missing for current behaviour; optional items are listed above for product/UX decisions.
