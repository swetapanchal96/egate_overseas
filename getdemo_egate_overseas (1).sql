-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 02, 2025 at 07:53 PM
-- Server version: 5.7.23-23
-- PHP Version: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `getdemo_egate_overseas`
--

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `iBlogId` int(11) NOT NULL,
  `strBlogTitle` varchar(255) NOT NULL,
  `strSlug` varchar(255) NOT NULL,
  `strBlogDescription` text NOT NULL,
  `strBlogImage` varchar(100) DEFAULT NULL,
  `strMetaTitle` varchar(255) DEFAULT NULL,
  `strMetaKeyword` varchar(255) DEFAULT NULL,
  `strMetaDescription` text,
  `strHead` text,
  `strFooter` text,
  `iStatus` int(11) DEFAULT '1',
  `isDelete` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`iBlogId`, `strBlogTitle`, `strSlug`, `strBlogDescription`, `strBlogImage`, `strMetaTitle`, `strMetaKeyword`, `strMetaDescription`, `strHead`, `strFooter`, `iStatus`, `isDelete`, `created_at`, `updated_at`) VALUES
(9, 'Top 5 Mistakes to Avoid in Your Visa Application', 'top-5-mistakes-to-avoid-in-your-visa-application', '<p>Applying for a visa is one of the most important steps in fulfilling your dream of studying, working, or traveling abroad. While the process may seem straightforward, many applicants face delays or rejections because of avoidable mistakes. Understanding these common errors can save you time, money, and stress. 1. Incomplete Documentation Missing or incorrect documents are the most common reason for visa rejections. Always double-check requirements such as financial proof, admission letters, work permits, or travel itineraries before submitting. 2. Providing Inaccurate Information Even small errors in your application&mdash;like a misspelled name, wrong date of birth, or inconsistent travel history&mdash;can lead to denial. Always ensure every detail matches your passport and official records. 3. Applying Too Late Visa processing times vary by country. Submitting your application just weeks before your travel date can result in unnecessary stress. Experts recommend applying at least 2&ndash;3 months in advance. 4. Ignoring Country-Specific Rules Each country has unique visa requirements. What works for one country may not apply to another. Always review the latest embassy guidelines before you apply. 5. Not Seeking Professional Guidance Many applicants assume they can manage the process alone, only to face rejections. A trusted visa consultant can guide you through tricky requirements, prepare you for interviews, and improve your chances of approval. Final Words Your visa application is more than just paperwork&mdash;it&rsquo;s your gateway to new opportunities. By avoiding these mistakes and preparing thoroughly, you can ensure a smoother and more successful visa journey.</p>', '1756473741.jpg', NULL, NULL, 'sjfbsjhfskejskdfnskfnkdjfnd,ngd,mngdkngn', NULL, NULL, 1, 0, '2025-08-28 12:06:12', '2025-09-02 11:55:30'),
(8, 'Your Ultimate Guide to a Successful Visa Application in 2025', 'your-ultimate-guide-to-a-successful-visa-application-in-2025', '<p>Applying for a visa can often feel overwhelming&mdash;forms, interviews, and documentation all need to be carefully prepared. But with the right guidance, the process becomes much smoother. Whether you&rsquo;re planning to study abroad, travel for leisure, or explore career opportunities, understanding the basics of visa applications is the first step toward achieving your dream. Why a Visa Is Important A visa is an official document that allows you to enter and stay in a foreign country for a specific purpose and period. It serves as proof that you&rsquo;ve met the eligibility requirements of the country you wish to visit. Common Types of Visas Student Visa &ndash; For individuals planning to study at an international university or college. Tourist Visa &ndash; For travelers visiting for leisure, sightseeing, or short-term visits. Work Visa &ndash; For professionals who have secured a job abroad. Business Visa &ndash; For attending meetings, conferences, or expanding business opportunities. Permanent Residency Visa &ndash; For those planning to settle permanently in another country. Tips for a Hassle-Free Visa Application Start Early: Begin your application process well before your travel date. Check Requirements: Each country has specific rules; always verify the latest guidelines. Prepare Documents: Keep your passport, financial proof, admission letters, or job offers ready. Be Honest: Provide accurate information to avoid delays or rejections. Seek Expert Help: A visa consultant or agency can simplify complex procedures. Why Choose Professional Visa Assistance? Navigating visa rules can be confusing, especially with frequent changes in immigration policies. Professional consultants ensure that your paperwork is accurate, deadlines are met, and your chances of approval increase significantly. ✨ Final Thought: Your dream destination is just one step away. With proper planning and expert support, your visa journey can be stress-free and successful.</p>', '1756461154.jpg', NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-08-28 11:35:33', '2025-09-02 11:10:06');

-- --------------------------------------------------------

--
-- Table structure for table `country_master`
--

CREATE TABLE `country_master` (
  `iCountryId` int(11) NOT NULL,
  `strCountryName` varchar(100) NOT NULL,
  `strSlug` varchar(150) NOT NULL,
  `strH1Tag` varchar(150) DEFAULT NULL,
  `strPhoto` varchar(100) DEFAULT NULL,
  `strDescription` text,
  `strMetaTitle` varchar(255) DEFAULT NULL,
  `strMetaKeyword` varchar(255) DEFAULT NULL,
  `strMetaDescription` text,
  `strHead` text,
  `strFooter` text,
  `iStatus` int(11) DEFAULT '1',
  `isDelete` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `country_master`
--

INSERT INTO `country_master` (`iCountryId`, `strCountryName`, `strSlug`, `strH1Tag`, `strPhoto`, `strDescription`, `strMetaTitle`, `strMetaKeyword`, `strMetaDescription`, `strHead`, `strFooter`, `iStatus`, `isDelete`, `created_at`, `updated_at`) VALUES
(9, 'New Zealand', 'new-zealand', 'NZQF', '1756385943.png', '<p>&nbsp;</p>\r\n\r\n<p>A quality credentials framework, the New Zealand credentials Framework (NZQF) consists of 10 levels covering a range of qualifications from degrees to doctorates, certificates, and diplomas. It enables qualifications to be measured and compared. All of the professional courses accredited under the NZQF network are globally recognized and have been approved by the New Zealand government for quality assurance.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>According to the New Zealand Qualifications Framework, degrees awarded by New Zealand institutions are denoted as follows:</strong></p>\r\n\r\n<p>NZQF Level 7: Graduate diplomas and bachelor&#39;s degrees<br />\r\nNZQFLevel 8: Postgraduate Diploma and Honours Degree<br />\r\nNZQF Level 9: Degree of Master&#39;s<br />\r\nNZQF Level 10: Ph.D.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>Main Intakes in New Zealand</strong></p>\r\n\r\n<p><strong>Semester 1 / January (autumn) Intake</strong></p>\r\n\r\n<ul>\r\n	<li>\r\n	<ul style=\"list-style-type:circle\">\r\n		<li><strong>Start Date:</strong> February or March</li>\r\n		<li><strong>Application Deadlines:</strong> Typically between September and December of the previous year</li>\r\n	</ul>\r\n	</li>\r\n</ul>\r\n\r\n<p><strong>Semester 2 / July (spring) Intake</strong></p>\r\n\r\n<ul style=\"list-style-type:circle\">\r\n	<li><strong>Start Date:</strong> July or August</li>\r\n	<li><strong>Application Deadlines:</strong> Usually between March and May of the same year</li>\r\n</ul>\r\n\r\n<p><strong>Rolling / Summer / November Intake </strong></p>\r\n\r\n<ul style=\"list-style-type:circle\">\r\n	<li><strong>Start Dates:</strong> Around November&ndash;December (sometimes earlier)</li>\r\n	<li><strong>Application Deadline:</strong> Varies widely&mdash;usually several months prior</li>\r\n</ul>', NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-08-28 12:59:03', '2025-09-01 10:43:21'),
(10, 'Australia', 'australia', 'Intakes Offered', '1756722376.png', '<p>&nbsp;</p>\r\n\r\n<p>Semester 1 Intake (February / March)</p>\r\n\r\n<ul>\r\n	<li>Applications usually open <strong>August&ndash;October</strong> of the previous year.</li>\r\n	<li>Deadlines vary by university but often close between <strong>October and December</strong>.</li>\r\n</ul>\r\n\r\n<p>Semester 2 Intake (July)</p>\r\n\r\n<ul>\r\n	<li>Applications typically open <strong>February&ndash;March</strong>.</li>\r\n	<li>Deadlines are usually between <strong>May and June</strong>.</li>\r\n</ul>\r\n\r\n<p>November Intake (Trimester / Summer Intake)</p>\r\n\r\n<ul>\r\n	<li>Opens around <strong>May&ndash;July</strong>.</li>\r\n	<li>Deadlines usually fall between <strong>September and October</strong>.</li>\r\n</ul>', NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-09-01 09:58:26', '2025-09-01 12:54:42'),
(11, 'Canada', 'canada', 'Intakes offered', '1756722560.png', '<p>&nbsp;</p>\r\n\r\n<p>Fall Intake (September)</p>\r\n\r\n<p>Winter Intake (January)</p>\r\n\r\n<p>Summer Intake (May)</p>', NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-09-01 10:12:03', '2025-09-01 12:55:01'),
(12, 'UK', 'uk', 'Intakes Offered', '1756723359.png', '<ul>\r\n	<li>Autumn / Fall Intake (September or October)</li>\r\n	<li>Spring Intake (January or February)</li>\r\n	<li>Summer Intake (April or May)</li>\r\n	<li>\r\n	<p>&nbsp;</p>\r\n\r\n	<p><strong>Qualifications for Entry:</strong></p>\r\n\r\n	<p>&nbsp;</p>\r\n\r\n	<p><strong>The Bachelor&rsquo;s Degree</strong><strong>: </strong></p>\r\n\r\n	<p><strong>Academic Percentage</strong> - 12th &ndash; 55% or higher</p>\r\n\r\n	<p><strong>English</strong> - IELTS, UKVI, or PTE</p>\r\n\r\n	<p><strong>The Master&#39;s Degree</strong><strong>:</strong></p>\r\n\r\n	<p><strong>Academic Percentage - </strong>50% or more in the degree</p>\r\n\r\n	<p><strong>English</strong> - IELTS, UKVI, or PTE</p>\r\n	</li>\r\n</ul>', NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-09-01 10:12:36', '2025-09-01 12:55:56'),
(13, 'USA', 'usa', 'Intakes Offered', '1756722950.png', '<p>Fall Intake (August / September) &ndash;</p>\r\n\r\n<ul>\r\n	<li>Applications usually open <strong>November&ndash;December</strong> of the previous year.</li>\r\n	<li>Deadlines typically fall between <strong>January and March</strong>, though some universities have earlier</li>\r\n</ul>\r\n\r\n<p>Spring Intake (January) &ndash;</p>\r\n\r\n<ul>\r\n	<li>Applications open <strong>April&ndash;June</strong> of the previous year.</li>\r\n	<li>Deadlines usually between <strong>July and September</strong>.</li>\r\n</ul>\r\n\r\n<p>Summer Intake (May) &ndash;</p>\r\n\r\n<ul>\r\n	<li>Applications open around <strong>August&ndash;September</strong> of the previous year.</li>\r\n	<li>Deadlines generally between <strong>January and March</strong>.</li>\r\n</ul>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>Qualifications for Entry:</strong></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>The Bachelor&rsquo;s Degree</strong><strong>: </strong></p>\r\n\r\n<p><strong>Academic Percentage</strong> - 12th &ndash; 55% or higher</p>\r\n\r\n<p><strong>English</strong> - TOFEL, PTE, DET, and IELTS <strong>other exam: </strong>SAT</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>The Master&#39;s Degree</strong><strong>:</strong></p>\r\n\r\n<p><strong>Academic Percentage - </strong>55% or higher</p>\r\n\r\n<p><strong>English</strong> - TOFEL, PTE, DET, and IELTS <strong>other exam: </strong>GMAT/GRE</p>', NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-09-01 10:13:03', '2025-09-01 12:56:37'),
(14, 'Europe', 'europe', 'Countries in Europe to select', '1756723302.png', '<p>.</p>\r\n\r\n<ol>\r\n	<li>&nbsp;<strong>Germany</strong>: renowned for its business, IT, and engineering programs; a large number of courses are available in English.</li>\r\n	<li><strong>Netherlands</strong>: Known for its cutting-edge teaching strategies, this country offers a broad variety of programs taught in English.</li>\r\n	<li><strong>Sweden</strong>: Well-known for its sustainable development initiatives and research; excellent standard of living.</li>\r\n	<li>&nbsp;<strong>France</strong>: Provides high-quality education, particularly in the arts and humanities, along with a blend of culture.</li>\r\n	<li>&nbsp;<strong>Finland</strong>: renowned for its innovative and high-quality education, especially in the areas of technology and education.</li>\r\n</ol>', NULL, NULL, NULL, NULL, NULL, 1, 0, '2025-09-01 10:15:15', '2025-09-01 12:58:04');

-- --------------------------------------------------------

--
-- Table structure for table `country_que_ans`
--

CREATE TABLE `country_que_ans` (
  `id` int(11) NOT NULL,
  `country_id` int(11) NOT NULL,
  `question` longtext COLLATE utf8_unicode_ci NOT NULL,
  `answer` longtext COLLATE utf8_unicode_ci NOT NULL,
  `iStatus` int(11) NOT NULL DEFAULT '1',
  `isDelete` int(11) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `country_que_ans`
--

INSERT INTO `country_que_ans` (`id`, `country_id`, `question`, `answer`, `iStatus`, `isDelete`, `created_at`, `updated_at`) VALUES
(1, 9, 'High-Quality Education', '<p>New Zealand universities are globally recognized and follow the British-based education system, ensuring internationally accepted degrees.</p>', 1, 0, '2025-09-01 15:46:30', '2025-09-01 15:46:30'),
(2, 9, 'Affordable Tuition Fees', '<p>Compared to countries like the USA, UK, and Australia, tuition fees and living costs in New Zealand are relatively lower.</p>', 1, 0, '2025-09-01 15:43:09', '2025-09-01 15:47:07'),
(3, 9, 'Safe and Peaceful Country', '<p>New Zealand is ranked among the safest countries in the world, providing a secure environment for international students.</p>', 1, 0, '2025-09-01 15:47:31', '2025-09-01 15:47:31'),
(4, 9, 'Work Opportunities', '<p>International students can work up to 20 hours per week during studies and full-time during scheduled breaks, helping them gain practical experience.</p>', 1, 0, '2025-09-01 15:47:50', '2025-09-01 15:47:50'),
(5, 9, 'Post-Study Work Visa', '<p>After graduation, students may be eligible for a post-study work visa, which can open pathways to permanent residency.</p>', 1, 0, '2025-09-01 15:48:10', '2025-09-01 15:48:10'),
(6, 9, 'Research and Innovation', '<p>Universities in New Zealand are known for strong research programs, modern labs, and innovative learning opportunities.</p>', 1, 0, '2025-09-01 15:48:26', '2025-09-01 15:48:26'),
(7, 9, 'Cultural Diversity', '<p>Students from all over the world study in New Zealand, creating a multicultural environment and enriching student life.</p>', 1, 0, '2025-09-01 15:48:41', '2025-09-01 15:48:41'),
(8, 9, 'Natural Beauty and Lifestyle', '<p>Known for its breathtaking landscapes, New Zealand offers students a balanced lifestyle with opportunities for outdoor adventure, sports, and cultural experiences.</p>', 1, 0, '2025-09-01 15:48:59', '2025-09-01 15:48:59'),
(9, 9, 'Friendly People', '<p>New Zealanders (Kiwis) are known for their hospitality, making it easier for international students to adapt and feel welcomed.</p>', 1, 0, '2025-09-01 15:49:14', '2025-09-01 15:49:14'),
(10, 9, 'Pathway to Migration', '<p>New Zealand&rsquo;s immigration policies are student-friendly, and international graduates often find opportunities to settle after studies.</p>', 1, 0, '2025-09-01 15:49:30', '2025-09-01 15:53:00'),
(11, 11, 'High-Quality Education', '<ul>\r\n	<li>Canada is home to globally ranked universities and colleges known for research excellence and practical learning.</li>\r\n	<li>Degrees and diplomas are internationally recognized.</li>\r\n</ul>', 1, 0, '2025-09-01 15:54:28', '2025-09-01 15:54:28'),
(12, 11, 'Affordable Education and Living Costs', '<ul>\r\n	<li>Tuition fees are generally lower compared to countries like the USA, UK, and Australia.</li>\r\n	<li>Various scholarships and work opportunities help offset expenses.</li>\r\n</ul>', 1, 0, '2025-09-01 15:54:47', '2025-09-01 15:54:47'),
(13, 11, 'Work Opportunities While Studying', '<ul>\r\n	<li>Students can work up to <strong>20 hours per week</strong> during academic sessions and full-time during breaks.</li>\r\n	<li>Co-op programs offer paid, hands-on work experience related to the student&rsquo;s field of study.</li>\r\n</ul>', 1, 0, '2025-09-01 15:55:03', '2025-09-01 15:58:55'),
(14, 11, 'Post-Graduation Work Permit (PGWP)', '<p>After completing studies, eligible graduates can work in Canada for up to <strong>three years</strong>, gaining valuable experience</p>', 1, 0, '2025-09-01 15:55:21', '2025-09-01 15:55:21'),
(15, 11, 'Pathway to Permanent Residency', '<p>Many programs and provincial nominee pathways allow international graduates to apply for PR.</p>', 1, 0, '2025-09-01 15:55:33', '2025-09-01 15:57:27'),
(16, 11, 'Multicultural and Inclusive Society', '<p>Canada is welcoming, safe, and highly diverse, helping students adapt quickly.</p>', 1, 0, '2025-09-01 15:55:50', '2025-09-01 15:58:06'),
(17, 11, 'Safe and Peaceful Environment', '<p>Ranked among the safest countries in the world with low crime rates.</p>', 1, 0, '2025-09-01 15:56:04', '2025-09-01 15:57:39'),
(18, 11, 'Quality of Life', '<p>Excellent healthcare, public services, and living standards.</p>', 1, 0, '2025-09-01 15:56:19', '2025-09-01 15:56:19'),
(19, 11, 'Research and Innovation Opportunities', '<p>Strong focus on cutting-edge research in areas like AI, biotechnology, environmental science, and engineering.</p>', 1, 0, '2025-09-01 15:56:36', '2025-09-01 15:56:36'),
(20, 11, 'Language Advantages', '<p>Canada is bilingual (English and French), giving students the opportunity to improve language skills in both.</p>', 1, 0, '2025-09-01 15:56:51', '2025-09-01 15:56:51'),
(21, 12, 'World-Class Education', '<ul>\r\n	<li>Home to prestigious universities like Oxford, Cambridge, and Imperial College London.</li>\r\n	<li>Degrees and qualifications are <strong>recognized globally</strong> for their academic excellence.</li>\r\n</ul>', 1, 0, '2025-09-01 15:59:27', '2025-09-01 15:59:27'),
(22, 12, 'Shorter Course Duration', '<ul>\r\n	<li>Most undergraduate degrees take <strong>3 years</strong> (vs. 4 years in many countries).</li>\r\n	<li>Master&rsquo;s degrees are often <strong>1 year</strong>, helping save time and tuition costs.</li>\r\n</ul>', 1, 0, '2025-09-01 15:59:49', '2025-09-01 15:59:49'),
(23, 12, 'Strong Research Opportunities', '<p>The UK is a leader in research output and innovation across disciplines such as engineering, medicine, arts, and business.</p>', 1, 0, '2025-09-01 16:00:03', '2025-09-01 16:00:03'),
(24, 12, 'Cultural Diversity', '<p>Multicultural environment with students from over 180 nationalities, promoting global networking.</p>', 1, 0, '2025-09-01 16:00:19', '2025-09-01 16:00:19'),
(25, 12, 'Post-Study Work Opportunities', '<p><strong>Graduate Route Visa</strong> allows students to work in the UK for <strong>2 years</strong> (3 years for PhD graduates) after graduation.</p>', 1, 0, '2025-09-01 16:00:37', '2025-09-01 16:00:37'),
(26, 12, 'Work While Studying', '<p>Students can work up to <strong>20 hours per week</strong> during term time and full-time during holidays.</p>', 1, 0, '2025-09-01 16:00:58', '2025-09-01 16:00:58'),
(27, 12, 'Scholarships and Funding', '<p>Availability of scholarships like <strong>Chevening, Commonwealth, GREAT Scholarships</strong>, and university-specific awards</p>', 1, 0, '2025-09-01 16:01:15', '2025-09-01 16:01:15'),
(28, 12, 'Gateway to Europe', '<p>Convenient travel to other European countries, allowing cultural exploration alongside studies.</p>', 1, 0, '2025-09-01 16:01:32', '2025-09-01 16:01:32'),
(29, 12, 'Language Advantage', '<p>Studying in an English-speaking country helps improve language proficiency and professional communication skills.</p>', 1, 0, '2025-09-01 16:01:51', '2025-09-01 16:01:51'),
(30, 12, 'Global Career Prospects', '<p>UK graduates are in demand worldwide due to the strong academic reputation of UK institutions.</p>', 1, 0, '2025-09-01 16:02:05', '2025-09-01 16:02:05'),
(31, 12, 'Student Support Services', '<p>Universities offer dedicated services for international students, including visa guidance, language support, and career counseling.</p>', 1, 0, '2025-09-01 16:02:19', '2025-09-01 16:02:19'),
(32, 12, 'Rich Cultural & Historical Experience', '<p>Opportunity to explore centuries-old architecture, museums, literature, and traditions while studying.</p>', 1, 0, '2025-09-01 16:02:33', '2025-09-01 16:02:33'),
(33, 13, 'World-Renowned Universities', '<ul>\r\n	<li>Home to top-ranking institutions such as <strong>Harvard, MIT, Stanford, and Yale</strong>.</li>\r\n	<li>Degrees are highly respected and recognized worldwide.</li>\r\n</ul>', 1, 0, '2025-09-01 16:03:47', '2025-09-01 16:03:47'),
(34, 13, 'Diverse Range of Courses & Specializations', '<ul>\r\n	<li>Thousands of programs in every field, from engineering and medicine to arts, business, and emerging technologies.</li>\r\n	<li>Flexibility to <strong>choose majors, minors, and electives</strong> to customize your degree.</li>\r\n</ul>', 1, 0, '2025-09-01 16:04:00', '2025-09-01 16:04:00'),
(35, 13, 'Cutting-Edge Research & Innovation', '<ul>\r\n	<li>Leader in research output, advanced labs, and technology-driven learning.</li>\r\n	<li>Opportunities to work on groundbreaking projects alongside experts.</li>\r\n</ul>', 1, 0, '2025-09-01 16:04:11', '2025-09-01 16:04:11'),
(36, 13, 'Cultural Diversity & Inclusion', '<ul>\r\n	<li>The USA welcomes students from <strong>over 190 countries</strong>, providing a multicultural campus experience.</li>\r\n	<li>Exposure to global perspectives and networking opportunities.</li>\r\n</ul>', 1, 0, '2025-09-01 16:04:33', '2025-09-01 16:04:33'),
(37, 13, 'Strong Job Prospects', '<ul>\r\n	<li>Access to top employers and industry hubs like Silicon Valley, Wall Street, and Boston&rsquo;s biotech corridor.</li>\r\n	<li>High employability due to practical skills and globally respected qualifications.</li>\r\n</ul>', 1, 0, '2025-09-01 16:07:07', '2025-09-01 16:07:07'),
(38, 13, 'Work Opportunities While Studying', '<ul>\r\n	<li><strong>On-campus jobs</strong> available to international students.</li>\r\n	<li>Optional Practical Training (<strong>OPT</strong>) and Curricular Practical Training (<strong>CPT</strong>) allow work experience in your field.</li>\r\n</ul>', 1, 0, '2025-09-01 16:07:20', '2025-09-01 16:07:20'),
(39, 13, 'Scholarships & Financial Aid', '<p>Merit-based, need-based, and research assistantship options available from universities and external organizations.</p>', 1, 0, '2025-09-01 16:07:34', '2025-09-01 16:07:34'),
(40, 13, 'Modern Campus Facilities', '<ul>\r\n	<li>State-of-the-art libraries, laboratories, sports complexes, and technology-enabled classrooms.</li>\r\n</ul>', 1, 0, '2025-09-01 16:07:57', '2025-09-01 16:07:57'),
(41, 13, 'Strong Alumni Networks', '<ul>\r\n	<li>Lifelong professional and personal connections through global alumni communities.</li>\r\n</ul>', 1, 0, '2025-09-01 16:08:15', '2025-09-01 16:08:15'),
(42, 13, 'Global Career Advantage', '<p>US graduates are highly sought after worldwide due to strong academic and research backgrounds.</p>', 1, 0, '2025-09-01 16:08:31', '2025-09-01 16:08:31'),
(43, 13, 'Language Proficiency', '<ul>\r\n	<li>Studying in an English-speaking country improves communication skills, critical for global careers.</li>\r\n</ul>', 1, 0, '2025-09-01 16:08:52', '2025-09-01 16:08:52'),
(44, 13, 'Lifestyle & Cultural Experience', '<ul>\r\n	<li>Opportunity to experience a rich mix of American traditions, festivals, travel, and student life.</li>\r\n</ul>', 1, 0, '2025-09-01 16:09:11', '2025-09-01 16:09:11'),
(45, 10, 'Globally Recognized Education', '<ul>\r\n	<li>Home to prestigious universities like the <strong>University of Melbourne, ANU, University of Sydney</strong>, and others.</li>\r\n	<li>Degrees are internationally respected and recognized.</li>\r\n</ul>', 1, 0, '2025-09-01 16:09:38', '2025-09-01 16:09:38'),
(46, 10, 'Wide Range of Courses & Institutions', '<ul>\r\n	<li>Over <strong>22,000 courses</strong> offered across 1,100+ institutions.</li>\r\n	<li>Options in engineering, medicine, business, IT, environmental science, and more.</li>\r\n</ul>', 1, 0, '2025-09-01 16:09:54', '2025-09-01 16:42:55'),
(47, 10, 'High-Quality Education Standards', '<ul>\r\n	<li>Regulated by the <strong>Australian Qualifications Framework (AQF)</strong> to ensure consistent quality.</li>\r\n</ul>', 1, 0, '2025-09-01 16:10:08', '2025-09-01 16:10:08'),
(48, 10, 'Work Opportunities While Studying', '<ul>\r\n	<li>Students can work <strong>up to 48 hours per fortnight</strong> during study terms and <strong>unlimited hours</strong> during breaks.</li>\r\n</ul>', 1, 0, '2025-09-01 16:10:23', '2025-09-01 16:10:23'),
(49, 10, 'Post-Study Work Visa Options', '<ul>\r\n	<li>The <strong>Temporary Graduate Visa (Subclass 485)</strong> allows graduates to stay and work for <strong>2&ndash;6 years</strong> depending on qualification and location.</li>\r\n</ul>', 1, 0, '2025-09-01 16:10:45', '2025-09-01 16:10:45'),
(50, 10, 'Pathway to Permanent Residency', '<ul>\r\n	<li>Skilled graduates can transition to PR through various immigration pathways.</li>\r\n</ul>', 1, 0, '2025-09-01 16:11:04', '2025-09-01 16:11:04'),
(51, 10, 'Multicultural & Inclusive Environment', '<ul>\r\n	<li>Australia is home to people from more than <strong>200 nationalities</strong>, making it welcoming for all backgrounds.</li>\r\n</ul>', 1, 0, '2025-09-01 16:11:31', '2025-09-01 16:11:31'),
(52, 10, 'Safe & Peaceful Country', '<ul>\r\n	<li>Consistently ranked among the safest countries in the world with a high standard of living.</li>\r\n</ul>', 1, 0, '2025-09-01 16:11:48', '2025-09-01 16:11:48'),
(53, 10, 'Research & Innovation Opportunities', '<ul>\r\n	<li>Strong focus on research in fields like medicine, technology, and environmental studies.</li>\r\n</ul>', 1, 0, '2025-09-01 16:12:25', '2025-09-01 16:12:25'),
(54, 10, 'Attractive Weather & Lifestyle', '<ul>\r\n	<li>Pleasant climate, outdoor lifestyle, and beautiful natural landscapes.</li>\r\n</ul>', 1, 0, '2025-09-01 16:12:37', '2025-09-01 16:12:37'),
(55, 10, 'Scholarships & Financial Support', '<ul>\r\n	<li>Various scholarships such as <strong>Australia Awards, Destination Australia, and university-specific grants</strong>.</li>\r\n</ul>', 1, 0, '2025-09-01 16:12:54', '2025-09-01 16:12:54'),
(56, 10, 'English-Speaking Environment', '<ul>\r\n	<li>Studying in an English-speaking country helps improve language and communication skills.</li>\r\n</ul>', 1, 0, '2025-09-01 16:13:14', '2025-09-01 16:13:14'),
(57, 14, 'Europe', '<ol>\r\n	<li><strong>Germany</strong></li>\r\n	<li><strong>Netherlands</strong></li>\r\n	<li><strong>Sweden</strong></li>\r\n	<li><strong>France</strong></li>\r\n	<li><strong>Finland</strong></li>\r\n</ol>', 1, 0, '2025-09-01 16:21:35', '2025-09-01 16:47:34');

-- --------------------------------------------------------

--
-- Table structure for table `country_service_master`
--

CREATE TABLE `country_service_master` (
  `iCountryServiceId` int(11) NOT NULL,
  `iCountryId` int(11) NOT NULL,
  `strTitle` varchar(255) NOT NULL,
  `strPhoto` varchar(100) DEFAULT NULL,
  `strDescription` text,
  `iStatus` int(11) DEFAULT '1',
  `isDelete` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `country_service_master`
--

INSERT INTO `country_service_master` (`iCountryServiceId`, `iCountryId`, `strTitle`, `strPhoto`, `strDescription`, `iStatus`, `isDelete`, `created_at`, `updated_at`) VALUES
(6, 9, 'Why EGATE Overseas?', '1756471103.jpg', '<p>You may fulfil your ambition of studying in Canada by working with EGATE Overseas. To help you realise your ambition of studying abroad, we at EGATE Overseas offer comprehensive advice. Our staff of knowledgeable, experienced therapists collaborates with accomplished student mentors who are enrolled in Canada&#39;s premier institutions to provide you with the most individualised counselling experience possible. We handle everything from selecting the best course to processing visas, from financial advice to college applications. We are dedicated to assisting our students in realising their full potential and value empathy and in-depth knowledge.</p>\r\n\r\n<ul>\r\n	<li>Recognising your needs</li>\r\n	<li>Helping you choose the best course and college for your IELTS/PTE training</li>\r\n	<li>Completing your college application</li>\r\n	<li>Gathering all the required paperwork</li>\r\n	<li>Guiding you along the whole procedure</li>\r\n	<li>Making certain that you are admitted</li>\r\n	<li>Giving you the most up-to-date information about Canadian bank accounts, currency cards, and student loans</li>\r\n	<li>Assisting with GIC</li>\r\n	<li>Assisting you with the process of applying for a visa</li>\r\n	<li>Giving you advice on your travel and currency needs</li>\r\n	<li>Getting you ready to relocate to Canada</li>\r\n</ul>', 1, 1, '2025-08-29 12:38:23', '2025-09-01 10:17:04'),
(7, 9, 'Qualifications for Entry', NULL, '<table cellspacing=\"0\" style=\"border-collapse:collapse\">\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:217px\">\r\n			<p>Level of Education</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:237px\">\r\n			<p>Test of English</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:184px\">\r\n			<p>Bands and Score</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:217px\">\r\n			<p>A bachelor&#39;s degree</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:237px\">\r\n			<p>IELTS/TOEFL/PTE</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:184px\">\r\n			<p>6.5/90/65</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:217px\">\r\n			<p>A Master&rsquo;s degree</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:237px\">\r\n			<p>IELTS/TOEFL/PTE</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:184px\">\r\n			<p>6.5/90/65</p>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>', 1, 0, '2025-09-01 10:19:23', '2025-09-01 10:19:23'),
(8, 9, 'Why EGATE Overseas?', '1756722002.jpg', '<p>With EGATE Overseas, your ambition of studying in New Zealand is attainable. At EGATE Overseas, we offer comprehensive support to help you realise your academic goals. To provide you with the greatest individualised counselling experience, our staff of knowledgeable, experienced counsellors collaborates with accomplished student mentors who are enrolled in New Zealand&#39;s leading institutions. We handle everything, from selecting the best course to processing visas, from applying to colleges to providing financial advice. We believe in profound expertise and sensitivity, and we are dedicated to helping our students reach their full potential.</p>', 1, 0, '2025-09-01 10:20:02', '2025-09-01 10:20:02'),
(9, 10, 'Qualifications for Entry:', NULL, '<table cellspacing=\"0\" style=\"border-collapse:collapse; width:61.06%\">\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:19%\">\r\n			<p><strong>Course Level</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:38%\">\r\n			<p><strong>A bachelor&#39;s Degree</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:41%\">\r\n			<p><strong>The Master&#39;s Degree</strong></p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:19%\">\r\n			<p>English Exam accepted</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:38%\">\r\n			<p>IELTS|TOEFL|PTE</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:41%\">\r\n			<p>IELTS|TOEFL|PTE</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:19%\">\r\n			<p>Score required:</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:38%\">\r\n			<p>6.0 / 85 / 55</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:41%\">\r\n			<p>6.5 / 90 / 65</p>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>', 1, 0, '2025-09-01 10:24:00', '2025-09-01 12:53:09'),
(10, 10, 'The average cost of Studying:', NULL, '<table cellspacing=\"0\" style=\"border-collapse:collapse\">\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>Annual Cost</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>The bachelor&#39;s degree</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>The Master&#39;s Degree</strong></p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p><strong>Charges for study</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>AUD $15,000&ndash;$40,000</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>AUD $21,000&ndash;$40,000</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p><strong>Cost of Living</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>AUD $21050</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>AUD $21050</p>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>', 1, 0, '2025-09-01 10:24:47', '2025-09-01 12:53:37'),
(11, 10, 'Why EGATE Overseas?', '1756722340.jpg', '<p>With EGATE Overseas, your ambition of studying in Australia is within your grasp. At EGATE Overseas, we offer comprehensive assistance to help you realise your academic goals. To provide you with the greatest individualised counselling experience, our staff of knowledgeable, experienced counsellors collaborates with accomplished student mentors who are enrolled in Australia&#39;s leading institutions. We handle everything, from selecting the best course to processing visas, from applying to colleges to providing financial advice. We believe in profound expertise and sensitivity, and we are dedicated to helping our students reach their full potential.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<ul>\r\n	<li>Recognising your needs</li>\r\n	<li>Helping you choose the best course and college for your IELTS/PTE training.</li>\r\n	<li>Completing your college application.</li>\r\n	<li>Gathering all the required paperwork.</li>\r\n	<li>Guiding you along the whole procedure.</li>\r\n	<li>Making certain that you are admitted.</li>\r\n	<li>Giving you the most up-to-date information about Australian bank accounts, currency cards, and school loans.</li>\r\n	<li>Assisting you with the process of applying for a visa.</li>\r\n	<li>Giving you advice on your travel and currency needs.</li>\r\n	<li>Getting you ready to relocate to Australia</li>\r\n</ul>\r\n\r\n<p><strong>Work While Studying:</strong></p>\r\n\r\n<p>You can work part-time employment in Australia for up to 40 hours every two weeks while you&#39;re a student at any Australian university. This might probably help you get some additional cash or work experience in a profession that&#39;s linked to your studies.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p><strong>Permit to Work After Studying:</strong></p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<p>With a post-study work visa, you may be allowed to remain in Australia after finishing your education. You may be able to remain in Australia for two to four years with this visa, depending on the university you attend.</p>', 1, 0, '2025-09-01 10:25:40', '2025-09-01 10:25:40'),
(12, 11, 'Qualifications for Entry', NULL, '<table cellspacing=\"0\" style=\"border-collapse:collapse; width:108.5%\">\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:10%\">\r\n			<p><strong>Course Level</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:21%\">\r\n			<p><strong>Certificate, Diploma, or Advanced Diploma</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:21%\">\r\n			<p><strong>A bachelor&#39;s Degree</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:21%\">\r\n			<p><strong>Postgraduate Certificate or Diploma</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:24%\">\r\n			<p><strong>The Master&#39;s Degree</strong></p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:10%\">\r\n			<p>English Exam accepted</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:21%\">\r\n			<p>IELTS|TOEFL|PTE</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:21%\">\r\n			<p>IELTS|TOEFL|PTE</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:21%\">\r\n			<p>IELTS|TOEFL|PTE</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:24%\">\r\n			<p>IELTS|TOEFL|PTE</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:10%\">\r\n			<p>Score required:</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:21%\">\r\n			<p>6.0 | 85 | 55</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:21%\">\r\n			<p>6.5 | 90 | 65</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:21%\">\r\n			<p>6.5 | 85 | 55</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:24%\">\r\n			<p>6.5 | 90 | 65</p>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>', 1, 0, '2025-09-01 10:28:14', '2025-09-01 12:55:19'),
(13, 11, 'The average cost of Studying', NULL, '<table cellspacing=\"0\" style=\"border-collapse:collapse\">\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:200px\">\r\n			<p><strong>Annual Cost</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:200px\">\r\n			<p><strong>The bachelor&#39;s degree</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top; width:200px\">\r\n			<p><strong>The Master&#39;s Degree</strong></p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:200px\">\r\n			<p>Charges for study</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:200px\">\r\n			<p>CAD $15,000 to $40,000.</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:200px\">\r\n			<p>CAD $25,000 to $90,000.</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top; width:200px\">\r\n			<p>Cost of Living</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:200px\">\r\n			<p>CAD $20635</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top; width:200px\">\r\n			<p>CAD $20635</p>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>', 1, 0, '2025-09-01 10:28:29', '2025-09-01 12:55:30'),
(14, 11, 'Why EGATE Overseas?', '1756722542.jpg', '<p>You may fulfil your ambition of studying in Canada by working with EGATE Overseas. To help you realise your ambition of studying abroad, we at EGATE Overseas offer comprehensive advice. Our staff of knowledgeable, experienced therapists collaborates with accomplished student mentors who are enrolled in Canada&#39;s premier institutions to provide you with the most individualised counselling experience possible. We handle everything from selecting the best course to processing visas, from financial advice to college applications. We are dedicated to assisting our students in realising their full potential and value empathy and in-depth knowledge.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<ul>\r\n	<li>Recognising your needs</li>\r\n	<li>Helping you choose the best course and college for your IELTS/PTE training</li>\r\n	<li>Completing your college application</li>\r\n	<li>Gathering all the required paperwork</li>\r\n	<li>Guiding you along the whole procedure</li>\r\n	<li>Making certain that you are admitted</li>\r\n	<li>Giving you the most up-to-date information about Canadian bank accounts, currency cards, and student loans</li>\r\n	<li>Assisting with GIC</li>\r\n	<li>Assisting you with the process of applying for a visa</li>\r\n	<li>Giving you advice on your travel and currency needs</li>\r\n	<li>Getting you ready to relocate to Canada</li>\r\n</ul>', 1, 0, '2025-09-01 10:29:02', '2025-09-01 10:29:02'),
(15, 12, 'The average cost of Studying', NULL, '<table cellspacing=\"0\" style=\"border-collapse:collapse\">\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>Annual Cost</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>The bachelor&#39;s degree</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>The Master&#39;s Degree</strong></p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p><strong>Charges for study</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>GBP 9,000&ndash;25,000</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>GBP 9,000&ndash;25,000</p>\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p><strong>Cost of Living</strong></p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>GBP 9207&ndash;12006</p>\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>GBP 9207&ndash;12006</p>\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>', 1, 0, '2025-09-01 10:33:24', '2025-09-01 12:56:10'),
(16, 12, 'Why EGATE Overseas?', '1756722832.jpg', '<p>With EGATE Overseas, you may fulfil your ambition of studying in the United Kingdom. At EGATE Overseas, we offer comprehensive assistance to help you realise your academic goals. For the greatest individualised counselling experience, our staff of knowledgeable, experienced counsellors collaborates with accomplished student mentors who are enrolled in the UK&#39;s leading institutions. We handle everything, from selecting the best course to processing visas, from applying to colleges to providing financial advice. We believe in profound expertise and sensitivity, and we are dedicated to helping our students reach their full potential.</p>\r\n\r\n<p>&nbsp;</p>\r\n\r\n<ul>\r\n	<li>Recognising your necessities</li>\r\n	<li>Assisting you in selecting the appropriate course and college for your IELTS/PTE training</li>\r\n	<li>Complete your college application</li>\r\n	<li>Collecting all required paperwork</li>\r\n	<li>Offering you guidance throughout the entire procedure</li>\r\n	<li>Making sure that you are accepted</li>\r\n	<li>Provide you with the most up-to-date information about us bank accounts, currency cards, and scholarships</li>\r\n	<li>Assisting you with the application for a visa.</li>\r\n</ul>', 1, 0, '2025-09-01 10:33:52', '2025-09-01 10:33:52'),
(17, 13, 'The average cost of Studying', NULL, '<table cellspacing=\"0\" style=\"border-collapse:collapse\">\r\n	<tbody>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>Annual Cost</strong></p>\r\n\r\n			\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>The bachelor&#39;s degree</strong></p>\r\n\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:1px solid black; vertical-align:top\">\r\n			<p><strong>The Master&#39;s Degree</strong></p>\r\n\r\n			</td>\r\n		</tr>\r\n		<tr>\r\n			<td style=\"border-bottom:1px solid black; border-left:1px solid black; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p><strong>Charges for study</strong></p>\r\n\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>US $15,000 to $40,000.</p>\r\n\r\n			</td>\r\n			<td style=\"border-bottom:1px solid black; border-left:none; border-right:1px solid black; border-top:none; vertical-align:top\">\r\n			<p>US $15,000 to $55,000</p>\r\n\r\n			</td>\r\n		</tr>\r\n	</tbody>\r\n</table>', 1, 0, '2025-09-01 10:36:21', '2025-09-01 12:57:21'),
(18, 13, 'Opportunities after studies', NULL, '<ol>\r\n	<li>Following graduation, you are eligible to work for one to three years under OPT status. You can then find employment that satisfies the criteria of the H-1B visa and work there for three to seven years, after which your Green Card (Permanent Residency) would be issued.</li>\r\n	<li>If it is within your field of study, Optional Practical Training (OPT) gives you the opportunity to do a 12-month internship or off-campus work. Those with degrees in STEM (science, technology, engineering, and mathematics) are eligible to apply for a two-year OPT extension.</li>\r\n	<li>You can participate in training, employment, or even internships as part of your degree through Circular Practical Training (CPT).</li>\r\n</ol>', 1, 0, '2025-09-01 10:38:23', '2025-09-01 12:49:45');

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(10) UNSIGNED NOT NULL,
  `country_id` int(11) NOT NULL,
  `visa_id` int(11) NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `iStatus` int(11) NOT NULL DEFAULT '1',
  `isDelete` int(11) NOT NULL DEFAULT '0',
  `strIP` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inquiry`
--

CREATE TABLE `inquiry` (
  `id` int(11) UNSIGNED NOT NULL,
  `course` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `message` text COLLATE utf8_unicode_ci NOT NULL,
  `iStatus` int(11) NOT NULL DEFAULT '1',
  `isDelete` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meta_data`
--

CREATE TABLE `meta_data` (
  `id` int(11) NOT NULL,
  `pagename` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `metaTitle` varchar(100) COLLATE utf8_unicode_ci DEFAULT NULL,
  `metaKeyword` varchar(2000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `metaDescription` varchar(8000) COLLATE utf8_unicode_ci DEFAULT NULL,
  `head` text COLLATE utf8_unicode_ci,
  `body` text COLLATE utf8_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `meta_data`
--

INSERT INTO `meta_data` (`id`, `pagename`, `metaTitle`, `metaKeyword`, `metaDescription`, `head`, `body`, `created_at`, `updated_at`) VALUES
(1, 'home', NULL, NULL, NULL, NULL, NULL, '2021-06-09 08:31:40', '2025-08-08 10:35:12'),
(2, 'about', NULL, NULL, NULL, NULL, NULL, '2021-06-09 08:31:40', '2024-09-05 11:24:50'),
(3, 'ilts', NULL, NULL, NULL, NULL, NULL, '2021-06-09 08:32:23', '2024-09-05 11:27:25'),
(4, 'duolingo', NULL, NULL, NULL, NULL, NULL, '2021-06-09 08:32:23', '2024-09-05 11:30:45'),
(5, 'pte', NULL, NULL, NULL, NULL, NULL, '2021-06-09 08:32:54', '2024-09-05 11:33:10'),
(6, 'spoken english', NULL, NULL, NULL, NULL, NULL, '2021-06-09 08:32:54', '2025-08-08 09:54:30'),
(48, 'blog', NULL, NULL, NULL, NULL, NULL, '2025-09-02 09:54:39', '2025-09-02 09:54:39'),
(49, 'contact', NULL, NULL, NULL, NULL, NULL, '2025-09-02 09:54:39', '2025-09-02 09:54:39');

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'web', '2022-09-12 04:33:06', '2022-09-12 04:33:06'),
(2, 'Employee', 'web', '2022-09-12 04:33:06', '2022-09-12 04:33:06'),
(3, 'Vendor', 'web', '2022-09-12 04:33:06', '2022-09-12 04:33:06');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1);

-- --------------------------------------------------------

--
-- Table structure for table `sendemaildetails`
--

CREATE TABLE `sendemaildetails` (
  `id` int(11) NOT NULL,
  `strSubject` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `strTitle` varchar(50) COLLATE utf8_unicode_ci DEFAULT NULL,
  `strFromMail` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `ToMail` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `strCC` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL,
  `strBCC` varchar(250) COLLATE utf8_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `sendemaildetails`
--

INSERT INTO `sendemaildetails` (`id`, `strSubject`, `strTitle`, `strFromMail`, `ToMail`, `strCC`, `strBCC`) VALUES
(4, 'Contact Inquiry', 'EGATE Overseas', 'info@getdemo.in', 'kushshelat1209@gmail.com', '', ''),
(8, 'Forget Password', 'Sukti', 'support@sukti.in', NULL, NULL, NULL),
(9, 'sign_up', 'Sukti', 'support@sukti.in', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `id` int(11) NOT NULL,
  `sitename` varchar(5000) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `iStatus` int(11) NOT NULL DEFAULT '1',
  `isDelete` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `strIP` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `sitename`, `logo`, `email`, `iStatus`, `isDelete`, `created_at`, `updated_at`, `strIP`) VALUES
(1, 'Jewellery crm', '1746446528.png', 'dev5.apolloinfotech@gmail.com', 1, 0, '2025-05-05 12:02:08', NULL, '127.0.0.1');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `iCountryId` int(11) NOT NULL,
  `iVisaId` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT '5.0',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `iStatus` int(11) NOT NULL DEFAULT '1',
  `isDelete` int(11) NOT NULL DEFAULT '0',
  `strIP` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `iCountryId`, `iVisaId`, `name`, `designation`, `rating`, `description`, `photo`, `iStatus`, `isDelete`, `strIP`, `created_at`, `updated_at`) VALUES
(4, 12, 15, 'Priya Shah', 'Student', 4.0, '<p>&quot;I joined their IELTS coaching and within 2 months, I achieved the required band score. Their guidance for my UK student visa was smooth and stress-free. Highly recommended!&quot;</p>', '1756802216.jpg', 1, 0, '103.1.100.226', '2025-09-02 08:36:56', '2025-09-02 08:37:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` int(11) NOT NULL DEFAULT '2' COMMENT '1=Admin, 2=TA/TP',
  `otp` int(11) DEFAULT NULL,
  `otpTimeOut` datetime DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `device_token` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `mobile_number`, `email_verified_at`, `password`, `role_id`, `otp`, `otpTimeOut`, `status`, `remember_token`, `device_token`, `created_at`, `updated_at`) VALUES
(1, 'Super', 'admin', 'admin@admin.com', '9876543210', NULL, '$2y$10$/emkDzYrg5sWqSQdeSU3ZuXflM6iN5lVWzPJ4DOjrttNing2.TF0G', 1, NULL, NULL, 1, NULL, NULL, '2022-09-12 04:33:06', '2025-08-01 09:45:30'),
(3, 'test user', NULL, 'user123@gmail.com', '9874569878', NULL, '$2y$10$RZ.83m0wM81MfbOkP2iZo.sBTQV/ibcZW80ObuuahAfcrIEAj/a8C', 2, NULL, NULL, 1, NULL, NULL, '2024-03-07 12:24:52', '2024-03-13 16:20:41'),
(4, 'sweta panchal', NULL, 'swetapanchal@gmail.com', '6353143092', NULL, '$2y$10$nWG.apkCeb27rHsao9PnWOPhsshV5cp5OVQzdEPLTiSE7SbZlqAXi', 2, 618888, NULL, 1, NULL, NULL, '2024-03-07 13:29:04', '2024-03-12 14:56:44'),
(5, 'abc', NULL, 'abc@gmail.com', '9532355555', NULL, '$2y$10$mWRzBa9NkHc2RsYTtglZBuro0G0IWMUMqzSazlLLI.kUb2u8I//Xm', 2, NULL, NULL, 1, NULL, NULL, '2024-03-07 13:32:41', '2024-03-07 13:32:41'),
(7, 'prerna parekh', NULL, 'angelrathod96@gmail.com', '8888888888', NULL, '$2y$10$yt/eN588jx3TpGIAOVbMaeE9BJmoovlqNv7pP7FMG2RuBAW2UwJuO', 2, 909478, '2024-04-05 16:22:12', 1, NULL, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3N1a3RpLmluL2FwaS9sb2dpbiIsImlhdCI6MTcxMjMxOTM2MCwiZXhwIjoxNzEyMzYyNTYwLCJuYmYiOjE3MTIzMTkzNjAsImp0aSI6ImJZVlZhNVFPcVlDS2xBcUIiLCJzdWIiOiI3IiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.l3W9OibG37GsHysAOeL_R62t_p_GECll24DdvPu1MWk', '2024-03-07 13:32:41', '2024-04-05 17:46:00'),
(10, 'swetarth', NULL, 'swetapanchal.96@gmail.com', '6353143098', NULL, '$2y$10$b1s38zJWzTlo8bf2H5fQA.KyZOfYDPAHuhLqa5V1R.I1avp1Wfb5G', 2, 385334, '2024-04-04 19:02:41', 1, NULL, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3N1a3RpLmluL2FwaS9sb2dpbiIsImlhdCI6MTcxMjMyMDUyOCwiZXhwIjoxNzEyMzYzNzI4LCJuYmYiOjE3MTIzMjA1MjgsImp0aSI6IkNhWm9JVDR4ZmpNSExjZU8iLCJzdWIiOiIxMCIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.Hf7nxxJcS0KpoIzNDE1yR-4Jpt8LWGy2YIpHUNdhSm4', '2024-03-12 16:17:25', '2024-04-05 18:05:28'),
(11, 'Tarang Parmar', NULL, 'dev2.apolloinfotech@gmail.com', '9987654321', NULL, '$2y$10$M.RzcoelvicT5EnwUo/koOAWvEipC44sK9lma6qEIsmmfkxZ/NOFm', 2, NULL, NULL, 1, NULL, NULL, '2024-03-14 12:33:18', '2024-03-14 12:33:18'),
(13, 'Ms.Pushti Shah', NULL, 'pushtishah12345@gmail.com', '7896453110', NULL, '$2y$10$1RvHQynWwIiCzC19k8m8tuuEc5pAs4DOI8Nb6K20pEuZj2N2swQDy', 2, NULL, NULL, 1, NULL, NULL, '2024-03-15 14:58:37', '2024-03-26 12:37:24'),
(14, 'Pushti Shah', NULL, 'pushtishah140403@gmail.com', '9328200153', NULL, NULL, 2, NULL, NULL, 1, NULL, NULL, '2024-03-18 18:50:39', '2024-03-18 18:50:39'),
(15, 'prerna parekh', NULL, 'angelprathod96@gmail.com', '4564654564', NULL, NULL, 2, NULL, NULL, 1, NULL, NULL, '2024-03-18 21:58:57', '2024-03-18 21:58:57'),
(16, 'Pushti Shah', NULL, 'shahpushti12345@gmail.com', '9876541230', NULL, NULL, 2, NULL, NULL, 1, NULL, NULL, '2024-03-19 11:11:50', '2024-03-19 11:11:50'),
(17, 'Patel Krushi', NULL, 'patelkrushi242@gmail.com', '6353595756', NULL, '$2y$10$LfRwWwa6DU2o/HBwqfncI.9veFvdConOGX44yqSM.8yr8OQMF8rCO', 2, NULL, NULL, 1, NULL, NULL, '2024-03-20 15:01:04', '2024-03-23 10:33:51'),
(18, 'Bansari Patel', NULL, 'bansaripatel1830@gmail.com', '7866541230', NULL, '$2y$10$6HPDDFe3IIbL2c930mJOweRNlAljYZmWeDUvJQd0SNcK2l.yVAIYy', 2, 842093, '2024-04-05 10:45:31', 1, NULL, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3N1a3RpLmluL2FwaS9sb2dpbiIsImlhdCI6MTcxMjMxNDA5NCwiZXhwIjoxNzEyMzE3Njk0LCJuYmYiOjE3MTIzMTQwOTQsImp0aSI6IllyU3N3a3JNRzFJeUprZU0iLCJzdWIiOiIxOCIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.EA8fVKKUKmVqK0yqf38MtFS7VSBsMea3LSTvOXQ1DjQ', '2024-03-26 12:48:34', '2024-04-05 16:18:14'),
(19, 'Pushti Shah', NULL, 'pushtishah1234@gmail.com', '9898289098', NULL, '$2y$10$rQgBL8JCtXELLP.fbn7/TuQ88EUOA3a3gd6grcTKjUe/jPbOrdDle', 2, NULL, NULL, 1, NULL, NULL, '2024-03-26 17:20:38', '2024-03-26 17:20:56'),
(20, 'Sandip Travedi', NULL, 'sahassolutions@gmail.com', '8000498000', NULL, NULL, 2, NULL, NULL, 1, NULL, NULL, '2024-03-28 18:04:12', '2024-03-28 18:04:12'),
(21, 'mignesh', NULL, 'migneshpatel202@gmail.com', '9904500629', NULL, '$2y$10$/n/6BWBhXMWY2w3bo2li5eZgLIBqMZuRdhjw4CRFE73gkpr0u6E.S', 2, NULL, NULL, 1, NULL, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3N1a3RpLmluL2FwaS9sb2dpbiIsImlhdCI6MTcxMjI5NTQwNCwiZXhwIjoxNzEyMjk5MDA0LCJuYmYiOjE3MTIyOTU0MDQsImp0aSI6IlhNYURFMmRQU2JSNTg3SE4iLCJzdWIiOiIyMSIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.PRDAJYAOxqQdoG6kbDjTFtdOhDo1WY9sPI1XOoDk62M', '2024-04-03 12:44:12', '2024-04-05 11:06:44'),
(22, 'pinal', NULL, 'pinal@gmail.com', '9696532854', NULL, '$2y$10$GJBcC4hfKy45573yMUhureyx7PN2V28TSeKvv7TbwLNDxorifKcuO', 2, NULL, NULL, 1, NULL, NULL, '2024-04-05 14:39:13', '2024-04-05 14:39:13'),
(23, 'Ms.Patel', NULL, 'bansipatel4041@gmail.com', '9924509080', NULL, '$2y$10$fn1FLF78yQcX6eVoKwDkI.CfIbJ7nHLNC1Qqegftt.YGCJH2jW0am', 2, 842989, '2024-04-05 17:30:59', 1, NULL, 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwczovL3N1a3RpLmluL2FwaS9sb2dpbiIsImlhdCI6MTcxMjMxOTM1NCwiZXhwIjoxNzEyMzYyNTU0LCJuYmYiOjE3MTIzMTkzNTQsImp0aSI6ImNBUXJSMTloVGRtd1BpVDkiLCJzdWIiOiIyMyIsInBydiI6IjIzYmQ1Yzg5NDlmNjAwYWRiMzllNzAxYzQwMDg3MmRiN2E1OTc2ZjcifQ.KFnLuFtKkkQ3InJEGjEBlaxuScG1tsAWKs1cT5NZh9c', NULL, '2024-04-05 17:45:54');

-- --------------------------------------------------------

--
-- Table structure for table `visa_master`
--

CREATE TABLE `visa_master` (
  `iVisaId` int(11) NOT NULL,
  `strVisaName` varchar(100) NOT NULL,
  `strSlug` varchar(150) NOT NULL,
  `strH1Tag` varchar(150) DEFAULT NULL,
  `strPhoto` varchar(100) DEFAULT NULL,
  `strDescription` text,
  `iStatus` int(11) DEFAULT '1',
  `isDelete` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `visa_master`
--

INSERT INTO `visa_master` (`iVisaId`, `strVisaName`, `strSlug`, `strH1Tag`, `strPhoto`, `strDescription`, `iStatus`, `isDelete`, `created_at`, `updated_at`) VALUES
(15, 'Student Visa', 'student-visa', 'Visa services', '1756534852.jpg', 'At Egate Overseas, we are dedicated to making your international journey smooth and stress-free. Our expert team simplifies the complexities of visa applications, offering personalized solutions for students, tourists, professionals, and families. Whether you’re pursuing higher education, exploring the world, or advancing your career abroad, we provide the right guidance and documentation support to maximize your chances of success.\r\n\r\nFrom student visas to work permits, we cover it all with precision and care. With a strong commitment to excellence and client satisfaction, Egate Overseas is your trusted partner in turning global aspirations into reality. Let us help you navigate the visa process confidently and step into a world full of opportunities.', 1, 0, '2025-08-30 06:20:52', '2025-08-30 06:20:52');

-- --------------------------------------------------------

--
-- Table structure for table `visa_service_master`
--

CREATE TABLE `visa_service_master` (
  `iVisaServiceId` int(11) NOT NULL,
  `iVisaId` int(11) NOT NULL,
  `strTitle` varchar(255) NOT NULL,
  `strPhoto` varchar(100) DEFAULT NULL,
  `strDescription` text,
  `iStatus` int(11) DEFAULT '1',
  `isDelete` int(11) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`iBlogId`);

--
-- Indexes for table `country_master`
--
ALTER TABLE `country_master`
  ADD PRIMARY KEY (`iCountryId`) USING BTREE,
  ADD UNIQUE KEY `strSlug` (`strSlug`),
  ADD UNIQUE KEY `uq_CountryName` (`strCountryName`) USING BTREE;

--
-- Indexes for table `country_que_ans`
--
ALTER TABLE `country_que_ans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `country_service_master`
--
ALTER TABLE `country_service_master`
  ADD PRIMARY KEY (`iCountryServiceId`);

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_faqs_country` (`country_id`),
  ADD KEY `fk_faqs_visa` (`visa_id`);

--
-- Indexes for table `inquiry`
--
ALTER TABLE `inquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meta_data`
--
ALTER TABLE `meta_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sendemaildetails`
--
ALTER TABLE `sendemaildetails`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_country` (`iCountryId`),
  ADD KEY `fk_visa` (`iVisaId`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `visa_master`
--
ALTER TABLE `visa_master`
  ADD PRIMARY KEY (`iVisaId`),
  ADD UNIQUE KEY `strSlug` (`strSlug`),
  ADD UNIQUE KEY `uq_VisaName` (`strVisaName`) USING BTREE;

--
-- Indexes for table `visa_service_master`
--
ALTER TABLE `visa_service_master`
  ADD PRIMARY KEY (`iVisaServiceId`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `iBlogId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `country_master`
--
ALTER TABLE `country_master`
  MODIFY `iCountryId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `country_que_ans`
--
ALTER TABLE `country_que_ans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `country_service_master`
--
ALTER TABLE `country_service_master`
  MODIFY `iCountryServiceId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `inquiry`
--
ALTER TABLE `inquiry`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meta_data`
--
ALTER TABLE `meta_data`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sendemaildetails`
--
ALTER TABLE `sendemaildetails`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `setting`
--
ALTER TABLE `setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `visa_master`
--
ALTER TABLE `visa_master`
  MODIFY `iVisaId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `visa_service_master`
--
ALTER TABLE `visa_service_master`
  MODIFY `iVisaServiceId` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `faqs`
--
ALTER TABLE `faqs`
  ADD CONSTRAINT `fk_faqs_country` FOREIGN KEY (`country_id`) REFERENCES `country_master` (`iCountryId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_faqs_visa` FOREIGN KEY (`visa_id`) REFERENCES `visa_master` (`iVisaId`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_ibfk_country` FOREIGN KEY (`iCountryId`) REFERENCES `country_master` (`iCountryId`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `testimonials_ibfk_visa` FOREIGN KEY (`iVisaId`) REFERENCES `visa_master` (`iVisaId`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
