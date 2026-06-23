-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 20, 2026 at 12:46 AM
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
-- Database: `project_idea`
--

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `budget` varchar(50) DEFAULT NULL,
  `technology` varchar(255) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `success_rate` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL DEFAULT 1,
  `profitability` varchar(50) DEFAULT NULL,
  `market_size` varchar(50) DEFAULT NULL,
  `execution_ease` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `budget` varchar(100) DEFAULT NULL,
  `technology` varchar(100) DEFAULT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `success_rate` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ideas`
--

CREATE TABLE `ideas` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `difficulty` enum('سهل','متوسط','صعب') DEFAULT 'متوسط',
  `budget` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ideas`
--

INSERT INTO `ideas` (`id`, `title`, `description`, `category`, `difficulty`, `budget`, `created_at`) VALUES
(1, 'منصة حجز ملاعب', 'منصة تسمح بحجز الملاعب الرياضية أونلاين', 'ويب', 'متوسط', '300$', '2026-06-10 21:20:09'),
(2, 'تطبيق إدارة المصروفات', 'تطبيق يساعد المستخدم على إدارة نفقاته اليومية', 'جوال', 'سهل', '150$', '2026-06-10 21:20:09'),
(3, 'منصة تعليم إلكتروني', 'منصة لبيع الدورات التعليمية عبر الإنترنت', 'ويب', 'متوسط', '500$', '2026-06-10 21:20:09'),
(4, 'نظام إدارة صيدلية', 'برنامج لإدارة المبيعات والمخزون داخل الصيدليات', 'ويب', 'متوسط', '400$', '2026-06-10 21:20:09'),
(5, 'تطبيق وصفات طبخ', 'تطبيق يعرض وصفات الطعام مع البحث والتصنيف', 'جوال', 'سهل', '200$', '2026-06-10 21:20:09'),
(6, 'منصة توظيف', 'ربط أصحاب الأعمال بالباحثين عن وظائف', 'ويب', 'صعب', '800$', '2026-06-10 21:20:09'),
(7, 'نظام إدارة مكتبة', 'إدارة الكتب والإعارات والطلاب', 'ويب', 'سهل', '250$', '2026-06-10 21:20:09'),
(8, 'متجر إلكتروني متخصص', 'متجر إلكتروني لبيع منتج محدد', 'ويب', 'متوسط', '500$', '2026-06-10 21:20:09'),
(9, 'منصة حجوزات عيادات', 'حجز المواعيد الطبية عبر الإنترنت', 'ويب', 'متوسط', '600$', '2026-06-10 21:20:09'),
(10, 'تطبيق تعلم اللغات', 'تعليم اللغات باستخدام التمارين اليومية', 'جوال', 'متوسط', '450$', '2026-06-10 21:20:09');

-- --------------------------------------------------------

--
-- Table structure for table `idea_features`
--

CREATE TABLE `idea_features` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `idea_features`
--

INSERT INTO `idea_features` (`id`, `name`) VALUES
(1, 'ذكاء اصطناعي'),
(2, 'خرائط تفاعلية'),
(3, 'إشعارات فورية'),
(4, 'دردشة مباشرة'),
(5, 'تحليلات متقدمة'),
(6, 'لوحة تحكم'),
(7, 'دردشة ذكية'),
(8, 'تحليل بيانات'),
(9, 'تقارير PDF'),
(10, 'لوحة تحكم متقدمة'),
(11, 'إشعارات فورية'),
(12, 'توصيات ذكية'),
(13, 'تحليل صور'),
(14, 'تحليل فيديو'),
(15, 'دعم متعدد اللغات'),
(16, 'محرك بحث ذكي');

-- --------------------------------------------------------

--
-- Table structure for table `idea_fields`
--

CREATE TABLE `idea_fields` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `idea_fields`
--

INSERT INTO `idea_fields` (`id`, `name`) VALUES
(1, 'التعليم'),
(2, 'الصحة'),
(3, 'الرياضة'),
(4, 'التجارة الإلكترونية'),
(5, 'السفر'),
(6, 'العقارات'),
(7, 'المطاعم'),
(8, 'التوظيف'),
(9, 'الذكاء الاصطناعي'),
(10, 'المالية'),
(11, 'الذكاء الاصطناعي'),
(12, 'الأمن السيبراني'),
(13, 'الشبكات'),
(14, 'الويب'),
(15, 'التجارة الإلكترونية'),
(16, 'التعليم'),
(17, 'الصحة'),
(18, 'السياحة'),
(19, 'الرياضة'),
(20, 'الألعاب'),
(21, 'الزراعة'),
(22, 'العقارات'),
(23, 'المحاسبة'),
(24, 'الخدمات اللوجستية'),
(25, 'الطاقة المتجددة');

-- --------------------------------------------------------

--
-- Table structure for table `idea_keywords`
--

CREATE TABLE `idea_keywords` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `idea_keywords`
--

INSERT INTO `idea_keywords` (`id`, `name`) VALUES
(1, 'ChatGPT'),
(2, 'DeepSeek'),
(3, 'Claude'),
(4, 'TensorFlow'),
(5, 'PyTorch'),
(6, 'Laravel'),
(7, 'Flutter'),
(8, 'React'),
(9, 'Vue.js'),
(10, 'Node.js'),
(11, 'Docker'),
(12, 'Kubernetes'),
(13, 'AWS'),
(14, 'Azure'),
(15, 'Google Cloud'),
(16, 'Linux'),
(17, 'Windows Server'),
(18, 'Cisco'),
(19, 'Mikrotik'),
(20, 'VPN'),
(21, 'Firewall'),
(22, 'SOC'),
(23, 'SIEM'),
(24, 'Machine Learning'),
(25, 'Deep Learning'),
(26, 'Computer Vision'),
(27, 'NLP'),
(28, 'Blockchain'),
(29, 'IoT'),
(30, '5G'),
(31, 'Big Data'),
(32, 'Data Science'),
(33, 'Cyber Security'),
(34, 'Cloud Computing'),
(35, 'Ethical Hacking');

-- --------------------------------------------------------

--
-- Table structure for table `idea_levels`
--

CREATE TABLE `idea_levels` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `idea_levels`
--

INSERT INTO `idea_levels` (`id`, `name`) VALUES
(1, 'مبتدئ'),
(2, 'متوسط'),
(3, 'متقدم'),
(4, 'احترافي'),
(5, 'شركة ناشئة');

-- --------------------------------------------------------

--
-- Table structure for table `idea_models`
--

CREATE TABLE `idea_models` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `idea_models`
--

INSERT INTO `idea_models` (`id`, `name`) VALUES
(1, 'اشتراك شهري'),
(2, 'عمولة على العمليات'),
(3, 'إعلانات'),
(4, 'بيع مباشر'),
(5, 'خطة مجانية ومدفوعة'),
(6, 'رسوم حجز'),
(7, 'اشتراك شهري'),
(8, 'اشتراك سنوي'),
(9, 'إعلانات'),
(10, 'بيع خدمات'),
(11, 'بيع منتجات رقمية'),
(12, 'عمولة على العمليات'),
(13, 'خطة مجانية ومدفوعة');

-- --------------------------------------------------------

--
-- Table structure for table `idea_problems`
--

CREATE TABLE `idea_problems` (
  `id` int(11) NOT NULL,
  `name` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `idea_problems`
--

INSERT INTO `idea_problems` (`id`, `name`) VALUES
(1, 'صعوبة إدارة المهام'),
(2, 'ضعف التواصل بين الفرق'),
(3, 'بطء معالجة البيانات'),
(4, 'ارتفاع التكاليف التشغيلية'),
(5, 'صعوبة تحليل البيانات'),
(6, 'نقص الأتمتة'),
(7, 'ضعف الأمن السيبراني'),
(8, 'إدارة العملاء بشكل غير فعال'),
(9, 'عدم توفر تقارير دقيقة'),
(10, 'صعوبة الوصول للمعلومات');

-- --------------------------------------------------------

--
-- Table structure for table `idea_targets`
--

CREATE TABLE `idea_targets` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `idea_targets`
--

INSERT INTO `idea_targets` (`id`, `name`) VALUES
(1, 'الطلاب'),
(2, 'المبرمجين'),
(3, 'الشركات الصغيرة'),
(4, 'الأطباء'),
(5, 'المعلمين'),
(6, 'أصحاب المتاجر'),
(7, 'المستثمرين'),
(8, 'السياح'),
(9, 'الرياضيين'),
(10, 'العائلات'),
(11, 'الطلاب'),
(12, 'المبرمجون'),
(13, 'الشركات'),
(14, 'الأطباء'),
(15, 'المعلمون'),
(16, 'الجامعات'),
(17, 'المستشفيات'),
(18, 'المزارعون'),
(19, 'المستثمرون'),
(20, 'أصحاب المشاريع');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `idea_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `user_id`, `idea_id`, `rating`, `created_at`) VALUES
(1, 3, 8, 1, '2026-06-12 23:40:58'),
(2, 2, 1, 5, '2026-06-14 21:46:52');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `dark_mode` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `logo`, `dark_mode`) VALUES
(1, 'IdeaForge AI', '1781733040_idea_40px.png', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_admin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `is_admin`) VALUES
(1, 'mahboob', 'm@gmail.com', '$2y$10$LunOCiRMKy7YU3GnU.fJ8eDTuiQIsNOR3QslAKuEcIDSGrGHDdQHe', '2026-06-19 22:44:31', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ideas`
--
ALTER TABLE `ideas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `idea_features`
--
ALTER TABLE `idea_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `idea_fields`
--
ALTER TABLE `idea_fields`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `idea_keywords`
--
ALTER TABLE `idea_keywords`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `idea_levels`
--
ALTER TABLE `idea_levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `idea_models`
--
ALTER TABLE `idea_models`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `idea_problems`
--
ALTER TABLE `idea_problems`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `idea_targets`
--
ALTER TABLE `idea_targets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ideas`
--
ALTER TABLE `ideas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `idea_features`
--
ALTER TABLE `idea_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `idea_fields`
--
ALTER TABLE `idea_fields`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `idea_keywords`
--
ALTER TABLE `idea_keywords`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `idea_levels`
--
ALTER TABLE `idea_levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `idea_models`
--
ALTER TABLE `idea_models`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `idea_problems`
--
ALTER TABLE `idea_problems`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `idea_targets`
--
ALTER TABLE `idea_targets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
