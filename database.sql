-- database.sql - schema for Personal Gym Motivator (tables and starter data)
CREATE DATABASE IF NOT EXISTS gym_motivator CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gym_motivator;

-- Users table: basic account information for authentication
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Weekly workouts: per-user, per-week workout schedule (Mon-Sun)
CREATE TABLE weekly_workouts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  week_start DATE NOT NULL,
  mon VARCHAR(255) DEFAULT NULL,
  tue VARCHAR(255) DEFAULT NULL,
  wed VARCHAR(255) DEFAULT NULL,
  thu VARCHAR(255) DEFAULT NULL,
  fri VARCHAR(255) DEFAULT NULL,
  sat VARCHAR(255) DEFAULT NULL,
  sun VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_weekly_workouts_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
);

-- Quotes: motivational lines displayed on the Quotes page
CREATE TABLE quotes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  text TEXT NOT NULL,
  author VARCHAR(150) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Favorite quotes: junction table linking users to saved quotes
CREATE TABLE favorite_quotes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  quote_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_favorite_quote (user_id, quote_id),
  CONSTRAINT fk_fav_quotes_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_fav_quotes_quote FOREIGN KEY (quote_id)
    REFERENCES quotes(id) ON DELETE CASCADE
);

-- Meals: diet-friendly meals generated and saved by users
CREATE TABLE meals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT,
  ingredients TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_meals_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
);

-- Body progress: weight and body measurements over time
CREATE TABLE body_progress (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  entry_date DATE NOT NULL,
  weight DECIMAL(5,2) DEFAULT NULL,
  waist DECIMAL(5,2) DEFAULT NULL,
  chest DECIMAL(5,2) DEFAULT NULL,
  arms DECIMAL(5,2) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_body_progress_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
);

-- Strength progress: main lifts tracked across training sessions
CREATE TABLE strength_progress (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  entry_date DATE NOT NULL,
  bench DECIMAL(5,2) DEFAULT NULL,
  squat DECIMAL(5,2) DEFAULT NULL,
  deadlift DECIMAL(5,2) DEFAULT NULL,
  overhead_press DECIMAL(5,2) DEFAULT NULL,
  pull_ups INT DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_strength_progress_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
);

-- Habits: sleep, steps, water intake and notes per day
CREATE TABLE habits (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  entry_date DATE NOT NULL,
  sleep_hours DECIMAL(4,2) DEFAULT NULL,
  steps INT DEFAULT NULL,
  water_intake DECIMAL(5,2) DEFAULT NULL,
  notes VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_habits_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
);

-- Seed data: a few default motivation quotes
-- ---------------------------------------------
INSERT INTO quotes (text, author) VALUES
('The only bad workout is the one that did not happen.', NULL),
('Push yourself, because no one else is going to do it for you.', NULL),
('Success starts with self-discipline.', NULL),
('No pain, no gain. Shut up and train.', NULL);
