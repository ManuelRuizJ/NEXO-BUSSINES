# SECURITY — Nexo Business

## Principios

- Nunca se versionan secretos (`.env`, claves). Solo `.env.example`.
- Toda entrada de usuario se valida en el backend (FormRequests de Laravel).
- Autorización explícita por policy, no por `if` disperso.
- Aislamiento estricto entre negocios (multi-tenant) — ningún query debe cruzar `business_id` sin intención explícita.
- Operaciones que tocan inventario o ventas van en transacción.
- Nunca se confía en el frontend: los permisos viven en el backend.
- HTTPS obligatorio en producción. Cookies `Secure`, `HttpOnly`, `SameSite=Lax`.

## Checklist operativo (se ampliara conforme avanza el proyecto)

- [ ] Rate limiting en login.
- [ ] Hash de contraseñas con Argon2id o bcrypt (default Laravel).
- [ ] Protección CSRF (default Laravel + Inertia).
- [ ] Sanitización/escape en vistas (default React).
- [ ] Registro de auditoría para login, cambios de rol y operaciones financieras.
- [ ] Backups cifrados en producción (Etapa 2).
