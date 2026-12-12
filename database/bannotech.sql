-- MariaDB dump 10.19  Distrib 10.4.27-MariaDB, for osx10.10 (x86_64)
--
-- Host: localhost    Database: bannotech
-- ------------------------------------------------------
-- Server version	10.4.27-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `bannotech`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `bannotech` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `bannotech`;

--
-- Table structure for table `blog_comments`
--

DROP TABLE IF EXISTS `blog_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blog_comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `create_at` datetime NOT NULL DEFAULT current_timestamp(),
  `is_approved` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `blog_id` (`blog_id`),
  CONSTRAINT `fk_comment_blog` FOREIGN KEY (`blog_id`) REFERENCES `bloglist` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `blog_comments`
--

LOCK TABLES `blog_comments` WRITE;
/*!40000 ALTER TABLE `blog_comments` DISABLE KEYS */;
INSERT INTO `blog_comments` VALUES (1,2,'Sumit Gupta','sumitgupta1.in@gmail.com','tes',0,'2026-08-10 18:34:34',1),(2,2,'Sumit Gupta','sumitgupta1.in@gmail.com','Digital transformation is no longer optional for business survival. It completely changes how companies operate, deliver value, and compete in a',0,'2026-08-10 18:47:24',1),(3,2,'Sumit Gupta','sumitgupta1.in@gmail.com','yes',0,'2026-08-10 18:48:24',1),(4,4,'Sumit Gupta','sumitgupta1.in@gmail.com','test',0,'2026-08-12 15:31:52',1),(5,4,'Sumit Gupta','sumitgupta1.in@gmail.com','test',0,'2026-08-12 16:56:24',1);
/*!40000 ALTER TABLE `blog_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bloglist`
--

DROP TABLE IF EXISTS `bloglist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bloglist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `blog_title` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `tags` varchar(500) DEFAULT NULL,
  `excerpt` text DEFAULT NULL,
  `author` varchar(100) DEFAULT 'Admin',
  `publish_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  `Blog_content` mediumtext NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_key` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_blog_category` (`category_id`),
  CONSTRAINT `fk_blog_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bloglist`
--

LOCK TABLES `bloglist` WRITE;
/*!40000 ALTER TABLE `bloglist` DISABLE KEYS */;
INSERT INTO `bloglist` VALUES (1,'Lorem ',NULL,NULL,NULL,'Admin','2026-08-06 05:10:13','uploads/blog/6a7434de63fbc.jpg','<p>yes</p>','Meta Titles ','Meta Keywords   ','',0,1,NULL),(2,'Why Every Business Needs Digital Transformation   ',1,NULL,NULL,'Admin','2026-08-07 05:21:10','uploads/blog/6a756e47c8de0.jpg','<p>Digital transformation has become an important part of modern business growth. From websites and mobile applications to cloud solutions and business automation, technology helps organizations improve their daily operations, serve customers better, and respond quickly to changing market needs. Businesses that adopt the right digital solutions can improve productivity, reduce manual work, and create better experiences for their customers. </p><p> </p><p>At Banno Technologies, we help businesses use technology to solve real-world challenges and build reliable digital solutions. Whether you are a startup or an established business, our team helps you modernize your processes, improve efficiency, and create digital products that support long-term growth. With the right technology strategy, businesses can work smarter, adapt faster, and stay competitive in an increasingly digital world.</p><p> </p>',' Why Every Business Needs Digital Transformation | Banno Technologies  ',' digital transformation, business digital transformation, digital solutions, business technology, digital business solutions, IT solutions, business automation, Banno Technologies  ','Discover why digital transformation is essential for modern businesses and how the right technology can improve efficiency, customer experience, automation, and long-term business growth.',1,1,NULL),(3,'Building Smarter Software for Modern Businesses ',2,NULL,NULL,'Admin','2026-08-07 05:37:13','uploads/blog/6a756f098fdea.jpg','<p>Software has become an essential part of running a successful modern business. From managing daily operations and customer information to automating repetitive tasks, the right software can help businesses save time, improve productivity, and work more efficiently. A well-designed software solution can also make complex business processes simpler and easier to manage.</p><p> </p><p>At Banno Technologies, we develop reliable and scalable software solutions designed around the specific needs of businesses. Whether you need a custom business application, management system, automation solution, or a complete digital platform, our team focuses on building software that is practical, secure, user-friendly, and ready to grow with your business.</p><p> </p><p> </p>','Building Smarter Software for Modern Businesses | Banno Technologies ','smart software solutions, custom software development, business software, modern business software, custom business applications, software solutions, business automation, scalable software, Banno Technologies ','Discover how smarter software can help modern businesses automate tasks, improve productivity, simplify operations, manage data, and build scalable solutions for long-term growth.',1,1,NULL),(4,'How Smart Technology Helps Businesses Grow ',3,NULL,NULL,'Admin','2026-08-07 05:41:08','uploads/blog/6a756ff4916f0.jpg','<p>Technology is changing the way businesses work every day. From custom software and responsive websites to mobile apps and cloud solutions, the right technology helps companies save time, improve productivity, and deliver better customer experiences. Businesses that embrace digital solutions can stay ahead of the competition and adapt quickly to changing market needs.</p><p> </p><p>At Banno Technologies, we create reliable and scalable IT solutions that are tailored to each business\'s goals. Whether you\'re a startup or an established company, our team helps you simplify operations, automate everyday tasks, and build digital products that support long-term growth. With the right technology partner, your business can work smarter, grow faster, and achieve lasting success.</p><p> </p>','Helping Businesses Grow with Smart Technology | Banno Technologies ','smart technology for business, business technology solutions, digital solutions, business growth, IT solutions, business automation, custom software, mobile app development, web solutions, Banno Technologies ','Discover how smart technology can help businesses improve efficiency, automate processes, enhance customer experiences, and achieve sustainable growth with reliable digital solutions.',1,1,NULL);
/*!40000 ALTER TABLE `bloglist` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type` enum('blog','project') NOT NULL,
  `name` varchar(120) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `type_slug` (`type`,`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'blog','Digital Transformation','digital-transformation',1,1,1),(2,'blog','Software Development','software-development',2,1,1),(3,'blog','Business Technology','business-technology',3,1,1),(4,'project','Travel & Mobility','travel-mobility',4,1,1),(5,'project','Education','education',5,1,1),(6,'project','Food & Hospitality','food-hospitality',6,1,1),(7,'project','Business & Marketplace','business-marketplace',7,1,1),(8,'project','Health & Wellness','health-wellness',5,1,1),(9,'project','Sports & Recreation','sports-recreation',8,1,1),(10,'project','Services','services',9,1,1);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cms_pages`
--

DROP TABLE IF EXISTS `cms_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cms_pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `content` mediumtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_key` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cms_pages`
--

LOCK TABLES `cms_pages` WRITE;
/*!40000 ALTER TABLE `cms_pages` DISABLE KEYS */;
INSERT INTO `cms_pages` VALUES (1,'Privacy Policy','privacy-policy','<p>Banno Technologies (\"we\", \"us\") respects your privacy. This policy explains what information we collect through this website and how we use it.</p>\n<h2>Information we collect</h2><ul><li>Details you submit through our enquiry forms: name, email address, phone number, subject and message.</li><li>Your name, email address and comment when you comment on a blog post.</li><li>Your email address when you subscribe to our newsletter.</li><li>Basic technical information such as IP address and browser type, used for security and spam prevention.</li></ul>\n<h2>How we use your information</h2><ul><li>To respond to your enquiries and provide quotations or support.</li><li>To publish blog comments and send newsletter updates you requested.</li><li>To protect the website against abuse.</li></ul>\n<h2>Cookies</h2><p>We use essential cookies to keep forms secure and to maintain sessions. Embedded services such as maps, videos and web fonts may set their own cookies.</p>\n<h2>Sharing</h2><p>We do not sell your personal information. We share it only with service providers who help us operate the website, or when required by law.</p>\n<h2>Retention and your rights</h2><p>We keep information only as long as needed for the purposes above. You may ask us to access, correct or delete your information.</p>\n<h2>Contact us</h2><p>Email <a href=\"mailto:info@bannotechnologies.com\">info@bannotechnologies.com</a> with any privacy question.</p>',NULL,NULL,NULL,1,1,1,'2026-12-03 11:50:01'),(2,'Terms of Service','terms-of-service','<p>By using this website you agree to these terms.</p>\n<h2>Use of the website</h2><p>You agree to use the website lawfully and not to attempt to disrupt it or gain unauthorised access.</p>\n<h2>Content</h2><p>All content on this website belongs to Banno Technologies unless stated otherwise and may not be reused without permission.</p>\n<h2>Services</h2><p>Information on this website is general. The scope, price and timeline of any project are agreed separately in writing.</p>\n<h2>External links</h2><p>We are not responsible for the content of external websites we link to.</p>\n<h2>Contact us</h2><p>Questions about these terms can be sent to <a href=\"mailto:info@bannotechnologies.com\">info@bannotechnologies.com</a>.</p>',NULL,NULL,NULL,2,1,1,'2026-12-03 11:50:01');
/*!40000 ALTER TABLE `cms_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_enquiry`
--

DROP TABLE IF EXISTS `contact_enquiry`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_enquiry` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) NOT NULL DEFAULT '',
  `subject` varchar(255) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `inquiry_status` enum('new','in_progress','resolved','closed') NOT NULL DEFAULT 'new',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `source` varchar(30) NOT NULL DEFAULT 'contact',
  `admin_notes` text DEFAULT NULL,
  `is_read` tinyint(4) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `inquiry_status` (`inquiry_status`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_enquiry`
--

LOCK TABLES `contact_enquiry` WRITE;
/*!40000 ALTER TABLE `contact_enquiry` DISABLE KEYS */;
INSERT INTO `contact_enquiry` VALUES (1,'Sumit Gupta','sumitgupta1.in@gmail.com','9746394692','html','yes','new',0,'2026-08-07 23:50:06','contact',NULL,0,NULL,NULL,NULL),(2,'Amit Gupta','sumitgupta1.in@gmail.com','9771694697','yes','test','new',1,'2026-08-08 11:01:33','contact',NULL,0,NULL,NULL,NULL),(3,'Gupta','sumitgupta1.in@gmail.com','9746394692','html','yes','new',1,'2026-08-08 11:08:09','contact',NULL,0,NULL,NULL,NULL),(4,'Gupta','sumitgupta1.in@gmail.com','9746394692','html','yes','new',1,'2026-08-08 11:09:33','contact',NULL,0,NULL,NULL,NULL),(5,'Sumit','sumitgupta1.in@gmail.com','9746394692','yes','test','new',1,'2026-08-08 11:20:24','contact',NULL,0,NULL,NULL,NULL),(6,'raju','sumitgupta1.in@gmail.com','9771694690','test','yes','new',1,'2026-08-08 11:21:46','contact',NULL,0,NULL,NULL,NULL);
/*!40000 ALTER TABLE `contact_enquiry` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `counters`
--

DROP TABLE IF EXISTS `counters`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `counters` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `section` enum('home','about','progress') NOT NULL DEFAULT 'home',
  `icon` varchar(60) DEFAULT NULL,
  `value` int(11) NOT NULL DEFAULT 0,
  `suffix` varchar(10) DEFAULT NULL,
  `label` varchar(150) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `counters`
--

LOCK TABLES `counters` WRITE;
/*!40000 ALTER TABLE `counters` DISABLE KEYS */;
INSERT INTO `counters` VALUES (1,'home','icon-complete',60,'+','Project Completed',1,1,1),(2,'home','icon-costumer',5,'k','Happy Clients Review',2,1,1),(3,'home','icon-customer',15,'+','Expert Team Members',3,1,1),(4,'home','icon-trophy',45,'+','Innovation Awards',4,1,1),(5,'about','icon-trophy',45,'+','Innovation Awards',5,1,1),(6,'about','icon-costumer',99,'%','Satisfied client',6,1,1),(7,'about','icon-rating',10,'k','worldwide reviews',7,1,1),(8,'about','icon-customer',5,'k','Happy Clients',8,1,1),(9,'progress',NULL,100,'%','Client Satisfaction',9,1,1),(10,'progress',NULL,99,'%','Project Success Rate',10,1,1),(11,'progress',NULL,100,'%','On-Time Delivery',11,1,1),(12,'progress',NULL,100,'%','Client Retention Rate',12,1,1);
/*!40000 ALTER TABLE `counters` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enquiry_history`
--

DROP TABLE IF EXISTS `enquiry_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `enquiry_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `enquiry_id` int(11) NOT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `old_status` varchar(20) DEFAULT NULL,
  `new_status` varchar(20) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `enquiry_id` (`enquiry_id`),
  KEY `admin_id` (`admin_id`),
  CONSTRAINT `fk_history_admin` FOREIGN KEY (`admin_id`) REFERENCES `tbl_login` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_history_enquiry` FOREIGN KEY (`enquiry_id`) REFERENCES `contact_enquiry` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enquiry_history`
--

LOCK TABLES `enquiry_history` WRITE;
/*!40000 ALTER TABLE `enquiry_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `enquiry_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `faq` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `service_id` int(11) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `fk_faq_service` (`service_id`),
  CONSTRAINT `fk_faq_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faq`
--

LOCK TABLES `faq` WRITE;
/*!40000 ALTER TABLE `faq` DISABLE KEYS */;
INSERT INTO `faq` VALUES (1,'Why should I choose Banno Technologies?','We focus on quality, clear communication, on-time delivery, and reliable support. Our goal is to build digital solutions that help your business grow with confidence.',1,NULL,1,1),(2,'Do you build SEO-friendly websites?','Yes. Every website we create follows modern SEO practices, responsive design, and fast loading standards to improve online visibility.',1,NULL,2,1),(3,'Can you develop both Android and iOS mobile apps?','Yes. We build high-quality mobile applications for Android, iOS, and cross-platform solutions that deliver a smooth user experience.',1,NULL,3,1),(4,'How do I get started with Banno Technologies?','Simply contact us with your project idea. We\'ll discuss your requirements, suggest the best solution, and provide a clear project plan and quotation.',1,NULL,4,1),(5,'Which technologies do you work with?','Our team works with modern technologies for web, mobile, and software development to build secure, scalable, and high-performance digital solutions.',1,NULL,5,1),(6,'Do you provide support after project delivery?','Yes. We offer maintenance, updates, bug fixes, and technical support to keep your website or application running smoothly.',1,NULL,6,1),(7,'Can you redesign my existing website or application?','Absolutely. We can improve your existing website or app with a modern design, better performance, improved security, and new features.',1,NULL,7,1),(8,'How long does it take to complete a project?','The timeline depends on the project size and features. Small websites may take a few weeks, while larger software or mobile app projects can take several months.',1,NULL,8,1),(9,'Do you offer customized IT solutions?','Yes. Every business has different needs, so we create solutions that match your goals, budget, and requirements instead of using one-size-fits-all products.',1,NULL,9,1),(10,'What services does Banno Technologies offer?','We provide custom software development, website design, mobile app development, UI/UX design, API integration, cloud solutions, and ongoing technical support to help businesses grow.',1,NULL,10,1),(11,'q','an',0,NULL,11,1),(12,'How long does website development take?','The development timeline depends on project complexity. Most business websites are completed within 2-6 weeks.',1,1,1,1),(13,'Do you provide ongoing support after project delivery?','Yes. We offer maintenance, security updates, performance optimization, and technical support after deployment.',1,1,2,1),(14,'Can you redesign my existing website?','Absolutely. We can modernize your existing website with improved design, performance, and SEO.',1,1,3,1),(15,'Will my website be mobile-friendly?','Yes. Every website we build is fully responsive and optimized for mobile, tablet, and desktop devices.',1,1,4,1),(16,'Do you develop apps for Android and iOS?','Yes. We develop high-quality mobile applications for both Android and iOS platforms based on your business requirements.',1,2,1,1),(17,'Will my app be secure and scalable?','Yes. We follow industry best practices to build secure, reliable, and scalable applications that grow with your business.',1,2,2,1),(18,'Do you provide app maintenance and updates?','Yes. We offer ongoing maintenance, performance improvements, bug fixes, and feature updates to keep your application running smoothly.',1,2,3,1),(19,'Can you publish my app on the Google Play Store and Apple App Store?','Yes. We assist with the complete deployment process and help publish your application on the Google Play Store and Apple App Store.',1,2,4,1),(20,'What types of software do you develop?','We develop custom business software, enterprise applications, CRM systems, ERP solutions, web applications, and industry-specific software tailored to your business needs.',1,3,1,1),(21,'Do you provide software maintenance and support?','Yes. We offer ongoing maintenance, updates, bug fixes, and technical support after deployment to keep your software running smoothly.',1,3,2,1),(22,'How long does software development take?','The timeline depends on the project\'s size and complexity. After understanding your requirements, we provide a detailed development schedule and regular progress updates.',1,3,3,1),(23,'Can you upgrade or modernize existing software?','Yes. We can enhance your existing software by adding new features, improving performance, updating the interface, and integrating modern technologies.',1,3,4,1),(24,'Which design tools do you use?','We primarily use industry-standard tools like Figma to create wireframes, prototypes, and high-quality UI designs for websites and mobile applications.',1,4,1,1),(25,'Do you provide design prototypes before development?','Yes. We create interactive wireframes and prototypes so you can review the design, share feedback, and approve the layout before development begins.',1,4,2,1),(26,'Can you design both websites and mobile applications?','Yes. Our team designs modern and user-friendly interfaces for business websites, web applications, Android apps, and iOS applications.',1,4,3,1),(27,'Can you redesign my existing website or app?','Yes. If your current design feels outdated or difficult to use, we can redesign it with a modern, user-friendly interface while improving the overall user experience.',1,4,4,1),(28,'Why is software testing important?','Software testing helps identify bugs, improve performance, and ensure your application works smoothly before it reaches your users.',1,5,1,1),(29,'What types of testing do you provide?','We offer functional testing, usability testing, performance testing, compatibility testing, regression testing, and basic security testing based on your project requirements. Do you offer testing before product launch? Yes. We perform complete pre-launch testing to ensure your software is stable, secure, and ready for deployment.',1,5,2,1),(30,'How Can I Find My Solution?','From personalized solutions to expert execution, we prioritize quality, reliability, and customer satisfaction in everything we do. Let us be your trusted partner in achieving success.',1,5,3,1),(31,'Which APIs can you integrate?','We integrate payment gateways, CRM systems, ERP software, social media platforms, cloud services, shipping APIs, SMS gateways, and many other third-party APIs',1,6,1,1),(32,'Can you integrate APIs with my existing website or application?','Yes. We can seamlessly integrate APIs into your existing website, web application, or mobile app without affecting its performance.',1,6,2,1),(33,'Do you develop custom APIs?','Yes. We build custom APIs tailored to your business requirements, enabling secure communication between your internal systems and external applications.',1,6,3,1),(34,'Do you provide support after integration?','Yes. We offer ongoing maintenance, monitoring, troubleshooting, and updates to ensure your API integrations continue to perform reliably.',1,6,4,1),(35,'How Can I Find My Solution?','From personalized solutions to expert execution, we prioritize quality, reliability, and customer satisfaction in everything we do. Let us be your trusted partner in achieving success.',1,5,4,1);
/*!40000 ALTER TABLE `faq` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `login_attempts`
--

DROP TABLE IF EXISTS `login_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `attempted_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `lookup` (`ip_address`,`attempted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `login_attempts`
--

LOCK TABLES `login_attempts` WRITE;
/*!40000 ALTER TABLE `login_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `login_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marquee_items`
--

DROP TABLE IF EXISTS `marquee_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `marquee_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marquee_items`
--

LOCK TABLES `marquee_items` WRITE;
/*!40000 ALTER TABLE `marquee_items` DISABLE KEYS */;
INSERT INTO `marquee_items` VALUES (1,'UI/UX Design',1,1,1),(2,'Product Design',2,1,1),(3,'Web Development',3,1,1),(4,'BRANDING',4,1,1),(5,'Cyber Security',5,1,1),(6,'Website design',6,1,1),(7,'Digital Marketing',7,1,1);
/*!40000 ALTER TABLE `marquee_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `newsletter_subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(190) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `newsletter_subscribers`
--

LOCK TABLES `newsletter_subscribers` WRITE;
/*!40000 ALTER TABLE `newsletter_subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `newsletter_subscribers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `page_key` varchar(50) DEFAULT NULL,
  `page_name` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_key` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `page_key` (`page_key`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'home','Home','Welcome to Banno Technologies','','Banno Technologies builds websites, mobile apps and custom software that help businesses grow. Based in Greater Noida, India.',1),(2,'about','About','','','',1),(3,'blog','Blog','','','',1),(4,'contact','Contact','','','',1),(5,'faq','FAQ','','','',1),(6,'services','Services','','','',1),(7,'projects','Portfolio','','','',1),(8,'team','Team','','','',1);
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `process_steps`
--

DROP TABLE IF EXISTS `process_steps`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `process_steps` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(60) DEFAULT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `process_steps`
--

LOCK TABLES `process_steps` WRITE;
/*!40000 ALTER TABLE `process_steps` DISABLE KEYS */;
INSERT INTO `process_steps` VALUES (1,'icon-complete','Choose a Service','Select the service you need, and our experts will turn your ideas into digital solutions.',1,1,1),(2,'icon-social-media-marketing','Request a Meeting','Connect with our team to explore the right technology solutions for your business.',2,1,1),(3,'icon-execution','Receive Custom Plan','Receive a strategic development plan with the right technology and implementation approach.',3,1,1),(4,'icon-results','Let’s Make it Happen','Let\'s transform your vision into secure, scalable, and high-performing software solutions.',4,1,1);
/*!40000 ALTER TABLE `process_steps` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `details` mediumtext DEFAULT NULL,
  `project_type` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `technologies` varchar(500) DEFAULT NULL,
  `client_name` varchar(150) DEFAULT NULL,
  `website_url` varchar(500) DEFAULT NULL,
  `app_url` varchar(500) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `show_on_home` tinyint(4) NOT NULL DEFAULT 1,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_project_category` (`category_id`),
  CONSTRAINT `fk_project_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'yes','test',NULL,'Web',NULL,NULL,NULL,'http://inyatri.com/','http://inyatri.com/','uploads/project/6a7b25f14588d.webp',0,'2026-08-11 19:08:57',0,1,1,NULL),(2,'y','tes',NULL,'Web',NULL,NULL,NULL,'http://inyatri.com/','http://inyatri.com/','uploads/project/6a7b659954d82.webp',0,'2026-08-11 23:40:33',0,1,1,NULL),(3,'Inyatri','A modern car rental and travel booking platform featuring self-drive cars, cab services, online reservations, and a seamless user experience.',NULL,'Web',4,NULL,NULL,'https://inyatri.com/','','uploads/project/6a7c055e9470a.png',1,'2026-08-12 11:02:14',100,1,1,NULL),(4,'GiriGiri','Riverside glamping and homestay on the banks of the river Madisalu near Brahmavar, Udupi, with cabins, a studio, tents and day visits.','<p>GiriGiri is a riverside glamping site and homestay set along the river Madisalu at Heroor, Brahmavar (Udupi district).</p>\n<h3>Stays and experiences</h3>\n<ul><li>GiriGiri Cabin, GiriGiri Studio and riverside tents</li><li>Day visits and booking of the entire property</li><li>Local breakfast, lunch and dinner</li><li>Local culture, flora and fauna</li><li>Pickup can be arranged from Udupi station, the bus stand or Mangalore airport</li></ul>','Web',6,NULL,NULL,'https://girigiri.in/','','uploads/project/6a7c0c04cb462.png',1,'2026-08-12 11:30:36',12,1,1,'2026-12-03 16:56:10'),(5,'PujariDekho','Book verified pandits for pujas in Noida, Greater Noida, Ghaziabad, Delhi and Gurugram, with fixed pricing and optional samagri kits.','<p>PujariDekho lets families book verified pandit ji for home and office rituals, with the price shown before payment.</p>\n<h3>Services</h3>\n<ul><li>Pujas such as Griha Pravesh, Satyanarayan Katha, Rudrabhishek, Sundarkand Path and Bhoomi Pujan</li><li>Optional puja samagri kit delivered with the pandit ji</li><li>Online store for religious products</li><li>Janam Kundli, daily Panchang and consultation booking</li><li>Service across Noida, Greater Noida, Ghaziabad, Delhi and Gurugram</li></ul>','Web',7,NULL,NULL,'https://pujaridekho.com/','','uploads/project/live-pujaridekho.jpg',1,'2026-08-12 11:33:09',2,1,1,'2026-12-03 16:56:10'),(6,'EMREE Prep','UAE-focused platform for medical residency preparation: EMREE exam courses, portfolio building, research support and mentorship.','<p>EMREE Prep, a unit of Dr. Afreen\'s Academy, supports applicants preparing for the UAE Medical Residency Entrance Exam and residency applications.</p>\n<h3>What it provides</h3>\n<ul><li>Live classes and self-paced MCQ study plans for the EMREE exam</li><li>Residency portfolio building and application support</li><li>Research and publication support</li><li>UAE medical internship assistance</li><li>Expert mentorship</li></ul>','Web',5,NULL,NULL,'https://emreeprep.com/','','uploads/project/live-emreeprep.jpg',1,'2026-08-12 11:35:41',4,1,1,'2026-12-03 16:56:10'),(7,'VeekayCabs Mobile App','Android app for VeekayCabs: book verified self-drive cars in Delhi NCR.','<p>The mobile companion to the VeekayCabs self-drive car rental service, available on Google Play.</p>','App',4,NULL,NULL,'https://veekaycabs.com/','https://play.google.com/store/apps/details?id=com.bannotech.veekaycab&hl=en_IN','uploads/project/6a7c0dbacd237.png',1,'2026-08-12 11:37:54',14,1,1,'2026-12-03 16:56:10'),(8,'Rental Ride','At Rental Ride, We Drive Adventures Anytime Anywhere ',NULL,'Web',4,NULL,NULL,'https://rentalride.in/','','uploads/project/6a7c0ea96ffb6.png',1,'2026-08-12 11:41:53',100,1,1,NULL),(9,'Buttonwood Edge','Independent market research boutique publishing weekly reports and analysis on promising sectors and industries.','<p>Buttonwood Edge is an independent research and consulting firm. Its name refers to the Buttonwood Agreement of 1792.</p>\n<h3>What it offers</h3>\n<ul><li>Weekly reports on potential sectors and industries</li><li>Market research and strategic consulting</li><li>Technical analysis and market oscillator products</li><li>Membership plans and a free trial report</li></ul>','Web',7,NULL,NULL,'https://buttonwoodedge.com/','','uploads/project/6a7c0f0fa8715.png',1,'2026-08-12 11:43:35',9,1,1,'2026-12-03 16:56:10'),(10,'Carandcab','Book Your Rental Car From Anywhere Today!, Book for your self drive and outstation rental car need and travel with comfort and convenience',NULL,'Web',4,NULL,NULL,'https://carandcab.com/','','uploads/project/6a7c0f93db06a.png',1,'2026-08-12 11:45:47',100,1,1,NULL),(11,'VirtuouseTek','Fueling success through strategic staffing, Tailored solutions for thriving businesses',NULL,'Web',7,NULL,NULL,'http://www.virtuoustek.com/','','uploads/project/6a7c1001caf64.png',1,'2026-08-12 11:47:37',100,1,1,NULL),(12,'Group Housing Pro','A modern real estate platform for collaborative property investment and smart group ownership.',NULL,'Web',7,NULL,NULL,'https://ghousing.in/','','uploads/project/6a7c113351eb5.png',1,'2026-08-12 11:52:43',100,1,1,NULL),(13,'InstaChef','Personal chef service in Dubai: vetted chefs prepare customised, multi-cuisine meals in your own kitchen.','<p>InstaChef connects households in Dubai with professional personal chefs who cook at home.</p>\n<h3>Highlights</h3>\n<ul><li>Customised, multi-cuisine meals chosen by the customer</li><li>Vetted chefs for a safe and hygienic experience</li><li>Meal packages and online chef booking</li><li>Mobile apps for Android and iOS</li></ul>','Web',6,NULL,NULL,'https://www.instachef.ae/','','uploads/project/6a7c1192d6332.png',1,'2026-08-12 11:54:18',5,1,1,'2026-12-03 16:56:10'),(14,'InstaChef Mobile App','Mobile app for booking a personal chef in Dubai, available for Android and iOS.','<p>The InstaChef app lets customers choose a package and book a personal chef in Dubai.</p>\n<p><a href=\"https://apps.apple.com/in/app/instachef-uae/id6443797810\">Download on the Apple App Store</a></p>','App',6,NULL,NULL,'https://www.instachef.ae/','https://play.google.com/store/apps/details?id=com.bannotech.instachef','uploads/project/6a7c1779b20ff.png',1,'2026-08-12 12:00:50',15,1,1,'2026-12-03 16:56:10'),(15,'VeekayCabs','Self-drive car rental platform for Delhi NCR with a verified fleet, transparent pricing and online booking.','<p>VeekayCabs is a self-drive car rental service in Delhi NCR. Customers search for a car, complete paperless KYC and book online, without a driver.</p>\n<h3>What the platform offers</h3>\n<ul><li>Self-drive hatchbacks, sedans, SUVs, MUVs and premium cars</li><li>Hourly and daily rental pricing shown up front</li><li>Paperless KYC and secure online payments</li><li>Verified, insured and GPS-enabled fleet</li><li>24/7 customer support and tempo traveller enquiries</li></ul>','Web',4,NULL,NULL,'https://veekaycabs.com/','','uploads/project/live-veekaycabs.jpg',1,'2026-08-12 12:02:13',1,1,1,'2026-12-03 16:56:10'),(16,'Happy Easy Rides','Self-drive car rental service with online booking in cities including Delhi NCR, Noida, Amritsar, Bengaluru, Chandigarh and Dehradun.','<p>Happy Easy Rides offers self-drive cars on rent across several Indian cities.</p>\n<h3>Highlights</h3>\n<ul><li>Search and book by location, start date and end date</li><li>Service cities include Delhi NCR, Noida, Amritsar, Bengaluru, Chandigarh and Dehradun</li><li>Clean and sanitised cars</li><li>24x7 customer support</li><li>Android app on Google Play</li></ul>','Web',4,NULL,NULL,'https://happyeasyrides.com/','','uploads/project/6a7c18ad43629.png',1,'2026-08-12 12:04:49',10,1,1,'2026-12-03 16:56:10'),(17,'Happy Easy Rides Mobile App','Android app for booking Happy Easy Rides self-drive rental cars.','<p>The mobile companion to the Happy Easy Rides self-drive car rental service, available on Google Play.</p>','App',4,NULL,NULL,'https://happyeasyrides.com/','https://play.google.com/store/apps/details?id=com.easyRides.happy_easy_rides','uploads/project/6a7c195c011f7.png',1,'2026-08-12 12:09:44',16,1,1,'2026-12-03 16:56:10'),(18,'DairyFi','Phygital marketplace that connects dairy farmers with traders and supports them with digital credit, training and expert advice.','<p>DairyFi is a digital platform focused on the livestock and dairy sector in India.</p>\n<h3>What it does</h3>\n<ul><li>Connects farmers with traders through a phygital marketplace</li><li>Loans for starting dairy farms and purchasing cattle</li><li>Training and financial literacy support</li><li>Information on livestock and dairy with expert advice</li></ul>','Web',7,NULL,NULL,'https://dairyfi.in/','','uploads/project/6a7c1e8dd45d5.png',1,'2026-08-12 12:49:41',11,1,1,'2026-12-03 16:56:10'),(19,'DairyFi Mobile App','Android app from DairyFi for buying and selling cattle from your doorstep.','<p>The DairyFi app brings cattle buying and selling to farmers’ phones. It is available on Google Play.</p>','App',7,NULL,NULL,'https://dairyfi.in/','https://play.google.com/store/apps/details?id=com.bannotechnology.dairyfi','uploads/project/6a7c1ed9c900b.png',1,'2026-08-12 12:50:57',17,1,1,'2026-12-03 16:56:10'),(20,'Dr. Afreen\'s Academy','Online academy preparing doctors and dentists for Gulf and international licensing exams including DHA, HAAD, MOH, SMLE, OMSB, QCHP and PLAB.','<p>Dr. Afreen\'s Academy is an exam preparation platform for medical professionals seeking licences in the Gulf and elsewhere.</p>\n<h3>Programmes and features</h3>\n<ul><li>Preparation for DHA, HAAD, SHA, MOH, SMLE, OMSB, QCHP, KMLE, NHRA, EMREE and PLAB</li><li>Courses for general practitioners, dentists, specialists and TCAM practitioners</li><li>Crash courses, exam demos and a free trial</li><li>Portfolio building and one-to-one consultation calls</li></ul>','Web',5,NULL,NULL,'https://drafreensacademy.com/','','uploads/project/live-drafreensacademy.jpg',1,'2026-08-12 12:53:37',3,1,1,'2026-12-03 16:56:10'),(21,'Escape Spa and Wellness','Website for a spa in Delhi with centres in Greater Kailash 2 and Sultanpur, MG Road, offering massage, body treatments and memberships.','<p>Escape Spa and Wellness is a Delhi spa with locations in Greater Kailash 2 and at MG Road, Sultanpur.</p>\n<h3>Services</h3>\n<ul><li>Massage treatments including Traditional Thai, foot reflexology and back, neck and shoulder</li><li>Body treatments including body scrubs, Shirodhara and Potli</li><li>Passiva yoga</li><li>Membership packages</li><li>Open Monday to Sunday, 11 AM to 9 PM</li></ul>','Web',8,NULL,NULL,'https://escapespaandwellness.com/',NULL,'uploads/project/live-escapespa.jpg',1,'2026-12-03 16:56:10',6,1,1,NULL),(22,'The Social Fixer','Social media management agency for small UK businesses: strategy, content, community management, paid ads and reporting.','<p>The Social Fixer is a London-based team that manages social media for small businesses across the UK.</p>\n<h3>Services</h3>\n<ul><li>Social strategy and positioning</li><li>Content creation, including short-form video</li><li>Community management</li><li>Micro-influencer partnerships</li><li>Paid social advertising</li><li>Analytics and reporting</li><li>Foundations, Growth and Premium packages</li></ul>','Web',7,NULL,NULL,'https://thesocialfixer.com/',NULL,'uploads/project/live-thesocialfixer.jpg',1,'2026-12-03 16:56:10',7,1,1,NULL),(23,'TrackingZoom','Real-time GPS tracking company in Noida, with an online store for car, bus, asset, personal and school tracking devices.','<p>TrackingZoom provides real-time GPS tracking for vehicle owners, fleet operators, schools and businesses.</p>\n<h3>Solutions</h3>\n<ul><li>Car, bus, asset, personal and school tracking</li><li>GPS trackers, dash cams and vehicle accessories sold online</li><li>Live location, trip history, geofencing and alerts</li><li>Mobile app and web dashboard</li><li>Professional installation and 24/7 support</li></ul>','Web',4,NULL,NULL,'https://trackingzoom.com/',NULL,'uploads/project/live-trackingzoom.jpg',1,'2026-12-03 16:56:10',8,1,1,NULL),(24,'Ride To Road','Self-drive car rental website for Delhi NCR, with upfront pricing, WhatsApp booking support and doorstep delivery in select areas.','<p>Ride to Road offers self-drive car rentals across Delhi NCR. Customers choose a pickup city, dates and a car, with no driver and no fixed route.</p>\n<h3>What the website offers</h3>\n<ul><li>Fleet of hatchbacks, sedans, SUVs and premium cars</li><li>Search by pickup city, date and time</li><li>Service across Noida, Greater Noida, Ghaziabad, Delhi and Gurgaon</li><li>Upfront pricing, with charges and deposits explained before booking</li><li>Booking and support on WhatsApp and phone</li><li>Doorstep delivery in select areas</li><li>Option for car owners to attach their car</li></ul>','Web',4,NULL,NULL,'https://ridetoroad.com/',NULL,'uploads/project/live-ridetoroad.jpg',1,'2026-12-03 16:56:10',13,1,1,'2026-12-03 17:35:27');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `slug` varchar(150) NOT NULL,
  `icon` varchar(60) DEFAULT NULL,
  `card_icon` varchar(60) DEFAULT NULL,
  `short_text` text DEFAULT NULL,
  `card_image` varchar(255) DEFAULT NULL,
  `detail_image` varchar(255) DEFAULT NULL,
  `intro` text DEFAULT NULL,
  `body` mediumtext DEFAULT NULL,
  `points` text DEFAULT NULL,
  `box1_title` varchar(150) DEFAULT NULL,
  `box1_text` text DEFAULT NULL,
  `box2_title` varchar(150) DEFAULT NULL,
  `box2_text` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_key` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,'Web Development','web_development','icon-ux-design','icon-social-media-marketing','We build responsive, secure, and high-performance websites that accelerate workflows, optimize operations, and drive business growth.','assets/images/services/Web-Development.webp','assets/images/services/Web-Development.webp','Every business deserves a website that is fast, reliable, and easy to use. At Banno Technologies, we create websites that represent your brand, engage your audience, and support your business goals. We believe in clean design, smooth performance, and practical solutions that make a real difference.','Whether you need a company website, an online store, or a custom web application, our team is here to turn your ideas into a modern digital experience. We focus on quality, transparency, and timely delivery so you can grow your business with confidence.','Responsive & Mobile-Friendly Design\nSEO Optimized Website Structure\nFast Loading & Secure Development\nEasy to Manage & Future Ready','Quality You Can Trust','Every project is developed with clean coding standards, modern technologies, and rigorous testing to deliver secure, reliable, and high-performing digital solutions.','Client Satisfaction Guaranteed','We prioritize clear communication, timely delivery, and long-term support to ensure every client enjoys a smooth and successful project experience.','Web Development | Banno Technologies',NULL,'We build responsive, secure, and high-performance websites that accelerate workflows, optimize operations, and drive business growth.',1,1,1),(2,'App Development','app_devlopment','icon-social-media-marketing','icon-software-development','We build high-performance Android and iOS applications with intuitive designs, seamless functionality, and scalable architecture to support your business growth.','assets/images/services/app devlopment.webp','assets/images/services/app devlopment 2.jpg','A powerful mobile app helps your business stay connected with customers anytime, anywhere. At Banno Technologies, we develop custom Android and iOS applications that are fast, secure, and easy to use. Whether you\'re launching a new app or improving an existing one, we create solutions that deliver real value for your business and users.','From planning and UI/UX design to development, testing, and deployment, we handle every stage of the app development process with precision. Our focus is on building scalable, high-performance mobile applications that provide a seamless user experience across all devices while supporting your long-term business growth.','Custom Android & iOS Applications\nUser-Friendly & Responsive Design\nSecure, Scalable & High Performance\nSmooth User Experience Across Devices','Quality You Can Trust','Every project is developed with clean coding standards, modern technologies, and rigorous testing to deliver secure, reliable, and high-performing digital solutions.','Client Satisfaction Guaranteed','We prioritize clear communication, timely delivery, and long-term support to ensure every client enjoys a smooth and successful project experience.','App Development | Banno Technologies',NULL,'We build high-performance Android and iOS applications with intuitive designs, seamless functionality, and scalable architecture to support your business growth.',2,1,1),(3,'Software Development','software_development','icon-financial-risk','icon-code','We build custom software solutions that streamline business processes, improve efficiency, and support long-term growth.','assets/images/services/software devlopment.jpg','assets/images/services/software devlopment.jpg','Every business has unique challenges, and the right software can make all the difference. At Banno Technologies, we develop custom software solutions that simplify operations, improve productivity, and support business growth. Our team focuses on building secure, scalable, and high-performing applications tailored to your specific requirements.','From planning and development to testing and deployment, we follow a structured process to deliver reliable software that meets your business goals. Whether you need enterprise software, business management systems, or custom applications, we create solutions that are easy to use, future-ready, and built to grow with your business.','Custom Software Solutions\nSecure & Scalable Development\nHigh Performance & Reliability\nFuture-Ready Business Applications','Quality You Can Trust','Every project is developed with clean coding standards, modern technologies, and rigorous testing to deliver secure, reliable, and high-performing digital solutions.','Client Satisfaction Guaranteed','We prioritize clear communication, timely delivery, and long-term support to ensure every client enjoys a smooth and successful project experience.','Software Development | Banno Technologies',NULL,'We build custom software solutions that streamline business processes, improve efficiency, and support long-term growth.',3,1,1),(4,'UI/UX Design','ui_ux_design','icon-ux-design','icon-ux-design','We design intuitive, user-friendly, and visually engaging interfaces that deliver seamless digital experiences across web and mobile platforms.','assets/images/services/ux and ui img .jpg','assets/images/services/ux and ui.jpg','A great design is more than just attractive visuals—it\'s about creating an experience that feels simple, intuitive, and enjoyable. At Banno Technologies, we design user interfaces that not only look modern but also make it easy for your customers to interact with your website or application. Every design is crafted with your business goals and users\' needs in mind.','Our UI/UX design process combines creativity, research, and usability to deliver engaging digital experiences. From wireframes and prototypes to the final design, we focus on building interfaces that are visually appealing, easy to navigate, and fully responsive across all devices. The result is a seamless experience that keeps users engaged and builds trust in your brand.','Simple & User-Friendly Design\nResponsive Across All Devices\nModern & Engaging Interfaces\nDesigned for Better User Experience','Quality You Can Trust','Every project is developed with clean coding standards, modern technologies, and rigorous testing to deliver secure, reliable, and high-performing digital solutions.','Client Satisfaction Guaranteed','We prioritize clear communication, timely delivery, and long-term support to ensure every client enjoys a smooth and successful project experience.','UI/UX Design | Banno Technologies',NULL,'We design intuitive, user-friendly, and visually engaging interfaces that deliver seamless digital experiences across web and mobile platforms.',4,1,1),(5,'Software Testing','software_testing','icon-promotion','icon-product-design','Our skilled QA engineers ensure reliable, high-quality software through comprehensive testing, helping reduce bugs and accelerate product delivery.','assets/images/services/software testing.jpg','assets/images/services/software testing.jpg','A reliable software product is built through thorough testing and quality assurance. At Banno Technologies, we help businesses identify bugs, improve performance, and ensure every application works smoothly before it reaches users. Our testing process focuses on delivering stable, secure, and high-quality software that provides a seamless user experience.','Our team performs comprehensive testing to verify functionality, usability, performance, compatibility, and security across different devices and platforms. By detecting issues early and ensuring every feature works as expected, we help you launch software with confidence while reducing risks and improving overall reliability.','Comprehensive Software Quality Testing\nAccurate Bug Detection & Fix Validation\nPerformance, Security & Compatibility Testing\nReliable, Stable & Error-Free Software','Quality You Can Trust','Every project is developed with clean coding standards, modern technologies, and rigorous testing to deliver secure, reliable, and high-performing digital solutions.','Client Satisfaction Guaranteed','We prioritize clear communication, timely delivery, and long-term support to ensure every client enjoys a smooth and successful project experience.','Software Testing | Banno Technologies',NULL,'Our skilled QA engineers ensure reliable, high-quality software through comprehensive testing, helping reduce bugs and accelerate product delivery.',5,1,1),(6,'API Integration','api_integration','icon-monitor','icon-promotion-1','We design and integrate secure APIs that connect your applications, automate workflows, and reduce development time and costs.','assets/images/services/api integration.jpg','assets/images/services/api integration.jpg','Modern businesses rely on multiple applications and platforms to manage their operations. At Banno Technologies, we provide seamless API integration services that connect your software, websites, and third-party applications, allowing them to communicate efficiently and share data in real time.','Whether you need payment gateway integration, CRM connectivity, social media APIs, cloud services, or custom API development, our team ensures secure, reliable, and scalable integrations. We focus on improving automation, reducing manual work, and creating a smooth digital experience that supports your business growth.','Secure & Reliable API Integration\nEasy Third-Party System Integration\nFast & Real-Time Data Exchange\nScalable & Future-Ready Solutions','Quality You Can Trust','Every project is developed with clean coding standards, modern technologies, and rigorous testing to deliver secure, reliable, and high-performing digital solutions.','Client Satisfaction Guaranteed','We prioritize clear communication, timely delivery, and long-term support to ensure every client enjoys a smooth and successful project experience.','API Integration | Banno Technologies',NULL,'We design and integrate secure APIs that connect your applications, automate workflows, and reduce development time and costs.',6,1,1);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

ALTER TABLE `services` ADD `image_section_title` varchar(150) DEFAULT NULL AFTER `box2_text`;
INSERT INTO `services`
(`id`,`title`,`slug`,`icon`,`card_icon`,`short_text`,`card_image`,`detail_image`,`intro`,`body`,`points`,`box1_title`,`box1_text`,`box2_title`,`box2_text`,`image_section_title`,`meta_title`,`meta_key`,`meta_description`,`sort_order`,`is_published`,`status`)
VALUES
(7,'Social Media Handling & Management','social-media-management','icon-social-media-marketing','icon-social-media-marketing','End-to-end social media management, from content planning and creative design to scheduling, audience engagement, and brand growth.','assets/images/resources/why-choose-one-img-1.jpg','assets/images/resources/why-choose-one-img-1.jpg','We provide end-to-end social media management services, including content planning, creative design, post scheduling, audience engagement, and brand growth across social media platforms.','We build a consistent social media presence by aligning content and publishing with your brand voice. Our team coordinates creative development, schedules posts, and supports audience engagement across your social platforms.','Content planning\nCreative design\nPost scheduling\nAudience engagement\nBrand growth across social media platforms','Content Planning & Creative Design','Create platform-ready content that reflects your brand voice and supports your communication goals.','Scheduling & Audience Engagement','Plan consistent publishing and engage with your audience across the social platforms you use.','Social Media Management & Creative Work','Social Media Management | Banno Technologies','social media management, social media handling, content planning, creative design, audience engagement','End-to-end social media management, including content planning, creative design, post scheduling, and audience engagement.',7,1,1);

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text DEFAULT NULL,
  PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES ('about_highlight','Digital Solutions'),('about_image1','assets/images/resources/about-one-img-1.jpg'),('about_image2','assets/images/resources/about-one-img-2.jpg'),('about_point1_text','Our commitment to innovation, quality, and customer satisfaction drives us to deliver technology solutions that help businesses grow and succeed.'),('about_point1_title','Award-Winning Company.'),('about_point2_text','Backed by industry-recognized standards and best practices, we deliver secure, reliable, and high-quality technology solutions that businesses can trust with confidence.'),('about_point2_title','Certified Company'),('about_text','At Banno Technologies, we empower businesses with innovative software solutions that accelerate digital transformation. From custom software and web applications to mobile apps, cloud services, and enterprise platforms, we deliver secure, scalable, and user-focused solutions that drive growth and long-term success.'),('about_title','Transforming Ideas into Powerful'),('active_clients','120'),('active_clients_label','Happy Clients'),('address','O-708, Gaur City Center, Greater Noida, UP - 201318'),('author_name','Founder & CEO, Banno Technologies'),('author_quote','We believe every business deserves technology that is simple, reliable, and built for growth. Our mission is to deliver digital solutions that create real value for our clients.'),('clients_count','120'),('clients_label','Happy Clients'),('clients_suffix','+'),('comments_require_approval','0'),('contact_success_message','Thank you for reaching out. Our team has received your message and will get back to you shortly.'),('conversation_text','Have a project in mind? Connect with our experts for reliable IT solutions and professional support.'),('copyright','© 2026 Banno Technologies All Rights Reserved.'),('cta_highlight','Technology'),('cta_image','assets/images/resources/contact-one-img-1.jpg'),('cta_text','Ready to transform your ideas into reality? Connect with our experts for reliable software development, web solutions, mobile apps, and digital innovation.'),('cta_title','Let\'s Grow Your Business With'),('email','info@bannotechnologies.com'),('experience_label','Years of Experience'),('experience_years','5'),('favicon','assets/images/favicons/bt_fav_icon.png'),('footer_about','We help businesses grow with custom software, websites, and mobile apps that are reliable, scalable, and built for long-term success.'),('founder_image','assets/images/resources/founder.jpg'),('founder_name','Akhilanand Mishra'),('founder_signature',''),('founder_title','CEO, Founder'),('getstarted_text','Have an idea for your next digital project? Contact our experts today and let\'s build a solution that drives your business forward.'),('hero_highlight','great team'),('hero_image','assets/images/resources/hero section banner img.png'),('hero_subtitle','Best it Solution Service'),('hero_text','We help build and manage a team of world-class developers to bring your vision to life'),('hero_title','Great custom software is built by'),('hero_video',''),('home_projects_limit','6'),('logo','assets/images/resources/logo.png'),('map_embed_url','https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3502.371398180763!2d77.38081207528849!3d28.61862897567227!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce95edf8a7537%3A0xccaa7f13f4d89ebe!2sBANNO%20TECHNOLOGY!5e0!3m2!1sen!2sin!4v1782906069340!5m2!1sen!2sin'),('newsletter_text','Get the latest technology updates, industry insights, and company news delivered to your inbox.'),('newsletter_title','Subscribe to Our Newsletter'),('phone','+91 7007357316'),('projects_page_limit','9'),('sidebar_about','We build innovative websites, mobile apps, and custom software that help businesses grow faster, work smarter, and stay ahead in the digital world.'),('site_name','Banno Technologies'),('social_facebook','https://www.facebook.com/bannotechnology/'),('social_instagram','https://www.instagram.com/bannotechnologies/'),('social_linkedin','https://www.linkedin.com/company/banno-technologies/'),('social_twitter',''),('video_url',''),('testimonials_note',''),('welcome_text',''),('why_badge','24/7 Customer Service'),('why_highlight','Reliable IT Solutions'),('why_image1','assets/images/resources/why-choose-one-img-1.jpg'),('why_image2','assets/images/resources/why-choose-one-img-2.jpg'),('why_text','We combine innovation, technical expertise, and a client-first approach to deliver secure, scalable, and high-performance digital solutions that help businesses grow, improve efficiency, and achieve long-term success.'),('why_title','Empowering Businesses With Smart &');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `class` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `students`
--

LOCK TABLES `students` WRITE;
/*!40000 ALTER TABLE `students` DISABLE KEYS */;
/*!40000 ALTER TABLE `students` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tbl_login`
--

DROP TABLE IF EXISTS `tbl_login`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Super Admin','Admin','Editor') DEFAULT 'Admin',
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `last_login` datetime DEFAULT NULL,
  `last_ip` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `remember_token` varchar(64) DEFAULT NULL,
  `remember_expires` datetime DEFAULT NULL,
  `permissions` varchar(255) DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_login`
--

LOCK TABLES `tbl_login` WRITE;
/*!40000 ALTER TABLE `tbl_login` DISABLE KEYS */;
INSERT INTO `tbl_login` VALUES (1,'BTM001','Sumit','admin@gmail.com','$2y$10$e3QXHGLFqFSD5ZYHCqcZr.0Hi4b1HYUiNz9i5vYu7goCcx8uySC.G','Super Admin','uploads/admin/founder.jpg',1,NULL,NULL,'2026-08-05 12:39:59','2026-08-05 12:39:59',NULL,NULL,NULL,NULL);
/*!40000 ALTER TABLE `tbl_login` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team`
--

DROP TABLE IF EXISTS `team`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `team` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `role` varchar(255) NOT NULL,
  `skills` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `linkedin` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `facebook` varchar(500) DEFAULT NULL,
  `twitter` varchar(500) DEFAULT NULL,
  `pinterest` varchar(500) DEFAULT NULL,
  `instagram` varchar(500) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team`
--

LOCK TABLES `team` WRITE;
/*!40000 ALTER TABLE `team` DISABLE KEYS */;
INSERT INTO `team` VALUES (1,'Sumit Gupta','uploads/team/6a748627ea62f.jpg','team','C++ java, ','ye','https://linkedin.com/in/sumit-kumar-gupta-a83920282',0,'2026-08-06 12:30:53',NULL,NULL,NULL,NULL,1,1),(2,'Akhilanand Mishra','uploads/team/6a75c3c70f0ee.jpg','Founder & CEO ','Web Developmen , Web Design, Digital Marketing, Java, C++','As the CEO of Banno Tech Services Private Limited, I lead a dynamic team in offering comprehensive web development and digital marketing services that cater to businesses looking to enhance their online presence. Our goal at Banno Tech is to create cutting-edge websites and craft data-driven marketing strategies that empower our clients to grow, engage, and succeed in an increasingly competitive digital landscape. ','https://www.linkedin.com/in/akhilanandmishra/',0,'2026-08-07 11:38:47',NULL,NULL,NULL,NULL,2,1),(3,'Akhilanand Mishra','uploads/team/6a7c3d33f0d0e.jpg','Founder & CEO ','Web Developmen , Web Design, Digital Marketing, Java, C++','As the CEO of Banno Tech Services Private Limited, I lead a dynamic team in offering comprehensive web development and digital marketing services that cater to businesses looking to enhance their online presence. Our goal at Banno Tech is to create cutting-edge websites and craft data-driven marketing strategies that empower our clients to grow, engage, and succeed in an increasingly competitive digital landscape. ','https://www.linkedin.com/in/akhilanandmishra/',1,'2026-08-07 11:43:38',NULL,NULL,NULL,NULL,3,1),(4,'Prince Kushwah','uploads/team/6a7c3dc6d7ca4.jpg','Web Devlopment , Team Lead','Web Development, React-js, Javascript, SQL','I am dedicated to contributing to the success of the company. Proficient in utilizing the latest technologies and frameworks. Eager to be a valuable asset in a collaborative and growth-oriented environment.','https://www.linkedin.com/in/prince-kushwah-8944b328a/',1,'2026-08-12 09:32:54',NULL,NULL,NULL,NULL,4,1);
/*!40000 ALTER TABLE `team` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tech_items`
--

DROP TABLE IF EXISTS `tech_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tech_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_name` varchar(60) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tech_items`
--

LOCK TABLES `tech_items` WRITE;
/*!40000 ALTER TABLE `tech_items` DISABLE KEYS */;
INSERT INTO `tech_items` VALUES (1,'Backend','Node.js','assets/images/tech/NodeJS.svg',1,1,1),(2,'Backend','Java','assets/images/tech/Java.svg',2,1,1),(3,'Backend','Microsoft .NET','assets/images/tech/AspNET.svg',3,1,1),(4,'Backend','.NET Core','assets/images/tech/NETCore.svg',4,1,1),(5,'Backend','PHP','assets/images/tech/PHP.svg',5,1,1),(6,'Backend','Python','assets/images/tech/Python.svg',6,1,1),(7,'Backend','Ruby on Rails','assets/images/tech/RubyOnRails.svg',7,1,1),(8,'Backend','Go','assets/images/tech/Go.svg',8,1,1),(9,'Frontend','flutter','assets/images/tech/flutter.png',9,1,1),(10,'Frontend','html','assets/images/tech/html.png',10,1,1),(11,'Frontend','JavaScript','assets/images/tech/JavaScript.svg',11,1,1),(12,'Frontend','Electron','assets/images/tech/Electron.svg',12,1,1),(13,'Frontend','React','assets/images/tech/React.svg',13,1,1),(14,'Frontend','TypeScript','assets/images/tech/TypeScript.svg',14,1,1),(15,'Frontend','Xamarin','assets/images/tech/Xamarin.svg',15,1,1),(16,'Frontend','Vue','assets/images/tech/Vue.svg',16,1,1),(17,'Frontend','ReactNative','assets/images/tech/ReactNative.svg',17,1,1),(18,'Frontend','AngularJS','assets/images/tech/AngularJS.svg',18,1,1),(19,'Frontend','Adnroid','assets/images/tech/Adnroid.svg',19,1,1),(20,'Frontend','wpf','assets/images/tech/WPF.svg',20,1,1),(21,'Frontend','iOS','assets/images/tech/iOS.svg',21,1,1),(22,'Frontend','Unity','assets/images/tech/Unity.svg',22,1,1),(23,'Database','MySQL','assets/images/tech/MySQL.svg',23,1,1),(24,'Database','Group','assets/images/tech/Group 32.svg',24,1,1),(25,'Database','Cloudera','assets/images/tech/Cloudera.svg',25,1,1),(26,'Database','CosmosDB','assets/images/tech/CosmosDB.svg',26,1,1),(27,'Database','RethinkDB','assets/images/tech/RethinkDB.svg',27,1,1),(28,'CMS','Successfactors','assets/images/tech/Successfactors.svg',28,1,1),(29,'CMS','Wordpress','assets/images/tech/Wordpress.svg',29,1,1),(30,'CMS','Magento','assets/images/tech/Magento.svg',30,1,1),(31,'CMS','Canvas','assets/images/tech/Canvas.svg',31,1,1),(32,'CMS','Litmus','assets/images/tech/Litmus.svg',32,1,1),(33,'Cloud','GoogleCloud','assets/images/tech/GoogleCloud.svg',33,1,1),(34,'Cloud','twilio','assets/images/tech/twilio.svg',34,1,1),(35,'Cloud','Algolia','assets/images/tech/Algolia.svg',35,1,1),(36,'Testing','SoupUI','assets/images/tech/SoupUI.svg',36,1,1),(37,'Testing','Mochas','assets/images/tech/Mochas.svg',37,1,1),(38,'Testing','Appium','assets/images/tech/Appium.svg',38,1,1),(39,'Testing','Hoverfly','assets/images/tech/Hoverfly.svg',39,1,1),(40,'DevOps','TravisCI','assets/images/tech/TravisCI.svg',40,1,1),(41,'DevOps','CircleCI','assets/images/tech/CircleCI.svg',41,1,1),(42,'DevOps','Codeship','assets/images/tech/Codeship.svg',42,1,1),(43,'DevOps','gradle','assets/images/tech/gradle.svg',43,1,1),(44,'Ui/Ux Design','Figma','assets/images/tech/Figma.png',44,1,1),(45,'Ui/Ux Design','photoshop','assets/images/tech/photoshop.png',45,1,1);
/*!40000 ALTER TABLE `tech_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `designation` varchar(200) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_published` tinyint(4) NOT NULL DEFAULT 1,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Rahul Sharma','Noida',NULL,'We needed a proper website for our store and Banno had it ready in about three weeks. They explained things in plain language, which helped a lot because I\'m not technical. A couple of small changes took an extra day or two, but nothing that bothered us.',5,1,1,1),(2,'Priya Verma','Delhi',NULL,'They replaced our messy spreadsheets with a simple internal tool. It took a few rounds of feedback to get the reports right, but the team stayed patient and always picked up the phone. We use it every single day now.',5,2,1,1),(3,'Amit Kumar','Greater Noida',NULL,'Got our appointment booking site built here. The design is clean and it opens fast on phones. I would have liked a bit more updates in the first week, but after that everything went smoothly.',4,3,1,1),(4,'Neha Singh','Lucknow',NULL,'Our app went live on both Android and iPhone. There were a few small bugs after launch and they fixed them quickly without any back and forth. Happy with how it turned out.',5,4,1,1),(5,'Vikram Malhotra','Gurugram',NULL,'We were redoing an old website and they actually listened to what we disliked about it. The new pages are easy for my team to update on our own, so we don\'t have to keep calling them for small edits.',5,5,1,1),(6,'Sana Khan','Kanpur',NULL,'I run a one-person business and my budget was tight. They suggested a simpler plan instead of pushing extras on me, which I appreciated. The site looks neat and enquiries have started coming through the contact form.',4,6,1,1);
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Remove confirmed test/dummy records from fresh installs.
DELETE FROM `blog_comments` WHERE `message` IN ('tes', 'test', 'yes') OR `name` = 'Sumit Gupta';
DELETE FROM `bloglist` WHERE `status` = 0 OR `blog_title` LIKE 'Lorem%' OR LOWER(TRIM(`Blog_content`)) = '<p>yes</p>';
DELETE FROM `projects` WHERE `status` = 0 OR LOWER(TRIM(`title`)) IN ('yes', 'y') OR LOWER(TRIM(`description`)) IN ('test', 'tes');
DELETE FROM `contact_enquiry` WHERE LOWER(TRIM(`subject`)) IN ('html', 'yes', 'test') OR LOWER(TRIM(`message`)) IN ('yes', 'test', 'html');
DELETE FROM `team` WHERE `status` = 0 OR LOWER(TRIM(`name`)) = 'sumit gupta' OR LOWER(TRIM(`description`)) = 'ye';
DELETE FROM `faq` WHERE LOWER(TRIM(`question`)) = 'q' OR LOWER(TRIM(`answer`)) = 'an';
UPDATE `faq` SET `answer` = 'We offer functional, usability, performance, compatibility, regression, and basic security testing based on your project requirements.' WHERE `id` = 29;
DELETE FROM `testimonials`;
DELETE FROM `counters` WHERE `section` IN ('home', 'about');
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('address', 'Sector 4, Gaur City, Greater Noida, U.P. 201308'),
('active_clients', '100'), ('active_clients_suffix', '+'), ('active_clients_label', 'Happy Clients'),
('clients_count', '100'), ('clients_suffix', '+'), ('clients_label', 'Happy Clients')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);
INSERT INTO `projects`
(title, description, details, project_type, category_id, technologies, client_name, website_url, app_url, image, status, created_at, sort_order, show_on_home, is_published)
VALUES
('UDTTA', 'Official website for the Udupi District Table Tennis Association, promoting excellence in table tennis through competitive events, training, and community initiatives.', 'Built a modern association website for UDTTA to present the organization, table tennis activities, competitive events, training opportunities, and community news. The platform provides clear public information and a straightforward way for players and supporters to engage with the association.', 'Web', 9, 'Website Development, Events, Sports Community', 'Udupi District Table Tennis Association', 'https://www.udtta.org/', NULL, 'uploads/project/live-udtta-screenshot.png', 1, NOW(), 4, 1, 1);
UPDATE `projects` SET `category_id` = 10 WHERE `title` = 'The Social Fixer';
INSERT INTO `projects`
(title, description, details, project_type, category_id, technologies, client_name, website_url, app_url, image, status, created_at, sort_order, show_on_home, is_published)
VALUES
('CareerBuilders', 'Education and placement website presenting a B.Tech program, courses, blog and admission enquiries.', 'Built the CareerBuilders website to present its B.Tech program with placement support, course information and blog content, with contact and enquiry options for students and parents.', 'Web', 5, 'Website Development, Education, Lead Enquiry', 'CareerBuilders', 'https://careerbuilders.in/', NULL, 'uploads/project/live-careerbuilders.jpg', 1, NOW(), 20, 1, 1),
('Wynnd Hotel & Banquets', 'Website for a group of hotels and banquet venues in Noida and Ghaziabad.', 'Built the Wynnd Hotel & Banquets website to showcase its hotels and banquet venues in Noida and Ghaziabad, with venue pages, a blog and contact options for booking enquiries.', 'Web', 6, 'Website Development, Hospitality, Booking Enquiry', 'Wynnd Hotel & Banquets', 'https://www.wynndhotels.com/', NULL, 'uploads/project/live-wynnd-hotels.jpg', 1, NOW(), 21, 1, 1),
('White Plum Wellness', 'Website for a wellness, skin and beauty clinic with services, packages and appointment booking.', 'Built the White Plum Wellness website to present the clinic''s skin, hair and laser services, concerns, packages and clinic locations, with appointment booking and WhatsApp contact.', 'Web', 8, 'Website Development, Healthcare, Appointment Booking', 'White Plum Wellness', 'https://whiteplumwellness.com/', NULL, 'uploads/project/live-white-plum-wellness.jpg', 1, NOW(), 22, 1, 1),
('Bin It Smartly', 'Interactive waste-sorting game that teaches people to put each item in the right bin.', 'Built Bin It Smartly, a browser-based waste-sorting game where players place items into the correct bins, making workplace recycling and safety awareness engaging.', 'Web', 10, 'Web Game, HTML5, Sustainability', NULL, NULL, NULL, 'uploads/project/live-bin-it-smartly.jpg', 1, NOW(), 23, 1, 1);
UPDATE `settings` SET `setting_value` = '' WHERE `setting_key` = 'why_badge';

-- Dump completed
