-- Fast Fix Garage schema from Task 2-3
-- Import into the Railway MySQL database selected in your SQL client.
-- This script drops/recreates the project tables; use only for a fresh/empty project database.

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS invoice_part;
DROP TABLE IF EXISTS invoice_labour;
DROP TABLE IF EXISTS qualified_for;
DROP TABLE IF EXISTS invoice;
DROP TABLE IF EXISTS loyalty_card;
DROP TABLE IF EXISTS vehicle;
DROP TABLE IF EXISTS customer;
DROP TABLE IF EXISTS loyalty_category;
DROP TABLE IF EXISTS mechanic;
DROP TABLE IF EXISTS service;
DROP TABLE IF EXISTS part;
DROP TABLE IF EXISTS garage;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE loyalty_category (
  id_category INT PRIMARY KEY,
  category_name VARCHAR(20) NOT NULL UNIQUE,
  discount_pct DECIMAL(5,2) NOT NULL CHECK (discount_pct BETWEEN 0 AND 100)
) ENGINE=InnoDB;

CREATE TABLE customer (
  id_customer INT PRIMARY KEY,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  address VARCHAR(200) NOT NULL,
  id_category INT NOT NULL,
  FOREIGN KEY (id_category) REFERENCES loyalty_category(id_category)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE loyalty_card (
  id_card INT PRIMARY KEY,
  id_customer INT NOT NULL UNIQUE,
  issue_date DATE NOT NULL,
  FOREIGN KEY (id_customer) REFERENCES customer(id_customer)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE vehicle (
  id_vehicle INT PRIMARY KEY,
  plate VARCHAR(20) NOT NULL UNIQUE,
  make VARCHAR(40) NOT NULL,
  model VARCHAR(40) NOT NULL,
  model_year SMALLINT NOT NULL CHECK (model_year BETWEEN 1900 AND 2100),
  id_customer INT NOT NULL,
  FOREIGN KEY (id_customer) REFERENCES customer(id_customer)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE mechanic (
  id_mechanic INT PRIMARY KEY,
  mechanic_name VARCHAR(80) NOT NULL,
  phone VARCHAR(25),
  hire_date DATE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE service (
  id_service INT PRIMARY KEY,
  service_name VARCHAR(100) NOT NULL UNIQUE,
  base_hourly_rate DECIMAL(10,3) NOT NULL CHECK (base_hourly_rate > 0)
) ENGINE=InnoDB;

CREATE TABLE part (
  id_part INT PRIMARY KEY,
  part_name VARCHAR(100) NOT NULL UNIQUE,
  current_unit_price DECIMAL(10,3) NOT NULL CHECK (current_unit_price >= 0),
  stock_qty INT NOT NULL DEFAULT 0 CHECK (stock_qty >= 0)
) ENGINE=InnoDB;

CREATE TABLE garage (
  id_garage INT PRIMARY KEY,
  garage_name VARCHAR(100) NOT NULL,
  address VARCHAR(200) NOT NULL,
  phone VARCHAR(25) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE qualified_for (
  id_mechanic INT NOT NULL,
  id_service INT NOT NULL,
  PRIMARY KEY (id_mechanic,id_service),
  FOREIGN KEY (id_mechanic) REFERENCES mechanic(id_mechanic)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (id_service) REFERENCES service(id_service)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE invoice (
  id_invoice INT PRIMARY KEY,
  invoice_no CHAR(8) NOT NULL UNIQUE,
  invoice_date DATE NOT NULL,
  id_vehicle INT NOT NULL,
  id_garage INT NOT NULL,
  discount_pct_applied DECIMAL(5,2) NOT NULL DEFAULT 0
    CHECK (discount_pct_applied BETWEEN 0 AND 100),
  vat_pct_applied DECIMAL(5,2) NOT NULL DEFAULT 5
    CHECK (vat_pct_applied BETWEEN 0 AND 100),
  total_due DECIMAL(12,3) NOT NULL DEFAULT 0 CHECK (total_due >= 0),
  CHECK (invoice_no REGEXP '^[0-9]{2}-[0-9]{5}$'),
  FOREIGN KEY (id_vehicle) REFERENCES vehicle(id_vehicle)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  FOREIGN KEY (id_garage) REFERENCES garage(id_garage)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE invoice_labour (
  id_invoice INT NOT NULL,
  id_mechanic INT NOT NULL,
  id_service INT NOT NULL,
  hours_worked DECIMAL(7,2) NOT NULL CHECK (hours_worked > 0),
  hourly_rate_applied DECIMAL(10,3) NOT NULL CHECK (hourly_rate_applied > 0),
  PRIMARY KEY (id_invoice,id_mechanic,id_service),
  FOREIGN KEY (id_invoice) REFERENCES invoice(id_invoice)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (id_mechanic,id_service) REFERENCES qualified_for(id_mechanic,id_service)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE invoice_part (
  id_invoice INT NOT NULL,
  id_part INT NOT NULL,
  quantity INT NOT NULL CHECK (quantity > 0),
  unit_price_applied DECIMAL(10,3) NOT NULL CHECK (unit_price_applied >= 0),
  PRIMARY KEY (id_invoice,id_part),
  FOREIGN KEY (id_invoice) REFERENCES invoice(id_invoice)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (id_part) REFERENCES part(id_part)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
