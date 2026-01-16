<?php
header('Content-Type: application/json');

// 1. Recibir y decodificar datos
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['error' => 'No se recibieron datos válidos']);
    exit;
}

// 2. Configuración de conexión a Access
$db_path = __DIR__ . "\\..\\Base_de_datos\\produccion.accdb";
$dsn = "Driver={Microsoft Access Driver (*.mdb, *.accdb)};Dbq=\"$db_path\";";

$conn = odbc_connect($dsn, "", "");

if (!$conn) {
    echo json_encode(['error' => 'Error de conexión a la base de datos: ' . odbc_errormsg()]);
    exit;
}

try {
    // --- LÓGICA PARA SECCIÓN 1 (Objeto con sub-objetos) ---
    if (isset($data['limpieza'])) {
        $areasS1 = [
            'limpieza'   => 'LIMPIEZA',
            'tostador'   => 'TOSTADOR',
            'cascarilla' => 'CASCARILLA',
            'polvillo'   => 'POLVILLO'
        ];

        foreach ($areasS1 as $key => $nombreArea) {
            if (!empty($data[$key]['orden'])) { // Solo guarda si hay número de orden
                $sql = "INSERT INTO registros_seccion1 (area, fecha, turno, lider, operador1, operador2, orden, kg_procesados, kg_desperdicios, observaciones) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = odbc_prepare($conn, $sql);
                odbc_execute($stmt, [
                    $nombreArea, $data[$key]['fecha'], $data[$key]['turno'], $data[$key]['lider'],
                    $data[$key]['operador1'], $data[$key]['operador2'], $data[$key]['orden'],
                    (float)$data[$key]['kg'], (float)$data[$key]['desperdicio'], $data['observaciones']
                ]);
            }
        }
    } 
    
    // --- LÓGICA PARA SECCIONES 2 A 5 (Arrays de objetos) ---
    else if (is_array($data) && count($data) > 0) {
        $firstRow = $data[0];

        // SECCIÓN 2: Molienda (Identificada por el campo 'tanque')
        if (isset($firstRow['tanque'])) {
            foreach ($data as $row) {
                $sql = "INSERT INTO registros_seccion2 (tanque, orden, licor_molido, licor_linea, estado, tipo, desperdicios, fecha, turno, lider, operador1, operador2, licor_molido_total, licor_linea_total, observaciones) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = odbc_prepare($conn, $sql);
                odbc_execute($stmt, [
                    $row['tanque'], $row['orden'], (float)$row['licor_molido'], (float)$row['licor_linea'],
                    $row['estado'], $row['tipo'], (float)$row['desperdicios'], $row['fecha'],
                    $row['turno'], $row['lider'], $row['operador1'], $row['operador2'],
                    (float)$row['licor_molido_total'], (float)$row['licor_linea_total'], $row['observaciones']
                ]);
            }
        } 
        // SECCIÓN 3: Prensa (Identificada por 'N_Prensadas')
        elseif (isset($firstRow['N_Prensadas'])) {
            foreach ($data as $row) {
                $sql = "INSERT INTO registros_seccion3 (area, orden, N_Prensadas, kg_procesados, kg_desperdicios, fecha, turno, lider, operador1, operador2, observaciones) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = odbc_prepare($conn, $sql);
                odbc_execute($stmt, [
                    $row['area'], $row['orden'], (int)$row['N_Prensadas'], (float)$row['kg_procesados'],
                    (float)$row['kg_desperdicios'], $row['fecha'], $row['turno'], $row['lider'],
                    $row['operador1'], $row['operador2'], $row['observaciones']
                ]);
            }
        }
        // SECCIÓN 4: APH / Otros (Identificada por 'batch')
        elseif (isset($firstRow['batch'])) {
            foreach ($data as $row) {
                $sql = "INSERT INTO registros_seccion4 (area, orden, kg_procesados, lote, tipo, batch, kg_desperdicios, fecha, turno, lider, operador1, operador2, observaciones) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = odbc_prepare($conn, $sql);
                odbc_execute($stmt, [
                    $row['area'], $row['orden'], (float)$row['kg_procesados'], $row['lote'],
                    $row['tipo'], $row['batch'], (float)$row['kg_desperdicios'], $row['fecha'],
                    $row['turno'], $row['lider'], $row['operador1'], $row['operador2'], $row['observaciones']
                ]);
            }
        }
        // SECCIÓN 5: Reenvasado
        else {
            foreach ($data as $row) {
                $sql = "INSERT INTO registros_seccion5 (area, orden, lote, kg_procesados, kg_desperdicios, fecha, turno, lider, operador1, operador2, observaciones) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = odbc_prepare($conn, $sql);
                odbc_execute($stmt, [
                    $row['area'], $row['orden'], $row['lote'], (float)$row['kg_procesados'],
                    (float)$row['kg_desperdicios'], $row['fecha'], $row['turno'], $row['lider'],
                    $row['operador1'], $row['operador2'], $row['observaciones']
                ]);
            }
        }
    }

    echo json_encode(['mensaje' => 'Datos guardados correctamente en la base de datos Access']);

} catch (Exception $e) {
    echo json_encode(['error' => 'Error procesando datos: ' . $e->getMessage()]);
}

odbc_close($conn);
?>