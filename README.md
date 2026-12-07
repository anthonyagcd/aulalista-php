# AulaLista

**Organiza tus tareas de estudio, fechas de entrega y prioridades en un solo lugar.**

AulaLista es un mini proyecto educativo creado con PHP y SQLite. Nació de una necesidad cotidiana: a veces las tareas, fechas y prioridades quedan repartidas entre apuntes y mensajes. La app reúne esa lista en una pantalla sencilla.

## Funciones

- Crear tareas con fecha de entrega y prioridad.
- Marcar tareas como completadas y eliminarlas.
- Filtrar la lista entre todas, pendientes y completadas.
- Ver un resumen de pendientes, completadas y tareas vencidas.
- Guardar los datos en una base SQLite local.
- Usar formularios protegidos con token CSRF y consultas SQL parametrizadas.
- Navegar con teclado y usar la interfaz en pantallas pequeñas.

## Requisitos

- PHP 8.1 o posterior.
- Extensiones `pdo_sqlite` y `mbstring` habilitadas.

No se requieren paquetes externos ni una cuenta. Google Fonts es opcional; se usa una fuente del sistema como alternativa.

## Ejecutar localmente

Desde la carpeta del proyecto, ejecuta:

```sh
php -S localhost:8000
```

Abre <http://localhost:8000>. La base de datos se crea automáticamente en `data/aulalista.sqlite`. Esa carpeta está excluida de Git para que los datos personales no se publiquen.

## Estructura

```text
index.php               Interfaz y control de las acciones
TaskRepository.php      Operaciones y consultas a SQLite
app.css                 Estilos de la aplicación
data/                   Base local, creada al iniciar
```

## Estado e impacto

El proyecto está en etapa de prototipo personal. Aún no tiene usuarios, descargas ni métricas de uso. El próximo paso es compartir una demostración con compañeros, recibir comentarios y priorizar mejoras según sus necesidades. No se atribuye un impacto que todavía no se ha medido.

## Próximas mejoras

- Añadir edición de tareas y categorías por materia.
- Preparar pruebas automatizadas y una guía para contribuir.
- Probar la app con estudiantes y documentar los resultados reales.
- Evaluar una versión multiusuario antes de publicarla como servicio.

## Uso responsable

Esta versión es para aprendizaje y uso local. No incluye cuentas ni separación de datos por persona; no debe alojarse como servicio público para guardar información personal sin añadir esas protecciones.
