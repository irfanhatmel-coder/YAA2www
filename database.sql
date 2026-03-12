CREATE DATABASE erp_workshop;

USE erp_workshop;

CREATE TABLE customers(
id INT AUTO_INCREMENT PRIMARY KEY,
customer_name VARCHAR(200)
);

INSERT INTO customers(customer_name) VALUES
('PT Trakindo Utama'),
('PT Cipta Kridatama'),
('PT Antang Gunung Meratus'),
('PT Resource Equipment Indonesia');


CREATE TABLE service_jobs(

id INT AUTO_INCREMENT PRIMARY KEY,

job_no VARCHAR(50),
quote_no VARCHAR(100),

description TEXT,

material_code VARCHAR(50),

customer_id INT,

so VARCHAR(50),
po VARCHAR(50),

po_date DATE,

price BIGINT,

periode VARCHAR(20),

week VARCHAR(10),

status ENUM('OPEN','CLOSE','ACCRUE'),

billing_date DATE

);

CREATE TABLE product_support(

id INT AUTO_INCREMENT PRIMARY KEY,

ps_no VARCHAR(50),

description TEXT,

customer_id INT,

so VARCHAR(50),

po VARCHAR(50),

po_date DATE,

price BIGINT,

periode VARCHAR(20),

status ENUM('OPEN','CLOSE','ACCRUE')

);

CREATE TABLE billing(

id INT AUTO_INCREMENT PRIMARY KEY,

reference_type ENUM('SERVICE','PRODUCT'),

reference_id INT,

invoice_number VARCHAR(100),

amount BIGINT,

status ENUM('WAITING','PAID')

);