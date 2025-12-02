-- 1. Create Tables
CREATE TABLE "User" (
    UserID SERIAL PRIMARY KEY,
    ASURITE_ID VARCHAR(50) UNIQUE NOT NULL,
    FirstName VARCHAR(100) NOT NULL,
    LastName VARCHAR(100) NOT NULL,
    Email VARCHAR(255) UNIQUE NOT NULL,
    Role VARCHAR(50) NOT NULL CHECK (Role IN ('Student', 'Admin'))
);

CREATE TABLE Department (
    DepartmentID SERIAL PRIMARY KEY,
    Name VARCHAR(255) UNIQUE NOT NULL
);

CREATE TABLE Location (
    LocationID SERIAL PRIMARY KEY,
    CampusName VARCHAR(100) NOT NULL,
    Building VARCHAR(100),
    RoomNumber VARCHAR(50)
);

CREATE TABLE Event (
    EventID SERIAL PRIMARY KEY,
    Title VARCHAR(255) NOT NULL,
    Description TEXT,
    StartTime TIMESTAMP NOT NULL,
    EndTime TIMESTAMP NOT NULL,
    Status VARCHAR(50) NOT NULL CHECK (Status IN ('Proposed', 'Approved', 'Rejected')),
    Capacity INT,
    CreatorUserID INT NOT NULL REFERENCES "User"(UserID) ON DELETE CASCADE,
    DepartmentID INT NOT NULL REFERENCES Department(DepartmentID) ON DELETE CASCADE,
    LocationID INT NOT NULL REFERENCES Location(LocationID) ON DELETE CASCADE,
    CHECK (StartTime < EndTime)
);

CREATE TABLE Registration (
    RegistrationID SERIAL PRIMARY KEY,
    UserID INT NOT NULL REFERENCES "User"(UserID) ON DELETE CASCADE,
    EventID INT NOT NULL REFERENCES Event(EventID) ON DELETE CASCADE,
    RegistrationTime TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(UserID, EventID)
);

-- 2. Insert Sample Data
INSERT INTO "User" (ASURITE_ID, FirstName, LastName, Email, Role) VALUES 
('admin1', 'Alice', 'Smith', 'admin@asu.edu', 'Admin'),
('student1', 'Charlie', 'Lee', 'student@asu.edu', 'Student');

INSERT INTO Department (Name) VALUES ('SCAI'), ('W.P. Carey');

INSERT INTO Location (CampusName, Building, RoomNumber) VALUES 
('Tempe', 'BYENG', '101'), ('Poly', 'Sim Building', '202');

INSERT INTO Event (Title, Description, StartTime, EndTime, Status, Capacity, CreatorUserID, DepartmentID, LocationID) VALUES
('AI Workshop', 'Intro to AI', '2025-12-10 10:00:00', '2025-12-10 12:00:00', 'Approved', 50, 1, 1, 1),
('Cloud Computing', 'AWS Basics', '2025-12-12 14:00:00', '2025-12-12 16:00:00', 'Proposed', 30, 1, 1, 1);