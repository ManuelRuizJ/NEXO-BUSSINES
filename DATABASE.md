
### `DATABASE.md` (borrador)

```markdown
# DATABASE — Nexo Business

> **Estado:** Borrador — pendiente de discovery.

## Motor confirmado

PostgreSQL. Sin ORM alternativo. Eloquent es la única puerta de acceso.

## Entidades confirmadas (modelo inicial)

| Entidad | Rol | Notas |
|---------|-----|-------|
| `users` | Usuario global | Email único. `is_superadmin` flag. Ver ADR 0003. |
| `businesses` | Negocio (tenant) | Raíz del aislamiento multi-tenant. |
| `business_user` | Pertenencia y rol | Pivote user ↔ business con `role_id`. Ver ADR 0002. |
| `roles` | Roles por negocio | Dueño (inmutable), Administrador, Cajero. Ver ADR 0004. |
| `permissions` | Catálogo global | Definido en código, sembrado a DB. Ver ADR 0004. |
| `role_permission` | Pivote rol ↔ permiso | Gestionado por la librería de permisos. |
| `categories` | Categorías de producto | Por negocio. |
| `products` | Productos | Modelo base sin variantes en MVP, pero escalable. |
| `stock_movements` | Movimientos de inventario | Entrada/salida con trazabilidad. |
| `sales` / `sale_items` | Ventas y detalle | Con estado (completada / cancelada). |
| `audits` | Bitácora de operaciones críticas | Auth, usuarios, roles, ajustes, cancelaciones. |

## Reglas confirmadas

- Toda tabla de negocio lleva `business_id` y pasa por `BusinessScope`.
- Toda operación crítica pasa por transacción de base de datos.
- Nunca se borra físicamente un movimiento de stock — se compensa.
- El rol Dueño tiene todos los permisos y no es editable.
- `users` es global, no lleva `business_id` directo.
