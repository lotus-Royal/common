CREATE DATABASE common_database;
BACKUP DATABASE common_database To DISK = "/Users/kamalshahi/prototype/Achieve databse"
CREATE TABLE user_info {
    FullName varchar(255) NOT NULL,
    Email varchar(255) NOT NULL,
    Addres varchar(255) NOT NULL,
    Phone int(15) NOT NULL,
    UserID varchar (255) PRIMARY KEY,
    UserPassword varchar (255) NOT NULL,
}
