Proyecto Práctica 2: Base de Datos y Eloquent (Laravel)<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://www.google.com/search?q=https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%2520SVG/2%2520Color/laravel-logo-lockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

📋 Descripción del ProyectoEste proyecto corresponde a la Asignación 2 del curso de Laravel. Su objetivo principal es introducir la capa de persistencia de datos en la aplicación.A diferencia de la práctica anterior (donde los datos eran estáticos), en este proyecto se implementa una conexión real a una base de datos SQLite para almacenar, recuperar y mostrar información de manera dinámica.

🎯 Objetivos de Aprendizaje
[✅] Conexión a Base de Datos: Configurar Laravel para interactuar con SQLite.
[✅] Migraciones: Definir la estructura de la tabla productos mediante código PHP (control de versiones de base de datos).
[✅] Eloquent ORM: Utilizar Modelos (Producto) para interactuar con la base de datos sin escribir SQL manual.
[✅] Seeders: Automatizar la inserción de datos de prueba para poblar la base de datos inicialmente.
[✅] Vistas Dinámicas: Mostrar los datos recuperados en una tabla HTML estilizada.

✨ Características Implementadas
1. Gestión de Productos (Inventario)Se creó un sistema básico para listar productos almacenados en la base de datos.
Estructura de Datos: Tabla productos con campos:nombre (string)descripcion (text, opcional)precio (decimal)stock (integer)

Datos de Prueba: Se incluyen productos de ejemplo (Laptop, Mouse, Teclado, Monitor) generados vía Seeder.

Vista de Listado: Una interfaz limpia y moderna (Dark Mode) que muestra el inventario completo.

🛠️ Tecnologías UtilizadasFramework: Laravel 11.xLenguaje: PHP 8.2+Base de Datos: SQLiteFrontend: Blade Templates + CSS3

📂 Estructura del Código Relevante
1. Migración (database/migrations/...create_productos_table.php)Define la estructura de la tabla en la base de datos.Schema::create('productos', function (Blueprint $table) {
    $table->id();
    $table->string('nombre');
    $table->text('descripcion')->nullable();
    $table->decimal('precio', 8, 2);
    $table->integer('stock')->default(0);
    $table->timestamps();
});
2. Seeder (database/seeders/ProductoSeeder.php)Puebla la base de datos con información inicial.DB::table('productos')->insert([
    ['nombre' => 'Laptop Gamer', 'precio' => 15000.00, 'stock' => 10],
    ['nombre' => 'Mouse Inalámbrico', 'precio' => 450.50, 'stock' => 50],
    // ... más productos
]);
3. Controlador (ProductoController.php)Recupera los datos usando Eloquent y los envía a la vista.public function index()
{
    $productos = Producto::all(); // SELECT * FROM productos
    return view('productos', compact('productos'));
}
🚀 Instalación y Pruebas Si deseas ejecutar este proyecto localmente:Clonar el repositorio:git clone [https://github.com/josemanuelmanb875x/Practica_P2.git](https://github.com/josemanuelmanb875x/Practica_P2.git)
Instalar dependencias:cd Practica_P2
composer install
Configurar entorno:cp .env.example .env
# Asegúrate de configurar DB_CONNECTION=sqlite en .env
Preparar Base de Datos:touch database/database.sqlite
php artisan migrate --seed
Iniciar servidor:php artisan serve
Ver el resultado: Abre http://127.0.0.1:8000/productos📸 Evidencia de FuncionamientoRuta /productos mostrando datos reales desde SQLite: 

Autor
Jose Manuel

Repositorio: josemanuelmanb875x/Practica_P2
📄 LicenciaEste proyecto es de código abierto y está licenciado bajo la MIT license.