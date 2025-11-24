-- Create Database
CREATE DATABASE SpaceAgencyDB;
USE SpaceAgencyDB;

-- 1. Space Agency Table
CREATE TABLE Space_Agency (
    Agency_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Headquarters VARCHAR(150),
    Established_Year YEAR,
    Contact_Info VARCHAR(150)
);

-- 2. Branch Table
CREATE TABLE Branch (
    Branch_ID INT AUTO_INCREMENT PRIMARY KEY,
    Location VARCHAR(100),
    Established_Year YEAR,
    Agency_ID INT,
    FOREIGN KEY (Agency_ID) REFERENCES Space_Agency(Agency_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- 3. Employee Table
CREATE TABLE Employee (
    Employee_ID INT AUTO_INCREMENT PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Designation VARCHAR(100),
    Salary DECIMAL(12,2),
    Date_of_Joining DATE,
    Branch_ID INT,
    FOREIGN KEY (Branch_ID) REFERENCES Branch(Branch_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- 4. Project Table
CREATE TABLE Project (
    Project_ID INT AUTO_INCREMENT PRIMARY KEY,
    Title VARCHAR(150) NOT NULL,
    Start_Date DATE,
    End_Date DATE,
    Status VARCHAR(50),
    Branch_ID INT,
    FOREIGN KEY (Branch_ID) REFERENCES Branch(Branch_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- 5. Employee_Project (Many-to-Many between Employee & Project)
CREATE TABLE Employee_Project (
    Employee_ID INT,
    Project_ID INT,
    Role VARCHAR(100),
    PRIMARY KEY (Employee_ID, Project_ID),
    FOREIGN KEY (Employee_ID) REFERENCES Employee(Employee_ID)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (Project_ID) REFERENCES Project(Project_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- 6. Asset Table
CREATE TABLE Asset (
    Asset_ID INT AUTO_INCREMENT PRIMARY KEY,
    Asset_Name VARCHAR(100) NOT NULL,
    Type VARCHAR(50),
    Purchase_Date DATE,
    Agency_ID INT,
    FOREIGN KEY (Agency_ID) REFERENCES Space_Agency(Agency_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);
