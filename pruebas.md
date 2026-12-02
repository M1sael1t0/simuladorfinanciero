# Pruebas — Simulador Financiero InnovaTecNM

Este documento describe las pruebas automatizadas del proyecto: qué cubren, cómo se ejecutan, qué datos usan, qué fallos se conocen y qué falta por cubrir.

> Última revisión: 2026-11-27.

---

## 1. Resumen

| Suite | Herramienta | Archivos | Pruebas | Resultado |
|---|---|---|---|---|
| Backend (PHP) | PHPUnit 12 vía `php artisan test` | 14 | 96 (346 aserciones) | ✅ 96 pasan |
| Motor financiero (JS) | `node:test` (Node 22, sin dependencias) | 1 | 38 en 8 grupos | ✅ 38 pasan |
| **Total** | | **15** | **134** | **✅ 134 pasan** |

Hoy no hay fallos conocidos (ver [sección 6](#6-fallos-conocidos)).

Las pruebas propias del simulador (sin contar las de Breeze ni el modal de perfil) suman **88**:

| Área | Archivo | Pruebas |
|---|---|---|
| Cálculo financiero (VPN, TIR, estado de resultados, PE…) | `tests/js/MotorFinanciero.test.mjs` | 38 |
| Guardado de evaluaciones y vista del simulador | `tests/Feature/SimuladorControllerTest.php` | 22 |
| Listado, carga, papelera, recuperación y borrado definitivo en "Mis Proyectos" | `tests/Feature/MisProyectosTest.php` | 25 |
| Modelo `Proyecto` | `tests/Feature/ProyectoTest.php` | 3 |

---

## 2. Cómo ejecutarlas

```sh
# Todas las pruebas PHP
php artisan test --compact

# Solo un archivo o una prueba
php artisan test --compact tests/Feature/MisProyectosTest.php
php artisan test --compact --filter=test_a_saved_project_loads_back_with_the_same_simulator_state

# Por suite de phpunit.xml
php artisan test --testsuite=Feature

# Atajo de Composer (limpia la caché de configuración antes)
composer test

# Pruebas del motor financiero en JavaScript
npm run test:js
# equivalente directo:
node --test 'tests/js/**/*.test.mjs'

# Solo un grupo o prueba de JS (por nombre)
node --test --test-name-pattern="calcIRR" 'tests/js/**/*.test.mjs'
```

`npm run test:js` funciona aunque `node_modules` esté dañado, porque solo usa Node; ver [sección 8](#8-notas-del-entorno).

---

## 3. Entorno de pruebas

### PHP (`phpunit.xml`)

Las pruebas **no tocan la base MySQL de desarrollo**:

| Variable | Valor en pruebas | Efecto |
|---|---|---|
| `DB_CONNECTION` / `DB_DATABASE` | `sqlite` / `:memory:` | BD en memoria, recreada por cada prueba con `RefreshDatabase` |
| `SESSION_DRIVER` | `array` | Sesión en memoria |
| `CACHE_STORE` | `array` | Caché en memoria |
| `QUEUE_CONNECTION` | `sync` | Las colas se ejecutan al instante |
| `MAIL_MAILER` | `array` | No se envían correos |
| `BCRYPT_ROUNDS` | `4` | Hash de contraseñas más rápido |

Las suites declaradas son `Unit` (`tests/Unit`) y `Feature` (`tests/Feature`).

### JavaScript

Los archivos de `public/js/` son *scripts clásicos*: definen clases globales y no tienen `export`. La prueba los concatena y los ejecuta dentro de un contexto aislado de `node:vm`, como lo haría el navegador. Así se prueban los archivos reales sin modificarlos ni añadir un bundler:

```js
const fuente = readFileSync("SimuladorData.js") + readFileSync("MotorFinanciero.js")
  + ";globalThis.SimuladorData = SimuladorData; globalThis.MotorFinanciero = MotorFinanciero;";
vm.runInContext(fuente, vm.createContext({}));
```

`SimuladorUI.js` **no** se carga, porque depende del DOM.

---

## 4. Estructura

```
tests/
├── TestCase.php                        # Base de las pruebas Feature (Laravel)
├── Unit/
│   └── ExampleTest.php                 # Ejemplo de Laravel
├── Feature/
│   ├── Auth/                           # Pruebas de Laravel Breeze (18)
│   ├── ExampleTest.php                 # GET / responde 200
│   ├── ProfileTest.php                 # Perfil de Breeze (5)
│   ├── ProfileUpdateTest.php           # Modal de perfil, PUT /profile (12)
│   ├── ProyectoTest.php                # Modelo Proyecto (3)
│   ├── SimuladorControllerTest.php     # Vista y guardado (22)
│   ├── VistasAutenticacionTest.php     # Login, registro y traducciones al español (9)
│   └── MisProyectosTest.php            # Listado, carga, papelera y borrado definitivo (25)
└── js/
    └── MotorFinanciero.test.mjs        # SimuladorData + MotorFinanciero (38)
```

Las pruebas del backend del simulador son de tipo *Feature* aunque prueben unidades pequeñas, como los casts del modelo. Lo hacen así porque necesitan la base de datos y el contenedor de Laravel, y así lo indica la guía del proyecto (`AGENTS.md`).

---

## 5. Catálogo de pruebas

### 5.1 Motor financiero — `tests/js/MotorFinanciero.test.mjs` (38)

#### Escenario base calculado a mano

La mayoría de las pruebas parten de `crearDatosBase()`, un proyecto cuyos resultados se pueden verificar con calculadora:

| Concepto | Valor |
|---|---|
| Activo fijo (maquinaria) | $100,000 |
| Activo diferido (constitución) | $10,000 |
| Gasto fijo mensual (renta) | $10,000 → $120,000 anual |
| Capital de trabajo | 2 meses × $10,000 = $20,000 |
| **Inversión inicial** | **$130,000** |
| Financiamiento | 100 % capital propio, TMAR 15 % → **CCPP 15 %** |
| Producto único | precio $100, costo variable $40, 5,000 unidades/año |
| Fiscal | Persona Moral (ISR 30 %), sin nómina (sin PTU ni carga patronal), inflación 0 % |
| Depreciación | 5 años → $20,000/año |

Con esos datos, el año 1 queda así:

| Concepto | Cálculo | Resultado |
|---|---|---|
| Ingresos | 5,000 × 100 | 500,000 |
| Costos variables | 5,000 × 40 | 200,000 |
| Utilidad bruta | | 300,000 |
| UAI | 300,000 − 120,000 − 20,000 | 160,000 |
| ISR (30 %) | | 48,000 |
| Utilidad neta | | 112,000 |
| Flujo operativo | 112,000 + 20,000 | **132,000** |
| Punto de equilibrio | 120,000 / (100 − 40) | **2,000 u** ($200,000) |
| Recuperación | −130,000 + 132,000 ≥ 0 | **Año 1** |

Cada prueba ajusta solo lo que necesita con `crearDatosBase({ ... })`. Los decimales se comparan con la función `cerca(real, esperado, tolerancia)`.

#### `SimuladorData` (4)

| Prueba | Verifica |
|---|---|
| reiniciar() deja el estado inicial en blanco | Nombres vacíos, escenario `Conservador`, modalidad `Un solo Producto`, 1 activo, 1 producto y vida útil 1 |
| reiniciar() olvida el proyecto cargado… | `proyecto_id` vuelve a `null`, para que "Reiniciar captura" no sobrescriba un proyecto guardado |
| los catálogos tienen las entradas esperadas | 6 categorías, 8 giros, 9 etapas; en cada categoría pesimista < conservador < optimista |
| cada categoría de activo es reconocida por el motor | Cada una de las 5 `ASSET_CATEGORIES` suma en activo fijo o diferido. Detecta si se renombra una categoría y el motor deja de reconocerla |

#### `calcNPV` (2)

| Prueba | Verifica |
|---|---|
| con tasa 0 es la suma simple de los flujos | `[-100, 50, 60]` → 10 |
| descuenta cada flujo según su periodo | `[-100, 110]` y `[-1000, 0, 1210]` a 10 % → 0 |

#### `calcIRR` (4)

| Prueba | Verifica |
|---|---|
| encuentra la TIR de flujos simples | TIR = 10 % en los dos flujos anteriores (tolerancia 1e-6) |
| el VPN evaluado en la TIR es prácticamente cero | Propiedad que define a la TIR, con un flujo de 5 años |
| devuelve 0 si no hay cambio de signo | Flujos todos positivos, todos negativos o todos cero |
| admite TIR negativas | `[-100, 50]` → −50 % |

#### Inversión y financiamiento (4)

| Prueba | Verifica |
|---|---|
| suma activos fijos, diferidos y capital de trabajo | Subtotales por categoría y la inversión de $130,000 |
| ignora partidas de activo sin concepto | Una fila con concepto en blanco no suma, aunque tenga cantidad y costo |
| calcula CCPP ponderado entre capital propio y deuda | 60 % × 20 % + 40 % × 10 % = 16 %; reparto de aportación y deuda |
| acota el porcentaje de capital propio entre 0 y 100 | 150 → 100 %; −20 → 0 % |

#### Estado de resultados (8)

| Prueba | Verifica |
|---|---|
| año 1 coincide con el cálculo manual | Cada renglón de la tabla del año 1 anterior |
| el VPN usa el CCPP y es consistente con los FNE | VPN = `calcNPV(CCPP, FNE)`, proyecto viable, VPN(TIR) ≈ 0 |
| aplica crecimiento conservador = tasa de la categoría + bono… | Con modelo SaaS (+3 %): conservador 11 %, optimista 21 %; el pesimista no recibe bono |
| respeta el escenario solicitado sobre el del estado | `calcular("Pesimista")` y `calcular("Optimista")` ignoran `data.escenario`; VPN optimista > VPN pesimista |
| la inflación incrementa costos variables y fijos… | Al 5 %: costo variable y costos fijos crecen desde el año 2 (año 5 = ×1.05⁴); el precio no cambia |
| la depreciación se detiene al terminar la vida útil | Vida 3 años: depreciación en los años 1–3 y 0 en los años 4–5 |
| vida útil 0 usa 3 años por defecto y negativa se acota a 1 | Documenta el comportamiento actual (ver [sección 7](#7-observaciones-sobre-el-código-probado)) |
| no cobra ISR ni PTU cuando hay pérdida | Con UAI negativo, ISR = PTU = 0 y utilidad neta = UAI |

#### Régimen fiscal y nómina (6)

| Prueba | Verifica |
|---|---|
| ISR de 30 % para "Persona Moral" | Tasa ISR |
| ISR de 30 % para "Persona Física (Actividad Empresarial)" | Tasa ISR |
| ISR de 2 % para "RESICO (Persona Física)" | Tasa ISR |
| ISR de 0 % para "sin régimen" | Tasa ISR cuando no se ha elegido régimen |
| con nómina agrega carga patronal del 30 % y PTU del 10 % | Nómina de $10,000/mes → carga patronal de $36,000/año; PTU = 10 % del UAI |
| sin nómina no hay carga patronal aunque existan sueldos | Con `empleadosNomina = "No"`, ni carga patronal ni PTU |

(Las 4 primeras se generan con un `for` sobre una tabla de casos.)

#### Modalidad catálogo (2)

| Prueba | Verifica |
|---|---|
| usa precio y costo ponderados por ventas mensuales | Productos (10/30 × 100) y (20/50 × 300) → costo 17.5, precio 45, 4,800 u/año |
| sin ventas en catálogo no divide entre cero | Ponderados = 0 y el proyecto no es viable |

#### Punto de equilibrio, recuperación y viabilidad (8)

| Prueba | Verifica |
|---|---|
| punto de equilibrio = costos fijos / margen unitario | 2,000 u y $200,000; en el escenario 100 % PE, ventas = costos |
| margen unitario nulo o negativo da punto de equilibrio 0 | Precio igual al costo variable → PE 0, sin división entre cero |
| año de recuperación es el primero con FNE acumulado no negativo | Año 1 en el caso base; con menor volumen, después del año 1 |
| sin recuperación en 5 años devuelve null | Volumen muy bajo → `anioRecuperacion = null` |
| no es viable sin inversión aunque el VPN sea positivo | Inversión 0 → `viable = false` |
| no es viable con VPN negativo | Volumen de 2,100 u → VPN < 0 |
| el estado en blanco no produce NaN ni infinitos | Con `new SimuladorData()`, todas las métricas y los arreglos anuales son finitos |
| categorías desconocidas usan los valores por defecto del catálogo | Una categoría o modelo de ingresos inválido cae en el índice por defecto |

---

### 5.2 Guardado y vista — `tests/Feature/SimuladorControllerTest.php` (22)

Usa `payloadSimulador()`, un estado **completo** de `SimuladorData` igual al que envía `SimuladorUI::guardarProyectoBD()`: 2 activos, 2 productos de catálogo, gastos, producto único, tasas y `resumen_metricas`. Cada prueba sobrescribe solo los campos que le interesan.

**Vista del simulador**

| Prueba | Verifica |
|---|---|
| test_guest_can_view_the_simulator | `GET /` responde 200 con la vista `simulador`, sin proyectos y con el botón "Iniciar Sesión" |
| test_authenticated_user_sees_only_their_own_projects_ordered_by_last_update | Solo proyectos propios, del más reciente al más antiguo; contador `lblProyectosCount` = 2 |
| test_dashboard_requires_authentication | `/dashboard` redirige a `login` si no hay sesión |
| test_dashboard_renders_the_simulator_for_authenticated_users | `/dashboard` muestra la vista `simulador` |

**Guardado (`POST /api/guardar-proyecto`)**

| Prueba | Verifica |
|---|---|
| test_guest_cannot_save_a_project | 401 y nada guardado |
| test_authenticated_user_can_save_a_new_project | 200 con `{success, message, proyecto_id}`; usuario, nombres, VPN, TIR y viabilidad correctos; `datos_simulador` = payload |
| test_metrics_default_to_zero_and_not_viable_when_missing | Sin `resumen_metricas`: VPN 0, TIR 0, no viable |
| test_saving_with_an_existing_proyecto_id_updates_that_project | Con `proyecto_id` propio actualiza el mismo registro, sin duplicar |
| test_user_cannot_overwrite_a_project_owned_by_another_user | **Seguridad**: con un `proyecto_id` ajeno se crea un proyecto nuevo del usuario y el ajeno queda intacto |
| test_every_captured_field_is_stored_in_its_own_column | Cada uno de los 30 campos llega a su columna (`categoria`, `tmar_pct`, `gasto_renta`, `producto_precio`, …) |
| test_assets_and_catalog_items_are_stored_in_order | Filas de `proyecto_activos` y `proyecto_productos` con sus valores y `orden` 0, 1… |
| test_updating_a_project_replaces_its_assets_and_catalog_items | Al actualizar, las filas hijas se reemplazan (no se acumulan) |
| test_unanswered_options_are_stored_as_null | Selecciones vacías (`""`) → `NULL` (incluye `empleados_nomina`) |
| test_no_on_empleados_nomina_is_stored_as_false | `"No"` → `false` (`"Sí"` → `true` se cubre en la prueba de columnas) |
| test_soft_deleting_a_project_keeps_its_assets_and_catalog_items | Con soft delete (papelera), los activos y productos se conservan para poder restaurar el proyecto completo |
| test_force_deleting_a_project_deletes_its_assets_and_catalog_items | Con `forceDelete()` (borrado definitivo) actúa la cascada de las tablas hijas |
| test_saving_with_the_id_of_a_trashed_project_creates_a_new_one | Guardar con el `proyecto_id` de un proyecto en la papelera crea uno nuevo; el de la papelera no cambia |
| test_trashed_projects_are_not_counted_in_the_simulator_page | El contador de "Mis Proyectos" no incluye los de la papelera |

**Validación (`GuardarProyectoRequest`)**

| Prueba | Verifica |
|---|---|
| test_nombre_empresa_and_nombre_equipo_are_required | 422 si faltan; nada guardado |
| test_names_longer_than_150_characters_are_rejected | 422 con 151 caracteres |
| test_invalid_options_and_amounts_are_rejected | 422 con escenario, modalidad, régimen o nómina inválidos, capital propio de 120 %, renta negativa, categoría de activo inventada o cantidad negativa |
| test_validation_messages_are_in_spanish | El mensaje es *"El campo Capital propio (%) debe estar entre 0 y 100."* |

---

### 5.3 Mis Proyectos — `tests/Feature/MisProyectosTest.php` (25)

Usa `estadoSimulador()`, un estado completo con valores elegidos para detectar errores de conversión: decimales (`12.5`, `10000.5`, `20.25`), un concepto con comillas (`Acta "constitutiva"`), ids de fila tipo `Date.now()`, modalidad catálogo, RESICO y `empleadosNomina = "No"`.

| Prueba | Verifica |
|---|---|
| test_guest_cannot_list_or_load_projects | `GET /api/proyectos` y `GET /api/proyectos/{id}` → 401 sin sesión |
| test_list_contains_only_the_users_projects_newest_first | Solo proyectos propios, ordenados; estructura `data[].{id, nombre_empresa, nombre_equipo, escenario, vpn, tir, es_viable, actualizado}` |
| test_list_is_empty_for_a_user_without_projects | `{"data": []}` |
| test_a_saved_project_loads_back_with_the_same_simulator_state | **Ida y vuelta**: guardar y luego cargar devuelve exactamente el mismo estado de `SimuladorData`, con los ids de fila renumerados 1, 2… y el `proyecto_id` asignado |
| test_unanswered_options_load_as_empty_strings | `NULL` en BD → `""` en JSON, como espera el formulario (incluye `concepto` de un activo); catálogo vacío → `[]` |
| test_numeric_fields_are_returned_as_numbers | Los decimales de MySQL salen como `float` y no como `"8500.75"`; `vidaUtilAnios` como entero |
| test_user_cannot_load_a_project_owned_by_another_user | **Seguridad**: 404 al pedir un proyecto ajeno |
| test_loading_a_missing_project_returns_not_found | 404 con un id inexistente |
| test_simulator_page_includes_the_projects_modal_only_for_authenticated_users | `#proyectosModal` solo aparece con sesión; contador = número de proyectos |

**Eliminación a la papelera (`DELETE /api/proyectos/{id}`, soft delete)**

| Prueba | Verifica |
|---|---|
| test_guest_cannot_delete_a_project | 401 sin sesión; el proyecto sigue existiendo |
| test_deleting_sends_the_project_to_the_trash_and_keeps_its_assets_and_products | Respuesta exacta `{success, message: 'Proyecto "AgroSens" enviado a la papelera.', total: 1}`; el proyecto queda con `deleted_at` (`assertSoftDeleted`), sus activos y productos se conservan, y otro proyecto del mismo usuario no se toca |
| test_user_cannot_delete_a_project_owned_by_another_user | **Seguridad**: 404 y el proyecto ajeno sigue existiendo |
| test_deleting_a_missing_project_returns_not_found | 404 con un id inexistente |
| test_deleted_project_no_longer_appears_in_the_list | Tras eliminarlo, `GET /api/proyectos` ya no lo incluye |

**Papelera y recuperación (`GET /api/proyectos/papelera`, `POST /api/proyectos/{id}/restaurar`)**

| Prueba | Verifica |
|---|---|
| test_guest_cannot_see_or_restore_the_trash | 401 sin sesión en ambas rutas; el proyecto sigue en la papelera |
| test_trash_lists_only_the_users_deleted_projects_newest_first | Solo los eliminados propios, del más reciente al más antiguo por `deleted_at`, con el campo `eliminado` |
| test_trashed_projects_are_hidden_from_the_list_and_cannot_be_loaded | Un proyecto en la papelera no aparece en `GET /api/proyectos`, y `GET` o `DELETE` sobre él responden 404 |
| test_user_can_restore_a_project_with_all_its_data | **Ida y vuelta**: guardar → eliminar → restaurar devuelve el proyecto con **exactamente** el mismo estado de `SimuladorData` (activos y catálogo incluidos); la respuesta trae `message`, `total` y el `proyecto` restaurado; la papelera queda vacía |
| test_user_cannot_restore_a_project_owned_by_another_user | **Seguridad**: 404 y el ajeno sigue en la papelera |
| test_restoring_a_project_that_is_not_in_the_trash_returns_not_found | 404 si el proyecto está activo o no existe |

**Borrado definitivo (`DELETE /api/proyectos/{id}/definitivo`, `forceDelete()`)**

Solo procede con proyectos que **ya están en la papelera**; un proyecto activo debe enviarse primero a la papelera.

| Prueba | Verifica |
|---|---|
| test_guest_cannot_permanently_delete_a_project | 401 sin sesión; el proyecto sigue en la papelera |
| test_user_can_permanently_delete_a_trashed_project_with_its_assets_and_products | Respuesta exacta `{success, message: 'Proyecto "AgroSens" eliminado definitivamente.', papelera: 1}`; el registro desaparece incluso con `withTrashed()`, sus activos y productos se borran en cascada, y otro proyecto en la papelera (y su activo) se conserva |
| test_permanently_deleted_project_cannot_be_restored | Después del borrado definitivo, restaurar responde 404 y la papelera queda vacía |
| test_active_projects_cannot_be_permanently_deleted | **Seguridad**: 404 si el proyecto no está en la papelera; sigue activo |
| test_user_cannot_permanently_delete_a_project_owned_by_another_user | **Seguridad**: 404 con un proyecto ajeno (sigue en su papelera) o inexistente |

La interfaz está en `SimuladorUI.js` y no tiene prueba automática:
- El botón 🗑 → *¿Enviar a la papelera?* → *Sí, eliminar*.
- La sección *🗑 Papelera (N)*, con *↩ Recuperar* y con *Eliminar definitivamente* → *¿Borrar para siempre? No se puede deshacer.* → *Sí, borrar*. Solo puede haber una confirmación abierta a la vez.
- Al borrar el proyecto en pantalla, `proyecto_id` vuelve a `null`.

---

### 5.4 Modelo `Proyecto` — `tests/Feature/ProyectoTest.php` (3)

| Prueba | Verifica |
|---|---|
| test_datos_simulador_is_stored_as_json_and_returned_as_array | El cast `array` de `datos_simulador` con anidación |
| test_es_viable_is_cast_to_boolean | Con los estados `viable()` y `noViable()` de la factory |
| test_projects_are_deleted_when_their_user_is_deleted | Cascada `users` → `proyectos` |

---

### 5.5 Autenticación y perfil (Laravel Breeze) — 23 pruebas

Son pruebas generadas por Breeze; solo se documentan aquí:

| Archivo | Pruebas | Cubre |
|---|---|---|
| `Auth/AuthenticationTest.php` | 4 | Pantalla de login, login correcto e incorrecto, logout |
| `Auth/EmailVerificationTest.php` | 3 | Verificación de correo |
| `Auth/PasswordConfirmationTest.php` | 3 | Confirmación de contraseña |
| `Auth/PasswordResetTest.php` | 4 | Recuperación de contraseña |
| `Auth/PasswordUpdateTest.php` | 2 | Cambio de contraseña |
| `Auth/RegistrationTest.php` | 2 | Registro |
| `ProfileTest.php` | 5 | Ver, editar y eliminar la cuenta (`PATCH`/`DELETE /profile`) |

Además están dos ejemplos de Laravel: `Feature/ExampleTest.php` (`GET /` → 200) y `Unit/ExampleTest.php` (`assertTrue(true)`).

---

### 5.6 Modal de perfil — `tests/Feature/ProfileUpdateTest.php` (12)

Prueban `PUT /profile` (ruta `profile.update-json` → `ProfileController@actualizarDesdeModal` + `ActualizarPerfilRequest`), el endpoint que usa el modal "👤 Mi perfil" del simulador. Es independiente del `PATCH /profile` de Breeze.

**Reglas que se prueban:**
- `nombre` y `correo` son obligatorios; el correo debe ser válido, estar en minúsculas y no pertenecer a otro usuario.
- `password` es opcional: si llega vacía se conserva la actual; si se envía, necesita al menos 8 caracteres y `password_confirmation`.
- **`password_actual` es obligatoria solo cuando se cambia el correo o la contraseña.** Cambiar solo el nombre no la pide.
- La ruta permite 6 intentos por minuto (`throttle:6,1`), para que no se pueda adivinar la contraseña actual a fuerza de intentos.
- La contraseña de `User::factory()` es `password`, y así se usa como `password_actual` en las pruebas.

| Prueba | Verifica |
|---|---|
| test_authenticated_user_can_update_their_profile | Con la contraseña actual correcta se actualizan nombre, correo y contraseña (con hash); respuesta exacta `{"success": true}` |
| test_guest_cannot_update_a_profile | 401 sin sesión |
| test_changing_only_the_name_does_not_require_the_current_password | Solo cambia el nombre, sin contraseña; el hash y la verificación del correo se conservan |
| test_changing_the_email_requires_the_current_password | **Seguridad**: sin `password_actual`, 422 y el correo no cambia |
| test_changing_the_password_requires_the_current_password | **Seguridad**: sin `password_actual`, 422 y la contraseña no cambia |
| test_wrong_current_password_is_rejected | **Seguridad**: con una contraseña actual incorrecta, 422 *"La contraseña actual no es correcta."* |
| test_new_password_must_be_confirmed | Si la confirmación no coincide, 422 y la contraseña no cambia |
| test_changing_the_email_resets_its_verification | Correo nuevo → `email_verified_at = null` |
| test_email_already_used_by_another_user_is_rejected | 422 *"Ese correo ya está registrado por otro usuario."* |
| test_name_and_email_are_required_and_password_must_be_long_enough | 422 con nombre vacío, correo inválido o contraseña corta |
| test_attempts_are_rate_limited | **Seguridad**: el 7.º intento en un minuto responde 429 |
| test_simulator_page_includes_the_profile_modal_only_for_authenticated_users | El modal, el botón del encabezado y el campo de contraseña actual solo existen con sesión; el correo viene precargado y el `action` apunta a `profile.update-json` |

El comportamiento del modal en el navegador (mostrar el campo de contraseña actual solo cuando hace falta, validar antes de enviar, mostrar el primer error 422, actualizar el nombre del encabezado) **no tiene prueba automática**; ver [sección 9](#9-lo-que-no-está-cubierto).

---

### 5.7 Login, registro y traducciones — `tests/Feature/VistasAutenticacionTest.php` (9)

Las vistas `auth/login`, `auth/register` y el layout `layouts/guest` (compartido por todas las pantallas de autenticación) usan la identidad visual del simulador. Estas pruebas verifican el contenido en español y que **los formularios conservan los campos que espera Breeze**, para que el rediseño no rompa la autenticación. El flujo de autenticación en sí lo cubren las pruebas de Breeze (`Auth/*`).

| Prueba | Verifica |
|---|---|
| test_login_page_uses_the_simulator_identity_in_spanish | `<title>` "Iniciar sesión — Simulador Financiero InnovaTecNM", logo TecNM, textos en español y enlaces a registro, recuperar contraseña y simulador |
| test_login_form_keeps_the_fields_expected_by_breeze | `action` = `route('login')` y los campos `email`, `password`, `remember` y `_token` |
| test_register_page_uses_the_simulator_identity_in_spanish | `<title>` "Crear cuenta — …", etiquetas en español, la pista "Mínimo 8 caracteres." y el enlace a login |
| test_register_form_keeps_the_fields_expected_by_breeze | `action` = `route('register')` y los campos `name`, `email`, `password` y `password_confirmation` |
| test_failed_login_shows_the_error_and_keeps_the_email | Con credenciales incorrectas: se muestra *"El correo o la contraseña no son correctos."*, el correo se conserva y el campo se marca con `border-rose-300` |
| test_register_validation_errors_are_shown_next_to_each_field | Con datos inválidos: los errores salen en español (correo inválido, confirmación que no coincide, contraseña de menos de 8 caracteres) y se conservan nombre y correo |
| test_email_already_registered_shows_a_spanish_message | Correo duplicado → *"El correo electrónico ya está registrado."* |
| test_login_throttle_message_is_in_spanish | Al 6.º intento fallido: *"Demasiados intentos de inicio de sesión. Inténtalo de nuevo en … segundos."* |
| test_breeze_screens_and_emails_are_translated | La pantalla de recuperar contraseña sale en español, y también los textos de los correos de restablecer contraseña y verificar correo y el mensaje `passwords.sent` |

Los mensajes salen de `lang/es/*.php` (`auth`, `passwords`, `pagination`, `validation`) y `lang/es.json` (cadenas `__()` de las vistas de Breeze y de los correos), porque `APP_LOCALE=es`. En `phpunit.xml` no se cambia el idioma, así que las pruebas usan el español.

---

## 6. Fallos conocidos

Ninguno: al 2026-11-27 pasan las 134 pruebas.

**Historial:** las 2 pruebas originales de `ProfileUpdateTest` fallaban con **405**. Describían un `PUT /profile` en JSON que no existía (la ruta solo aceptaba `PATCH`, con el controlador original de Breeze). Se resolvió implementando el endpoint. Después se agregó el modal con la contraseña actual, y la prueba original se ajustó para enviar `password_actual` y `password_confirmation` (hoy son 12 pruebas).

---

## 7. Observaciones sobre el código probado

Algunas pruebas fijan el comportamiento **actual**. Si se considera un error, hay que corregir el código y después la prueba:

- **Vida útil 0 → 3 años.** `MotorFinanciero` usa `Math.max(1, Number(vidaUtilAnios) || 3)`, así que 0 se convierte en 3 y no en 1. En la práctica la UI nunca envía 0 (`sincronizarDesdeInputs` lo fuerza a ≥ 1).
- **Proyecto ajeno → proyecto nuevo.** Si se envía el `proyecto_id` de otro usuario, no se rechaza: se crea un proyecto nuevo para quien guarda. Es seguro, porque el ajeno no cambia, pero no devuelve error.
- **Métricas del cliente.** El servidor guarda `vpn`, `tir` y `es_viable` tal como llegan del navegador; no los recalcula.

---

## 8. Notas del entorno

- **SQLite vs. MySQL:** SQLite no respeta la precisión de `decimal(p,s)`. Por eso no se hacen aserciones de redondeo contra la BD de pruebas; con MySQL, `vpn` se guardaría con 2 decimales y `tir` con 4. Compara con `assertEquals` y `(float)`, no con `assertSame` sobre el string.
- **`node_modules` dañado:** `npm run build` falla, porque falta el binario nativo de rolldown. `npm run test:js` no se ve afectado, porque no usa ningún paquete.
- **Cobertura:** no hay Xdebug ni PCOV instalados, así que `php artisan test --coverage` no está disponible. La cobertura de este documento se describe por funcionalidad.
- **Formato:** después de editar pruebas PHP, ejecuta `vendor/bin/pint --format agent` (o `php vendor/bin/pint …` si el binario no tiene permiso de ejecución).

---

## 9. Lo que no está cubierto

| Área | Situación | Sugerencia |
|---|---|---|
| `SimuladorUI.js` (navegación, validaciones por etapa, `sincronizarDesdeInputs`, tablas, modal Mis Proyectos, carga de proyecto) | Sin pruebas automáticas; depende del DOM | Pruebas de navegador (Laravel Dusk o Playwright), o extraer la lógica pura (validaciones, acotado de rangos) a funciones probables con `node:test` |
| Gráficas (Chart.js) | Sin pruebas | Prueba de navegador que verifique que se crean los 4 canvas |
| Recalcular métricas en el servidor | No existe | Si se implementa, probar que coincide con `MotorFinanciero` |
| Comportamiento del modal de perfil en el navegador | El servidor y el HTML están probados; la lógica JS (`abrirModalPerfil`, `actualizarRequisitoPasswordActual`, `actualizarPerfil`) no | Prueba de navegador (Dusk o Playwright) |
| Migraciones `down()` en MySQL | No se probó el rollback completo | `php artisan migrate:rollback` + `migrate` en una BD de prueba |

---

## 10. Convenciones para nuevas pruebas

- **Crear:** `php artisan make:test --phpunit NombreTest` (feature) o con `--unit`. El nombre va sin el directorio de la suite.
- **Nombres:** métodos `test_descripcion_en_snake_case` en inglés, como las existentes; en JS, descripciones en español dentro de `describe`/`test`.
- **Datos:** usa factories: `User::factory()`, `Proyecto::factory()->viable()` / `->noViable()`, `ProyectoActivo::factory()`, `ProyectoProducto::factory()`. Para el payload del simulador reutiliza `payloadSimulador()` o `estadoSimulador()`.
- **BD:** usa el trait `RefreshDatabase` en las pruebas que tocan la base de datos.
- **JSON:** usa `postJson`/`getJson`, para que los errores lleguen como JSON (401/404/422), igual que desde `SimuladorUI`.
- **Si cambia `SimuladorData`** (un campo nuevo): actualiza `payloadSimulador()`, `estadoSimulador()` (la prueba de ida y vuelta fallará si falta el mapeo), `test_every_captured_field_is_stored_in_its_own_column` y, si afecta al cálculo, `crearDatosBase()`.
- **Si cambia `MotorFinanciero`:** agrega el caso calculado a mano en `MotorFinanciero.test.mjs` y compara decimales con `cerca()`.
- Ejecuta la prueba más acotada posible mientras desarrollas (`--filter`, `--test-name-pattern`) y la suite completa antes de terminar.
