# SigaAsistencia: Sistema de Control de Asistencia e Historial Biométrico

[![PHP Version](https://img.shields.io/badge/PHP-7.4%20%7C%208.x-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![JavaScript](https://img.shields.io/badge/JavaScript-ES6-F7DF1E?style=flat-square&logo=javascript&logoColor=black)](https://developer.mozilla.org/)
[![Status](https://img.shields.io/badge/Status-Prototype%20/%20Ready%20for%20Deployment-orange?style=flat-square)](#)

**SigaAsistencia** es una plataforma web modular diseñada para centralizar, auditar y gestionar el control de asistencia del personal de una organización. Desarrollado originalmente como una propuesta tecnológica para optimizar la gestión de recursos humanos, el sistema integra la administración de horarios, cargos, departamentos y perfiles de acceso.

> 💡 **Nota de Implementación:** Este proyecto se consolidó con éxito a nivel de software funcional y arquitectura lógica. Incluye un módulo de simulación biométrica embebido que emula el comportamiento de un hardware físico (reloj de marcaje), haciéndolo completamente auditable, autónomo y listo para ser integrado a entornos productivos.

---

## 🚀 Características Clave

- **Gestión Integral de Personal:** Control completo sobre registros de empleados (Cédula, Cargo, Departamento, Horarios asignados).
- **Módulo de Simulación Biométrica (AJAX):** Entorno de pruebas integrado para emular marcajes de **ENTRADA** y **SALIDA** en tiempo real con validaciones de negocio estrictas (evita duplicados y previene omisiones de flujo).
- **Panel Dinámico (Dashboard):** Visualización de estadísticas del día, tasas de puntualidad en el mes, personal retardado y alertas tempranas de faltas de salida.
- **Búsquedas de Alto Rendimiento:** Implementación de filtrado reactivo mediante arquitecturas asíncronas (`fetch` API) optimizadas con técnicas de **Debounce** en JavaScript para mitigar la sobrecarga de peticiones al servidor.
- **Reportes Gerenciales:** Capacidad de exportación de historiales de asistencia directamente a formatos legibles por Microsoft Excel (CSV con formato UTF-8 regional).
- **Seguridad basada en Roles (RBAC):** Restricciones de rutas y vistas diferenciadas para perfiles de Administradores y Jefes de Departamento.

---

## 📐 Arquitectura del Software

El sistema implementa un patrón arquitectónico desacoplado basado en capas (Modelos, Controladores y Vistas), asegurando la mantenibilidad del código:

```text
corpoguaica1/
├── assets/             # Recursos estáticos (CSS estructurado por módulos, JS reactivo)
├── core/               # Núcleo del Backend
│   ├── config/         # Políticas de seguridad, sesiones y conexión a base de datos
│   ├── controllers/    # Orquestadores de la lógica de negocio (CRUDs y Auth)
│   └── models/         # Capa de datos y consultas optimizadas (Consultas seguras)
├── db/                 # Scripts estructurados de la Base de Datos (.SQL)
├── simulador/          # Entorno aislado que emula el Hardware de asistencia
└── views/              # Interfaces de usuario finales limpias y responsivas
```

---
## 🛠️ Tecnologías Utilizadas

- **Backend:** PHP (Estructura orientada a controladores y uso de Prepared Statements para la prevención activa de inyecciones SQL).

- **Frontend:** HTML5, CSS3 Nativo (Estructura moderna basada en variables de diseño y adaptabilidad móvil), JavaScript Moderno (ES6, Asincronía basada en Promesas y Fetch API).

- **Base de Datos:** MySQL / MariaDB (Esquema relacional con integridad referencial estricta mediante llaves foráneas).

---

## 💻 Instalación y Configuración Local

Sigue los pasos a continuación para desplegar un entorno de desarrollo local y ejecutar el sistema de control de asistencia.
1. Requisitos Previos

    Antes de iniciar, asegúrate de tener instalado un entorno de servidor local. Se recomienda usar alguna de las siguientes suites:

    -    XAMPP (PHP 7.4 o superior / MySQL)

    -    Laragon (Recomendado por su rendimiento y gestión de hosts virtuales)

    -    WampServer

2. Clonación y Ubicación del Proyecto

    Descarga el código fuente en el directorio de publicación raíz de tu servidor local (por ejemplo, C:\xampp\htdocs\ en XAMPP o C:\laragon\www\ en Laragon):

```bash
# Navega al directorio raíz de tu servidor
cd /tu-directorio-de-servidor/htdocs

# Clona el repositorio
git clone [https://github.com/tu-usuario/siga-asistencia-biometrica.git](https://github.com/tu-usuario/siga-asistencia-biometrica.git) corpoguaica1
```

3. Configuración de la Base de Datos

    El proyecto cuenta con un script estructurado que inicializa el esquema de datos y las relaciones necesarias.

   1. Inicia los servicios de Apache y MySQL desde el panel de control de tu servidor local.

   2. Abre tu navegador web y accede al gestor de bases de datos (usualmente http://localhost/phpmyadmin).

   3. Crea una nueva base de datos con el nombre exacto de: corpoguaica_asistencia utilizando el cotejamiento utf8mb4_general_ci.

   4. Ve a la pestaña Importar, haz clic en Seleccionar archivo y busca el script SQL ubicado en la ruta del proyecto:
    corpoguaica1/db/corpoguaica_asistencia.sql.

   5. Haz clic en Continuar o Ejecutar para estructurar las tablas.

4. Ajustes de Conexión (Variables de Entorno)

    El sistema utiliza una arquitectura de conexión unificada para evitar la redundancia de credenciales. Abre el archivo de configuración principal ubicado en:
    core/config/connection.php

    Asegúrate de que los parámetros de inicialización del objeto mysqli coincidan con la configuración de tu entorno local (por defecto en entornos de desarrollo suelen ser root y contraseña vacía):

```php
// Parámetros canónicos de conexión
$host = "localhost";
$user = "root";       // Reemplaza si manejas un usuario diferente
$password = "";       // Coloca tu contraseña local si aplica
$database = "corpoguaica_asistencia";

$con = new mysqli($host, $user, $password, $database);
```

(Nota: El sistema incluye un componente puente_conexion.php que maneja compatibilidades de rutas alternativas automáticamente en caso de despliegues heredados).
---
## 🧪 Cómo probar el Módulo de Simulación Biométrica

Dado que este sistema fue diseñado para operar coordinadamente con terminales físicos, se desarrolló un módulo simulador de hardware embebido en el software. Este permite emular marcajes dactilares o de tarjetas de proximidad para auditar el correcto flujo de los datos y las peticiones asíncronas.

Sigue estos pasos para realizar un ciclo de prueba completo:

Paso 1: Acceso al Simulador Abre una pestaña en tu navegador e ingresa a la interfaz de emulación de hardware:

http://localhost/corpoguaica1/simulador/simulador_biometrico.php

Paso 2: Ejecución de un Marcaje de Entrada * En la lista desplegable, selecciona uno de los empleados de prueba registrados en el sistema.

   - Selecciona la acción ENTRADA.

   - Presiona el botón de confirmación. Verás una notificación asíncrona indicando que el registro de asistencia ha sido procesado de forma exitosa mediante AJAX.

Paso 3: Verificación en el Panel Principal En otra pestaña de tu navegador, inicia sesión en la plataforma administrativa (views/login.php) y dirígete al Dashboard en views/index.php. Observarás de inmediato cómo las estadísticas se actualizan reflejando al empleado activo, calculando su hora exacta y validando si ingresó a tiempo o con retardo según su horario establecido.

Paso 4: Validación del Flujo y Restricciones (Lógica de Negocio) Regresa al simulador e intenta marcar ENTRADA nuevamente para el mismo empleado. El backend denegará la transacción arrojando una alerta visual de seguridad, demostrando la eficacia de las reglas de control para prevenir registros duplicados e inconsistencias en la base de datos.

---

## ✒️ Autor

   - Juan Arévalo - Desarrollador de Software / Ingeniero en Sistemas - https://www.linkedin.com/in/juan-arevalo-dev