# ROADMAP — Nexo Business

> Este documento describe la evolución del proyecto por etapas.
> No se modifica sin justificación explícita (ver ADR correspondiente).

## Estado actual

- **Etapa:** 1 — Aplicación de negocio y Laravel
- **Fase interna:** Fase 0 — Bootstrap del repositorio
- **Hito en curso:** M1.1 Bootstrap

---

## Etapa 1 — Aplicación de negocio y Laravel

Objetivo: construir el MVP funcional de Nexo Business con Laravel, React, Inertia y PostgreSQL.

### Milestones

| # | Milestone | Estado |
|---|-----------|--------|
| M1.1 | Bootstrap del repositorio y documentación base | completado |
| M1.2 | Discovery: requisitos, arquitectura y modelo de datos aprobados | completado |
| M1.3 | Setup técnico: Laravel + Docker + PostgreSQL + CI mínima | completado |
| M1.4 | Autenticación y base multi-tenant | completado |
| M1.5 | Roles, permisos y gestión de usuarios | pendiente |
| M1.6 | Productos y categorías | ⏳ pendiente |
| M1.7 | Inventario y movimientos de stock (condicional a `tracks_inventory`) | ⏳ pendiente |
| M1.8 | Ventas (métodos de pago, descuentos, cancelaciones) | ⏳ pendiente |
| M1.9 | Reportes básicos y auditoría | ⏳ pendiente |
| M1.10 | Endurecimiento: pruebas, seguridad, documentación | ⏳ pendiente |
**Alcance funcional del MVP (confirmado en discovery):**
- Multi-negocio (SaaS desde el día 1).
- Auth, roles y permisos por negocio.
- Productos, categorías e inventario por unidad.
- Registro de ventas con actualización consistente de stock.
- Reporte de ventas del día y reporte de inventario.
- Auditoría de operaciones críticas.

**Fuera del MVP (backlog post-MVP):**
- Variantes (talla/color), venta por peso, servicios.
- Clientes y proveedores avanzados, compras.
- Cancelaciones y devoluciones complejas.
- Facturación fiscal (CFDI) — no se promete sin diseño explícito.

**Backlog post-MVP confirmado (de discovery):**
- Pago mixto (múltiples `sale_payments` por venta).
- Propina registrada en ventas.
- Validación/upload de comprobantes de transferencia.
- Descuentos por monto fijo (además de %).
- Devoluciones parciales.
- Productos exentos de IVA o con tasa distinta.
- Variantes de producto (talla/color).
- Venta por peso / unidad de medida.

---

## Etapa 2 — Linux y administración de servidor

Deliverable: aplicación desplegada en un servidor Linux correctamente configurado (SSH, systemd, Nginx, HTTPS, backups).

## Etapa 3 — Observabilidad

Deliverable: Prometheus + Grafana + logging centralizado + alertas básicas sobre la aplicación y la infraestructura.

## Etapa 4 — DevOps y automatización

Deliverable: CI/CD completo, Terraform + Ansible, Kubernetes solo con justificación.

## Etapa 5 — Redes y nube

Deliverable: comprensión sólida de la red que soporta la aplicación y primeros pasos con AWS o Azure.
