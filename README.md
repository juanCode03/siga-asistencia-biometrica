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