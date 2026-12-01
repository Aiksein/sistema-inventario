
# Sistema de Inventario en AWS

## 1. Descripción del proyecto

Este proyecto consiste en el desarrollo e implementación de un sistema web de inventario para administrar los productos de una organización.

La aplicación permite registrar, consultar, modificar y eliminar productos, además de identificar aquellos que tienen bajo stock.

El sistema fue desarrollado utilizando PHP y desplegado en Amazon Web Services (AWS), incorporando servicios de infraestructura, monitoreo, registro de actividades y seguridad.

El proyecto también integra herramientas DevOps para el control de versiones, ejecución de pruebas automatizadas y validación del código.

## 2. Objetivo

Implementar un sistema de inventario web utilizando servicios AWS y prácticas DevOps, incorporando infraestructura como código, monitoreo, pruebas automatizadas, control de versiones y medidas de seguridad.

## 3. Funcionalidades

- Registrar nuevos productos.
- Consultar los productos del inventario.
- Modificar información y cantidades de productos.
- Eliminar productos.
- Identificar productos con bajo stock.
- Mostrar un resumen del inventario.
- Validar los datos ingresados por el usuario.

## 4. Tecnologías y servicios utilizados

| Tecnología o servicio | Uso en el proyecto |
|---|---|
| AWS EC2 | Alojamiento del servidor web. |
| Amazon S3 | Almacenamiento de archivos de infraestructura y protección de un bucket. |
| AWS CloudFormation | Creación del bucket S3 mediante infraestructura como código. |
| Amazon CloudWatch | Monitoreo de CPU y recopilación de registros de Apache. |
| AWS CloudTrail | Registro de actividades realizadas en la cuenta AWS. |
| AWS IAM | Administración de roles y permisos. |
| AWS CodeBuild | Ejecución automática de validaciones y pruebas. |
| GitHub | Control de versiones y almacenamiento del código fuente. |
| Apache | Servidor web. |
| PHP | Lenguaje de programación de la aplicación. |
| JSON | Almacenamiento de los productos. |

## 5. Arquitectura general

La aplicación se ejecuta en una instancia Amazon EC2 con Amazon Linux 2023, utilizando Apache como servidor web y PHP para procesar las solicitudes.

Los productos se almacenan en un archivo JSON ubicado fuera del directorio público del servidor:

`/var/www/inventario-data/products.json`

Amazon CloudWatch recopila los registros de acceso y errores de Apache, además de supervisar el uso de CPU mediante una alarma.

AWS CloudTrail registra las actividades realizadas sobre los recursos de la cuenta AWS.

Amazon S3 cuenta con un bucket protegido mediante bloqueo de acceso público, cifrado AES-256 y una política que impide las solicitudes HTTP sin cifrar. Este bucket no almacena actualmente los productos de la aplicación.

La plantilla CloudFormation permite reproducir la configuración del bucket S3.

### Diagrama general de arquitectura

```text
             Usuario
                |
                v
          Navegador web
                |
                v
        AWS EC2 - Amazon Linux
                |
                v
          Apache + PHP
                |
                v
       Sistema de inventario
                |
                v
       Archivo products.json


       Servicios complementarios
       --------------------------

       GitHub
          |
          v
       AWS CodeBuild
          |
          v
       Validación y pruebas PHP


       EC2 ----------------> CloudWatch
       AWS ----------------> CloudTrail
       CloudFormation -----> Amazon S3
```

## 6. Infraestructura como código

Se utiliza AWS CloudFormation para definir la configuración del bucket S3 mediante una plantilla YAML.

La plantilla se encuentra en:

`Infraestructura/template.yaml`

Entre las configuraciones implementadas se encuentran:

- Bloqueo de acceso público.
- Cifrado del bucket mediante AES-256.
- Política para denegar solicitudes que no utilicen HTTPS.
- Configuración reproducible mediante CloudFormation.

La plantilla permite crear nuevamente este recurso sin tener que configurarlo manualmente desde la consola de AWS.

**Importante:** La plantilla actual administra el bucket S3 y sus configuraciones de seguridad. La instancia EC2 y los demás servicios fueron configurados mediante la consola de AWS.

## 7. Pruebas automatizadas e integración DevOps

Se desarrolló un conjunto de pruebas automatizadas utilizando PHP para comprobar las funciones principales del sistema.

Las funciones de carga y guardado de productos se encuentran centralizadas en:

`Aplicacion/inventory_functions.php`

Las pruebas se encuentran en:

`Tests/test_inventory.php`

### Pruebas implementadas

1. Comprobar que el inventario inicialmente esté vacío.
2. Comprobar el manejo de archivos JSON inválidos.
3. Guardar un producto.
4. Cargar un producto previamente guardado.
5. Detectar productos con bajo stock.
6. Actualizar la cantidad de productos.
7. Eliminar productos.

**Resultado esperado: 7 de 7 pruebas aprobadas.**

### Integración con AWS CodeBuild

Se configuró un proyecto de AWS CodeBuild llamado `Build-Sistema-Inventario`, conectado al repositorio de GitHub.

La integración utiliza un webhook para iniciar automáticamente una compilación cuando se realizan cambios en la rama principal (`main`).

Durante la compilación se realizan las siguientes actividades:

- Verificar la versión de PHP.
- Validar la sintaxis de `Aplicacion/index.php`.
- Validar la sintaxis de `Tests/test_inventory.php`.
- Ejecutar las pruebas automatizadas.

Esto permite detectar errores antes de considerar los cambios como validados.

## 8. Seguridad

El proyecto incorpora distintas medidas de seguridad para proteger la aplicación y los recursos de AWS.

### Seguridad en AWS

- Rol IAM asociado a la instancia EC2 para permitir la comunicación con CloudWatch.
- Rol de servicio IAM para AWS CodeBuild.
- Acceso SSH restringido a direcciones IP autorizadas.
- Bloqueo del acceso público al bucket S3.
- Cifrado AES-256 en Amazon S3.
- Política de bucket que deniega solicitudes HTTP sin cifrar.
- Cifrado del volumen EBS de la instancia EC2.
- Registro de actividades mediante AWS CloudTrail.

### Seguridad en la aplicación

- Protección contra solicitudes CSRF mediante tokens de sesión.
- Validación de datos ingresados.
- Escape de contenido HTML para reducir riesgos de XSS.
- Uso de permisos restringidos para el archivo de productos.
- Almacenamiento del archivo JSON fuera del directorio público.
- Escritura de datos con bloqueo de archivo.

La documentación complementaria se encuentra en:

`seguridad/documentacion-seguridad.md`

## 9. Monitoreo y registros

Se configuró Amazon CloudWatch para supervisar el funcionamiento de la aplicación y recopilar información del servidor.

Las configuraciones incluyen:

- Grupo de registros `/sistema-inventario/aplicacion`.
- Registro de accesos de Apache.
- Registro de errores de Apache.
- CloudWatch Agent instalado y en ejecución.
- Alarma `Alarma-CPU-Sistema-Inventario` para supervisar el uso de CPU.

También se configuró AWS CloudTrail mediante el trail `Trail-Sistema-Inventario`, que permite registrar las actividades realizadas en la cuenta AWS.

## 10. Estructura del repositorio

La estructura principal del proyecto es la siguiente:

```text
## 10. Estructura del repositorio

La organización del repositorio GitHub es la siguiente:

```text
sistema-inventario/
│
├── Aplicacion/
│   ├── index.php
│   └── inventory_functions.php
│
├── Monitoreo/
│   └── amazon-cloudwatch-agent.json
│
├── Tests/
│   └── test_inventory.php
│
├── infraestructura/
│   └── s3-inventario.yaml
│
├── seguridad/
│   └── documentacion-seguridad.md
│
├── .gitignore
├── README.md
├── buildspec.yml
└── template.yaml
```

## 11. Ejecución de las pruebas

Para ejecutar las pruebas automatizadas localmente, se necesita tener PHP instalado.

Desde la raíz del repositorio se pueden ejecutar los siguientes comandos:

```bash
php -l Aplicacion/index.php
php -l Tests/test_inventory.php
php Tests/test_inventory.php
```

El resultado esperado es que las siete pruebas finalicen correctamente.

Estas mismas validaciones se ejecutan automáticamente mediante AWS CodeBuild cuando se detectan cambios en el repositorio.

## 12. Conclusión

El desarrollo de este proyecto permitió implementar un sistema web de inventario en AWS, incorporando servicios de infraestructura, monitoreo, seguridad y automatización.

También permitió aplicar conceptos de infraestructura como código mediante CloudFormation, integración continua mediante CodeBuild y pruebas automatizadas utilizando PHP.

Finalmente, la integración entre GitHub y AWS permitió establecer un flujo de trabajo para mantener el código organizado y validar los cambios realizados en la aplicación.
Prueba de integración automática con AWS CodeBuild.
