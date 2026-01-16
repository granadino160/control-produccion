CREATE TABLE registros_seccion1 (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    area VARCHAR(50) NOT NULL,
    fecha DATE NOT NULL,
    turno VARCHAR(20) NOT NULL,
    lider VARCHAR(100) NOT NULL,
    operador1 VARCHAR(100),
    operador2 VARCHAR(100),
    orden VARCHAR(50),
    kg_procesados DECIMAL(10, 2),
    kg_desperdicios DECIMAL(10, 2),
    observaciones TEXT,
    timestamp_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE registros_seccion2 (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    tanque VARCHAR(20) NOT NULL,
    orden VARCHAR(50),
    licor_molido DECIMAL(10, 2),
    licor_linea DECIMAL(10, 2),
    estado VARCHAR(100),
    tipo VARCHAR(100),
    desperdicios DECIMAL(10, 2),
    fecha DATE NOT NULL,
    turno VARCHAR(20) NOT NULL,
    lider VARCHAR(100) NOT NULL,
    operador1 VARCHAR(100),
    operador2 VARCHAR(100),
    licor_molido_total DECIMAL(10, 2),
    licor_linea_total DECIMAL(10, 2),
    observaciones TEXT,
    timestamp_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE registros_seccion3 (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    area VARCHAR(50) NOT NULL,
    orden VARCHAR(50),
    N_Prensadas INT,
    kg_procesados DECIMAL(10, 2),
    kg_desperdicios DECIMAL(10, 2),
    fecha DATE NOT NULL,
    turno VARCHAR(20) NOT NULL,
    lider VARCHAR(100) NOT NULL,
    operador1 VARCHAR(100),
    operador2 VARCHAR(100),
    observaciones TEXT,
    timestamp_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE registros_seccion4 (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    area VARCHAR(50) NOT NULL,
    orden VARCHAR(50),
    kg_procesados DECIMAL(10, 2),
    lote VARCHAR(50),
    tipo VARCHAR(50),
    batch VARCHAR(50),
    kg_desperdicios DECIMAL(10, 2),
    fecha DATE NOT NULL,
    turno VARCHAR(20) NOT NULL,
    lider VARCHAR(100) NOT NULL,
    operador1 VARCHAR(100),
    operador2 VARCHAR(100),
    observaciones TEXT,
    timestamp_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE registros_seccion5 (
    id INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    area VARCHAR(50) NOT NULL,
    orden VARCHAR(50),
    lote VARCHAR(50),
    kg_procesados DECIMAL(10, 2),
    kg_desperdicios DECIMAL(10, 2),
    fecha DATE NOT NULL,
    turno VARCHAR(20) NOT NULL,
    lider VARCHAR(100) NOT NULL,
    operador1 VARCHAR(100),
    operador2 VARCHAR(100),
    observaciones TEXT,
    timestamp_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;