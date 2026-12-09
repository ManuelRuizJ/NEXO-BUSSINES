# 0003 — Alta híbrida con superadmin de plataforma

- **Fecha:** 2026-12-09
- **Estado:** Aceptada

## Contexto

Necesitamos definir cómo entran los negocios a la plataforma y quién
puede administrarla a nivel global.

## Decisión

Modelo híbrido:

1. **Self-service:** un dueño se registra, verifica su email, crea su negocio
   y queda como rol **Dueño** de ese negocio. Onboarding incluye seed de
   roles default y configuración mínima (nombre del negocio).
2. **Superadmin de plataforma:** flag `is_superadmin` en `users`,
   fuera de cualquier tenant. Sirve para soporte, diagnóstico y
   operaciones de plataforma (bans, resets).

Reglas de superadmin:

- **Por default no puede leer datos de negocio.** Solo accede a la
  administración de la plataforma (usuarios, negocios, estado).
- Acceder a datos de un negocio para soporte requiere una acción
  explícita **"entrar como soporte"** que:
  - Pide motivo.
  - Queda auditada (quién, cuándo, qué negocio, por qué).
  - Es temporal (sesión con TTL).

## Alternativas descartadas

- **Invite-only puro:** menos trabajo inicial, pero el producto no
  es vendible sin intervención manual. Pierdes también el ejercicio
  de diseñar onboarding, que es donde se define la primera impresión.
- **Solo superadmin crea negocios:** no escala y convierte al dev
  en cuello de botella operativo.

## Consecuencias

- (+) Producto vendible sin intervención manual del desarrollador.
- (+) Superadmin elimina la tentación de tocar `psql` a mano.
- (+) El modelo "superadmin con restricción + audit" es patrón real
  en SaaS B2B (Stripe, GitHub, Linear).
- (−) Más trabajo inicial: onboarding, verificación de email,
  rate limit anti-abuso en registro.
- (−) Superadmin mal diseñado = backdoor. Requiere disciplina:
  el default restrictivo no es negociable.
