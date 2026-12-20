CREATE TABLE IF NOT EXISTS products (
    id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount_percentage DECIMAL(5,2) DEFAULT NULL,
    brand VARCHAR(100) DEFAULT NULL,
    category VARCHAR(100) DEFAULT NULL,
    thumbnail VARCHAR(500) DEFAULT NULL,
    rating DECIMAL(3,2) DEFAULT NULL,
    stock INT DEFAULT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
