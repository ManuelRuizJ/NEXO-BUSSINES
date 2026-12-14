# 0007 — Inventario opcional por negocio

- **Fecha:** 2026-12-13
- **Estado:** Aceptada

## Contexto

No todos los negocios quieren llevar inventario. Algunos venden servicios,
otros operan informalmente y no quieren fricción, otros no tienen volumen
suficiente. Forzar inventario a todos reduce adopción sin beneficio.

## Decisión

Feature flag por negocio: `businesses.tracks_inventory` (boolean, default `true`).

**Si `tracks_inventory = false`:**
- `products.stock` es `nullable` y no se muestra en UI.
- No se crean `stock_movements` al vender.
- No hay alertas de stock bajo.
- El módulo "Inventario" no aparece en el menú del negocio.

**Si `tracks_inventory = true`:**
- Al registrar venta, `stock` se decrementa en transacción con la venta.
- **Vender sin stock suficiente se permite solo con el permiso `inventory.override`.**
  Si el usuario no lo tiene, la venta se bloquea con mensaje claro.
  Si lo tiene, ve un aviso visual y confirma para proceder.
- El permiso `inventory.override` es asignable por el admin del negocio
  (modificable como cualquier otro permiso del catálogo).
- Ajustes manuales de stock van auditados y requieren permiso
  `inventory.adjust`.
- Alertas de stock bajo configurables por producto (`low_stock_threshold`).

## Alternativas descartadas

- **Siempre inventario:** fricción innecesaria para negocios sin necesidad.
- **Toggle por producto:** granularidad excesiva para MVP. Post-MVP si hay demanda.
- **Bloquear venta sin stock:** choca con operación informal; añadiría
  fricción al momento más sensible (la venta).

## Consecuencias

- (+) Adopción sin fricción para negocios informales.
- (+) Ejercicio de feature flag per-tenant (patrón importante en SaaS).
- (−) Dos rutas de código en ventas: "afecta stock" vs "no afecta".
  Requiere tests dedicados para ambas.
- (−) Migrar de `false` a `true` después: los productos no tienen stock
  inicial. Necesita flujo de inicialización (carga masiva o ajuste manual).
- (−) UI debe ser clara cuando inventario está apagado para no confundir.
- (−) Vender sin stock ya no es "siempre permitido": requiere permiso.
  Esto añade fricción controlada y evita que un cajero sin capacitación
  venda productos que no existen, pero permite al dueño delegar.