USE rock_concert;

CREATE TABLE attendees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    age INT,
    ticket_type VARCHAR(50),
    concert_date DATE
);

INSERT INTO attendees (name, age, ticket_type, concert_date) VALUES
('Kyle Patawaran', 21, 'VIP', '2026-04-10'),
('John Cruz', 19, 'Regular', '2026-04-10'),
('Maria Santos', 23, 'VIP', '2026-04-11'),
('Alex Reyes', 20, 'Regular', '2026-04-11');