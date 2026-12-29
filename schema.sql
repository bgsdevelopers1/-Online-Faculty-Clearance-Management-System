-- Online Faculty Clearance Management System - Cloudflare D1 (SQLite) Schema
-- Note: Do not wrap in BEGIN TRANSACTION / COMMIT; Cloudflare D1 manages transactions automatically.

DROP TABLE IF EXISTS requirementstatus;
DROP TABLE IF EXISTS requirement;
DROP TABLE IF EXISTS message;
DROP TABLE IF EXISTS cleared_teacher;
DROP TABLE IF EXISTS clearance;
DROP TABLE IF EXISTS pds_other_info;
DROP TABLE IF EXISTS pds_training_program;
DROP TABLE IF EXISTS pds_voluntary_work;
DROP TABLE IF EXISTS pds_work_experience;
DROP TABLE IF EXISTS pds_civil_service;
DROP TABLE IF EXISTS pds_educational_background;
DROP TABLE IF EXISTS pds_family_background;
DROP TABLE IF EXISTS pds_personal_information;
DROP TABLE IF EXISTS deadline;
DROP TABLE IF EXISTS faculty;
DROP TABLE IF EXISTS designee;
DROP TABLE IF EXISTS admin;

CREATE TABLE admin (
  admin_id INTEGER PRIMARY KEY AUTOINCREMENT,
  admin_username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  depr INTEGER NOT NULL DEFAULT 0 CHECK (depr IN (0, 1))
);

CREATE TABLE designee (
  designee_id INTEGER PRIMARY KEY AUTOINCREMENT,
  designee_name TEXT NOT NULL,
  username TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL
);

CREATE TABLE faculty (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  faculty_id TEXT NOT NULL UNIQUE,
  faculty_Fname TEXT NOT NULL,
  faculty_Mname TEXT NOT NULL DEFAULT '',
  faculty_Lname TEXT NOT NULL,
  Contact_num TEXT NOT NULL DEFAULT '',
  Email TEXT NOT NULL DEFAULT '',
  Designation TEXT NOT NULL DEFAULT 'Permanent',
  Department TEXT NOT NULL DEFAULT 'COE',
  req_id INTEGER NOT NULL DEFAULT 0,
  dep_id INTEGER NOT NULL DEFAULT 0,
  password TEXT NOT NULL,
  faculty_picture TEXT NOT NULL DEFAULT '',
  Campus TEXT NOT NULL DEFAULT 'Talisay',
  course_program TEXT NOT NULL DEFAULT '',
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1))
);

CREATE TABLE clearance (
  clearance_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  is_accountant_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_accountant_approval IN (0, 1)),
  is_supply_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_supply_approval IN (0, 1)),
  is_director_ppf_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_director_ppf_approval IN (0, 1)),
  is_facfed_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_facfed_approval IN (0, 1)),
  is_cooperative_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_cooperative_approval IN (0, 1)),
  is_librarian_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_librarian_approval IN (0, 1)),
  is_registrar_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_registrar_approval IN (0, 1)),
  is_area_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_area_approval IN (0, 1)),
  is_dean_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_dean_approval IN (0, 1)),
  is_executive_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_executive_approval IN (0, 1)),
  is_hrm_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_hrm_approval IN (0, 1)),
  is_cao_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_cao_approval IN (0, 1)),
  is_vp_admin_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_vp_admin_approval IN (0, 1)),
  is_vp_academic_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_vp_academic_approval IN (0, 1)),
  is_head_approval INTEGER NOT NULL DEFAULT 0 CHECK (is_head_approval IN (0, 1)),
  until TEXT NOT NULL DEFAULT '',
  mailing_address TEXT NOT NULL DEFAULT ''
);

CREATE TABLE cleared_teacher (
  cleared_teacher_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  cleared_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE deadline (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  d_date TEXT NOT NULL,
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1))
);

CREATE TABLE message (
  message_id INTEGER PRIMARY KEY AUTOINCREMENT,
  designee_id INTEGER NOT NULL REFERENCES designee(designee_id) ON DELETE CASCADE,
  id INTEGER NOT NULL REFERENCES faculty(id) ON DELETE CASCADE,
  message_content TEXT NOT NULL,
  message_status INTEGER NOT NULL DEFAULT 0 CHECK (message_status IN (0, 1)),
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE requirement (
  req_id INTEGER PRIMARY KEY AUTOINCREMENT,
  req_content TEXT NOT NULL,
  designee_id INTEGER NOT NULL REFERENCES designee(designee_id) ON DELETE CASCADE
);

CREATE TABLE requirementstatus (
  reqstat_id INTEGER PRIMARY KEY AUTOINCREMENT,
  status INTEGER NOT NULL DEFAULT 0 CHECK (status IN (0, 1)),
  id INTEGER NOT NULL REFERENCES faculty(id) ON DELETE CASCADE,
  req_id INTEGER NOT NULL REFERENCES requirement(req_id) ON DELETE CASCADE,
  designee_id INTEGER NOT NULL REFERENCES designee(designee_id) ON DELETE CASCADE,
  file TEXT NOT NULL DEFAULT ''
);

CREATE TABLE pds_personal_information (
  personal_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  surname TEXT NOT NULL DEFAULT '',
  firstname TEXT NOT NULL DEFAULT '',
  middlename TEXT NOT NULL DEFAULT '',
  name_extension TEXT NOT NULL DEFAULT '',
  birthday TEXT NOT NULL DEFAULT '',
  place_of_birth TEXT NOT NULL DEFAULT '',
  sex TEXT NOT NULL DEFAULT '',
  civil_status INTEGER NOT NULL DEFAULT 0,
  other_civil_status TEXT NOT NULL DEFAULT '',
  citizenship TEXT NOT NULL DEFAULT '',
  height TEXT NOT NULL DEFAULT '',
  weight TEXT NOT NULL DEFAULT '',
  blood_type TEXT NOT NULL DEFAULT '',
  gsis_id_no TEXT NOT NULL DEFAULT '',
  pagibig_id_no TEXT NOT NULL DEFAULT '',
  philhealth_no TEXT NOT NULL DEFAULT '',
  sss_no TEXT NOT NULL DEFAULT '',
  residential_address TEXT NOT NULL DEFAULT '',
  residential_zipcode TEXT NOT NULL DEFAULT '',
  residential_tel_no TEXT NOT NULL DEFAULT '',
  permanent_address TEXT NOT NULL DEFAULT '',
  permanent_zipcode TEXT NOT NULL DEFAULT '',
  permanent_tel_no TEXT NOT NULL DEFAULT '',
  email_address TEXT NOT NULL DEFAULT '',
  cellphone_no TEXT NOT NULL DEFAULT '',
  agency_employee_no TEXT NOT NULL DEFAULT '',
  tin_no TEXT NOT NULL DEFAULT ''
);

CREATE TABLE pds_family_background (
  family_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  spouse_surname TEXT NOT NULL DEFAULT '',
  spouse_firstname TEXT NOT NULL DEFAULT '',
  spouse_middlename TEXT NOT NULL DEFAULT '',
  spouse_occupation TEXT NOT NULL DEFAULT '',
  spouse_employer_name TEXT NOT NULL DEFAULT '',
  spouse_business_address TEXT NOT NULL DEFAULT '',
  spouse_tel_no TEXT NOT NULL DEFAULT '',
  father_surname TEXT NOT NULL DEFAULT '',
  father_firstname TEXT NOT NULL DEFAULT '',
  father_middlename TEXT NOT NULL DEFAULT '',
  mother_surname TEXT NOT NULL DEFAULT '',
  mother_firstname TEXT NOT NULL DEFAULT '',
  mother_middlename TEXT NOT NULL DEFAULT '',
  child_name TEXT NOT NULL DEFAULT '',
  child_birthday TEXT NOT NULL DEFAULT ''
);

CREATE TABLE pds_educational_background (
  educational_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  educational_level TEXT NOT NULL DEFAULT 'Elementary',
  educational_name_of_school TEXT NOT NULL DEFAULT '',
  educational_degree_course TEXT NOT NULL DEFAULT '',
  educational_year_graduated TEXT NOT NULL DEFAULT '',
  educational_highest_grade TEXT NOT NULL DEFAULT '',
  educational_date_from TEXT NOT NULL DEFAULT '',
  educational_date_to TEXT NOT NULL DEFAULT '',
  educational_scholarship TEXT NOT NULL DEFAULT '',
  secondary_level TEXT NOT NULL DEFAULT 'Secondary',
  secondary_name TEXT NOT NULL DEFAULT '',
  secondary_degree TEXT NOT NULL DEFAULT '',
  secondary_year TEXT NOT NULL DEFAULT '',
  secondary_highest TEXT NOT NULL DEFAULT '',
  secondary_date_form TEXT NOT NULL DEFAULT '',
  secondary_date_to TEXT NOT NULL DEFAULT '',
  secondary_scholarship TEXT NOT NULL DEFAULT '',
  vocational_level TEXT NOT NULL DEFAULT 'Vocational',
  vocational_name TEXT NOT NULL DEFAULT '',
  vocational_degree TEXT NOT NULL DEFAULT '',
  vocational_year TEXT NOT NULL DEFAULT '',
  vocational_highest TEXT NOT NULL DEFAULT '',
  vocational_date_form TEXT NOT NULL DEFAULT '',
  vocational_date_to TEXT NOT NULL DEFAULT '',
  vocational_scholarship TEXT NOT NULL DEFAULT '',
  college_level TEXT NOT NULL DEFAULT 'College',
  college_name TEXT NOT NULL DEFAULT '',
  college_degree TEXT NOT NULL DEFAULT '',
  college_year TEXT NOT NULL DEFAULT '',
  college_highest TEXT NOT NULL DEFAULT '',
  college_date_form TEXT NOT NULL DEFAULT '',
  college_date_to TEXT NOT NULL DEFAULT '',
  college_scholarship TEXT NOT NULL DEFAULT '',
  graduate_level TEXT NOT NULL DEFAULT 'Graduate Studies',
  graduate_name TEXT NOT NULL DEFAULT '',
  graduate_degree TEXT NOT NULL DEFAULT '',
  graduate_year TEXT NOT NULL DEFAULT '',
  graduate_highest TEXT NOT NULL DEFAULT '',
  graduate_date_from TEXT NOT NULL DEFAULT '',
  graduate_date_to TEXT NOT NULL DEFAULT '',
  graduate_scholarship TEXT NOT NULL DEFAULT ''
);

CREATE TABLE pds_civil_service (
  civil_service_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  career_service TEXT NOT NULL DEFAULT '',
  rating TEXT NOT NULL DEFAULT '',
  date_of_examination TEXT NOT NULL DEFAULT '',
  place_of_examination TEXT NOT NULL DEFAULT '',
  license_number TEXT NOT NULL DEFAULT '',
  license_date_of_release TEXT NOT NULL DEFAULT ''
);

CREATE TABLE pds_work_experience (
  work_experience_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  work_experience_from TEXT NOT NULL DEFAULT '',
  work_experience_to TEXT NOT NULL DEFAULT '',
  position_title TEXT NOT NULL DEFAULT '',
  department TEXT NOT NULL DEFAULT '',
  monthly_salary TEXT NOT NULL DEFAULT '',
  salary_grade TEXT NOT NULL DEFAULT '',
  status_of_appointment TEXT NOT NULL DEFAULT '',
  govt_service TEXT NOT NULL DEFAULT ''
);

CREATE TABLE pds_voluntary_work (
  voluntary_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  name_and_address TEXT NOT NULL DEFAULT '',
  voluntary_work_from TEXT NOT NULL DEFAULT '',
  voluntary_work_to TEXT NOT NULL DEFAULT '',
  number_of_hours TEXT NOT NULL DEFAULT '',
  position TEXT NOT NULL DEFAULT ''
);

CREATE TABLE pds_training_program (
  training_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  title_of_seminar TEXT NOT NULL DEFAULT '',
  training_date_from TEXT NOT NULL DEFAULT '',
  training_date_to TEXT NOT NULL DEFAULT '',
  training_number_of_hours TEXT NOT NULL DEFAULT '',
  conducted_by TEXT NOT NULL DEFAULT ''
);

CREATE TABLE pds_other_info (
  pds_other_info_id INTEGER PRIMARY KEY AUTOINCREMENT,
  id INTEGER NOT NULL UNIQUE REFERENCES faculty(id) ON DELETE CASCADE,
  other_special_skill TEXT NOT NULL DEFAULT '',
  other_non_academic TEXT NOT NULL DEFAULT '',
  other_membership TEXT NOT NULL DEFAULT '',
  "36_a" INTEGER NOT NULL DEFAULT 0 CHECK ("36_a" IN (0, 1)),
  "36_a_yes" TEXT NOT NULL DEFAULT '',
  "36_b" INTEGER NOT NULL DEFAULT 0 CHECK ("36_b" IN (0, 1)),
  "36_b_yes" TEXT NOT NULL DEFAULT '',
  "37_a" INTEGER NOT NULL DEFAULT 0 CHECK ("37_a" IN (0, 1)),
  "37_a_yes" TEXT NOT NULL DEFAULT '',
  "37_b" INTEGER NOT NULL DEFAULT 0 CHECK ("37_b" IN (0, 1)),
  "37_b_yes" TEXT NOT NULL DEFAULT '',
  number_38 INTEGER NOT NULL DEFAULT 0 CHECK (number_38 IN (0, 1)),
  number_38_yes TEXT NOT NULL DEFAULT '',
  number_39 INTEGER NOT NULL DEFAULT 0 CHECK (number_39 IN (0, 1)),
  number_39_yes TEXT NOT NULL DEFAULT '',
  number_40 INTEGER NOT NULL DEFAULT 0 CHECK (number_40 IN (0, 1)),
  number_40_yes TEXT NOT NULL DEFAULT '',
  "41_a" INTEGER NOT NULL DEFAULT 0 CHECK ("41_a" IN (0, 1)),
  "41_a_yes" TEXT NOT NULL DEFAULT '',
  "41_b" INTEGER NOT NULL DEFAULT 0 CHECK ("41_b" IN (0, 1)),
  "41_b_yes" TEXT NOT NULL DEFAULT '',
  "41_c" INTEGER NOT NULL DEFAULT 0 CHECK ("41_c" IN (0, 1)),
  "41_c_yes" TEXT NOT NULL DEFAULT '',
  references_name TEXT NOT NULL DEFAULT '',
  references_address TEXT NOT NULL DEFAULT '',
  references_tel_no TEXT NOT NULL DEFAULT ''
);

-- Indexes
CREATE INDEX idx_faculty_status ON faculty(status);
CREATE INDEX idx_faculty_campus ON faculty(Campus, status);
CREATE INDEX idx_faculty_department ON faculty(Department, status);
CREATE INDEX idx_faculty_course ON faculty(course_program, status);
CREATE INDEX idx_message_faculty_status ON message(id, message_status);
CREATE INDEX idx_requirement_designee ON requirement(designee_id);
CREATE INDEX idx_reqstatus_lookup ON requirementstatus(id, designee_id, status);
CREATE INDEX idx_deadline_status ON deadline(status, id);

-- Seed Admins (default password: 1234)
INSERT INTO admin (admin_id, admin_username, password, depr) VALUES
(1, 'admin', '$2y$10$RdIcMciQ57CJ.4nZ3316VOaYgkx1sGgNS8InIbxHQkdBWsMV00sF.', 0);

-- Seed Designees (default password: 1234)
INSERT INTO designee (designee_id, designee_name, username, password) VALUES
(1, 'Accountant', 'accountant', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(2, 'Supply Officer', 'supplyofficer', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(3, 'Director, Physical Plant-Facilities', 'physicalplant', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(4, 'FACFED/Campus Faculty Club President', 'facfed', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(5, 'Chairman, Cooperative', 'cooperative', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(6, 'College Librarian', 'librarian', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(7, 'Registrar', 'registrar', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(8, 'Area Chairman', 'areachairman', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(9, 'Dean of the College', 'dean', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(10, 'Executive Director', 'executive', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(11, 'Human Resource Mgt. Officer III', 'hrm', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(12, 'Chief Administrative Officer (Adm)', 'cao', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(13, 'Vice-President for Administration', 'administration', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(14, 'Vice-President for Academic Affairs', 'academic', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(15, 'Head of the Agency', 'head', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(16, 'Area Chairman-BSCE', 'areachairman_bsce', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(17, 'Area Chairman-BSIT', 'areachairman_bsit', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(18, 'Area Chairman-BSED', 'areachairman_bsed', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(19, 'Area Chairman-BEED', 'areachairman_beed', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(20, 'Area Chairman-BSIS', 'areachairman_bsis', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(21, 'Area Chairman-BSHRM', 'areachairman_bshrm', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(22, 'Area Chairman-BS Info Tech', 'areachairman_bsinfo', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(23, 'Area Chairman-BTTE', 'areachairman_btte', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(24, 'Area Chairman-BSA', 'areachairman_bsa', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(25, 'Area Chairman-BSBA', 'areachairman_bsba', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(26, 'Area Chairman-BSOA', 'areachairman_bsoa', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(27, 'Area Chairman-BSE', 'areachairman_bse', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(28, 'Area Chairman-BSAccT', 'areachairman_bsacct', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(29, 'Area Chairman-BSF', 'areachairman_bsf', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna'),
(30, 'Area Chairman-BS Crim', 'areachairman_crim', '$2y$10$qzomAiehlqEICrtU1YEp9O.Lsv4B9hwVxY/Rs64osfqM/4mt97Cna');

-- Seed Active Clearance Deadline (open through 2027-06-30)
INSERT INTO deadline (id, d_date, status) VALUES
(1, '2027-06-30', 1);

-- Seed Faculty Members (default password: 1234)
INSERT INTO faculty (id, faculty_id, faculty_Fname, faculty_Mname, faculty_Lname, Contact_num, Email, Designation, Department, req_id, dep_id, password, faculty_picture, Campus, course_program, status) VALUES
(1, '1', 'John', 'Cruz', 'Smith', '09171234501', 'john.smith@chmsc.edu.ph', 'Permanent', 'COE', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', 'sample.png', 'Talisay', 'BSCE', 0),
(2, '2', 'Sweden', 'Grajo', 'Vargas', '09171234502', 'sweden@chmsc.edu.ph', 'Permanent', 'CIT', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Talisay', 'BS Crim', 0),
(3, '3', 'Micole', 'Marie', 'Dioma', '09171234503', 'micole@chmsc.edu.ph', 'Parttime', 'CIT', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Talisay', 'BSIT', 0),
(4, '4', 'Donard', 'Cruz', 'Ytienza', '09171234504', 'donard@chmsc.edu.ph', 'Permanent', 'COE', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Talisay', 'BSIS', 0),
(5, '5', 'Rose', 'Ann', 'Balladares', '09171234505', 'rose@chmsc.edu.ph', 'Permanent', 'CIT', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Alijis', 'BSED', 0),
(6, '6', 'Razel', 'Joy', 'Bacan', '09171234506', 'razel@chmsc.edu.ph', 'Parttime', 'IIT', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Alijis', 'BEED', 0),
(7, '7', 'Daniel', 'Robert', 'Tand', '09171234507', 'daniel@chmsc.edu.ph', 'Permanent', 'IIT', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Alijis', 'BSHRM', 0),
(8, '8', 'Eliseo', 'Joy', 'Chan', '09171234508', 'eliseo@chmsc.edu.ph', 'Permanent', 'SAS', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Alijis', 'BS Info Tech', 0),
(9, '9', 'Robert', 'Fernandez', 'Cunahap', '09171234509', 'robert@chmsc.edu.ph', 'Permanent', 'CFAC', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Binalbagan', 'BSE', 0),
(10, '10', 'Cris', 'John', 'Bryant', '09171234510', 'cris@chmsc.edu.ph', 'Permanent', 'CFAC', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Binalbagan', 'BSF', 0),
(11, '11', 'Tony', 'James', 'Parker', '09171234511', 'tony@chmsc.edu.ph', 'Parttime', 'CFAC', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Binalbagan', 'BSAccT', 0),
(12, '12', 'Carmelo', 'Wex', 'Anthony', '09171234512', 'carmelo@chmsc.edu.ph', 'Permanent', 'CFAC', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Binalbagan', 'BTTE', 0),
(13, '13', 'Nico', 'Swan', 'Pascual', '09171234513', 'nico@chmsc.edu.ph', 'Permanent', 'CBMA', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Fortune Towne', 'BSA', 0),
(14, '14', 'Mark', 'Anthony', 'Fernandez', '09171234514', 'mark@chmsc.edu.ph', 'Parttime', 'IIT', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Fortune Towne', 'BSBA', 0),
(15, '15', 'Sunshine', 'Montano', 'Cruz', '09171234515', 'sunshine@chmsc.edu.ph', 'Parttime', 'CBMA', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Fortune Towne', 'BSBA', 1),
(16, '2222222', 'Kevin', 'Decatoria', 'Grajo', '09171234516', 'kevin@chmsc.edu.ph', 'Parttime', 'CIT', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', 'HAHAHAHA.jpg', 'Talisay', 'BSOA', 0),
(17, '99', 'John', 'F.', 'Wick', '09171234517', 'john.wick@chmsc.edu.ph', 'Permanent', 'COE', 0, 0, '$2y$10$.5gLmzq8P9B8zd5A2iuN8uiJV.5tZS0p85A257jJRzfHn1eLpWlhS', '', 'Talisay', 'BSCE', 0);

-- Seed Clearance Records for All Faculty
INSERT INTO clearance (id, is_accountant_approval, is_supply_approval, is_director_ppf_approval, is_facfed_approval, is_cooperative_approval, is_librarian_approval, is_registrar_approval, is_area_approval, is_dean_approval, is_executive_approval, is_hrm_approval, is_cao_approval, is_vp_admin_approval, is_vp_academic_approval, is_head_approval, until, mailing_address) VALUES
(1, 0, 1, 0, 0, 0, 1, 1, 1, 0, 0, 0, 0, 0, 0, 0, '06/30/2027', 'Talisay City, Negros Occ.'),
(2, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 0, '', ''),
(3, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(4, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(5, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(6, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(7, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(8, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(9, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(10, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(11, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(12, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(13, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(14, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(15, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', ''),
(16, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, '06/30/2027', 'Carmella Valley Homes'),
(17, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '', '');

INSERT INTO cleared_teacher (id) VALUES (16);

-- Seed PDS Tables for All Faculty
INSERT INTO pds_personal_information (id, surname, firstname, middlename, name_extension, birthday, place_of_birth, sex, civil_status, other_civil_status, citizenship, height, weight, blood_type, gsis_id_no, pagibig_id_no, philhealth_no, sss_no, residential_address, residential_zipcode, residential_tel_no, permanent_address, permanent_zipcode, permanent_tel_no, email_address, cellphone_no, agency_employee_no, tin_no) VALUES
(1, 'Smith', 'John', 'Cruz', '', '05/14/1990', 'Talisay City', 'M', 2, '', 'Filipino', '1.75', '72', 'O', '10023451', '20034512', '30045613', '40056714', 'Talisay City, Negros Occidental', '6115', '(034) 495-1101', 'Talisay City, Negros Occidental', '6115', '(034) 495-1101', 'john.smith@chmsc.edu.ph', '09171234501', '10001', '200100300'),
(2, 'Vargas', 'Sweden', 'Grajo', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'sweden@chmsc.edu.ph', '', '', ''),
(3, 'Dioma', 'Micole', 'Marie', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'micole@chmsc.edu.ph', '', '', ''),
(4, 'Ytienza', 'Donard', 'Cruz', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'donard@chmsc.edu.ph', '', '', ''),
(5, 'Balladares', 'Rose', 'Ann', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'rose@chmsc.edu.ph', '', '', ''),
(6, 'Bacan', 'Razel', 'Joy', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'razel@chmsc.edu.ph', '', '', ''),
(7, 'Tand', 'Daniel', 'Robert', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'daniel@chmsc.edu.ph', '', '', ''),
(8, 'Chan', 'Eliseo', 'Joy', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'eliseo@chmsc.edu.ph', '', '', ''),
(9, 'Cunahap', 'Robert', 'Fernandez', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'robert@chmsc.edu.ph', '', '', ''),
(10, 'Bryant', 'Cris', 'John', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'cris@chmsc.edu.ph', '', '', ''),
(11, 'Parker', 'Tony', 'James', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'tony@chmsc.edu.ph', '', '', ''),
(12, 'Anthony', 'Carmelo', 'Wex', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'carmelo@chmsc.edu.ph', '', '', ''),
(13, 'Pascual', 'Nico', 'Swan', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'nico@chmsc.edu.ph', '', '', ''),
(14, 'Fernandez', 'Mark', 'Anthony', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'mark@chmsc.edu.ph', '', '', ''),
(15, 'Cruz', 'Sunshine', 'Montano', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'sunshine@chmsc.edu.ph', '', '', ''),
(16, 'Grajo', 'Kevin', 'Decatoria', 'III', '08/18/1992', 'Bacolod City', 'M', 2, '', 'Filipino', '1.78', '75', 'AB', '1212121', '2121212', '3232323', '2323232', 'Talisay City', '6115', '(034) 412-2122', 'Bacolod City', '6100', '(034) 411-2112', 'kevin@chmsc.edu.ph', '09171234516', '121212', '222111'),
(17, 'Wick', 'John', 'F.', '', '', '', '', 0, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', 'john.wick@chmsc.edu.ph', '', '', '');

INSERT INTO pds_family_background (id, spouse_surname, spouse_firstname, spouse_middlename, spouse_occupation, spouse_employer_name, spouse_business_address, spouse_tel_no, father_surname, father_firstname, father_middlename, mother_surname, mother_firstname, mother_middlename, child_name, child_birthday) VALUES
(1, 'Smith', 'Clara', 'Reyes', 'Educator', 'DepEd Negros Occ.', 'Bacolod City', '(034) 433-1122', 'Smith', 'Robert', 'Cruz', 'Cruz', 'Elena', 'Santos', 'Liam Smith', '03/12/2026'),
(2, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(3, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(4, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(5, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(6, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(7, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(8, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(9, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(10, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(11, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(12, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(13, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(14, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(15, '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
(16, 'Vargas', 'Sweden', 'Labalo', 'Civil Engr.', 'Silver Dragon', 'Riverside', '(034) 312-3123', 'Grajo', 'Jerry', 'C', 'Decatoria', 'Arlene', 'G', 'Raijin', '09/15/2026'),
(17, '', '', '', '', '', '', '', '', '', '', '', '', '', '', '');

INSERT INTO pds_educational_background (id) VALUES
(1),(2),(3),(4),(5),(6),(7),(8),(9),(10),(11),(12),(13),(14),(15),(16),(17);

INSERT INTO pds_civil_service (id, career_service, rating, date_of_examination, place_of_examination, license_number, license_date_of_release) VALUES
(1, 'LET Professional Teacher', '89', '09/15/2024', 'Bacolod City', '1458920', '11/20/2026'),
(2, '', '', '', '', '', ''),
(3, '', '', '', '', '', ''),
(4, '', '', '', '', '', ''),
(5, '', '', '', '', '', ''),
(6, '', '', '', '', '', ''),
(7, '', '', '', '', '', ''),
(8, '', '', '', '', '', ''),
(9, '', '', '', '', '', ''),
(10, '', '', '', '', '', ''),
(11, '', '', '', '', '', ''),
(12, '', '', '', '', '', ''),
(13, '', '', '', '', '', ''),
(14, '', '', '', '', '', ''),
(15, '', '', '', '', '', ''),
(16, 'Civil Service Prof.', '90', '03/10/2025', 'Bacolod City', '118822', '06/15/2026'),
(17, '', '', '', '', '', '');

INSERT INTO pds_work_experience (id, work_experience_from, work_experience_to, position_title, department, monthly_salary, salary_grade, status_of_appointment, govt_service) VALUES
(1, '06/01/2025', '12/15/2026', 'Instructor I', 'COE', '32000', '12-1', 'Permanent', 'Yes'),
(2, '', '', '', '', '', '', '', ''),
(3, '', '', '', '', '', '', '', ''),
(4, '', '', '', '', '', '', '', ''),
(5, '', '', '', '', '', '', '', ''),
(6, '', '', '', '', '', '', '', ''),
(7, '', '', '', '', '', '', '', ''),
(8, '', '', '', '', '', '', '', ''),
(9, '', '', '', '', '', '', '', ''),
(10, '', '', '', '', '', '', '', ''),
(11, '', '', '', '', '', '', '', ''),
(12, '', '', '', '', '', '', '', ''),
(13, '', '', '', '', '', '', '', ''),
(14, '', '', '', '', '', '', '', ''),
(15, '', '', '', '', '', '', '', ''),
(16, '08/01/2025', '12/20/2026', 'Lecturer', 'CIT', '28000', '11-1', 'Parttime', 'Yes'),
(17, '', '', '', '', '', '', '', '');

INSERT INTO pds_voluntary_work (id, name_and_address, voluntary_work_from, voluntary_work_to, number_of_hours, position) VALUES
(1, 'CHMSC Community Extension, Talisay City', '01/15/2026', '11/30/2026', '48', 'Coordinator'),
(2, '', '', '', '', ''),
(3, '', '', '', '', ''),
(4, '', '', '', '', ''),
(5, '', '', '', '', ''),
(6, '', '', '', '', ''),
(7, '', '', '', '', ''),
(8, '', '', '', '', ''),
(9, '', '', '', '', ''),
(10, '', '', '', '', ''),
(11, '', '', '', '', ''),
(12, '', '', '', '', ''),
(13, '', '', '', '', ''),
(14, '', '', '', '', ''),
(15, '', '', '', '', ''),
(16, 'Negros Tech Volunteers', '02/10/2026', '12/10/2026', '60', 'Lead Mentor'),
(17, '', '', '', '', '');

INSERT INTO pds_training_program (id, title_of_seminar, training_date_from, training_date_to, training_number_of_hours, conducted_by) VALUES
(1, 'Outcomes-Based Education', '07/10/2026', '07/14/2026', '32', 'CHED Region VI'),
(2, '', '', '', '', ''),
(3, '', '', '', '', ''),
(4, '', '', '', '', ''),
(5, '', '', '', '', ''),
(6, '', '', '', '', ''),
(7, '', '', '', '', ''),
(8, '', '', '', '', ''),
(9, '', '', '', '', ''),
(10, '', '', '', '', ''),
(11, '', '', '', '', ''),
(12, '', '', '', '', ''),
(13, '', '', '', '', ''),
(14, '', '', '', '', ''),
(15, '', '', '', '', ''),
(16, 'Modern Web & Cloud Systems', '09/05/2026', '09/08/2026', '24', 'CHMSC ICT Center'),
(17, '', '', '', '', '');

INSERT INTO pds_other_info (id, other_special_skill, other_non_academic, other_membership, "36_a", "36_a_yes", "36_b", "36_b_yes", "37_a", "37_a_yes", "37_b", "37_b_yes", number_38, number_38_yes, number_39, number_39_yes, number_40, number_40_yes, "41_a", "41_a_yes", "41_b", "41_b_yes", "41_c", "41_c_yes", references_name, references_address, references_tel_no) VALUES
(1, 'Curriculum Design', 'Best Research Paper 2026', 'PAFTE Member', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 'Donard Ytienza', 'Talisay City', '(034) 455-8899'),
(2, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(3, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(4, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(5, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(6, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(7, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(8, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(9, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(10, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(11, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(12, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(13, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(14, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(15, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', ''),
(16, 'Software Architecture', 'Outstanding Faculty Award', 'PSITE Member', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 'Donard Ytienza', 'Talisay City', '(034) 455-8899'),
(17, '', '', '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', 0, '', '', '', '');

-- Seed Clearance Requirements
INSERT INTO requirement (req_id, req_content, designee_id) VALUES
(1, 'DBM Form SUC IA', 7),
(2, 'List of Failures/Dropouts', 7),
(3, 'Grade Sheets-undergraduate/graduate studies.', 7),
(4, 'Various Forms for Laboratory School Advisers', 7),
(5, 'All Daily Time Records', 11),
(6, 'Updated Personal Data Sheet', 11),
(7, 'Three (3) original copies of Statement of Assets, Liabilities, and Networth (SALN)', 11),
(8, 'Certified Photocopy of Master''s and Doctorate Transcript of Records/Diploma of Degree''s obtained of the current school year', 11),
(9, 'Photocopy of Renewed PRC License/ID or Renewal Application for those teaching courses which require a license to teach. (Waiver will not be accepted and non-submission is taken to mean that the faculty has no license).', 11),
(10, 'Certified true copy of Marriage Certificate for both married male and female faculty', 11),
(11, 'Property Clearance', 2),
(12, 'Keys of Laboratories Rooms / Shoprooms', 2),
(13, 'List of room fixtures needing inspection and repair', 3),
(14, 'Second original copy of Grade Sheets for undergraduate and graduate programs', 9),
(15, 'Class Records', 9),
(16, 'Midterm and Final Examinations with Table of Specification (1st and 2nd Semesters)', 9),
(17, 'Accomplishment Report to include: Academic Advising Report; List of Instructional Materials/Technology Prepared and Used in the classroom; Report on seminars/trainings attended; and Photocopy of Certificates of Participation/Resource Speakership in seminar/trainings', 9),
(18, 'Course Syllabus for all subjects/courses taught and documentary evidence of distribution to students', 9),
(19, 'List of books, laboratory needs, supplies and materials needed', 9),
(20, 'Job-Released Accomplishments', 9),
(21, 'On-going/Proposed Research, Extension, Production Initiatives', 9),
(22, 'Accomplished Commitment Form for First Semester', 9),
(23, 'For advisers of student organizations, financial report of student organizations/student activities that involved finances collections and contributions (e.g. educational tours, raffle draws, fund raising projects, etc.)', 9),
(24, 'Compliance Report on educational tours/field trips conducted which is marked "complied" by CHED', 9),
(25, 'Copy of on-going/proposed research, extension, production initiatives', 10),
(26, 'Copy of financial reports of student organizations/student activities that involved finances, collections and contributions (e.g. educational tours with compliance report marked "Complied" by CHED, raffle draws, fund raising, etc.)', 10),
(27, 'Liquidation of cash advances/travel expenses, etc.', 13);

-- Seed Sample Submitted Requirements
INSERT INTO requirementstatus (reqstat_id, status, id, req_id, designee_id, file) VALUES
(1, 1, 1, 11, 2, '6a00d83451c73369e20162fcddf9ab970d-600wi.jpg'),
(2, 0, 1, 1, 7, '43.jpg'),
(3, 1, 16, 11, 2, 'nybl.xlsx'),
(4, 1, 16, 12, 2, 'pds-jo-2014.xls'),
(5, 0, 2, 11, 2, 'ceres.jpg');

-- Seed Sample Designee Messages
INSERT INTO message (message_id, designee_id, id, message_content, message_status) VALUES
(1, 1, 1, 'Please verify your pending accounting clearance form before the deadline.', 0),
(2, 7, 1, 'Registrar documents received and under review.', 1),
(3, 2, 16, 'Supply office clearance approved.', 1);
