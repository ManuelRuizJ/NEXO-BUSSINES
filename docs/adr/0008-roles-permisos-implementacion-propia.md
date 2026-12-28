# 0008 — Roles y permisos: implementación propia

- **Fecha:** 2026-12-28
- **Estado:** Aceptada

## Contexto

El ADR 0004 estableció el modelo: catálogo fijo de permisos en código,
roles configurables por negocio en DB, rol Dueño inmutable. Quedó
pendiente decidir entre `spatie/laravel-permission` e implementación propia.

## Decisión

Implementación propia con tablas `roles`, `permissions`, `permission_role`
y columna `business_user.role_id`.

Reglas:

- `permissions` es catálogo global seedeado desde código (`App\Support\Permissions`).
- `roles` son por negocio (`business_id` FK). Al crear un negocio se
  seedean tres: Dueño, Administrador, Cajero (vía `BusinessObserver`).
- `roles.is_owner` marca el rol Dueño. Solo uno por negocio, inmutable.
- `permission_role` asigna permisos del catálogo a cada rol.
- `business_user.role_id` (nullable, `ON DELETE SET NULL`) apunta al rol
  del usuario en ese negocio.
- Evaluación vía `Gate::before` (Dueño hace short-circuit a `true`) +
  policies por modelo (se construirán en M1.5.2).

## Alternativas descartadas

- **`spatie/laravel-permission`:** usaríamos ~20% de su API; su modelo
  (`guard_name`, `PermissionRegistrar`, cache global) no encaja con
  tenant-scoped roles configurables. Capa de abstracción innecesaria
  para el tamaño actual.
- **Capa sobre Spatie:** overhead sin beneficio hoy. Reevaluable si
  el proyecto crece a docenas de permisos o equipos grandes.

## Consecuencias

- (+) Modelo explícito, alineado con ADR 0004. Aprendizaje real de RBAC.
- (+) Migrar a Spatie después es refactor acotado (aislado en
  `RoleService` + `Gate::before`).
- (−) ~200 líneas de código propio (policies, servicios) que mantener.
- (−) `Gate::before` para Dueño es convención implícita — documentar.
- (−) Admin puede asignar permisos que él mismo no tiene (por ADR 0004).
  No es escalación total porque Dueño es inmutable. Reevaluar post-MVP.