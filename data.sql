-- Fast Fix Garage sample data from Task 2-3
-- Run after schema.sql in the same Railway database.

INSERT INTO loyalty_category VALUES
(1,'Standard',0),(2,'Silver',5),(3,'Gold',10);

INSERT INTO customer VALUES
(205317,'Hamad Al-Balushi','99 123 456','Seeb',2),
(205318,'Aisha Al-Harthi','99 222 111','Al Khuwair',3),
(205319,'Khalid Al-Rawahi','99 222 112','Bausher',1),
(205320,'Maha Al-Farsi','99 222 113','Qurum',2),
(205321,'Said Al-Maamari','99 222 114','Mabela',3),
(205322,'Fatma Al-Hinai','99 222 115','Azaiba',1),
(205323,'Nasser Al-Siyabi','99 222 116','Ghala',2),
(205324,'Maryam Al-Lawati','99 222 117','Muttrah',1);

INSERT INTO loyalty_card VALUES
(1,205317,'2026-01-01'),(2,205318,'2026-01-03'),
(3,205319,'2026-01-04'),(4,205320,'2026-01-05'),
(5,205321,'2026-01-06'),(6,205322,'2026-01-07'),
(7,205323,'2026-01-08'),(8,205324,'2026-01-09');

INSERT INTO vehicle VALUES
(1,'4521 AB','Toyota','Corolla',2018,205317),
(2,'A 1205','Honda','Civic',2020,205317),
(3,'B 2381','Nissan','Sunny',2019,205318),
(4,'C 8821','Toyota','Camry',2021,205319),
(5,'D 3304','Hyundai','Elantra',2017,205320),
(6,'E 7312','Kia','Sportage',2022,205321),
(7,'F 4430','Mazda','3',2020,205322),
(8,'G 6612','Ford','Focus',2016,205323),
(9,'H 2210','Suzuki','Swift',2023,205324);

INSERT INTO mechanic VALUES
(1,'Salim','90000001','2022-01-10'),
(2,'Yusuf','90000002','2021-03-11'),
(3,'Ali','90000003','2023-05-12'),
(4,'Omar','90000004','2020-08-21'),
(5,'Hassan','90000005','2024-02-15');

INSERT INTO service VALUES
(1,'Oil change',12.000),(2,'Brake pad replacement',16.000),
(3,'Wheel alignment',10.000),(4,'Battery check',8.000),
(5,'Engine diagnostic',15.000),(6,'Air filter change',9.000),
(7,'Tyre rotation',11.000),(8,'AC service',14.000);

INSERT INTO part VALUES
(1,'Oil filter',4.000,30),(2,'Front brake pads (set)',28.000,15),
(3,'Engine oil 5W-30 (litre)',2.500,90),(4,'Air filter',6.000,20),
(5,'Battery',45.000,12),(6,'Spark plug',3.000,40),
(7,'Brake fluid',5.000,18),(8,'Coolant',7.000,25),
(9,'Wiper blade',8.000,22),(10,'Tyre valve',1.000,50),
(11,'AC filter',9.000,20),(12,'Fuse',0.500,100),
(13,'Headlight bulb',6.000,30),(14,'Belt',18.000,10),
(15,'Unused sensor',22.000,4);

INSERT INTO garage VALUES
(1,'Fast Fix Garage','Al Khuwair Industrial Street, Muscat','24 123 456','info@fastfix.example');

INSERT INTO qualified_for VALUES
(1,1),(1,3),(1,4),(1,6),(1,7),
(2,1),(2,2),(2,5),(2,8),
(3,1),(3,4),(3,6),
(4,2),(4,3),(4,7),
(5,5),(5,8);

-- First invoice is the sample invoice. Its historical discount is 10%.
INSERT INTO invoice VALUES
(1,'26-00457','2026-10-14',1,1,10,5,85.050),
(2,'26-00458','2026-10-15',3,1,10,5,85.050),
(3,'26-00459','2026-10-16',4,1,0,5,9.450),
(4,'26-00460','2026-10-17',5,1,5,5,11.970),
(5,'26-00461','2026-10-18',6,1,10,5,19.845),
(6,'26-00462','2026-10-19',7,1,0,5,15.750),
(7,'26-00463','2026-10-20',8,1,5,5,18.953),
(8,'26-00464','2026-10-21',2,1,5,5,16.958),
(9,'26-00465','2026-10-22',3,1,10,5,20.790),
(10,'26-00466','2026-10-23',5,1,5,5,20.948),
(11,'26-00467','2026-10-24',6,1,10,5,21.735),
(12,'26-00468','2026-10-25',4,1,0,5,18.900);

INSERT INTO invoice_labour VALUES
(1,1,1,0.5,12),(1,2,2,2,16),(1,1,3,1,10),
(2,1,1,0.5,12),(2,2,2,2,16),(2,1,3,1,10),
(3,3,4,1,8),(4,4,3,1,10),(5,5,5,1,15),
(6,3,6,1,9),(7,4,7,1,11),(8,1,1,1,12),
(9,2,5,1,15),(10,4,2,1,16),(11,5,8,1,14),(12,3,1,1,12);

INSERT INTO invoice_part VALUES
(1,1,1,4),(1,2,1,28),(1,3,4,2.5),
(2,1,1,4),(2,2,1,28),(2,3,4,2.5),
(3,12,2,0.5),(4,10,2,1),(5,6,2,3),
(6,4,1,6),(7,9,1,8),(8,3,2,2.5),
(9,8,1,7),(10,7,1,5),(11,11,1,9),(12,13,1,6);
