## Configuración de la Base de Datos

Para que la página web funcione correctamente, sigue estos pasos:

1. **Importar la base de datos:** Importa el archivo de la base de datos `Vexto` a tu **phpMyAdmin**.
2. **Credenciales de acceso:** Es importante que tu phpMyAdmin mantenga el **usuario y contraseña de fábrica** (por defecto).

> ⚠️ **¿Usas credenciales personalizadas?**
> Si cambiaste la configuración por defecto de tu phpMyAdmin, debes modificar las líneas 4 y 5 del archivo `bd.php` e introducir tu usuario y contraseña actuales:

```php
// bd.php (Líneas 4 y 5)
$usuario = 'tu_usuario';
$contraseña = 'tu_contraseña';