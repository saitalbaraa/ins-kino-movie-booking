-- INS-KINO database schema
-- Reconstructed from the SQL queries in the PHP source (the original .sql file was not preserved).

CREATE DATABASE IF NOT EXISTS ins_kino CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ins_kino;

CREATE TABLE users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    password   VARCHAR(255) NOT NULL,          -- password_hash() output
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE seats (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    movie    VARCHAR(150) NOT NULL,
    seat     VARCHAR(10)  NOT NULL,
    is_taken TINYINT(1)   NOT NULL DEFAULT 0,
    UNIQUE KEY uq_movie_seat (movie, seat)
);

CREATE TABLE bookings (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT          NOT NULL,
    movie      VARCHAR(150) NOT NULL,
    seat       VARCHAR(10)  NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    movie      VARCHAR(150) NOT NULL,
    username   VARCHAR(100) NOT NULL,
    rating     TINYINT      NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment    TEXT         NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
