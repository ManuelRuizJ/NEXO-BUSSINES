# 0001 — Usar Architecture Decision Records (ADR)

- **Fecha:** 2026-12-08
- **Estado:** Aceptada
- **Contexto:** El proyecto evoluciona por etapas y múltiples sesiones.
  Las decisiones técnicas se pierden si solo viven en conversaciones.
- **Decisión:** Registrar cada decisión arquitectónica significativa como un ADR
  en `docs/adr/`, numerado secuencialmente y con estado (propuesta / aceptada / reemplazada).
- **Alternativas consideradas:**
  - Solo documentar en `ARCHITECTURE.md`: se vuelve inmanejable y pierde el *porqué*.
  - Wiki externa: se desincroniza del código.
- **Consecuencias:**
  - (+) Historial de decisiones auditables y contextualizadas.
  - (+) Facilita continuar en nuevas sesiones o con otros modelos.
  - (−) Requiere disciplina: cada decisión importante implica un archivo nuevo.
