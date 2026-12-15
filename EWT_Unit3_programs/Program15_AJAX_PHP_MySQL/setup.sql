-- Program 15: setup.sql
-- Creates the database and table used by Program 15.
-- Run it once: phpMyAdmin > SQL tab > paste > Go   (or: mysql -u root < setup.sql)

CREATE DATABASE IF NOT EXISTS gec_library CHARACTER SET utf8mb4;
USE gec_library;

DROP TABLE IF EXISTS books;
CREATE TABLE books (
    id       VARCHAR(10)  PRIMARY KEY,
    category VARCHAR(20)  NOT NULL DEFAULT 'textbook',
    title    VARCHAR(150) NOT NULL,
    author   VARCHAR(150) NOT NULL,
    price    DECIMAL(8,2) NOT NULL,
    copies   INT          NOT NULL DEFAULT 0
);
