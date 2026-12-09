
### `DATABASE.md` (borrador)

```markdown
# DATABASE — Nexo Business

> **Estado:** Borrador — pendiente de discovery.

## Motor confirmado

PostgreSQL. Sin ORM alternativo. Eloquent es la única puerta de acceso.

## Entidades candidatas (a validar en discovery)

| Entidad | Rol | Notas |
|---------|-----|-------|
| `businesses` | Negocio (tenant) | Raíz del aislamiento multi-tenant. |
| `users` | Usuario global | Un usuario puede pertenecer a uno o varios negocios (por definir). |
| `business_user` | Pertenencia y rol | Pivote usuario ↔ negocio con rol asignado. |
| `roles` / `permissions` | Autorización | A definir en discovery. |
| `categories` | Categorías de producto | Por negocio. |
| `products` | Productos | Modelo base sin variantes en MVP, pero escalable. |
| `stock_movements` | Movimientos de inventario | Entrada/salida con trazabilidad. |
| `sales` / `sale_items` | Ventas y detalle | Con estado (completada / cancelada). |
| `audits` | Bitácora de operaciones | A definir modelo. |

## Reglas que ya podemos asumir

- Toda tabla de negocio lleva `business_id`.
- Toda operación crítica pasa por transacción de base de datos.
- Nunca se borra físicamente un movimiento de stock — se compensa.
