# Seguridad del Sistema de Inventario

## 1. Control de acceso IAM

Se creó el rol IAM `Rol-EC2-CloudWatch-Inventario`, asociado a la instancia EC2.

Este rol utiliza la política administrada por AWS `CloudWatchAgentServerPolicy`, que permite enviar registros y métricas a CloudWatch sin almacenar credenciales directamente en el código de la aplicación.

También se utiliza un rol de servicio IAM para AWS CodeBuild, que permite ejecutar las compilaciones y acceder a los registros correspondientes.

## 2. Seguridad de red

La instancia EC2 utiliza el grupo de seguridad `launch-wizard-1`, con las siguientes reglas:

- **SSH (puerto 22):** acceso restringido a dos direcciones IP específicas (`181.162.173.18/32` y `181.162.139.66/32`).
- **HTTP (puerto 80):** permite el acceso público a la aplicación web.
- **HTTPS (puerto 443):** no se encuentra configurado como regla de entrada en el grupo de seguridad.
- **Tráfico saliente:** permite la comunicación hacia cualquier destino IPv4.

La restricción del acceso SSH reduce la exposición del servidor a conexiones no autorizadas.

## 3. Protección de almacenamiento

El bucket S3 utiliza cifrado del lado del servidor AES-256 (SSE-S3) y tiene habilitado el bloqueo de acceso público.

Además, cuenta con una política que deniega las solicitudes que no utilizan conexiones HTTPS.

El volumen EBS asociado a la instancia EC2 también cuenta con cifrado habilitado.

## 4. Protección de los datos

Los productos se almacenan en un archivo JSON ubicado fuera del directorio público de Apache:

`/var/www/inventario-data/products.json`

La configuración de permisos prevista es:

- Archivo: propietario y grupo `apache`, permisos `640`.
- Directorio: propietario y grupo `apache`, permisos `750`.

Esta configuración busca impedir que usuarios no autorizados puedan modificar o consultar directamente los datos almacenados.

## 5. Seguridad de la aplicación

La aplicación incorpora mecanismos para proteger la información y validar las operaciones realizadas por los usuarios:

- Protección CSRF mediante tokens de sesión.
- Validación de los datos ingresados.
- Escape de contenido HTML mediante `htmlspecialchars`.
- Comparación segura de tokens mediante `hash_equals`.
- Escritura de información utilizando `LOCK_EX`.
- Almacenamiento de productos fuera del directorio público del servidor.

Estas medidas ayudan a reducir riesgos asociados a solicitudes no autorizadas, datos incorrectos y contenido malicioso.

## 6. Registro y auditoría

Se configuró AWS CloudTrail mediante el trail `Trail-Sistema-Inventario`, para registrar actividades de administración realizadas en la cuenta AWS.

Los registros se almacenan en un bucket S3 destinado a los archivos de CloudTrail.

También se habilitó la validación de integridad de los archivos de registro, lo que permite verificar que no hayan sido modificados posteriormente.

## 7. Monitoreo

CloudWatch recibe registros de Apache mediante el agente de CloudWatch, utilizando el grupo de registros:

`/sistema-inventario/aplicacion`

Se recopilan registros de acceso y errores de Apache.

También se configuró la alarma `Alarma-CPU-Sistema-Inventario`, que supervisa la métrica `CPUUtilization` con un umbral superior al 70 % durante un periodo de evaluación de cinco minutos.

La alarma presenta el estado `Datos insuficientes` cuando no dispone de datos suficientes para evaluar la métrica, por ejemplo, cuando la instancia EC2 está detenida.

Actualmente, la alarma no tiene acciones de notificación configuradas.

## 8. Protección de credenciales

No se deben almacenar claves privadas, contraseñas ni credenciales de AWS dentro del repositorio GitHub.

La aplicación utiliza un rol IAM asociado a EC2 para acceder a los servicios de AWS, evitando incorporar credenciales directamente en el código.

Además, se utiliza un archivo `.gitignore` para prevenir la publicación accidental de archivos sensibles, claves privadas, archivos temporales y configuraciones locales.

Es importante considerar que `.gitignore` no elimina archivos sensibles que ya hayan sido incorporados previamente al historial de Git.

## 9. Conclusión

El proyecto incorpora diferentes medidas de seguridad para proteger la aplicación, los datos y los recursos desplegados en AWS.

Se aplican controles de acceso mediante IAM, restricciones de red, cifrado de almacenamiento, validaciones en la aplicación y mecanismos de auditoría y monitoreo.

Estas configuraciones permiten aplicar principios básicos de seguridad en la nube y prácticas DevSecOps durante el desarrollo del sistema de inventario.
