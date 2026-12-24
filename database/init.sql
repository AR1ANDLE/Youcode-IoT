USE iot_platform;

CREATE TABLE Locations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    adresse VARCHAR(50) NOT NULL,
    description VARCHAR(100)
);

CREATE TABLE Devices(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    serial VARCHAR(50) NOT NULL UNIQUE,
    status ENUM('En ligne','Hors ligne','En maintenance'),
    location INT,

    FOREIGN KEY (location) REFERENCES Locations(id) ON DELETE SET NULL
);

CREATE TABLE Sensors(
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    type VARCHAR(50) NOT NULL,
    unit VARCHAR(50) NOT NULL,
    device INT,

    FOREIGN KEY (device) REFERENCES Devices(id) ON DELETE SET NULL
);

CREATE TABLE Measures(
    id INT PRIMARY KEY AUTO_INCREMENT,
    value VARCHAR(50) NOT NULL,
    datetime DATETIME NOT NULL,
    sensor INT,

    FOREIGN KEY (sensor) REFERENCES Sensors(id) ON DELETE CASCADE

);

CREATE TABLE Devices_Groups (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    description VARCHAR(100)
);

CREATE TABLE DeviceGroup (
    device_id INT,
    group_id INT,

    FOREIGN KEY (device_id) REFERENCES Devices(id) ON DELETE CASCADE,
    FOREIGN key (group_id) REFERENCES Devices_Groups(id) ON DELETE CASCADE,

    PRIMARY KEY (device_id, group_id)
);

ALTER TABLE Devices MODIFY status ENUM('En ligne','Hors ligne','En maintenance');

ALTER TABLE Devices_Groups RENAME TO D_Groups;


-- Mock Data

-- =========================
-- 1. LOCATIONS
-- =========================

INSERT INTO Locations (name, adresse, description) VALUES
('Bureau principal', 'Casablanca, Maarif', 'Main office building'),
('EntrepÃ´t', 'Rabat, Agdal', 'Storage warehouse'),
('Serre agricole', 'Agadir, Souss-Massa', 'Agricultural greenhouse'),
('Usine', 'Tanger, Zone industrielle', 'Manufacturing facility'),
('Salle serveurs', 'Marrakech, Gueliz', 'Server room');

-- =========================
-- 2. DEVICES
-- =========================

INSERT INTO Devices (name, serial, status, location) VALUES
('ESP32 Bureau', 'ESP32-001', 'En ligne', 1),
('Arduino EntrepÃ´t', 'ARD-002', 'En ligne', 2),
('Raspberry Pi Serre', 'RPI-003', 'En ligne', 3),
('ESP32 Usine', 'ESP32-004', 'Hors ligne', 4),
('Raspberry Pi Serveur', 'RPI-005', 'En maintenance', 5),
('ESP8266 Bureau', 'ESP8266-006', 'En ligne', 1),
('Arduino Serre', 'ARD-007', 'En ligne', 3),
('ESP32 EntrepÃ´t', 'ESP32-008', 'Hors ligne', 2),
('Raspberry Pi Usine', 'RPI-009', 'En ligne', 4),
('ESP8266 Serveur', 'ESP8266-010', 'En ligne', 5);

INSERT INTO Devices (name, serial, status, location) VALUES ('Moughit', 'TEST-001', 'En ligne', 3);

-- =========================
-- 3. SENSORS
-- =========================

INSERT INTO Sensors (name, type, unit, device) VALUES
('Temperature Bureau', 'Temperature', 'Â°C', 1),
('Humidity Bureau', 'Humidity', '%', 1),
('Temperature EntrepÃ´t', 'Temperature', 'Â°C', 2),
('Motion EntrepÃ´t', 'Motion', 'Boolean', 2),
('Temperature Serre', 'Temperature', 'Â°C', 3),
('Humidity Serre', 'Humidity', '%', 3),
('Soil Moisture', 'Soil Moisture', '%', 7),
('Temperature Usine', 'Temperature', 'Â°C', 4),
('Air Quality', 'Air Quality', 'ppm', 9),
('Server Temperature', 'Temperature', 'Â°C', 5),
('Server Humidity', 'Humidity', '%', 5),
('Light Intensity', 'Light', 'lux', 10);

-- =========================
-- 4. MEASUREMENTS
-- =========================

INSERT INTO Measures (value, datetime, sensor) VALUES
('24.5', '2026-12-15 08:00:00', 1),
('45.2', '2026-12-15 08:00:00', 2),
('22.8', '2026-12-15 08:05:00', 3),
('1', '2026-12-15 08:10:00', 4),
('28.3', '2026-12-15 08:15:00', 5),
('65.5', '2026-12-15 08:15:00', 6),
('38.0', '2026-12-15 08:20:00', 7),
('31.2', '2026-12-15 08:25:00', 8),
('420', '2026-12-15 08:30:00', 9),
('26.4', '2026-12-15 08:35:00', 10),
('48.0', '2026-12-15 08:35:00', 11),
('750', '2026-12-15 08:40:00', 12),
('25.1', '2026-12-15 09:00:00', 1),
('46.0', '2026-12-15 09:00:00', 2),
('29.1', '2026-12-15 09:05:00', 5);

-- =========================
-- 5. DEVICE GROUPS
-- =========================

INSERT INTO D_Groups (name, description) VALUES
('Bureau', 'Devices installed in office spaces'),
('Agriculture', 'Devices used for agricultural monitoring'),
('Industrie', 'Devices used in industrial facilities'),
('Infrastructure', 'Server and network monitoring devices'),
('Stockage', 'Devices used in warehouses');

-- =========================
-- 6. DEVICE-GROUP RELATIONSHIPS
-- =========================

INSERT INTO DeviceGroup (device_id, group_id) VALUES
(1, 1),
(6, 1),
(3, 2),
(7, 2),
(4, 3),
(9, 3),
(5, 4),
(10, 4),
(2, 5),
(8, 5);

INSERT INTO DeviceGroup(device_id, group_id) VALUES

(1, 3),
(1, 5);
