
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
| `businesses` | Negocio (tenant) | Flags: `tracks_inventory`, `cancellations_enabled`, `cashier_can_cancel_same_day`, `iva_rate`. Ver ADRs 0005 y 0007. |
| `business_user` | Pertenencia y rol | Pivote user ↔ business con `role_id`. Ver ADR 0002. |
| `roles` | Roles por negocio | Dueño (inmutable), Administrador, Cajero. Ver ADR 0004. |
| `permissions` | Catálogo global | Definido en código. Ver ADR 0004. |
| `role_permission` | Pivote rol ↔ permiso | |
| `categories` | Categorías de producto | Por negocio. |
| `products` | Productos | `stock` nullable si `tracks_inventory = false`. `low_stock_threshold` opcional. |
| `stock_movements` | Movimientos de inventario | Solo si `tracks_inventory = true`. Auditados. |
| `sales` | Venta | Estado `completed` / `cancelled`. Totales (`total`, `subtotal`, `iva_amount`). |
| `sale_items` | Líneas de venta | `discount_percent` por línea. Snapshot de precio al momento de venta (no FK vivo). |
| `sale_payments` | Pagos de la venta | MVP: exactamente 1 fila por venta. Post-MVP: N filas = pago mixto. |
| `audits` | Bitácora de operaciones críticas | Auth, usuarios, roles, ajustes de stock, cancelaciones. |

## Reglas confirmadas

- Toda tabla de negocio lleva `business_id` y pasa por `BusinessScope`.
- Toda operación que toca ventas o stock pasa por transacción de DB.
- Nunca se borra físicamente un movimiento de stock — se compensa.
- El rol Dueño tiene todos los permisos y no es editable.
- `users` es global, no lleva `business_id` directo.
- `sale_items` guarda snapshot del precio y nombre del producto (por si el
  producto cambia después, la venta histórica no muta).
- `sale_payments` existe desde MVP aunque tenga 1 fila por venta (ADR 0006).
- Montos monetarios: `numeric(12, 2)` en PostgreSQL. Nunca `float`.