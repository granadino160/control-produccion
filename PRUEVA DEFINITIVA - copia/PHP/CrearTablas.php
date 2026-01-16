<?php
// Nueva ruta configurada dentro de XAMPP htdocs
$db_path = "C:\\xampp\\htdocs\\Pagina_de_produccion\\Base_de_datos\\produccion.accdb";
$dsn = "Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=\"$db_path\";";
$conn = odbc_connect($dsn, "", "");
if (!$conn) {
    die("Error de conexión: " . odbc_errormsg());
}

// Crear tabla registros_seccion1
$sql1 = "CREATE TABLE registros_seccion1 (
    id AUTOINCREMENT PRIMARY KEY,
    area TEXT(50),
    fecha DATETIME,
    turno TEXT(20),
    lider TEXT(100),
    operador1 TEXT(100),
    operador2 TEXT(100),
    orden TEXT(50),
    kg_procesados DOUBLE,
    kg_desperdicios DOUBLE,
    observaciones MEMO,
    timestamp_registro DATETIME DEFAULT NOW()
)";

if (!odbc_exec($conn, $sql1)) {
    echo "Error creando registros_seccion1: " . odbc_errormsg() . "\n";
}

// Crear tabla registros_seccion2
$sql2 = "CREATE TABLE registros_seccion2 (
    id AUTOINCREMENT PRIMARY KEY,
    tanque TEXT(20),
    orden TEXT(50),
    licor_molido DOUBLE,
    licor_linea DOUBLE,
    estado TEXT(100),
    tipo TEXT(100),
    desperdicios DOUBLE,
    fecha DATETIME,
    turno TEXT(20),
    lider TEXT(100),
    operador1 TEXT(100),
    operador2 TEXT(100),
    licor_molido_total DOUBLE,
    licor_linea_total DOUBLE,
    observaciones MEMO,
    timestamp_registro DATETIME DEFAULT NOW()
)";

if (!odbc_exec($conn, $sql2)) {
    echo "Error creando registros_seccion2: " . odbc_errormsg() . "\n";
}

// Crear tabla registros_seccion3
$sql3 = "CREATE TABLE registros_seccion3 (
    id AUTOINCREMENT PRIMARY KEY,
    area TEXT(50),
    orden TEXT(50),
    N_Prensadas LONG,
    kg_procesados DOUBLE,
    kg_desperdicios DOUBLE,
    fecha DATETIME,
    turno TEXT(20),
    lider TEXT(100),
    operador1 TEXT(100),
    operador2 TEXT(100),
    observaciones MEMO,
    timestamp_registro DATETIME DEFAULT NOW()
)";

if (!odbc_exec($conn, $sql3)) {
    echo "Error creando registros_seccion3: " . odbc_errormsg() . "\n";
}

// Crear tabla registros_seccion4
$sql4 = "CREATE TABLE registros_seccion4 (
    id AUTOINCREMENT PRIMARY KEY,
    area TEXT(50),
    orden TEXT(50),
    kg_procesados DOUBLE,
    lote TEXT(50),
    tipo TEXT(50),
    batch TEXT(50),
    kg_desperdicios DOUBLE,
    fecha DATETIME,
    turno TEXT(20),
    lider TEXT(100),
    operador1 TEXT(100),
    operador2 TEXT(100),
    observaciones MEMO,
    timestamp_registro DATETIME DEFAULT NOW()
)";

if (!odbc_exec($conn, $sql4)) {
    echo "Error creando registros_seccion4: " . odbc_errormsg() . "\n";
}

// Crear tabla registros_seccion5
$sql5 = "CREATE TABLE registros_seccion5 (
    id AUTOINCREMENT PRIMARY KEY,
    area TEXT(50),
    orden TEXT(50),
    lote TEXT(50),
    kg_procesados DOUBLE,
    kg_desperdicios DOUBLE,
    fecha DATETIME,
    turno TEXT(20),
    lider TEXT(100),
    operador1 TEXT(100),
    operador2 TEXT(100),
    observaciones MEMO,
    timestamp_registro DATETIME DEFAULT NOW()
)";

if (!odbc_exec($conn, $sql5)) {
    echo "Error creando registros_seccion5: " . odbc_errormsg() . "\n";
}

odbc_close($conn);
echo "Tablas creadas exitosamente (si no existían).\n";
?>