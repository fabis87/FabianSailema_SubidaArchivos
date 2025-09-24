# 📁 Sistema de Carga y Lectura de Archivos en PHP

Este es un ejemplo simple de cómo implementar la carga y lectura de archivos CSV y TXT en PHP.

## 🚀 Características

- **Carga de archivos**: Soporte para archivos CSV y TXT
- **Validación**: Verificación de tipo y tamaño de archivo
- **Lectura inteligente**: Diferentes métodos de lectura según el tipo de archivo
- **Interfaz amigable**: Formulario HTML con estilos CSS
- **Seguridad**: Validación de extensiones y tamaños

## 📋 Archivos incluidos

1. **`index.html`** - Formulario principal para subir archivos
2. **`procesar_archivo.php`** - Script PHP que procesa la carga y lectura
3. **`ejemplo_datos.csv`** - Archivo CSV de ejemplo con datos de usuarios
4. **`ejemplo_datos.txt`** - Archivo TXT de ejemplo con información

## 🛠️ Instalación y uso

1. **Coloca todos los archivos** en tu servidor web (XAMPP, WAMP, etc.)
2. **Abre tu navegador** y ve a `http://localhost/FabianSailema_SubidaArchivos/`
3. **Selecciona un archivo** CSV o TXT para subir
4. **Haz clic en "Subir y Leer Archivo"**
5. **Ve el resultado** con el contenido del archivo procesado

## 📊 Funcionalidades del sistema

### Carga de archivos
- Validación de tipo de archivo (.csv, .txt)
- Límite de tamaño (5MB máximo)
- Generación de nombres únicos para evitar conflictos
- Almacenamiento seguro en directorio `archivos_subidos/`

### Lectura de archivos
- **CSV**: Lectura línea por línea con `fgetcsv()`
- **TXT**: Lectura completa con `file()`
- **Visualización**: Tablas HTML para CSV, formato de líneas para TXT

### Características de seguridad
- Validación de extensiones permitidas
- Sanitización de nombres de archivo
- Verificación de errores de subida
- Protección contra archivos maliciosos

## 🔧 Configuración

En `procesar_archivo.php` puedes modificar:

```php
$directorio_subida = "archivos_subidos/";  // Directorio de destino
$tamaño_maximo = 5 * 1024 * 1024;         // Tamaño máximo (5MB)
$extensiones_permitidas = array('csv', 'txt'); // Tipos permitidos
```

## 📝 Ejemplos de uso

### Archivo CSV
El sistema lee archivos CSV con encabezados y los muestra en una tabla HTML:
```
Nombre,Edad,Ciudad,Email
Juan Pérez,25,Madrid,juan.perez@email.com
```

### Archivo TXT
El sistema lee archivos de texto línea por línea:
```
Línea 1: Información importante
Línea 2: Más datos del archivo
```

## 🎯 Casos de uso

- **Importación de datos**: Cargar listas de usuarios, productos, etc.
- **Procesamiento de logs**: Analizar archivos de texto con información
- **Backup de información**: Subir y procesar archivos de respaldo
- **Análisis de datos**: Procesar archivos CSV para estadísticas

## ⚠️ Consideraciones importantes

- Asegúrate de que el directorio `archivos_subidos/` tenga permisos de escritura
- El servidor debe tener PHP habilitado
- Para archivos grandes, considera aumentar el límite de memoria PHP
- En producción, implementa autenticación y más validaciones de seguridad

## 🔍 Estructura del proyecto

```
FabianSailema_SubidaArchivos/
├── index.html              # Formulario principal
├── procesar_archivo.php    # Script de procesamiento
├── ejemplo_datos.csv       # Archivo CSV de ejemplo
├── ejemplo_datos.txt       # Archivo TXT de ejemplo
├── archivos_subidos/       # Directorio para archivos subidos (se crea automáticamente)
└── README.md              # Este archivo
```

¡Listo! Ya tienes un sistema completo de carga y lectura de archivos en PHP. 🎉
