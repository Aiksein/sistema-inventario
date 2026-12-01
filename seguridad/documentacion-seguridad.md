
# Seguridad del Sistema de Inventario

## 1. Control de acceso IAM

Se creó el rol IAM `Rol-EC2-CloudWatch-Inventario`, asociado a la instancia EC2. Este rol utiliza la política administrada por AWS `CloudWatchAgentServerPolicy`, que permite enviar registros y métricas a CloudWatch sin almacenar credenciales directamente en el código de la aplicación.

## 2. Seguridad de red

La instancia EC2 utiliza el grupo de seguridad `launch-wizard-1`, con las siguientes reglas:

- **SSH (puerto 22):** acceso restringido a dos direcciones IP específicas (`181.162.173.18/32` y `181.162.139.66/32`).
- **HTTP (puerto 80):** permite el acceso público a la aplicación web.
- **Tráfico saliente:** permite la comunicación hacia cualquier destino.

## 3. Protección de almacenamiento

El bucket S3 utiliza cifrado del lado del servidor AES-256 (SSE-S3) y tiene habilitado el bloqueo de acceso público. Además, cuenta con una política que deniega las solicitudes que no utilizan conexiones HTTPS.

## 4. Protección de los datos

Los productos se almacenan en un archivo JSON ubicado fuera del directorio público de Apache, en `/var/www/inventario-data/products.json`.

Se configuraron permisos restringidos:
- Archivo: propietario y grupo `apache`, permisos `640`.
- Directorio: propietario y grupo `apache`, permisos `750`.

## 5. Registro y auditoría

Se configuró AWS CloudTrail mediante el registro `Trail-Sistema-Inventario`, para registrar eventos de administración de lectura y escritura. Los registros se almacenan en un bucket S3 y permiten revisar las actividades realizadas en AWS.

## 6. Monitoreo

CloudWatch recibe registros de Apache mediante el agente de CloudWatch, utilizando el grupo de registros `/sistema-inventario/aplicacion`.

También se configuró la alarma `Alarma-CPU-Sistema-Inventario`, que supervisa la métrica `CPUUtilization` y utiliza un umbral superior al 70 % durante un periodo de evaluación de cinco minutos. Actualmente presenta el estado `Datos insuficientes` porque la instancia EC2 se encuentra detenida.

## 7. Protección de credenciales

No se deben almacenar claves privadas, contraseñas ni credenciales de AWS dentro del repositorio GitHub. La aplicación utiliza un rol IAM asociado a EC2 para acceder a los servicios de AWS, evitando incorporar credenciales directamente en el código.

Se recomienda utilizar un archivo `.gitignore` para prevenir la publicación accidental de archivos sensibles.
