# ARCHITECTURE — Nexo Business

> **Estado:** Borrador — Fase 1 (Discovery).
> Se completa al aprobar la arquitectura

## Estilo arquitectónico confirmado

- **Monolito modular.** Regla del brief. Sin microservicios, sin Kubernetes, sin brokers en esta etapa.
- **SaaS multi-negocio (multi-tenant) desde el día 1.**
- **Auditoría como ciudadano de primera clase** (operaciones críticas registradas).

## Stack

- PHP + Laravel + Eloquent.
- React + TypeScript + Inertia + Tailwind + shadcn/ui.
- PostgreSQL.
- Docker + Docker Compose para desarrollo.
- Git + GitHub + GitHub Actions (mínimo al inicio).

## Diagrama de contexto (preliminar)

```mermaid
graph LR
    U[Dueño / Administrador / Cajero] -->|HTTPS| W[Nexo Business<br/>Laravel + Inertia + React]
    W -->|SQL| DB[(PostgreSQL)]
```

## Decisiones arquitectónicas confirmadas

- **Multi-tenant N:N** con pivote `business_user`. Ver ADR 0002.
- **Alta híbrida** self-service + superadmin de plataforma. Ver ADR 0003.
- **Roles configurables** con catálogo fijo de permisos. Ver ADR 0004.
- **Auditoría** de operaciones críticas (no de cada venta). Ver ronda 1.

## Pendiente de decidir (se resolverá en discovery)

- [ ] Cómo se modela la auditoría (custom vs `spatie/laravel-activitylog`).
- [ ] Cómo se modelan roles y permisos en código (custom vs `spatie/laravel-permission`).
- [ ] Comunicación entre Inertia y Laravel (props por página vs API interna).
- [ ] Modelo inicial de productos (con espacio para variantes futuras).
- [ ] Estrategia de tests (Pest vs PHPUnit — se decide en M1.3).
- [ ] Flujo de venta (pago mixto, descuentos, propina). Ver ronda 2.
- [ ] Modelo de inventario (cuándo se descuenta, ajustes manuales). Ver ronda 2.
- [ ] Política de cancelaciones y devoluciones. Ver ronda 2.
- [ ] Modelo de impuestos (IVA incluido vs desglosado). Ver ronda 2.
