# 0004 — Roles configurables con catálogo fijo de permisos

- **Fecha:** 2026-12-09
- **Estado:** Aceptada

## Contexto

Los negocios tienen roles distintos y necesitan ajustarlos (una tienda
grande necesita un "Supervisor" que un abarrotes no). Pero la
flexibilidad total es incompatible con la seguridad: el código solo
puede evaluar permisos que existen.

## Decisión

Separación explícita entre **permisos** (estáticos) y **roles** (dinámicos):

- **Catálogo de permisos definido en código**, ej.
  `sales.create`, `sales.cancel`, `products.edit`, `inventory.adjust`,
  `users.manage`, `business.configure`, `reports.view_day`, `reports.view_all`.
  Se siembra en DB vía seeder para que `spatie/laravel-permission` los gestione.
- **Roles son filas en DB por negocio.** Al crear un negocio se siembran
  tres roles default: **Dueño**, **Administrador**, **Cajero**.
- El rol **Dueño es inmutable**: siempre tiene todos los permisos.
  No se puede editar ni borrar.
- Un usuario con `users.manage` puede crear, editar y borrar roles
  (excepto Dueño) y asignar cualquier permiso **del catálogo**.
- Evaluación de permisos en policies de Laravel, no en `if` dispersos.

## Alternativas descartadas

- **Roles hardcoded (enum):** rígido, no escala a nichos distintos.
- **Permisos totalmente dinámicos (el admin inventa permisos):**
  ningún código puede evaluar `puede_teletransportarse`. Rompe la
  correspondencia permiso ↔ capacidad real.

## Consecuencias

- (+) Flexibilidad real: cada negocio ajusta roles a su operación.
- (+) Seguridad: todo permiso mapea a código existente.
- (+) El Dueño no puede ser lockeado por error (footgun evitado).
- (−) La UI de administración de roles debe explicar cada permiso;
  si no, el usuario configura a ciegas.
- (−) `spatie/laravel-permission` es una dependencia externa.
  Se evaluará en M1.3 contra una implementación propia.
