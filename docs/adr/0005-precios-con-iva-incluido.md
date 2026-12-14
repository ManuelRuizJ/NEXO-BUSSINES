# 0005 — Modelo de precios con IVA incluido

- **Fecha:** 2026-12-13
- **Estado:** Aceptada

## Contexto

Los pequeños y medianos negocios en México cotizan al cliente con IVA
incluido ("te cuesta $116 con todo"). Forzar precios sin IVA en DB y
agregar el 16% al final genera confusión operativa: el dueño escribe 100
pensando en el precio final, y la venta muestra 116. Rompe la confianza
en el sistema.

Además, el brief es explícito: **no modelamos CFDI ni obligaciones
fiscales reales.** Solo cálculo interno para reportes del negocio.

## Decisión

- Los precios de productos se almacenan en DB **con IVA incluido**.
- Cada negocio tiene un `iva_rate` configurable (default 16%).
- Al registrar una venta, el desglose se calcula:
  - `total` = suma de líneas (con descuentos aplicados).
  - `subtotal` = `total / (1 + iva_rate)`.
  - `iva_amount` = `total − subtotal`.
- Los reportes muestran total, subtotal e IVA por separado.
- **Todos los productos del negocio comparten la misma tasa de IVA** en MVP.
  Productos exentos (alimentos básicos, medicinas) son post-MVP.

## Alternativas descartadas

- **Precios sin IVA en DB (opción A):** técnicamente más limpio,
  operativamente confuso para el dueño. Choca con su modelo mental.
- **Sin IVA en MVP:** solo pospone el problema, y las ventas históricas
  quedarían sin desglose.

## Consecuencias

- (+) La operación coincide con cómo el dueño piensa.
- (+) Reportes desglosan IVA cuando el dueño lo necesite.
- (−) Cálculo con `float` puede generar céntimos de redondeo. Se usará
  `decimal`/`numeric` en PostgreSQL y redondeo explícito en la aplicación.
- (−) Productos exentos o con tasa distinta requerirán refactor post-MVP
  (campo `iva_rate` por producto o `tax_exempt` flag).