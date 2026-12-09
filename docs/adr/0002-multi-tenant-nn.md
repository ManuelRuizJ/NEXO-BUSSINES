# 0002 — Modelo multi-tenant N:N con pivote `business_user`

- **Fecha:** 2026-12-09
- **Estado:** Aceptada
- **Decisores:** Manuel Ruiz, mentor

## Contexto

Nexo Business es un SaaS que se venderá a múltiples negocios (tenants).
Un mismo usuario real puede necesitar acceso a varios negocios:
un contador que lleva tres clientes, un dueño con dos sucursales,
un administrador que cubre dos sucursales esporádicamente.

Se debatieron tres alternativas:

1. **1:1** — `users.business_id` directo. Un usuario pertenece a un solo negocio.
   Para acceder a otro, crea otra cuenta con otro email.
2. **N:N con pivote `business_user`** — `users` global, pivote con `role_id`.
   Un login, múltiples negocios.
3. **Schema-per-tenant** — un schema de PostgreSQL por negocio.

## Decisión

Adoptamos **N:N con pivote `business_user`**:

- `users` es una tabla global con email único en toda la plataforma.
- `business_user` (user_id, business_id, role_id) modela la pertenencia
  y el rol **por negocio**.
- El "negocio activo" se resuelve por middleware y vive en la sesión.
- Un `BusinessScope` global de Eloquent filtra automáticamente por
  `current_business_id` en modelos de negocio.

## Alternativas descartadas

- **1:1:** simple hoy, pero migrar identidad 1:1 → N:N después es de
  los cambios más caros en un SaaS (auth, sesiones, tokens, queries).
  El ahorro de hoy se paga 10× mañana.
- **Schema-per-tenant:** overkill para SMB. Complica migraciones,
  backups y queries cross-tenant. Se reevaluaría solo con clientes
  enterprise que lo exijan.

## Consecuencias

- (+) Un solo login y email para el usuario. UX correcta desde el día 1.
- (+) Escala a multi-sucursal y contadores sin migración de identidad.
- (−) Toda query de negocio debe pasar por el `BusinessScope`.
  Un `withoutGlobalScope` mal usado es un leak de datos entre tenants.
- (−) El scope debe tener tests dedicados. Es una **frontera de seguridad**,
  no una comodidad.
- (−) El middleware de negocio activo debe validar que el usuario
  pertenece al negocio antes de setear el contexto.
