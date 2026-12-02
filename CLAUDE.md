# CLAUDE.md — Simulador Financiero InnovaTecNM

Guía del proyecto para agentes. Las reglas generales de Laravel Boost (PHP, Pint, PHPUnit, Artisan) están en `AGENTS.md`: léelo y síguelo también.

## Qué es

Aplicación web para evaluar la **viabilidad financiera de proyectos de innovación** (contexto TecNM / InnovaTecNM, Instituto Tecnológico de Ciudad Altamirano). El usuario llena un asistente de 8 etapas y obtiene estado de resultados a 5 años, flujo neto de efectivo, VPN, TIR, punto de equilibrio, periodo de recuperación y gráficas por escenario (Pesimista / Conservador / Optimista). Los usuarios con sesión pueden guardar sus evaluaciones en la base de datos.

La interfaz, el código de dominio y los mensajes están en **español**. Mantén ese idioma en nombres de dominio, textos de UI y mensajes de respuesta.

## Stack

| Capa | Tecnología |
|---|---|
| Backend | PHP 8.4 (Herd), Laravel 13.x, Laravel Breeze (auth con Blade) |
| BD | MySQL `simulador_financiero` (`.env`); SQLite en memoria para pruebas (`phpunit.xml`) |
| Sesión / caché / colas | driver `database` |
| Frontend | Blade + Tailwind CSS 3 (vía PostCSS) + Alpine.js (Breeze), compilado con Vite 8 |
| Lógica del simulador | JavaScript puro (clases ES) en `public/js/`, **no** pasa por Vite |
| Gráficas | Chart.js desde CDN (jsDelivr) |
| Pruebas | PHPUnit 12 |
| Formato | Laravel Pint |

Nota: `package.json` incluye `@tailwindcss/vite` (v4), pero no se usa. Tailwind 3 se carga con `postcss.config.js` + `tailwind.config.js`.

## Comandos

```sh
composer run setup                # instalación inicial (deps, key, migrate, npm build)
composer run dev                  # entorno de desarrollo (php artisan dev)
npm run dev / npm run build       # assets de Vite
php artisan test --compact        # pruebas PHP
npm run test:js                   # pruebas del motor financiero (JS)
vendor/bin/pint --dirty --format agent   # formato después de tocar PHP
php artisan route:list --except-vendor
```

El sitio se sirve con Laravel Herd (`APP_URL=http://localhost:8000`).

## Arquitectura

### Backend (delgado)

- `routes/web.php`
  - `GET /` → `SimuladorController@index` (`simulador.index`), público.
  - Con middleware `auth`:
    - `GET /dashboard` → mismo `index` (`dashboard`).
    - `POST /api/guardar-proyecto` → `SimuladorController@guardarProyecto` (`simulador.guardar`). Vive en `web.php`, así que usa sesión y CSRF, aunque el prefijo sea `api/`.
    - `GET /api/proyectos` → `listarProyectos` (`simulador.proyectos.index`): devuelve `ProyectoResumenResource` para el modal "Mis Proyectos".
    - `GET /api/proyectos/{proyecto}` → `mostrarProyecto` (`simulador.proyectos.show`): devuelve `ProyectoSimuladorResource`, que es el proyecto con la **misma forma que `SimuladorData`** (nulls → `""`, decimales → números, `empleados_nomina` → `Sí`/`No`/`""`). Responde 404 si el proyecto no es del usuario.
    - `DELETE /api/proyectos/{proyecto}` → `eliminarProyecto` (`simulador.proyectos.destroy`): manda el proyecto a la **papelera** (soft delete; `Proyecto` usa `SoftDeletes`) y responde `{success, message, total}`; 404 si no es suyo. Los activos y productos se conservan; la cascada de las tablas hijas solo actúa con `forceDelete()`.
    - `GET /api/proyectos/papelera` → `listarPapelera` (`simulador.proyectos.papelera`) y `POST /api/proyectos/{proyecto}/restaurar` → `restaurarProyecto` (`simulador.proyectos.restore`, responde `{success, message, total, proyecto}`).
    - `DELETE /api/proyectos/{proyecto}/definitivo` → `eliminarDefinitivamente` (`simulador.proyectos.force-destroy`): `forceDelete()` de un proyecto **que ya está en la papelera** (404 si está activo o es ajeno). Borra en cascada sus activos y productos y responde `{success, message, papelera}`.
    - En la UI, el botón 🗑 de cada fila de "Mis Proyectos" pide confirmación en la misma fila (`pedirEliminarProyecto` → `eliminarProyectoGuardado`), y debajo de la lista está la sección "🗑 Papelera" (`htmlPapelera`) con "↩ Recuperar" (`restaurarProyectoEliminado`) y "Eliminar definitivamente" (`pedirBorradoDefinitivo` → `borrarProyectoDefinitivamente`, también con confirmación en la fila). Solo puede haber una confirmación abierta a la vez. Si se borra el proyecto en pantalla, `this.data.proyecto_id` vuelve a `null`.
    - Todas las consultas `$user->proyectos()` excluyen automáticamente los de la papelera; usa `withTrashed()`/`onlyTrashed()` cuando los necesites. No hay purga automática de la papelera.
    - `GET|PATCH|DELETE /profile` → `ProfileController` (Breeze).
    - `PUT /profile` → `ProfileController@actualizarDesdeModal` (`profile.update-json`, `throttle:6,1`): actualización en JSON para el modal "👤 Mi perfil" (`#modalPerfil` en `simulador.blade.php`, que se abre desde el nombre del usuario en el encabezado). `ActualizarPerfilRequest` pide `password_actual` (regla `current_password`) solo si cambia el correo o la contraseña, y la nueva contraseña requiere `password_confirmation`.
  - `routes/auth.php` tiene las rutas estándar de Breeze.
- `bootstrap/app.php`: las excepciones se devuelven como JSON cuando la ruta es `api/*` o la petición espera JSON.
- `app/Http/Controllers/SimuladorController.php`
  - `index()` carga los `Proyecto` del usuario autenticado (o una colección vacía) y renderiza la vista `simulador`.
  - `guardarProyecto(GuardarProyectoRequest)` valida todo el estado de `SimuladorData` y, en una transacción, hace `updateOrCreate` por `id` (`proyecto_id`) + `user_id`. Luego **reemplaza** las filas de `proyecto_activos` y `proyecto_productos`. Además guarda el payload crudo en `datos_simulador` como respaldo. Responde con `{success, message, proyecto_id}` o, ante un error, con `{success:false, error}` y un mensaje genérico (el detalle se registra con `report()`).
- `app/Http/Requests/GuardarProyectoRequest.php`: las reglas de validación y la traducción de camelCase (JS) a snake_case (BD), con `atributosProyecto()`, `partidasActivo()` y `productosCatalogo()`. Las listas permitidas (`CATEGORIAS_ACTIVO`, `ESCENARIOS`, `MODALIDADES`, `REGIMENES`) duplican valores de `SimuladorData.js` y de `simulador.blade.php`: si cambian allá, cámbialas aquí.

### Base de datos (mapeo con `SimuladorData`)

- `proyectos` (`App\Models\Proyecto`, con `user()`, `activos()` y `productos()`; `User` tiene `proyectos()`). Cada columna corresponde a un campo de `SimuladorData`:
  - Identidad: `nombre_empresa`, `nombre_equipo`, `integrantes`.
  - Perfil: `categoria`, `giro`, `mercado`, `modelo_ingresos`, `necesidad`, `escenario`, `modalidad`, `regimen` y `empleados_nomina` (bool nullable: `Sí`→true, `No`→false, sin responder→null).
  - Tasas: `cap_propio_pct`, `tmar_pct`, `tasa_prestamo_pct`, `inflacion_pct`, `vida_util_anios`, `meses_cap_trabajo`.
  - `gastosFijos.*` → `gasto_renta`, `gasto_nomina_ventas`, `gasto_sueldos_admin`, `gasto_contabilidad`, `gasto_servicios`, `gasto_marketing`, `gasto_mantenimiento`.
  - `singleProduct.*` → `producto_mp1`, `producto_mp2`, `producto_empaque`, `producto_comision`, `producto_mano_obra`, `producto_precio`, `producto_volumen_anual`.
  - Resumen: `vpn`, `tir`, `es_viable`. Respaldo crudo: `datos_simulador` (json). Papelera: `deleted_at` (soft delete).
- `proyecto_activos` (`ProyectoActivo`) ← `assets[]`: `orden`, `categoria` (`cat`), `concepto`, `cantidad` (`cant`), `costo_unitario` (`costo`).
- `proyecto_productos` (`ProyectoProducto`) ← `catalogItems[]`: `orden`, `nombre`, `costo_unitario` (`costoUnit`), `precio_publico` (`precioPub`), `ventas_mes` (`ventasMes`).
- El `id` de las filas en JS (`Date.now()`) no se guarda: el orden se conserva en `orden`. Ambas tablas hijas tienen borrado en cascada desde `proyectos`, y `proyectos` desde `users`.
- Todo modelo tiene su factory (`ProyectoFactory` con los estados `viable()` y `noViable()`, `ProyectoActivoFactory`, `ProyectoProductoFactory`).
- `app/Models/User.php`: modelo de Breeze; usa los atributos PHP `#[Fillable]` y `#[Hidden]`.

### Frontend del simulador (donde está casi toda la lógica)

Vista principal: `resources/views/simulador.blade.php`, un archivo monolítico de unas 780 líneas con header, portada, etapas, dashboard y modales. Al final carga tres scripts en este orden (el orden importa, porque son clases globales):

1. `public/js/SimuladorData.js`: **estado y catálogos**. Contiene los catálogos estáticos (`CATALOGO_CATEGORIAS` con tasas de crecimiento por escenario, `CATALOGO_GIROS` con vida útil, `CATALOGO_MERCADOS` con meses de capital de trabajo, `CATALOGO_MODELOS_INGRESO` con su bono de crecimiento, `CATALOGO_NECESIDADES` con la TMAR sugerida, `ASSET_CATEGORIES` y `STAGE_META`). `reiniciar()` define la forma del estado (assets, gastosFijos, singleProduct, catalogItems, etc.).
2. `public/js/MotorFinanciero.js`: **motor de cálculo puro**. `calcular(escenario?)` devuelve un objeto grande con todas las métricas. Reglas clave:
   - Horizonte de 5 años; los arreglos tienen el índice 0 como año de inversión.
   - Inversión inicial = activo fijo + activo diferido + capital de trabajo (meses × gasto fijo mensual).
   - CCPP = %propio × TMAR + %deuda × tasa del préstamo. Es la tasa de descuento del VPN.
   - Crecimiento del volumen según el escenario de la categoría (+ el bono del modelo de ingresos, salvo en el escenario pesimista). La inflación se aplica a los costos variables unitarios y a los costos fijos.
   - ISR: 30% (Persona Moral / PF Actividad Empresarial), 2% (RESICO). PTU 10% y carga patronal 30% sobre la nómina solo si `empleadosNomina === "Sí"`.
   - La depreciación es en línea recta sobre el activo fijo durante `vidaUtilAnios`.
   - La TIR se calcula por bisección en [-0.95, 10]. Proyecto viable = VPN > 0, inversión > 0 y ventas > 0.
   - Hay dos modalidades de costeo: "Un solo Producto" o catálogo con precio y costo ponderados.
3. `public/js/SimuladorUI.js` (unas 1300 líneas): **controlador de la UI**. Se encarga de la navegación entre etapas y subpasos, las validaciones por etapa (`validarEtapaEspecifica`), el render de tablas, las 4 gráficas Chart.js, los toasts y `guardarProyectoBD()` (fetch con `X-CSRF-TOKEN` desde `<meta name="csrf-token">`). Al final expone **puentes globales** en `window.*` (`goToStage`, `addAssetRow`, `guardarProyectoBD`, …) que usan los `onclick=""` del HTML. Si agregas un método llamado desde el HTML, agrega también su puente.
   - Mis Proyectos: `abrirModalProyectos()` hace fetch al listado y lo pinta en `#proyectosModal` (definido en `simulador.blade.php` dentro de `@auth`). `cargarProyectoGuardado(id)` hace `reiniciar()` + `Object.assign` sobre `this.data`, conserva `proyecto_id` (los guardados posteriores actualizan ese proyecto) y salta a la Etapa 7 (`cambiarEtapa` se detiene en la primera etapa incompleta). `SimuladorData.reiniciar()` pone `proyecto_id = null`, así que "Reiniciar captura" crea un proyecto nuevo al guardar.
   - Al interpolar datos del usuario en HTML usa `this.escaparHtml()`.

Etapas (`STAGE_META`): 0 Portada · 1 Identidad · 2 Perfil estratégico · 3 Tasas · 4 Activos · 5 Gastos fijos · 6 Costos/Precios · 7 Resultados · 8 Gráficas.

Estilos: `resources/css/app.css` (Tailwind, fuerza el modo claro y define animaciones) y `public/estilos.css`. En las vistas del simulador abundan los estilos inline.

**Ojo con Tailwind:** `tailwind.config.js` solo escanea `resources/**`, así que las clases que únicamente aparecen en `public/js/*.js` **no se compilan**. En el HTML que generes desde JS usa clases que ya existan en las vistas Blade, o estilos inline. Mientras `npm run build` siga roto, las clases **nuevas en Blade tampoco se compilan**: antes de usarlas, comprueba que existan en `public/build/assets/*.css`. Por ejemplo, `md:flex` y `lg:flex` no existen y `sm:flex` sí.

### Vistas

- `simulador.blade.php`: la vista que **realmente se usa**.
- `index.blade.php`, junto con `layout/header`, `layout/modales`, `etapas/portada`, `etapas/etapas_wizard` y `etapas/dashboard`: una versión modular alternativa del mismo simulador que **ningún controlador renderiza** (posible código muerto o refactor a medias). Antes de editar, confirma con el usuario cuál es la versión vigente.
- `layouts/guest.blade.php`, `auth/login.blade.php` y `auth/register.blade.php`: rediseñados con la identidad del simulador (fondo degradado índigo, logo TecNM, tarjeta `rounded-3xl`, textos en español, botón "Mostrar" contraseña con `alternarPassword()` definido en el layout). Las demás vistas de `auth/*` heredan el layout; su contenido es el de Breeze, traducido con `lang/es.json`.
- `profile/*`, `layouts/app.blade.php`, `layouts/navigation.blade.php`, `components/*`, `dashboard.blade.php`: los andamios de Breeze.
- **Traducciones (`APP_LOCALE=es`):**
  - `lang/es/validation.php`: todas las reglas de Laravel 13, más los nombres de los campos de Breeze en `attributes`.
  - `lang/es/auth.php`, `passwords.php` y `pagination.php`.
  - `lang/es.json`: las cadenas `__('...')` de las vistas de Breeze y de los correos de restablecer contraseña y verificar correo. Si agregas un `__('Texto')` nuevo en inglés, agrégalo también aquí.
  - Los Form Requests del simulador (`GuardarProyectoRequest`, `ActualizarPerfilRequest`) tienen además sus propios `messages()` y `attributes()`, que tienen prioridad.
  - `APP_FALLBACK_LOCALE=en`: lo que no esté traducido sale en inglés.

## Pruebas

La documentación detallada (catálogo de cada prueba, datos de prueba, fallos conocidos y huecos de cobertura) está en `pruebas.md`. Si agregas o cambias pruebas, actualízala.

- `tests/Feature/Auth/*` y `ProfileTest`: las pruebas de Breeze.
- `tests/Feature/ProfileUpdateTest.php`: prueba el modal de perfil (`PUT /profile`): contraseña actual obligatoria al cambiar el correo o la contraseña, confirmación, límite de intentos y que el modal solo se muestre con sesión.
- `tests/Feature/SimuladorControllerTest.php`: prueba la vista, el listado por usuario, que cada campo llegue a su columna, las tablas hijas (orden, reemplazo al actualizar, cascada), la protección contra sobrescribir proyectos ajenos y las validaciones.
- `tests/Feature/MisProyectosTest.php`: prueba el listado, la carga, la papelera, la recuperación y el borrado definitivo. Incluye un ida y vuelta (guardar → cargar devuelve el mismo estado de `SimuladorData`), la propiedad del proyecto (404), los nulls → `""` y los tipos numéricos.
- `tests/Feature/ProyectoTest.php`: prueba los casts y el borrado en cascada desde el usuario.
- `tests/js/MotorFinanciero.test.mjs`: pruebas del motor y del estado del simulador con `node:test` (sin dependencias nuevas). Cargan `public/js/*.js` en un contexto `node:vm`. Se ejecutan con `npm run test:js`.
- SQLite no respeta la precisión de `decimal`, así que no hagas aserciones de redondeo de `vpn`/`tir` contra la BD de pruebas.
- `tests/Feature/VistasAutenticacionTest.php`: prueba el login y el registro rediseñados (textos y campos que espera Breeze) y que los mensajes de Laravel salgan en español.
- Estado al 2026-11-27: pasan todas. PHPUnit corre 96 y JS corre 38.

## Problemas conocidos / deuda técnica

- `node_modules` está dañado: falta el binario nativo de rolldown (`@rolldown/binding-*`) y `node_modules/.bin/*` no tiene permiso de ejecución, así que `npm run build` falla. Se arregla borrando `node_modules` y `package-lock.json` y luego corriendo `npm install`.
- Las métricas (VPN, TIR, viabilidad) se calculan en el cliente y el servidor confía en ellas, sin recalcularlas.
- Chart.js se carga sin versión fija en `simulador.blade.php` (`cdn.jsdelivr.net/npm/chart.js`).

## Convenciones para cambios

- Lógica financiera → `MotorFinanciero.js` (mantenla pura, sin DOM). Catálogos y estado → `SimuladorData.js`. DOM y eventos → `SimuladorUI.js`.
- Si agregas o cambias un campo en `SimuladorData`, actualiza también la migración (una nueva, no edites las ya ejecutadas), `Proyecto::$fillable`, `GuardarProyectoRequest` (reglas + mapeo) y `SimuladorControllerTest`.
- Usa rutas con nombre (`route()`) en Blade. El fetch de guardado usa hoy la URL literal `/api/guardar-proyecto`.
- No cambies dependencias sin aprobación.
