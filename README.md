# local_ws_ai

Plugin local de Moodle que expone dos *web services* para obtener:
- Información básica de usuarios con paginación.
- Información básica de cursos con paginación.

## Instalación
1. Descargue el archivo `local_ws_ai.zip` y súbalo a su servidor.
2. Descomprima dentro de la carpeta `moodle/local/` o use la interfaz de carga de plugins.
3. Vaya a **Administrador del sitio → Notificaciones** para completar la instalación.

## Activación de servicios web
1. Habilite **Servicios web** en *Administrador del sitio → Características avanzadas*.
2. Habilite el protocolo **REST** (o el que prefiera) en *Administrador del sitio → Servidores → Servicios web → Gestionar protocolos*.
3. Cree un usuario de servicio y asigne el rol con la capacidad `local/ws_ai:view` (o simplemente asigne la capacidad a un rol existente como Gestor).
4. En *Servicios externos*, habilite el servicio **WS AI Service**; puede crear un token para el usuario de servicio.

## Endpoints expuestos (nombres de función)
- `local_ws_ai_get_users`
- `local_ws_ai_get_courses`

Ambos requieren los parámetros `page` (0 por defecto) y `perpage` (50 por defecto). Devuelven una estructura con `data` y `pagination`.
