-- Library Book Inventory System - Laboratory 2 (Full CRUD: CREATE, READ, UPDATE, DELETE)
-- Import with phpMyAdmin (Import tab) or: mysql -u root < database/project.sql

CREATE DATABASE IF NOT EXISTS library_inventory
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE library_inventory;

DROP TABLE IF EXISTS books;

CREATE TABLE books (
    id              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    title           VARCHAR(150)  NOT NULL,
    genre           VARCHAR(50)   NOT NULL,
    language        VARCHAR(50)   NOT NULL,
    year_of_release SMALLINT UNSIGNED NOT NULL,
    created_at      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO books (title, genre, language, year_of_release) VALUES
    ('Noli Me Tangere',           'Fiction',         'Spanish',  1887),
    ('The Little Prince',         'Fantasy',         'French',   1943),
    ('A Brief History of Time',   'Science',         'English',  1988),
    ('Norwegian Wood',            'Fiction',         'Japanese', 1987),
    ('Sapiens',                   'History',         'English',  2011);