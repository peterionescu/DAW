CREATE DATABASE IF NOT EXISTS facultate_db;
USE facultate_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL,
    UNIQUE (username)
 );

CREATE TABLE studenti (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    nume VARCHAR(100) NOT NULL,
    prenume VARCHAR(100) NOT NULL,
    grupa VARCHAR(20) NOT NULL,
    an_studiu INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
 );

CREATE TABLE profesori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    nume VARCHAR(100) NOT NULL,
    prenume VARCHAR(100) NOT NULL,
    departament VARCHAR(100) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
 );

CREATE TABLE discipline (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nume VARCHAR(120) NOT NULL,
    semestru INT NOT NULL,
    credite INT NOT NULL,
    an INT NOT NULL,
    profesor_id INT NOT NULL,
    FOREIGN KEY (profesor_id) REFERENCES profesori(id) ON DELETE CASCADE
 );

CREATE TABLE inscrieri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    disciplina_id INT NOT NULL,
    FOREIGN KEY (student_id) REFERENCES studenti(id) ON DELETE CASCADE,
    FOREIGN KEY (disciplina_id) REFERENCES discipline(id) ON DELETE CASCADE
 );

CREATE TABLE note (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    disciplina_id INT NOT NULL,
    valoare INT NOT NULL,
    data_nota DATE NOT NULL,
    FOREIGN KEY (student_id) REFERENCES studenti(id) ON DELETE CASCADE,
    FOREIGN KEY (disciplina_id) REFERENCES discipline(id) ON DELETE CASCADE
 );
