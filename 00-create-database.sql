-- drop database db_sda;
-- run by postgres
create database db_sda;
set timezone to 'Asia/Jakarta';
create user nsdadb with encrypted password 'dbsdan';
--
grant all privileges on database db_sda to nsdadb;
GRANT ALL ON SCHEMA public TO nsdadb;
ALTER DATABASE db_sda OWNER TO nsdadb;
-- select lastval();