create database login_app CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE login_app;

create table users(
    id int AUTO_INCREMENT PRIMARY KEY,
    email varchar(255) not null unique,
    password varchar(255) not null
);

INSERT INTO users (email,password) VALUES(
    'teste@teste.com',
    SHA2('123456',256)
);