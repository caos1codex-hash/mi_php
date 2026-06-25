# mi_php

Ejercicios de PHP - Datos Personales

## Cómo hacer que los acentos funcionen en PHP

Los acentos (á, é, í, ó, ú, ñ) no se muestran correctamente cuando el archivo no está guardado en **UTF-8**.

### Pasos para que funcionen:

1. **El archivo PHP debe guardarse como UTF-8 sin BOM**
   - En VS Code: abajo a la derecha donde dice "UTF-8" o la codificación, verificar que diga "UTF-8"
   - Si dice "Latin 1" o "ISO-8859-1", hacer clic ahí → "Save with Encoding" → elegir "UTF-8"
   - **NUNCA** elegir "UTF-8 with BOM"

2. **Agregar el meta tag en el HTML**
   ```html
   <meta charset="UTF-8">
   ```

3. **Agregar el header PHP antes de cualquier HTML**
   ```php
   <?php
   header('Content-Type: text/html; charset=UTF-8');
   ?>
   ```

4. **Si usas base de datos (MySQL), también agrega:**
   ```php
   mysqli_set_charset($conexion, "utf8mb4");
   ```

### Resumen rápido:
Si ves símbolos raros () en vez de acentos → tu archivo NO está en UTF-8. Cámbialo y listo.