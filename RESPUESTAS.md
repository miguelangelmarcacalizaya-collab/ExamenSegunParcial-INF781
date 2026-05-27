# RESPUESTAS.md — Parte F

## ¿Por qué spatie/laravel-permission cachea los permisos?

Spatie cachea los permisos en memoria (usando el sistema de caché de Laravel)
para evitar consultas repetidas a la base de datos en cada request. Sin caché,
cada verificación de permiso (`hasPermissionTo`, middleware `permission:`) haría
al menos una consulta SQL, lo que degradaría el rendimiento en aplicaciones con
muchas rutas protegidas.

## ¿Qué problema de seguridad o consistencia aparece si olvidas limpiar la caché?

Si se modifica un permiso o rol en producción (por ejemplo, se revoca el permiso
'eliminar productos' al rol 'supervisor') pero no se ejecuta
`app()[PermissionRegistrar::class]->forgetCachedPermissions()`, el sistema
seguirá usando los permisos antiguos almacenados en caché. Esto significa que
un usuario cuyo acceso fue revocado **seguirá teniendo acceso** hasta que la
caché expire, creando una ventana de seguridad donde la autorización no refleja
el estado real de la base de datos.