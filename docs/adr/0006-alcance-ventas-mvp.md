# 0006 — Alcance del módulo de ventas en MVP

- **Fecha:** 2026-12-13
- **Estado:** Aceptada

## Contexto

El módulo de ventas es el corazón del producto. Definir qué entra en MVP
y qué se difiere evita dos errores: sobredimensionar el MVP hasta
hacerlo inentregable, o subdimensionarlo hasta hacerlo inútil.

## Decisión — dentro del MVP

- **Métodos de pago:** efectivo, tarjeta, transferencia. **Un método por
  venta.** Se modela en tabla `sale_payments` (aunque MVP solo permita 1
  pago por venta), para no reestructurar al agregar multi-pago.
- **Transferencia:** sin validación bancaria automatizada. Campo opcional
  `reference_number` en `sale_payments` para anotar folio/referencia.
  La captura del comprobante no se sube en MVP.
- **Descuento por línea:** cada `sale_items` puede tener `discount_percent`.
  El total de la línea = `precio × cantidad × (1 − discount_percent/100)`.
- **Cancelación:** permitida si `business.cancellations_enabled = true`.
  Requiere permiso `sales.cancel` que por default solo Dueño/Admin tienen.
  Opcionalmente, el negocio puede habilitar a cajeros con ventana de
  tiempo (ej. cancelar sus propias ventas del día).
- **Al cancelar:** se devuelve stock si `business.tracks_inventory = true`.
- **Reembolso:** no se modela en MVP. Solo se marca la venta como
  cancelada + nota. Reembolso real (tracking de devolución de dinero) post-MVP.

## Decisión — fuera del MVP (backlog post-MVP)

- Pago mixto (múltiples `sale_payments` por venta).
- Propina (registrada, no solo "nota").
- Validación automatizada de transferencias.
- Subida de comprobantes (imágenes/PDF).
- Descuentos por monto fijo (solo `%` en MVP).
- Devoluciones parciales (solo cancelación total en MVP).
- Integración con terminales de pago (Stripe, Clip, MercadoPago) — fuera del brief por ahora.

## Consecuencias

- (+) MVP usable en operación real de un comercio minorista.
- (+) `sale_payments` ya soporta multi-pago al relajar constraint.
- (−) Tabla `sale_payments` con constraint "exactamente 1 pago por venta"
  en MVP puede confundir al leerla (documentar por qué existe).
- (−) Propina ausente en MVP puede ser limitante para restaurantes; se
  prioriza en backlog post-MVP.