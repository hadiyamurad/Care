-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 16, 2025 at 10:10 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `care_group_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_info`
--

CREATE TABLE `admin_info` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `contact` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `profile_pic` varchar(225) NOT NULL DEFAULT 'default-profile.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_info`
--

INSERT INTO `admin_info` (`id`, `name`, `contact`, `email`, `password`, `profile_pic`, `created_at`) VALUES
(1, 'Admin', '876543', 'admin@gmail.com', '123425678', 'default-profile.png', '2025-08-24 12:11:06');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `patient_name` varchar(100) DEFAULT NULL,
  `patient_email` varchar(100) DEFAULT NULL,
  `patient_phone` varchar(20) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `appointment_date` date DEFAULT NULL,
  `appointment_time` time DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(225) DEFAULT 'pending',
  `is_read` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `doctor_id`, `user_id`, `patient_name`, `patient_email`, `patient_phone`, `city`, `department`, `appointment_date`, `appointment_time`, `reason`, `status`, `is_read`, `created_at`) VALUES
(1, 8, 3, 'Dawn Chambers', 'dapigode@mailinator.com', '', 'Multan', 'Cardiology', '2025-09-11', '08:00:00', NULL, 'pending', 1, '2025-09-08 17:42:58'),
(2, 8, 3, 'rrt', 'uhi@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-10-03', '10:30:00', NULL, 'confirmed', 1, '2025-09-08 19:03:53'),
(3, 8, 3, 'Zoya Fatima', 'zoya08fatima@gmail.com', '0331-0277115', 'Multan', 'Cardiology', '2025-09-15', '12:30:00', NULL, 'rescheduled', 1, '2025-09-08 19:07:07'),
(4, 8, 3, 'Dane Fernandez', 'zoya08fatima@gmail.com', '03127654321', 'Multan', 'Cardiology', '2025-09-11', '09:00:00', NULL, 'cancelled', 1, '2025-09-08 19:16:45'),
(5, 8, 3, 'Zoya Fatima', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-19', '11:30:00', NULL, 'rescheduled', 1, '2025-09-08 19:18:49'),
(6, 8, 3, 'Zoya Fatima', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-25', '14:30:00', NULL, 'cancelled', 1, '2025-09-08 19:26:06'),
(7, 8, 3, 'Cally Mcclain', 'zoya08fatima@gmail.com', '03127654321', 'Multan', 'Cardiology', '2025-09-12', '13:00:00', NULL, 'cancelled', 1, '2025-09-08 19:28:46'),
(8, 8, 3, 'Zoya Fatima', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-11', '10:00:00', NULL, 'cancelled', 1, '2025-09-08 19:31:28'),
(9, 8, 3, 'Zoya Fatima', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-11', '10:30:00', NULL, 'cancelled', 1, '2025-09-09 17:43:23'),
(10, 8, 3, 'zainab islahuddin', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-15', '15:00:00', NULL, 'rescheduled', 1, '2025-09-09 17:47:00'),
(11, 11, 3, 'Hadiya', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-26', '09:00:00', NULL, 'pending', 0, '2025-09-09 17:55:48'),
(12, 8, 3, 'zainab', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-19', '13:00:00', NULL, 'pending', 1, '2025-09-09 17:56:31'),
(13, 8, 3, 'Zoya Fatima', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-22', '12:00:00', NULL, 'cancelled', 1, '2025-09-09 18:00:59'),
(14, 8, 3, 'xyz', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-12', '10:00:00', NULL, 'pending', 1, '2025-09-09 18:04:32'),
(15, 8, 3, 'abcccc', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-18', '16:30:00', 'abcccc', 'rescheduled', 1, '2025-09-09 18:06:51'),
(16, 8, 3, 'checking', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-12', '12:00:00', NULL, 'pending', 1, '2025-09-09 18:12:54'),
(17, 8, 3, 'Sara Mateen', 'zoya08fatima@gmail.com', '03310277115', 'Multan', 'Cardiology', '2025-09-19', '12:30:00', 'checkup', 'cancelled', 1, '2025-09-09 18:22:50'),
(18, 8, 3, 'Noah Suarez', 'qiqivi@mailinator.com', '03211234567', 'Multan', 'Cardiology', '2025-10-17', '12:30:00', 'fever', 'pending', 1, '2025-09-15 19:20:16');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `city_name` varchar(225) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `city_name`, `created_at`) VALUES
(1, 'Karachi', '2025-08-26 09:13:41'),
(3, 'Hyderabad', '2025-08-26 09:13:54'),
(4, 'Lahore', '2025-08-26 09:13:58'),
(5, 'Multan', '2025-08-26 09:14:02'),
(7, 'Faisalabad', '2025-08-26 09:40:46'),
(8, 'Quetta', '2025-08-26 09:55:40'),
(9, 'Peshawar', '2025-08-26 14:31:04'),
(17, 'Sargodha', '2025-09-01 14:17:46'),
(19, 'Lahore', '2025-09-02 15:23:18'),
(20, 'Sukkur', '2025-09-04 03:40:05');

-- --------------------------------------------------------

--
-- Table structure for table `diseases`
--

CREATE TABLE `diseases` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `description` longtext NOT NULL,
  `symptoms` longtext NOT NULL,
  `prevention` longtext NOT NULL,
  `cure` longtext NOT NULL,
  `causes` longtext DEFAULT NULL,
  `see_doctor` longtext DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diseases`
--

INSERT INTO `diseases` (`id`, `name`, `description`, `symptoms`, `prevention`, `cure`, `causes`, `see_doctor`, `created_at`) VALUES
(1, 'Common Cold', 'The common cold is a viral infection of your upper respiratory tract, mainly affecting the nose and throat. \r\n  It is usually harmless and symptoms appear gradually within two to three days of exposure. \r\n  Children under six are at greatest risk of colds, but adults can also catch them several times a year. \r\n  It spreads through droplets in the air when someone who is sick coughs, sneezes, or talks. \r\n  While there is no permanent cure, management focuses on relieving symptoms and preventing spread.', 'Runny nose|Sneezing|Sore throat|Cough|Mild fever|Fatigue\r\n', 'Wash hands regularly|Avoid close contact|Use tissues when sneezing|Disinfect surfaces|Maintain strong immunity\r\n', 'Rest|Drink plenty of fluids|Use paracetamol or ibuprofen|Warm salt water gargles|Decongestant drops\r\n', 'Virus infection | Children & elderly | Weakened immunity | Seasonal changes | Close contact with sick people', 'Fever above 102°F | Symptoms > 10 days | Severe sore throat | Difficulty breathing | Ear pain', '2025-09-13 15:36:23'),
(2, 'Influenza (Flu)', 'Influenza is a contagious respiratory illness caused by influenza viruses. \r\n  It can cause mild to severe illness and, at times, can lead to hospitalization or death. \r\n  Flu viruses spread mainly by tiny droplets made when people with flu cough, sneeze or talk. \r\n  The flu tends to occur seasonally, most commonly in winter. \r\n  Annual vaccination is the most effective way to prevent influenza and its complications.', 'High fever|Chills|Sore throat|Dry cough|Headache|Muscle pain|Fatigue|Runny nose|Sneezing', 'Annual flu vaccine | Wash hands regularly | Avoid close contact with sick people | Cover mouth and nose when coughing/sneezing | Maintain good immunity with healthy diet & sleep | Clean and disinfect frequently touched surfaces | Stay home when sick', 'Antiviral medicines (if prescribed)|Bed rest|Stay hydrated|Paracetamol or ibuprofen for fever and pain|Warm salt water gargles for sore throat', 'Influenza virus | Children & elderly | Pregnant women | Chronic illness | Crowded places', 'Difficulty breathing | Chest pain | High fever not improving | Severe weakness | Confusion', '2025-09-13 15:36:23'),
(3, 'Malaria', 'Malaria is a life-threatening disease caused by parasites transmitted to humans through the bites of infected female Anopheles mosquitoes. \r\n  It is most common in tropical and subtropical regions of the world. \r\n  Symptoms often appear within 10–15 days after the bite and may include fever, chills, and flu-like illness. \r\n  If untreated, malaria can progress to severe illness and even death. \r\n  Early diagnosis and proper treatment can effectively cure most cases.', 'High fever|Chills|Profuse sweating|Headache|Muscle pain|Nausea|Vomiting|Fatigue', 'Use mosquito nets while sleeping|Apply insect repellent on skin|Eliminate standing water|Indoor spraying with insecticides|Wear long-sleeved clothing in endemic areas', 'Antimalarial drugs like chloroquine|Artemisinin-based combination therapy (ACT)|Primaquine for relapse prevention|Hospitalization for severe malaria', 'Mosquito bite (Anopheles) | Living in endemic areas | Poor mosquito protection | Weak immunity | Travelers to risk zones', 'Fever with chills | Sweating after travel | Persistent vomiting | Seizures or confusion | Jaundice | Severe fatigue', '2025-09-13 15:36:23'),
(4, 'Diabetes (Type 2)', 'Type 2 diabetes is a chronic condition that affects the way your body metabolizes sugar (glucose). \r\n  It occurs when the body becomes resistant to insulin or doesn’t produce enough insulin. \r\n  This condition can lead to serious health issues like heart disease, kidney failure, and nerve damage if not managed. \r\n  Lifestyle choices such as poor diet, lack of exercise, and obesity are major contributing factors. \r\n  While it cannot be cured, it can be managed with treatment and lifestyle changes.', 'Frequent urination|Excessive thirst|Blurred vision|Fatigue|Slow-healing wounds|Increased hunger|Unexplained weight loss|Tingling in hands or feet', 'Maintain healthy weight|Eat a balanced diet with low sugar and refined carbs|Exercise regularly|Avoid smoking|Limit alcohol consumption', 'Oral medications (Metformin, Sulfonylureas)|Insulin therapy if needed|Regular blood sugar monitoring|Healthy diet planning|Lifestyle changes', 'Insulin resistance | Obesity | Family history | Poor diet | Sedentary lifestyle | Age over 45', 'Frequent urination | Excessive thirst or hunger | Blurred vision | Slow-healing wounds | Sudden weight loss', '2025-09-13 15:36:23'),
(5, 'Hypertension (High Blood Pressure)', 'Hypertension is a common condition where the force of the blood against artery walls is consistently too high. \r\n  It often develops over many years and can lead to heart disease, stroke, and kidney damage. \r\n  Hypertension is often called the \"silent killer\" because it has no obvious symptoms in most cases. \r\n  Risk factors include obesity, high salt intake, smoking, stress, and genetic predisposition. \r\n  Regular monitoring and lifestyle adjustments can prevent serious complications.', 'Often no symptoms|Headache|Dizziness|Blurred vision|Shortness of breath|Nosebleeds|Chest pain (in severe cases)', 'Eat a low-salt diet|Exercise regularly|Maintain healthy body weight|Limit alcohol|Quit smoking|Manage stress', 'Antihypertensive medications (ACE inhibitors, Beta blockers, Diuretics)|Reduce salt intake|Adopt DASH diet|Regular monitoring of blood pressure', 'Genetics | Obesity | Stress | Excess salt | Smoking | Alcohol | Older age | Diabetes', 'BP above 140/90 | Severe headache | Chest pain | Shortness of breath | Vision changes', '2025-09-13 15:36:23'),
(6, 'Asthma', 'Asthma is a chronic disease of the airways that makes breathing difficult due to inflammation and narrowing. \r\n  It affects people of all ages, but it often starts in childhood. \r\n  Asthma symptoms can vary from mild to severe and may be triggered by allergens, pollution, or exercise. \r\n  Severe asthma attacks can be life-threatening if not properly managed. \r\n  With proper treatment, people with asthma can live normal, active lives.', 'Shortness of breath|Wheezing|Chest tightness|Coughing (worse at night or early morning)|Difficulty breathing after exercise|Frequent respiratory infections', 'Avoid allergens (dust, pollen, pet dander)|Stay away from smoke and pollution|Manage stress|Use air purifiers if needed|Take preventive inhalers as prescribed', 'Inhalers (bronchodilators and corticosteroids)|Oral steroids for severe attacks|Allergy shots (immunotherapy)|Emergency nebulization during acute attacks', 'Airway inflammation | Allergens | Pollution | Exercise | Respiratory infections | Family history | Smoking', 'Frequent wheezing | Night breathing issues | Asthma attacks | Trouble speaking | Difficulty breathing after inhaler', '2025-09-13 15:36:23'),
(7, 'Tuberculosis (TB)', 'Tuberculosis is a potentially serious infectious disease that mainly affects the lungs. \r\n  It is caused by the bacteria Mycobacterium tuberculosis and spreads through the air when an infected person coughs or sneezes. \r\n  TB can also affect other parts of the body such as the kidneys, spine, or brain. \r\n  Untreated TB can be fatal, but with long-term antibiotic treatment, it is curable. \r\n  TB remains one of the top 10 causes of death worldwide, especially in developing countries.', 'Persistent cough (more than 3 weeks)|Coughing blood|Chest pain|Night sweats|Unintentional weight loss|Loss of appetite|Fever|Chills', 'BCG vaccination|Good ventilation in living spaces|Cover mouth when sneezing or coughing|Early detection and treatment of patients|Avoid close contact with TB patients', '6–9 months of antibiotics (Isoniazid, Rifampin, Ethambutol, Pyrazinamide)|Directly Observed Therapy (DOT)|Supportive care with good nutrition', 'Bacteria infection (TB) | Close contact with patient | HIV/AIDS | Weak immunity | Crowded living conditions', 'Cough > 3 weeks | Coughing blood | Night sweats | Weight loss | Chest pain | Difficulty breathing', '2025-09-13 15:36:23'),
(8, 'Hepatitis B', 'Hepatitis B is a viral infection that attacks the liver and can cause both acute and chronic disease. \r\n  The virus is transmitted through contact with infected blood, semen, or other body fluids. \r\n  It can lead to cirrhosis and liver cancer if untreated. \r\n  Many people do not show symptoms at first, but over time liver damage may progress. \r\n  Vaccination is the most effective way to prevent Hepatitis B.', 'Jaundice (yellow skin/eyes)|Dark urine|Fatigue|Abdominal pain|Loss of appetite|Nausea|Joint pain', 'Get vaccinated|Practice safe sex|Avoid sharing needles or razors|Screen blood before transfusion|Ensure sterile medical equipment', 'Antiviral medicines (Tenofovir, Entecavir)|Liver monitoring|Avoid alcohol|Healthy diet to protect liver|Liver transplant in severe cases', 'Virus infection | Blood exposure | Needle sharing | Mother-to-child transmission | Healthcare workers', 'Jaundice | Dark urine | Abdominal pain | Nausea | If exposed to infected body fluids', '2025-09-13 15:36:23'),
(9, 'Pneumonia', 'Pneumonia is an infection that inflames the air sacs in one or both lungs, which may fill with fluid or pus. \r\n  It can be caused by bacteria, viruses, or fungi. \r\n  Pneumonia can range from mild to life-threatening, particularly in infants, older adults, and people with weakened immune systems. \r\n  Symptoms usually include cough, fever, chills, and difficulty breathing. \r\n  Early diagnosis and treatment significantly improve recovery outcomes.', 'High fever|Cough with phlegm|Chest pain|Shortness of breath|Rapid breathing|Chills|Fatigue|Nausea or vomiting (sometimes in children)', 'Get vaccinated (Pneumococcal, Flu)|Wash hands regularly|Quit smoking|Maintain strong immunity|Avoid crowded places during outbreaks', 'Antibiotics for bacterial pneumonia|Antivirals for viral pneumonia|Antifungal drugs for fungal pneumonia|Oxygen therapy if severe|Plenty of rest and fluids', 'Bacterial or viral infection | Infants & elderly | Chronic illness | Smoking | Weak immunity', 'High fever | Chest pain | Persistent cough with phlegm | Difficulty breathing | Rapid breathing', '2025-09-13 15:36:23'),
(10, 'COVID-19', 'COVID-19 is an infectious disease caused by the SARS-CoV-2 virus. \r\n  It primarily spreads through respiratory droplets when an infected person coughs, sneezes, or talks. \r\n  Symptoms can range from mild to severe, and some individuals remain asymptomatic. \r\n  Severe cases may lead to pneumonia, multi-organ failure, or death. \r\n  Vaccination and preventive measures are the most effective tools to control its spread.', 'Fever|Dry cough|Fatigue|Loss of taste or smell|Shortness of breath|Sore throat|Headache|Muscle or joint pain|Chills|Nasal congestion|Diarrhea', 'Get vaccinated|Wear a mask in crowded places|Wash hands frequently|Maintain physical distancing|Ensure good ventilation indoors|Avoid close contact with sick people|Boost immunity with proper diet and rest', 'Supportive care (rest, hydration, fever reducers)|Oxygen therapy if needed|Antiviral medicines (Remdesivir in severe cases)|Corticosteroids for severe inflammation|Hospitalization for critical cases|Isolation to prevent spread', 'Coronavirus (SARS-CoV-2) | Elderly | Chronic illness | Unvaccinated | Crowded places', 'Shortness of breath | Chest pain | Persistent high fever | Confusion | Bluish lips or face', '2025-09-13 15:36:23'),
(11, 'Dengue Fever', 'Dengue fever is a mosquito-borne viral infection caused by the dengue virus, transmitted primarily by Aedes aegypti mosquitoes. It is widespread in tropical and subtropical regions around the world. The disease usually begins with a sudden high fever, accompanied by severe headaches and pain in muscles and joints, earning it the nickname \"breakbone fever.\" Most cases are mild and self-limiting, but in some individuals, the illness can progress to severe dengue, which includes complications such as bleeding, organ impairment, or dangerously low blood pressure. Early detection and proper medical care are critical to reducing mortality rates and preventing severe outcomes.\r\n', 'High fever|Severe headache|Pain behind the eyes|Joint and muscle pain|Nausea|Vomiting|Skin rash|Mild bleeding (nose or gums)|Fatigue', 'Use mosquito nets|Apply mosquito repellent|Eliminate standing water near home|Wear long-sleeved clothing|Fogging/spraying in outbreak areas', 'No specific antiviral treatment|Paracetamol for fever and pain|Drink plenty of fluids to prevent dehydration|Hospitalization if severe (dengue hemorrhagic fever)|Avoid aspirin and ibuprofen (they increase bleeding risk)', 'Mosquito bite (Aedes) | Tropical areas | Poor mosquito protection | Previous dengue infection', 'High fever | Severe headache | Joint/muscle pain | Nosebleeds or bruising | Abdominal pain | Vomiting', '2025-09-13 15:36:23'),
(12, 'Cholera', 'Cholera is an acute diarrheal infection caused by ingestion of food or water contaminated with the bacterium Vibrio cholerae. It spreads rapidly in areas with poor sanitation and unsafe drinking water, especially during floods or disasters. The disease can cause severe dehydration within hours if untreated, making it a major global health threat in underdeveloped regions. However, with timely rehydration and proper treatment, most cases can be cured easily. Prevention mainly focuses on clean water, sanitation, and hygiene practices.', 'Severe watery diarrhea (rice-water stools)|Vomiting|Rapid dehydration|Thirst|Leg cramps|Low blood pressure|Weakness', 'Drink clean and boiled water|Wash hands frequently with soap|Eat properly cooked food|Avoid raw seafood|Maintain proper sanitation|Oral cholera vaccine in endemic areas', 'Oral rehydration solution (ORS)|Intravenous fluids in severe cases|Antibiotics like doxycycline or azithromycin (if prescribed)|Zinc supplementation|Proper nutrition during recovery', 'Bacteria infection (Vibrio) | Contaminated water/food | Poor sanitation | Endemic regions', 'Watery diarrhea | Severe dehydration | Rapid heartbeat | Low blood pressure | No urination', '2025-09-13 15:36:23'),
(13, 'Typhoid', 'Typhoid fever is a serious and potentially life-threatening illness caused by the bacterium Salmonella Typhi. It is most commonly spread through contaminated food and water or close contact with an infected person. Typhoid is prevalent in areas with poor sanitation and limited access to clean drinking water. The bacteria enter the body through the digestive tract, multiply, and can spread to the bloodstream, affecting multiple organs. If untreated, typhoid can cause severe complications such as intestinal perforation, sepsis, and even death. With proper antibiotics and supportive care, however, typhoid is treatable and preventable through improved hygiene, safe water, and vaccination.', 'Prolonged high fever|Headache|Weakness|Abdominal pain|Loss of appetite|Constipation or diarrhea|Skin rash (rose spots)|Chills|Body aches', 'Get vaccinated against typhoid|Drink clean and boiled water|Wash hands thoroughly before eating|Avoid raw or street food|Maintain proper sanitation|Ensure food is cooked properly', 'Antibiotics (Ciprofloxacin, Azithromycin, Ceftriaxone as prescribed)|Plenty of fluids to prevent dehydration|Adequate rest|Healthy nutrition during recovery|Hospitalization in severe cases', 'Bacteria infection (Salmonella) | Contaminated food/water | Poor hygiene | Endemic regions | Close contact with patient', 'Prolonged fever | Abdominal pain | Diarrhea or constipation | Weakness | Rash | Confusion', '2025-09-13 15:36:23');

-- --------------------------------------------------------

--
-- Table structure for table `doctors_info`
--

CREATE TABLE `doctors_info` (
  `id` int(11) NOT NULL,
  `First_name` varchar(225) NOT NULL,
  `last_name` varchar(225) NOT NULL,
  `department` varchar(225) NOT NULL,
  `qualification` varchar(225) DEFAULT NULL,
  `fees` varchar(225) NOT NULL,
  `contact` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `city` varchar(225) NOT NULL,
  `hospital` varchar(225) NOT NULL,
  `age` varchar(225) NOT NULL,
  `experience` varchar(225) DEFAULT NULL,
  `password` varchar(225) NOT NULL,
  `profile_pic` varchar(225) NOT NULL DEFAULT 'default-profile.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `bio` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors_info`
--

INSERT INTO `doctors_info` (`id`, `First_name`, `last_name`, `department`, `qualification`, `fees`, `contact`, `email`, `city`, `hospital`, `age`, `experience`, `password`, `profile_pic`, `created_at`, `bio`) VALUES
(8, 'Zoya', 'Fatima', 'Cardiology', 'FCPS', '2000', '0331-0277115', 'zoyakhan.zk696@gmail.com', 'Multan', 'qwertyui', '25', '1', '87654321', '1756823973_doctor-2.webp', '2025-08-30 12:54:05', 'As a cardiologist, I am committed to helping patients improve their heart health and lead longer, healthier lives. I believe in combining advanced medical knowledge with patient-centered care.'),
(11, 'Zainab', 'Islahud', 'ENT', 'MBBS', '3000', '03310277115', 'zainabis@gmail.com', 'Hyderabad', 'AUH', '20', NULL, '87654321', '1756724151_doctor-3.webp', '2025-09-01 10:55:51', NULL),
(14, 'Hadiya', 'Muraad', 'Dermatology', 'FCPS', '5000', '03037654321', 'h@gmail.com', 'Karachi', 'uitiuyuiyi', '30', NULL, '12345678', '1756959579_doctor-1.webp', '2025-09-04 04:19:39', NULL),
(15, 'Sara', 'Mateen', 'Pulmonology', 'MBBS', '4500', '+92 342-1234567', 'sara@gmail.com', 'Sargodha', 'Liaquat Hospital', '25', '5', '12345678', '1756962925_doctor-3.webp', '2025-09-04 05:15:25', NULL),
(16, 'Dua', 'Shahzaib', 'Orthopedics', 'FCPS', '3000', '03876543221', 'dua@gmail.com', 'Peshawar', 'Liaquat Hospital', '27', '3', '12345678', '1756963331_doctor-3.webp', '2025-09-04 05:22:11', NULL),
(17, 'Random', 'xyz', 'Radiology', 'MBBS', '6000', '0321-1234567', 'fyo@gmail.com', 'Faisalabad', 'dyoduoieudoe', '30', '10', '12345678', '1757963398_doctor-2.webp', '2025-09-15 19:09:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doctor_availability`
--

CREATE TABLE `doctor_availability` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `day_of_week` varchar(20) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_availability`
--

INSERT INTO `doctor_availability` (`id`, `doctor_id`, `day_of_week`, `start_time`, `end_time`, `created_at`) VALUES
(59, 8, 'Monday', '08:00:00', '20:00:00', '2025-09-14 20:16:33'),
(60, 8, 'Tuesday', '08:00:00', '20:00:00', '2025-09-14 20:16:33'),
(61, 8, 'Wednesday', '08:00:00', '20:00:00', '2025-09-14 20:16:33'),
(62, 8, 'Thursday', '08:00:00', '20:00:00', '2025-09-14 20:16:33'),
(63, 8, 'Friday', '08:00:00', '20:00:00', '2025-09-14 20:16:33'),
(64, 8, 'Saturday', '08:00:00', '20:00:00', '2025-09-14 20:16:33');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_exceptions`
--

CREATE TABLE `doctor_exceptions` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `exception_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_exceptions`
--

INSERT INTO `doctor_exceptions` (`id`, `doctor_id`, `exception_date`, `start_time`, `end_time`, `is_available`, `note`, `created_at`) VALUES
(1, 8, '2025-09-19', '00:00:00', '00:00:00', 0, 'Doctor not available', '2025-09-16 15:44:18'),
(2, 8, '2025-09-20', '10:44:00', '19:48:00', 1, 'Custom working hours', '2025-09-16 15:45:09');

-- --------------------------------------------------------

--
-- Table structure for table `medical_news`
--

CREATE TABLE `medical_news` (
  `id` int(11) NOT NULL,
  `title` longtext NOT NULL,
  `sub-title` longtext NOT NULL,
  `date` varchar(225) NOT NULL,
  `source` varchar(225) NOT NULL,
  `news` longtext NOT NULL,
  `image` varchar(225) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_news`
--

INSERT INTO `medical_news` (`id`, `title`, `sub-title`, `date`, `source`, `news`, `image`, `created_at`) VALUES
(3, 'AI Revolutionizing Disease Diagnosis', 'New AI system detects cancer and heart disease earlier than ever before', '2025-08-25', 'World Health Journal', 'Artificial Intelligence (AI) is making groundbreaking progress in the field of medical diagnostics. Recently, researchers unveiled an advanced AI system capable of detecting early signs of cancer, cardiovascular issues, and other chronic diseases with accuracy levels surpassing traditional diagnostic methods.|\r\nThe system uses deep learning models trained on millions of medical records, including radiology images, genetic data, and patient histories. By analyzing patterns that are often invisible to the human eye, the AI tool provides doctors with highly reliable predictions in a matter of seconds.|\r\nOne of the most promising applications of this technology is in early cancer detection. For instance, the AI model was able to identify early-stage lung cancer in CT scans with over 95% accuracy, reducing the chances of missed diagnoses. Similarly, in cardiology, it can detect irregular heart rhythms and predict heart failure risks before symptoms even appear.|\r\nMedical experts believe that AI will not replace doctors but will serve as a powerful assistant, helping them make faster and more accurate decisions. By reducing human error and speeding up the diagnostic process, AI is expected to save millions of lives worldwide.|\r\nDespite the excitement, challenges remain. Concerns about patient data privacy, ethical considerations, and the need for regulatory approval must be addressed before AI can be fully integrated into hospitals. However, with ongoing research and collaboration between healthcare professionals and tech companies, AI-driven diagnostics could soon become a standard part of global healthcare.|\r\n\"Artificial intelligence is not here to take away jobs from doctors,\" said Dr. Emily Carter, one of the lead researchers. \"It’s here to empower them with tools that will enhance their diagnostic capabilities and ultimately improve patient outcomes.\"', '1757423694_pexels-googledeepmind-17485657.jpg', '2025-09-02 10:46:15'),
(4, 'Revolutionary Blood Test Detects Cancer in Early Stages', 'A new non-invasive test shows 92% accuracy in identifying early cancers', '2025-08-15', 'World Health Organization (WHO)', 'A team of international researchers has unveiled a revolutionary blood test that can detect cancer in its earliest stages with remarkable accuracy. The test, known as OncoTrack, analyzes fragments of DNA and protein biomarkers released by tumor cells into the bloodstream. |\r\n\r\nUnlike traditional diagnostic methods that rely on imaging or biopsies, this test is non-invasive, cost-effective, and highly efficient, making it a potential game-changer in the fight against cancer. Early detection is critical, as survival rates for many cancers are significantly higher when the disease is caught before it spreads. |\r\n\r\nIn large-scale clinical trials involving more than 20,000 participants across 15 countries, OncoTrack demonstrated an impressive 92% accuracy in identifying cancers such as breast, lung, colon, pancreatic, and ovarian. Even more importantly, it was able to detect tumors at Stage I and Stage II, when patients often show no outward symptoms. |\r\n\r\nDr. Elena Ramirez, lead scientist on the project, emphasized that “this technology could transform global cancer care, particularly in low-resource settings where access to advanced diagnostic equipment is limited. A single vial of blood could help identify dozens of cancer types early.” |\r\n\r\nThe WHO has praised the innovation, noting that if widely implemented, it could potentially save millions of lives each year by enabling earlier diagnosis and treatment planning. Health systems worldwide are preparing pilot programs to integrate this test into standard screening protocols. |\r\n\r\nThe research team is now working on securing regulatory approvals, with plans to make the test commercially available within the next two years. Experts predict it could eventually become a routine screening tool for individuals over the age of 40, much like cholesterol or diabetes tests are today. |', '1757424013_imgi_4_blood-in-blood-vessel (1).jpg', '2025-09-02 13:24:50'),
(5, '3D-Printed Organs Bring Transplant Hope', 'Breakthrough bioprinting technology may end donor shortages', '2025-07-28', 'The Lancet', 'Scientists at the University of Cambridge have successfully created functioning 3D-printed human organs, marking a groundbreaking moment in modern medicine. Using bio-inks composed of living cells and growth factors, researchers printed miniature livers and kidneys that were able to perform vital biological functions in laboratory tests. |\r\n\r\nThis innovation has the potential to solve one of healthcare’s biggest challenges: the chronic shortage of organ donors. Currently, thousands of patients die each year while waiting for a compatible organ. With 3D bioprinting, doctors may one day be able to create custom-made organs on demand, reducing waiting lists dramatically. |\r\n\r\nLead researcher Dr. Marcus Bell explained, “Our goal is to make transplant rejection a thing of the past. Because these organs are created from a patient’s own cells, the risk of immune rejection will be significantly lower.” |\r\n\r\nAlthough the technology is still in the experimental stage, early results are extremely promising. Experts predict that within the next decade, bio-printed tissues could be used in clinical practice, revolutionizing surgery, transplantation, and regenerative medicine. |\r\n\r\nThe study has drawn worldwide attention, with many calling it the biggest leap in transplantation medicine since the first successful organ transplant in the 1950s. |', '1756823671_organ-news2.webp', '2025-09-02 13:50:08');

-- --------------------------------------------------------

--
-- Table structure for table `patients_info`
--

CREATE TABLE `patients_info` (
  `id` int(11) NOT NULL,
  `first_name` varchar(225) NOT NULL,
  `last_name` varchar(225) NOT NULL,
  `age` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `contact` varchar(225) NOT NULL,
  `city` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `profile_pic` varchar(225) NOT NULL DEFAULT 'default-profile.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(225) DEFAULT NULL,
  `reset_expires` varchar(225) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients_info`
--

INSERT INTO `patients_info` (`id`, `first_name`, `last_name`, `age`, `email`, `contact`, `city`, `password`, `profile_pic`, `created_at`, `reset_token`, `reset_expires`) VALUES
(2, 'Zainab', 'Islahuddin', '18', 'za@gmail.com', '0398 7654321', 'Quetta', '$2y$10$g7afxuFDUORYJ6DNjWLUW.2F5/5RqEhy9lWHQs0qtTGkA/sz4X3vK', 'default-profile.png', '2025-08-30 12:57:27', NULL, NULL),
(3, 'Hadiya', 'Muraad', '18', 'hadiya@gmail.com', '03021234567', 'Faisalabad', '$2y$10$a8EpOXspfV2kxj/g2lvAY.G2.FVJlxOxDM4kY8rRsebgfPcYL0Xn.', '1756897776_doctor-3.webp', '2025-09-03 07:01:38', NULL, NULL),
(4, 'Forgot', 'Checking', '20', 'emberkeep.capsule@gmail.com', '03127654321', 'Faisalabad', '$2y$10$Ejfl2Mpr9agUlwZel.M9N.Qb4.Hnp8HTYQIq1vv2HWVWdNzDl/tOm', '1758041990_headphone-bunny2.jpg', '2025-09-16 11:09:14', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_info`
--
ALTER TABLE `admin_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_doctor` (`doctor_id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `diseases`
--
ALTER TABLE `diseases`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctors_info`
--
ALTER TABLE `doctors_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `doctor_avail_unique` (`doctor_id`,`day_of_week`,`start_time`,`end_time`);

--
-- Indexes for table `doctor_exceptions`
--
ALTER TABLE `doctor_exceptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `doctor_exception_unique` (`doctor_id`,`exception_date`,`start_time`,`end_time`);

--
-- Indexes for table `medical_news`
--
ALTER TABLE `medical_news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `patients_info`
--
ALTER TABLE `patients_info`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_info`
--
ALTER TABLE `admin_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `diseases`
--
ALTER TABLE `diseases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `doctors_info`
--
ALTER TABLE `doctors_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `doctor_exceptions`
--
ALTER TABLE `doctor_exceptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `medical_news`
--
ALTER TABLE `medical_news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `patients_info`
--
ALTER TABLE `patients_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors_info` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `patients_info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD CONSTRAINT `doctor_availability_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors_info` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `doctor_exceptions`
--
ALTER TABLE `doctor_exceptions`
  ADD CONSTRAINT `doctor_exceptions_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors_info` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
