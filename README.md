# WS AI Plugin

Este plugin de Moodle proporciona servicios web para integración con IA, permitiendo obtener información de usuarios y cursos de forma paginada.

## Instalación via archivo ZIP

1. Inicia sesión en tu sitio Moodle como administrador y ve a `Administración del sitio > Plugins > Instalar plugins`.
2. Sube el archivo ZIP con el código del plugin. Solo se te pedirán detalles adicionales
   si el tipo de plugin no se detecta automáticamente.
3. Revisa el reporte de validación del plugin y finaliza la instalación.

## Instalación Manual

El plugin también puede ser instalado colocando el contenido de este directorio en:

```bash
{your/moodle/dirroot}/local/ws_ai
```

Después, inicia sesión en tu sitio Moodle como administrador y ve a `Administración del sitio > Notificaciones` para completar la instalación.

Alternativamente, puedes ejecutar:

```bash
php admin/cli/upgrade.php
```

para completar la instalación desde la línea de comandos.

1. Coloca el plugin en el directorio `local/ws_ai`
2. Visita la administración del sitio para completar la instalación
3. Habilita los servicios web en **Administración del sitio > Características avanzadas**
4. Configura un servicio web en **Administración del sitio > Servidor > Servicios web**

## Permisos Requeridos

Para usar estos webservices, el usuario debe tener la capacidad:
- **`local/ws_ai:use_webservices`** - Permite usar los servicios web del plugin

Por defecto, esta capacidad está asignada al rol de **Manager** en el contexto del sistema.

## Servicios Web Disponibles

### 1. local_ws_ai_get_users

Obtiene información de usuarios con paginación.

#### Parámetros

| Parámetro | Tipo | Descripción | Valor por defecto | Requerido |
|-----------|------|-------------|-------------------|-----------|
| `page` | int | Número de página (inicia en 1) | 1 | No |
| `perpage` | int | Elementos por página (1-200) | 50 | No |
| `includesuspended` | bool | Incluir usuarios suspendidos | true | No |

#### Respuesta

La respuesta contiene dos objetos principales:

**Objeto `data`** (array de usuarios):
| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | int | ID del usuario |
| `username` | string | Nombre de usuario |
| `firstname` | string | Nombre |
| `lastname` | string | Apellido |
| `email` | string | Correo electrónico |
| `suspended` | bool | Estado de suspensión |
| `auth` | string | Método de autenticación |
| `confirmed` | int | Estado de confirmación |
| `timecreated` | int | Timestamp de creación |
| `timemodified` | int | Timestamp de modificación |

**Objeto `pagination`**:
| Campo | Tipo | Descripción |
|-------|------|-------------|
| `total` | int | Total de usuarios que coinciden con el filtro |
| `page` | int | Página actual (basada en 1) |
| `perpage` | int | Elementos por página |
| `pages` | int | Total de páginas |

#### Ejemplo de uso

**Solicitud REST:**
```bash
curl -X POST "https://tu-moodle.com/webservice/rest/server.php" \
  -d "wstoken=TU_TOKEN_AQUI" \
  -d "wsfunction=local_ws_ai_get_users" \
  -d "moodlewsrestformat=json" \
  -d "page=1" \
  -d "perpage=10" \
  -d "includesuspended=false"
```

**Respuesta JSON:**
```json
{
  "data": [
    {
      "id": 2,
      "username": "user",
      "firstname": "User",
      "lastname": "Test",
      "email": "user@example.com",
      "suspended": false,
      "auth": "manual",
      "confirmed": 1,
      "timecreated": 1642680000,
      "timemodified": 1642680000
    }
  ],
  "pagination": {
    "total": 25,
    "page": 1,
    "perpage": 10,
    "pages": 3
  }
}
```

### 2. local_ws_ai_get_courses

Obtiene información de cursos con paginación.

#### Parámetros

| Parámetro | Tipo | Descripción | Valor por defecto | Requerido |
|-----------|------|-------------|-------------------|-----------|
| `page` | int | Número de página (inicia en 1) | 1 | No |
| `perpage` | int | Elementos por página (1-200) | 50 | No |
| `includehidden` | bool | Incluir cursos ocultos | true | No |
| `includefrontpage` | bool | Incluir página principal del sitio (curso id=1) | false | No |

#### Respuesta

**Objeto `data`** (array de cursos):
| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | int | ID del curso |
| `shortname` | string | Nombre corto del curso |
| `fullname` | string | Nombre completo del curso |
| `idnumber` | string | Número de identificación |
| `categoryid` | int | ID de la categoría |
| `visible` | bool | Bandera de visibilidad |
| `startdate` | int | Fecha de inicio (timestamp Unix) |
| `enddate` | int | Fecha de fin (timestamp Unix) |
| `timecreated` | int | Timestamp de creación |
| `timemodified` | int | Timestamp de modificación |

**Objeto `pagination`**:
| Campo | Tipo | Descripción |
|-------|------|-------------|
| `total` | int | Total de cursos que coinciden con el filtro |
| `page` | int | Página actual (basada en 1) |
| `perpage` | int | Elementos por página |
| `pages` | int | Total de páginas |

#### Ejemplo de uso

**Solicitud REST:**
```bash
curl -X POST "https://tu-moodle.com/webservice/rest/server.php" \
  -d "wstoken=TU_TOKEN_AQUI" \
  -d "wsfunction=local_ws_ai_get_courses" \
  -d "moodlewsrestformat=json" \
  -d "page=1" \
  -d "perpage=5" \
  -d "includehidden=true" \
  -d "includefrontpage=false"
```

**Respuesta JSON:**
```json
{
  "data": [
    {
      "id": 2,
      "shortname": "MATH101",
      "fullname": "Matemáticas Básicas",
      "idnumber": "MATH-2025-01",
      "categoryid": 1,
      "visible": true,
      "startdate": 1704067200,
      "enddate": 1719792000,
      "timecreated": 1642680000,
      "timemodified": 1642680000
    }
  ],
  "pagination": {
    "total": 15,
    "page": 1,
    "perpage": 5,
    "pages": 3
  }
}
```

## Configuración de Servicios Web

### 1. Habilitar Servicios Web
1. Ve a **Administración del sitio > Características avanzadas**
2. Habilita "Servicios web"

### 2. Crear un Servicio Web
1. Ve a **Administración del sitio > Servidor > Servicios web > Servicios externos**
2. Crea un nuevo servicio
3. Agrega las funciones:
   - `local_ws_ai_get_users`
   - `local_ws_ai_get_courses`

### 3. Crear Token de Acceso
1. Ve a **Administración del sitio > Servidor > Servicios web > Gestionar tokens**
2. Crea un token para el usuario que usará el servicio
3. Asigna el servicio creado anteriormente

### 4. Asignar Permisos
Asegúrate de que el usuario tenga la capacidad `local/ws_ai:use_webservices` en el contexto del sistema.
