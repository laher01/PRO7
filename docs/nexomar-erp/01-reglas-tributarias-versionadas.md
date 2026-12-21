# NEXOMAR ERP — Fase 1: parámetros tributarios versionados (diseño inicial)

Estado: diseño en rama de desarrollo. NO conectado a facturación, NO desplegado.

## Objetivo
Actualizar tasas, catálogos y vigencias desde una consola administrativa **sin editar el código** cuando la naturaleza del cambio lo permita. Las obligaciones legales no se infieren de una tasa aislada.

## Modelo propuesto
- `tax_rule_versions`: id UUID, tenant_id (o NULL para regla global), rule_code, version, legal_source_url, published_at, effective_from, effective_until (exclusivo), operation_type, tax_scope, conditions_json, result_json, status (draft/reviewed/approved/active/retired), created_by, reviewed_by, approved_by, approved_at, checksum.
- `tax_catalog_versions`: catálogo, versión, fuente, fecha de vigencia, datos validados y checksum.
- `tax_change_audit`: actor, acción, motivo, regla, versión anterior/nueva, timestamp, hash de evidencia.
- `tax_rule_test_cases`: entrada, salida esperada, versión de regla, evidencia y resultado.

## Invariantes
1. Reglas activas inmutables: editar crea una versión nueva.
2. No solapar vigencias para la misma combinación de empresa, operación y condiciones; resolver precedencia explícitamente.
3. Evaluar con fecha de operación y parámetros jurídicamente relevantes; nunca solo por nombre de especie.
4. Un documento emitido conserva regla aplicada, versión, base, tasa, resultado y referencia legal.
5. Ninguna norma detectada se activa sola: requiere revisión, aprobación y pruebas.
6. Ninguna regla local puede alterar arbitrariamente un requisito obligatorio de SUNAT.
7. Cualquier fallo de evaluación bloquea emisión en vez de asignar tasa cero por defecto.
8. Catálogos y tasas se validan contra fuentes oficiales antes de aprobar.
9. Activación con autorización y registro auditable; acceso segregado por empresa.
10. Reversión crea una versión correctiva; no reescribe facturas históricas.

## Casos mínimos de prueba
- Antes/en/después de la fecha de vigencia.
- Empresa A vs empresa B; no filtrar información entre ellas.
- Detracción hidrobiológica: supuesto comprendido/no comprendido, condiciones de permiso y listado aplicable.
- Retención: agente designado a fecha de operación, exclusiones y coexistencia con SPOT.
- Descuentos, moneda, redondeo y documentos relacionados.
- Reglas superpuestas, sin regla, fechas inválidas y manipulación de parámetros.
- Documentos históricos mantienen cálculo original tras activar una nueva versión.
- Usuario sin permisos no puede aprobar ni activar.

## Criterios de aceptación
- Todas las pruebas unitarias, de integración y regresión tributaria aprobadas.
- Validación de las fuentes legales, catálogos y fechas por responsable autorizado.
- Auditoría completa de cambios y restauración comprobada.
- Sin efectos sobre PRO7 main ni sobre facturación existente.
- No hay publicación, fusión o despliegue sin autorización del usuario.

## Implementación posterior
1. Diseñar migraciones en el nuevo stack, no migrar datos reales todavía.
2. Crear motor puro de evaluación de reglas con entradas tipadas.
3. Crear API administrativa con autorización, revisión de cuatro ojos y vista previa.
4. Integrar gradualmente con el generador de documentos y probar en ambiente aislado.
5. Solo después de la aprobación general, preparar distribución al VPS exclusivo.
