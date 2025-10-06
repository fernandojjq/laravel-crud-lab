# CRUD de Productos con Laravel

Bueno, este es el resultado del Laboratorio #2 para la materia de Ingeniería Web.

El objetivo principal era bastante claro: montar un CRUD completo (Crear, Leer, Actualizar y Borrar) usando Laravel. Lo interesante aquí es que no lo hicimos todo desde cero, línea por línea. La verdad es que una gran parte del trabajo pesado, como la creación de las vistas y el controlador, se generó de forma automática con un paquete llamado `ibex/crud-generator`.

Así que, más que un ejercicio de picar código sin parar, esto fue una demostración de cómo usar las herramientas que ya existen en el ecosistema de Laravel para ser más productivos. Al final, se trata de construir algo que funcione y entender cómo se conectan todas las piezas, desde la ruta que pones en el navegador hasta la consulta que se ejecuta en la base de datos.

## Puesta en Marcha y Configuración

Si te topaste con este repo y quieres probarlo en tu máquina, la verdad es que no es muy complicado. Solo tienes que seguir estos pasos.

1.  **Primero, clona el repositorio**
    Claro, necesitas los archivos en tu computadora.
    ```bash
    git clone https://github.com/fernandojjq/laravel-crud-productos.git
    cd laravel-crud-productos
    ```
    *(Ojo, cambia 'laravel-crud-productos' si le pusiste otro nombre a tu repo).*

2.  **Instala las dependencias de PHP**
    Luego, entra a la carpeta y deja que Composer haga su magia instalando todo lo que el proyecto necesita para el backend.
    ```bash
    composer install
    ```

3.  **Prepara el archivo de entorno**
    Esto es clave. Laravel guarda todas las contraseñas y configuraciones sensibles aquí. Solo tienes que copiar el archivo de ejemplo.
    ```bash
    copy .env.example .env
    ```

4.  **Genera la clave de la aplicación**
    Cada proyecto de Laravel necesita su propia clave secreta para mantener las cosas seguras.
    ```bash
    php artisan key:generate
    ```

5.  **Configura tu base de datos**
    Abre el archivo `.env` que acabas de crear y busca estas líneas. Tienes que poner los datos de tu servidor local (WAMP, XAMPP, el que uses).
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=crud_rapido
    DB_USERNAME=root
    DB_PASSWORD=
    ```
    Acuérdate de crear una base de datos vacía con ese mismo nombre, `crud_rapido`.

6.  **Ejecuta las migraciones**
    Con este comando, Laravel construye todas las tablas en la base de datos que acabas de configurar.
    ```bash
    php artisan migrate
    ```

7.  **Instala y compila el frontend**
    Y para que se vea bonito, hay que instalar y compilar el CSS y el JavaScript.
    ```bash
    npm install
    npm run build
    ```

8.  **¡Inicia el servidor!**
    El último paso. Esto levanta el servidor de desarrollo de Laravel.
    ```bash
    php artisan serve
    ```

Y con eso ya deberías tenerlo funcionando. Abre `http://127.0.0.1:8000` en tu navegador y échale un vistazo a la ruta `/products`.

---

## Este laboratorio ha sido desarrollado por:

**Fernando Jiménez**
Estudiante de la Universidad Tecnológica de Panamá

- **Curso:** Ingeniería Web
- **Instructor del Laboratorio:** Ing. Irina Fong
- **GitHub:** [@fernandojjq](https://github.com/fernandojjq)