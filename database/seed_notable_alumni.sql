-- Seed Official Notable Alumni from https://www.gecmodasa.ac.in/
-- Replaces placeholder demo alumni records with official GEC Modasa alumni data.
-- Safe & idempotent: can be imported directly in phpMyAdmin or run via MySQL CLI.

SET NAMES utf8mb4;

START TRANSACTION;

DELETE FROM alumni
WHERE photo_url LIKE 'https://images.unsplash.com/%'
   OR (name = 'User' AND company = 'Simform Ahmedabad')
   OR photo_url IN (
       'uploads/alumni/balmukund_patel.jpg',
       'uploads/alumni/rp_patel.jpg',
       'uploads/alumni/nikunj_patel.jpg',
       'uploads/alumni/Prakash_Patel.jpg',
       'uploads/alumni/JM_Rathod.jpg',
       'uploads/alumni/Chintan_Joshi.jpg',
       'uploads/alumni/Ashish_Soni.jpg',
       'uploads/alumni/Sanjay_Upadhyay.jpeg',
       'uploads/alumni/Jaimin_Rami.jpg',
       'uploads/alumni/Bhavin_Pandya.jpg',
       'uploads/alumni/Keyur_Brahmbhatt.jpg',
       'uploads/alumni/Snehal_mehta.jpg',
       'uploads/alumni/Divyakant_patel.jpg',
       'uploads/alumni/Paresh_patel.jpg'
   );

INSERT INTO alumni (name, branch, graduation_year, company, photo_url, display_order, is_active) VALUES
('Shri Balmukund N. Patel', 'Mechanical Engg.', 1998, 'Indian Administrative Service (IAS)', 'uploads/alumni/balmukund_patel.jpg', 1, 1),
('Shri R. P. Patel', 'Civil Engg.', 1998, 'Indian Administrative Service (IAS)', 'uploads/alumni/rp_patel.jpg', 2, 1),
('Mr. Nikunj Patel', '', 0, 'Founder & CEO, APS - Australian Premium Solar', 'uploads/alumni/nikunj_patel.jpg', 3, 1),
('Mr. Prakash Tulsibhai Patel', 'Electrical Engg.', 1997, 'Executive Engineer (Elect), Ahmedabad Electrical Division, Road & Building Dept.', 'uploads/alumni/Prakash_Patel.jpg', 4, 1),
('Prof. (Dr.) J. M. Rathod', '', 0, 'Associate Dean (Admin) & Professor', 'uploads/alumni/JM_Rathod.jpg', 5, 1),
('Mr. Chintan Joshi', '', 0, 'Technical Program Manager at Google | Ex-Flipkart, Thales & Eightfold.ai', 'uploads/alumni/Chintan_Joshi.jpg', 6, 1),
('Mr. Ashish Soni', '', 0, 'Scientist/Engineer, Space Applications Centre, ISRO, Ahmedabad', 'uploads/alumni/Ashish_Soni.jpg', 7, 1),
('Dr. Sanjay H. Upadhyay', '', 0, 'Professor, IIT Roorkee', 'uploads/alumni/Sanjay_Upadhyay.jpeg', 8, 1),
('Mr. Jaimin Rami', 'Mechanical Engg.', 0, 'Scientist & Head of Vibration Testing Facility, SAC, ISRO', 'uploads/alumni/Jaimin_Rami.jpg', 9, 1),
('Mr. Bhavin Pandya', 'Mechanical Engg.', 1995, 'Managing Director & GM, Atlas Copco Prague, Czech Republic', 'uploads/alumni/Bhavin_Pandya.jpg', 10, 1),
('Prof. (Dr.) Keyur N. Brahmbhatt', '', 0, 'HoD, Information Technology, BVM Engineering College, Vallabh Vidyanagar', 'uploads/alumni/Keyur_Brahmbhatt.jpg', 11, 1),
('Mr. Snehal Mehta', '', 0, 'Promoter & Chief Development Officer, Energy Mission Machineries India Ltd.', 'uploads/alumni/Snehal_mehta.jpg', 12, 1),
('Mr. Divykant Patel', '', 0, 'Consulting Structural Engineer & Proprietor, Patel Engineers, Modasa', 'uploads/alumni/Divyakant_patel.jpg', 13, 1),
('Mr. Paresh Patel', 'Civil Engg.', 1991, 'AA Class Government Civil Contractor', 'uploads/alumni/Paresh_patel.jpg', 14, 1);

COMMIT;
