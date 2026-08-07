BEGIN TRANSACTION;

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  full_name TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  phone TEXT,
  password TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'user',
  status INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  description TEXT,
  status INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS speakers (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  full_name TEXT NOT NULL,
  position TEXT,
  organization TEXT,
  email TEXT,
  phone TEXT,
  avatar TEXT,
  biography TEXT
);

CREATE TABLE IF NOT EXISTS conferences (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  category_id INTEGER NOT NULL,
  speaker_id INTEGER,
  title TEXT NOT NULL,
  slug TEXT NOT NULL,
  thumbnail TEXT,
  short_description TEXT,
  content TEXT,
  location TEXT NOT NULL,
  start_time TEXT NOT NULL,
  end_time TEXT NOT NULL,
  capacity INTEGER NOT NULL DEFAULT 100,
  status INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
  FOREIGN KEY (speaker_id) REFERENCES speakers(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS registrations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  conference_id INTEGER NOT NULL,
  status TEXT NOT NULL DEFAULT 'pending',
  note TEXT,
  registered_at TEXT NOT NULL,
  UNIQUE (user_id, conference_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (conference_id) REFERENCES conferences(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS news (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  title TEXT NOT NULL,
  thumbnail TEXT,
  summary TEXT,
  content TEXT,
  status INTEGER NOT NULL DEFAULT 1,
  created_at TEXT NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT OR IGNORE INTO users (id, full_name, email, phone, password, role, status, created_at) VALUES
(1, 'Administrator', 'admin@example.com', '0900000000', '$2y$10$O6uNji4tqSpN8bTTsEL3v.0mC5vJp3v8zHku4S0bKx4VlfzbQ18CW', 'admin', 1, CURRENT_TIMESTAMP),
(2, 'Nguyễn Văn A', 'user@example.com', '0911111111', '$2y$10$O6uNji4tqSpN8bTTsEL3v.0mC5vJp3v8zHku4S0bKx4VlfzbQ18CW', 'user', 1, CURRENT_TIMESTAMP);

INSERT OR IGNORE INTO categories (id, name, description, status) VALUES
(1, 'Công nghệ thông tin', 'Các hội thảo về công nghệ', 1),
(2, 'Trí tuệ nhân tạo', 'Các hội thảo về AI', 1),
(3, 'Kinh tế', 'Hội thảo kinh doanh và kinh tế', 1),
(4, 'Giáo dục', 'Hội thảo về giáo dục', 1);

INSERT OR IGNORE INTO speakers (id, full_name, position, organization, email, phone, biography) VALUES
(1, 'TS. Lê Minh', 'Giám đốc công nghệ', 'FPT', 'leminh@example.com', '0988888888', 'Chuyên gia về chuyển đổi số và AI.'),
(2, 'ThS. Nguyễn Hoa', 'Chuyên gia dữ liệu', 'Viettel', 'nguyenhoa@example.com', '0977777777', 'Chuyên gia phân tích dữ liệu và mô hình học máy.');

INSERT OR IGNORE INTO conferences (id, category_id, speaker_id, title, slug, short_description, content, location, start_time, end_time, capacity, status, created_at) VALUES
(1, 1, 1, 'Hội thảo Công nghệ 2026', 'hoi-thao-cong-nghe-2026', 'Khám phá xu hướng công nghệ mới.', 'Nội dung chi tiết về AI, cloud và công nghệ mới.', 'Hà Nội', '2026-09-10 09:00:00', '2026-09-10 17:00:00', 200, 1, CURRENT_TIMESTAMP),
(2, 2, 2, 'Hội thảo AI và Ứng dụng', 'hoi-thao-ai-va-ung-dung', 'Tìm hiểu về trí tuệ nhân tạo trong doanh nghiệp.', 'Thảo luận ứng dụng AI trong quản lý và vận hành.', 'Đà Nẵng', '2026-10-15 09:00:00', '2026-10-15 16:00:00', 150, 1, CURRENT_TIMESTAMP);

INSERT OR IGNORE INTO news (id, user_id, title, summary, content, status, created_at) VALUES
(1, 1, 'Mở đăng ký hội thảo mới', 'Hội thảo mới sắp mở đăng ký.', 'Nội dung chi tiết của bài viết.', 1, CURRENT_TIMESTAMP),
(2, 1, 'Cập nhật lịch trình', 'Lịch trình hội thảo đã được điều chỉnh.', 'Nội dung bài viết cập nhật.', 1, CURRENT_TIMESTAMP);

COMMIT;
