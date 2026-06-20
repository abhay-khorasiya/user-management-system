
-- 1. Create the Database (Optional, if you haven't created one named 'Temp')
CREATE DATABASE IF NOT EXISTS login_system;
USE login_system;

-- 2. Create the 'user' Table
CREATE TABLE IF NOT EXISTS `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` varchar(20) NOT NULL DEFAULT 'users',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Insert a DEFAULT ADMIN (Password: admin123)
INSERT INTO `user` (`username`, `email`, `phone`, `password`, `type`) VALUES
('Admin', 'admin@gmail.com', '7984704079', 'Admin123', 'admin');

-- 4. Insert a few Dummy Regular Users (Password: 123456)


INSERT INTO `user` (`username`, `email`, `phone`, `password`, `type`) VALUES
('Ramesh Patel', 'ramesh@gmail.com', '9898012345', 'Ram@123', 'user'),
('Suresh Shah', 'sureshshah@gmail.com', '9909054321', 'Shah@456', 'user'),
('Amit Mehta', 'amitmehta@gmail.com', '8866098765', 'Amit#789', 'user'),
('Priya Desai', 'priya@gmail.com', '7600123456', 'Priya$24', 'user'),
('Rajesh Joshi', 'rajesh@gmail.com', '9426011223', 'Raj@321', 'user'),
('Sneha Trivedi', 'sneha@gmail.com', '9725067890', 'Sneha*55', 'user'),
('Dilip Bhatt', 'dilip@gmail.com', '8141055667', 'Dilip^99', 'user'),
('Manish Parikh', 'manish@gmail.com', '9925044332', 'Mani@777', 'user'),
('Anjali Modi', 'anjali@gmail.com', '7575012398', 'Anju#888', 'user'),
('Geeta Soni', 'geeta@gmail.com', '9662033445', 'Geeta@11', 'user'),
('Ketan Parmar', 'ketan@gmail.com', '9824099887', 'Ket@n123', 'user'),
('Jignesh Vasava', 'jignesh@gmail.com', '9979022334', 'Jiggy$45', 'user');

