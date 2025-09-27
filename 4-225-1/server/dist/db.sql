CREATE USER 'admin'@'localhost' identified by 'password';
CREATE DATABASE infoboard CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
GRANT ALL ON infoboard.* to 'admin'@'localhost';
