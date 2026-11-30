# Delete All Galleys Plugin for OJS 3.4+

Plugin genérico para **Open Journal Systems (OJS) 3.4+** que permite eliminar de manera masiva y en un solo clic todas las galeradas asociadas a una publicación en el flujo editorial.

---

## Características

* **Acción directa en la grilla:** Agrega el botón *"Eliminar todas las galeradas"* en la cuadrícula de galeradas de la pestaña *Publicación*.
* **Modal de confirmación:** Evita borrados accidentales solicitando confirmación explícita al usuario.
* **Limpieza segura y completa:** Utiliza los repositorios nativos de OJS (`Repo::galley()->delete()`) para asegurar la eliminación tanto del registro de la galerada como de sus archivos físicos asociados (`submission_files`) y notificaciones vinculadas.
* **Actualización en tiempo real:** Refresca la grilla de galeradas automáticamente sin necesidad de recargar la página.
* **Multi-idioma:** Incluye soporte para Español (`es`) e Inglés (`en`).

---

## Requisitos

* **OJS:** Versión 3.4.0 o superior (compatible con PHP 8.1+ y 8.2+).

---

## Instalación

### Método 1: Git (Recomendado para entornos de desarrollo)

1. Navegar al directorio de plugins genéricos de su instalación de OJS:
   ```bash
   cd plugins/generic/
   ```
2. Clonar este repositorio dentro de una carpeta llamada `deleteAllGalleys`:
   ```bash
   git clone git@github.com:TomasMessineo/deleteAllGalleys.git deleteAllGalleys
   ```

### Método 2: Descarga manual (.tar.gz)

1. Descargar el archivo `.tar.gz` desde los releases del repositorio.
2. Extraer el contenido en la ruta `plugins/generic/deleteAllGalleys`.

---

## Activación

1. Iniciar sesión en OJS como Administrador o Gestor de la Revista.
2. Ir a **Ajustes > Sitio web > Módulos (Plugins) > Módulos instalados**.
3. Buscar **"Eliminar Todas las Galeradas"** (o *"Delete All Galleys"*).
4. Marcar la casilla para habilitar el plugin.

---

## Uso

1. Dentro de un envío en etapa de *Edición* o *Producción*, dirigirse a la pestaña **Publicación > Galeradas**.
2. En la parte superior derecha de la cuadrícula de galeradas aparecerá el enlace **"Eliminar todas las galeradas"**.
3. Al hacer clic, se mostrará un diálogo de confirmación. Al confirmar, se eliminarán todas las galeradas y sus archivos adjuntos.

---

## Licencia

Este proyecto está distribuido bajo la licencia **GNU General Public License v3.0 (GPLv3)**. Consulte el archivo [LICENSE](LICENSE) para más detalles.
