## Superhero Reports — README

Proyecto en CodeIgniter 4 para generar reportes y gráficos sobre una base de datos de superhéroes.
Contiene: formulario para PDF (Ej.1), gráficos por publisher (Ej.2) y promedio de peso por publisher en un gráfico de líneas (Ej.3).

1. ### Requisitos

- PHP 7.4+ (ideal PHP 8.x). Asegúrate de tener activadas extensiones: intl, mbstring, json, curl, xml, pdo_mysql/mysqli (o mysqlnd).

- Composer instalado.

- Servidor web (Apache/XAMPP, Laragon o php spark serve).

- MySQL / MariaDB (o la DB que uses).

- Editor de código (VSCode, PhpStorm).


2. ### Estructura importante (resumen)
```
app/
  Controllers/
    ReportesController.php         
  Views/
    reportes/
      formulario.php               
      pdf_superheroes.php          
      publishers.php               
      promedio_peso.php            
app/Config/
  Routes.php                                              
```

3. ### Instalación paso a paso (Windows / XAMPP ejemplo)

- Proyecto en C:\xampp\htdocs\tarea6.

- Abrir PowerShell/CMD como Administrador.

- Desde el directorio del proyecto, instalar dependencias:
```
cd C:\xampp\htdocs\superherotarea6
composer install
```

- Instalar Dompdf (si no está en composer.json):
```
composer require dompdf/dompdf
```

4. ### Importar la base de datos

La BD está en la carpeta database dentro de una subcarpeta llamada `db `, asegurate de correr los archivos uno por uno para poder hacer que el sistema funcione.

5. ### Configuración (App / .env / VirtualHost)
- .env / configuración de entorno

- Copia env a .env y activa modo desarrollo:
```
CI_ENVIRONMENT = development
```
- Configurar base de datos en .env (recomendado) o en app/Config/Database.php

- En .env (ejemplo):
```
database.default.hostname = localhost
database.default.database = superhero
database.default.username = root
database.default.password = tu_password
database.default.DBDriver = MySQLi
```
**baseURL**

En app/Config/App.php o .env:
```
public string $baseURL = 'http://superherotarea6.test/';  // 
```

- En .env:
```
app.baseURL = 'http://superherotarea6.test/'
```
### VirtualHost (XAMPP) + Hosts

En ```C:\Windows\System32\drivers\etc\hosts``` añade:
`
127.0.0.1 superherotarea6.test
`

En ```C:\xampp\apache\conf\extra\httpd-vhosts.conf``` añade:
```
<VirtualHost *:80>
    ServerName superherotarea6.test
    DocumentRoot "C:/xampp/htdocs/tarea6/public"
    <Directory "C:/xampp/htdocs/tarea6/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

- Reinicia Apache. (Si usas Laragon, coloca la carpeta en www y Laragon crea .test automáticamente).

6. ### Rutas y uso (URLs de los 3 ejercicios)

- Asegúrate de incluir estas rutas en app/Config/Routes.php:
```
// Formulario (Ejercicio 1)
$routes->get('reportes/form', 'ReportesController::formulario');
$routes->post('reportes/superheropdf', 'ReportesController::superheroesPdf');

// Ejercicio 2 (checkbox publishers => gráficos por publisher)
$routes->get('reportes/publishers', 'ReportesController::publishers');
$routes->post('reportes/publishersData', 'ReportesController::publishersData');

// Ejercicio 3 (checkbox publishers => promedio peso en un gráfico de línea)
$routes->get('reportes/promedioPeso', 'ReportesController::promedioPesoView');                // vista con checkboxes
$routes->post('reportes/promedioPesoPublishers', 'ReportesController::promedioPesoPorPublisherSeleccionados'); // endpoint JSON
```
Cómo abrir (ejemplos)

Formulario PDF (Ej.1):
http://superherotarea6.test/reportes/form

Publishers (Ej.2):
http://superherotarea6.test/reportes/publishers

Promedio peso (Ej.3):
http://superherotarea6.test/reportes/promedioPeso

