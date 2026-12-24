CREATE DATABASE IF NOT EXISTS appDB;
CREATE USER IF NOT EXISTS 'user'@'%' IDENTIFIED BY 'password';
GRANT SELECT, UPDATE, INSERT, DELETE ON appDB.* TO 'user'@'%';
FLUSH PRIVILEGES;

USE appDB;

CREATE TABLE IF NOT EXISTS users (
    ID INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(40) NOT NULL,
    password VARCHAR(255) NOT NULL,
    isAdmin BOOLEAN NOT NULL,
    CONSTRAINT chk_users_name_len
        CHECK (CHAR_LENGTH(name) BETWEEN 10 AND 50),
    PRIMARY KEY (ID)
);

CREATE TABLE IF NOT EXISTS articles (
    id INT(11) NOT NULL AUTO_INCREMENT,
    sourceUrl VARCHAR(2048) NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    publishedAt TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_articles_sourceUrl (sourceUrl(255))
);

CREATE TABLE IF NOT EXISTS comments (
    id INT(11) NOT NULL AUTO_INCREMENT,
    articleId INT(11) NOT NULL,
    authorId INT(11) NOT NULL,
    authorName VARCHAR(50) NOT NULL,
    parentId INT(11),
    content TEXT,
    createdAt TIMESTAMP,
    PRIMARY KEY (id),
    CONSTRAINT chk_comments_author_name_len
        CHECK (CHAR_LENGTH(authorName) BETWEEN 10 AND 50),
    CONSTRAINT fk_comments_articles
        FOREIGN KEY (articleId) REFERENCES articles(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_comments_users
        FOREIGN KEY (authorId) REFERENCES users(ID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_comments_parent
        FOREIGN KEY (parentId) REFERENCES comments(id)
        ON DELETE CASCADE ON UPDATE CASCADE
);