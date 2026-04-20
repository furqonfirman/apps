/*
SQLyog Ultimate v11.11 (64 bit)
MySQL - 5.5.56-log : Database - rssh_new_app
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`rssh_new_app` /*!40100 DEFAULT CHARACTER SET latin1 */;

USE `rssh_new_app`;

/*Table structure for table `user_master_module` */

DROP TABLE IF EXISTS `user_master_module`;

CREATE TABLE `user_master_module` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_module` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `aktif` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_um_aktif_urutan` (`aktif`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*Data for the table `user_master_module` */

insert  into `user_master_module`(`id`,`nama_module`,`deskripsi`,`aktif`) values (1,'REKAM-MEDIS','REKAM-MEDIS',1),(2,'ADMINISTRATOR','ADMINISTRATOR',1),(3,'SATU-SEHAT','SATU-SEHAT',1),(4,'HUMAS','HUMAS',1);

/*Table structure for table `user_master_permission` */

DROP TABLE IF EXISTS `user_master_permission`;

CREATE TABLE `user_master_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_permission` varchar(20) NOT NULL,
  `deskripsi` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_permission_kode` (`kode_permission`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

/*Data for the table `user_master_permission` */

insert  into `user_master_permission`(`id`,`kode_permission`,`deskripsi`) values (1,'CREATE','CREATE'),(2,'UPDATE','UPDATE'),(3,'READ','READ'),(4,'DELETE','DELETE'),(5,'APPROVE','APPROVE');

/*Table structure for table `user_master_role` */

DROP TABLE IF EXISTS `user_master_role`;

CREATE TABLE `user_master_role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_role` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `aktif` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

/*Data for the table `user_master_role` */

insert  into `user_master_role`(`id`,`nama_role`,`deskripsi`,`aktif`) values (1,'REKAM MEDIS','REKAM MEDIS','1'),(2,'SIM-IT','SIM-IT','1'),(4,'SUPERADMIN','ALL','1'),(6,'KEAMANAN','KEAMANAN','1');

/*Table structure for table `user_module_sub` */

DROP TABLE IF EXISTS `user_module_sub`;

CREATE TABLE `user_module_sub` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `master_module_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `nama_sub_module` varchar(255) NOT NULL,
  `url` varchar(255) NOT NULL,
  `keterangan` varchar(255) NOT NULL,
  `urutan` varchar(255) NOT NULL,
  `level` int(11) NOT NULL DEFAULT '0',
  `aktif` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ums_module_aktif_urutan` (`master_module_id`,`aktif`,`urutan`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=latin1;

/*Data for the table `user_module_sub` */

insert  into `user_module_sub`(`id`,`master_module_id`,`parent_id`,`nama_sub_module`,`url`,`keterangan`,`urutan`,`level`,`aktif`) values (1,1,0,'LAPORAN','#','LAPORAN','1',0,1),(2,1,1,'DIAGNOSA PASIEN','laporan_diagnosis_pasien.php','DIAGNOSA PASIEN','1.1',1,1),(3,2,NULL,'HAK AKSES USER','#','HAK AKSES ','2',0,1),(4,2,3,'SETTING GROUP AKSES','hak_akses_group.php','SETTING GROUP AKSES','2.1',1,1),(7,2,3,'TAMBAH USER KE GROUP','user_to_group.php','TAMBAH USER KE GROUP','2.2',1,1),(8,2,NULL,'MASTER','#','MASTER','4',0,1),(9,2,8,'MODUL','master_modul.php','MASTER','4.1',1,1),(10,2,8,'MENU/SUB MENU','master_menu.php','MASTER','4.2',1,1),(11,2,8,'PERMISSION','master_permission.php','MASTER','4.3',1,1),(13,2,8,'GROUP','group_akses.php','HAK AKSES BY GROUP ROLES','4.4',1,1),(21,2,0,'WHATSAPP','#','WHATSAPP','1',0,1),(22,2,21,'TEMPLATE MESSAGE','template_message.php','TEMPLATE MESSAGE WA','1.1',1,1),(23,2,21,'CATEGORY MESSAGE','category_message.php','CATEGORY MESSAGE','1.2',1,0),(24,4,0,'WHATSAPP','#','WHATSAPP','1',0,1),(25,4,24,'CATEGORY','category_message.php','CATEGORY','1.1',1,1),(26,4,24,'TEMPLATE','template_message.php','TEMPLATE','1.2',1,1),(27,4,0,'LAPORAN','#','LAPORAN','2',0,1),(28,4,27,'ULTAH PEGAWAI','ultah_pegawai.php','ULTAH PEGAWAI','2.1',1,1);

/*Table structure for table `user_role` */

DROP TABLE IF EXISTS `user_role`;

CREATE TABLE `user_role` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pegawai_id` int(11) NOT NULL,
  `master_role_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=latin1;

/*Data for the table `user_role` */

insert  into `user_role`(`id`,`pegawai_id`,`master_role_id`) values (1,1296,4),(9,320,2),(13,735,1);

/*Table structure for table `user_role_access` */

DROP TABLE IF EXISTS `user_role_access`;

CREATE TABLE `user_role_access` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `master_role_id` int(11) NOT NULL,
  `module_sub_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=150 DEFAULT CHARSET=latin1;

/*Data for the table `user_role_access` */

insert  into `user_role_access`(`id`,`master_role_id`,`module_sub_id`) values (1,4,1),(3,4,3),(4,4,4),(5,4,7),(6,4,5),(8,4,8),(9,4,9),(10,4,10),(11,4,11),(63,6,6),(86,6,2),(97,4,21),(106,4,23),(111,4,22),(113,4,13),(114,4,6),(116,2,1),(117,2,2),(118,2,5),(119,2,6),(120,4,24),(124,4,26),(125,4,27),(127,4,28),(131,4,2),(134,4,25),(135,1,1),(136,1,2),(137,2,3),(138,2,7),(139,2,4),(140,2,8),(141,2,13),(142,2,11),(143,2,24),(144,2,25),(145,2,26),(146,2,27),(147,2,28),(148,2,9),(149,2,10);

/*Table structure for table `user_role_module` */

DROP TABLE IF EXISTS `user_role_module`;

CREATE TABLE `user_role_module` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `master_role_id` int(11) NOT NULL,
  `master_module_id` int(11) NOT NULL,
  `aktif` int(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;

/*Data for the table `user_role_module` */

insert  into `user_role_module`(`id`,`master_role_id`,`master_module_id`,`aktif`) values (1,4,1,1),(2,4,1,1),(3,1,1,1),(4,1,1,1),(5,2,1,1),(6,2,1,1),(7,3,1,1),(8,3,1,1),(9,4,2,1),(10,4,2,1);

/*Table structure for table `user_role_permission` */

DROP TABLE IF EXISTS `user_role_permission`;

CREATE TABLE `user_role_permission` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `master_role_id` int(11) NOT NULL,
  `permission_id` int(11) NOT NULL,
  `sub_module_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_urp_role_sub_permission` (`master_role_id`,`sub_module_id`,`permission_id`)
) ENGINE=InnoDB AUTO_INCREMENT=439 DEFAULT CHARSET=latin1;

/*Data for the table `user_role_permission` */

insert  into `user_role_permission`(`id`,`master_role_id`,`permission_id`,`sub_module_id`) values (389,1,1,2),(390,1,2,2),(391,1,3,2),(392,1,4,2),(393,1,5,2),(340,2,3,2),(399,2,1,4),(400,2,2,4),(401,2,3,4),(402,2,4,4),(403,2,5,4),(341,2,3,6),(394,2,1,7),(395,2,2,7),(396,2,3,7),(397,2,4,7),(398,2,5,7),(429,2,1,9),(430,2,2,9),(431,2,3,9),(432,2,4,9),(433,2,5,9),(434,2,1,10),(435,2,2,10),(436,2,3,10),(437,2,4,10),(438,2,5,10),(409,2,1,11),(410,2,2,11),(411,2,3,11),(412,2,4,11),(413,2,5,11),(404,2,1,13),(405,2,2,13),(406,2,3,13),(407,2,4,13),(408,2,5,13),(414,2,1,25),(415,2,2,25),(416,2,3,25),(417,2,4,25),(418,2,5,25),(419,2,1,26),(420,2,2,26),(421,2,3,26),(422,2,4,26),(423,2,5,26),(424,2,1,28),(425,2,2,28),(426,2,3,28),(427,2,4,28),(428,2,5,28),(377,4,1,2),(378,4,2,2),(379,4,3,2),(380,4,4,2),(1,4,1,4),(2,4,2,4),(3,4,3,4),(4,4,4,4),(332,4,1,6),(333,4,2,6),(334,4,3,6),(335,4,4,6),(7,4,1,7),(8,4,2,7),(9,4,3,7),(10,4,4,7),(11,4,1,9),(12,4,2,9),(13,4,3,9),(14,4,4,9),(15,4,1,10),(16,4,2,10),(17,4,3,10),(18,4,4,10),(19,4,1,11),(20,4,2,11),(21,4,3,11),(22,4,4,11),(328,4,1,13),(329,4,2,13),(330,4,3,13),(331,4,4,13),(319,4,1,22),(320,4,2,22),(321,4,3,22),(322,4,4,22),(301,4,1,23),(302,4,2,23),(303,4,3,23),(304,4,4,23),(386,4,1,25),(387,4,2,25),(388,4,3,25),(356,4,1,26),(357,4,2,26),(358,4,3,26),(359,4,4,26),(365,4,1,28),(366,4,2,28),(367,4,3,28),(368,4,4,28),(237,6,3,2),(154,6,3,6);

/*Table structure for table `wa_category` */

DROP TABLE IF EXISTS `wa_category`;

CREATE TABLE `wa_category` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

/*Data for the table `wa_category` */

insert  into `wa_category`(`id`,`category_name`,`description`) values (1,'birthday','birthday'),(4,'reminder','reminder');

/*Table structure for table `wa_message` */

DROP TABLE IF EXISTS `wa_message`;

CREATE TABLE `wa_message` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pegawai_id` int(11) NOT NULL,
  `template_id` int(11) NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(100) NOT NULL,
  `status` enum('terkirim','gagal') NOT NULL,
  `response_full` text,
  `status_code` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=latin1;

/*Data for the table `wa_message` */

insert  into `wa_message`(`id`,`pegawai_id`,`template_id`,`message`,`category`,`status`,`response_full`,`status_code`,`created_at`,`updated_at`) values (11,743,1,'Barakallahu fii umrik, dr. Erly Mawar Nur Aini?.\r\nSelamat ulang tahun yang ke-34.\r\n\r\nDi hari istimewa ini, semoga Allah senantiasa melimpahkan rahmat dan keberkahan dalam setiap langkah hidupmu. Semoga umur yang Allah tambahkan menjadi umur yang penuh kebaikan, kesehatan, dan kebermanfaatan.\r\n\r\nSemoga Allah meneguhkan imanmu, melapangkan rezekimu, serta menjadikan hatimu selalu tenang dalam mengingat-Nya. Setiap doa yang kau panjatkan semoga diijabah, setiap kesabaranmu dibalas dengan kebaikan, dan setiap ujian yang datang diganti dengan hikmah terbaik.\r\n\r\nSemoga Allah menjaga dirimu dari segala keburukan, memudahkan urusan dunia dan akhiratmu, serta menjadikanmu hamba yang selalu bersyukur dalam setiap keadaan.\r\nAamiin ya Rabbal ‘Alamiin.\r\n\r\nSelamat bertambah usia.\r\nSemoga hidupmu selalu berada dalam lindungan dan ridha Allah.','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[137519851],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":118214,\"remaining\":118213,\"used\":1}},\"requestid\":318818320,\"status\":true,\"target\":[\"6282257579117\"]}',200,'2026-01-03 08:57:05','2026-01-03 09:12:55'),(14,582,1,'\"Selamat Ulang Tahun\"\n\nBapak/Ibu Dewi Kusumatuti A.Md.Farm. yang ke-28,\nUnit    : PELAYANAN FARMASI\nJabatan : \n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar\" ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[141109646],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":118088,\"remaining\":118087,\"used\":1}},\"requestid\":357674468,\"status\":true,\"target\":[\"6282257579117\"]}',200,'2026-01-29 09:55:27',NULL),(17,1071,1,'\"Selamat Ulang Tahun\"\n\nM. Fahmi Purnomo S.Kom yang ke-31\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[141153226],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":118080,\"remaining\":118079,\"used\":1}},\"requestid\":358088864,\"status\":true,\"target\":[\"6283830338955\"]}',200,'2026-01-29 14:31:35',NULL),(18,175,1,'\"Selamat Ulang Tahun\"\n\nLilik Ismaniyah yang ke-55\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','gagal','{\"reason\":\"no target\",\"requestid\":362916353,\"status\":false}',200,'2026-02-02 07:56:15','2026-02-02 08:35:31'),(19,546,1,'\"Selamat Ulang Tahun\"\n\ndrg. Dyanita Hardaningtyas yang ke-36\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','gagal','{\"reason\":\"no target\",\"requestid\":362916361,\"status\":false}',200,'2026-02-02 07:56:16','2026-02-02 08:35:32'),(20,1071,1,'\"Selamat Ulang Tahun\"\n\nM. Fahmi Purnomo S.Kom yang ke-31\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[141685653],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":118060,\"remaining\":118059,\"used\":1}},\"requestid\":363069483,\"status\":true,\"target\":[\"6283830338955\"]}',200,'2026-02-02 08:36:27','2026-02-02 10:04:56'),(21,1269,1,'\"Selamat Ulang Tahun\"\n\nKang Faaris HiFa Ha Ha Ha yang ke-4\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','gagal','{\"reason\":\"no target\",\"requestid\":363108527,\"status\":false}',200,'2026-02-02 08:36:27','2026-02-02 10:28:45'),(22,226,1,'\"Selamat Ulang Tahun\"\n\nBunaiyah Lutviani SE yang ke-48\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147441407],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117947,\"remaining\":117946,\"used\":1}},\"requestid\":418350277,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-12 09:34:10',NULL),(23,482,1,'\"Selamat Ulang Tahun\"\n\nAini Ilmi Setyo Ariani A.Md.Rad. yang ke-34\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147441408],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117946,\"remaining\":117945,\"used\":1}},\"requestid\":418350296,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-12 09:34:11',NULL),(24,629,1,'\"Selamat Ulang Tahun\"\n\nSeli Elfianah S.Kep.,Ns. yang ke-33\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147441410],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117945,\"remaining\":117944,\"used\":1}},\"requestid\":418350320,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-12 09:34:11',NULL),(25,1022,1,'\"Selamat Ulang Tahun\"\n\nNovita Citra Anggrahini, A.Md.Kep. yang ke-29\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147441412],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117944,\"remaining\":117943,\"used\":1}},\"requestid\":418350342,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-12 09:34:12',NULL),(26,344,1,'\"Selamat Ulang Tahun\"\n\ndr. Suhartono Notosuwarno Sp PD yang ke-76\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147611752],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117942,\"remaining\":117941,\"used\":1}},\"requestid\":419618720,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-13 11:17:30',NULL),(27,561,1,'\"Selamat Ulang Tahun\"\n\nRetnaning Ariyanti A.Md.Keb. yang ke-36\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147611753],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117941,\"remaining\":117940,\"used\":1}},\"requestid\":419618728,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-13 11:17:30',NULL),(28,99,1,'\"Selamat Ulang Tahun\"\n\nIka Ulfah Indrawati yang ke-37\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147761115],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117938,\"remaining\":117937,\"used\":1}},\"requestid\":420553722,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-14 12:52:30',NULL),(29,236,1,'\"Selamat Ulang Tahun\"\n\nHj. Alfi Rosidah SE yang ke-49\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147761116],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117937,\"remaining\":117936,\"used\":1}},\"requestid\":420553725,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-14 12:52:31',NULL),(30,60,1,'\"Selamat Ulang Tahun\"\n\nKustiani yang ke-62\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[147840862],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117933,\"remaining\":117932,\"used\":1}},\"requestid\":420988610,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-15 08:29:36',NULL),(31,627,1,'\"Selamat Ulang Tahun\"\n\nYudha Purwantono S.Kep.,Ns. yang ke-36\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[149040290],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117904,\"remaining\":117903,\"used\":1}},\"requestid\":429319299,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-27 09:59:26',NULL),(32,346,1,'\"Selamat Ulang Tahun\"\n\ndr. Dwiraras Radityawan Sp P yang ke-65\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[149325532],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117893,\"remaining\":117892,\"used\":1}},\"requestid\":431658256,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-30 07:43:07',NULL),(33,1359,1,'\"Selamat Ulang Tahun\"\n\nMochamad Sakti Raharjo S. Kep., Ns. yang ke-26\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?','birthday','terkirim','{\"detail\":\"success! message in queue\",\"id\":[149325533],\"process\":\"pending\",\"quota\":{\"6281334644768\":{\"details\":\"deduced from total quota\",\"quota\":117892,\"remaining\":117891,\"used\":1}},\"requestid\":431658261,\"status\":true,\"target\":[\"6281217727182\"]}',200,'2026-03-30 07:43:07',NULL);

/*Table structure for table `wa_template` */

DROP TABLE IF EXISTS `wa_template`;

CREATE TABLE `wa_template` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;

/*Data for the table `wa_template` */

insert  into `wa_template`(`id`,`category_id`,`title`,`message`,`is_active`) values (1,1,'birthdaay','\"Selamat Ulang Tahun\"\n\n{{nama}} yang ke-{{usia}}\n\n\nSemoga selalu di berikan kebahagiaan, dan kesuksesan. Kami sangat menghargai kontribusi dan dedikasi Anda dalam meningkatkan pelayanan kesehatan di RSI Siti Hajar.\n\nTerima kasih atas kerja keras dan komitmen Anda. Semoga Allah senantiasa memberikan kesehatan dan kebahagiaan.\n\nSelamat Ulang Tahun!\n\nHormat kami,\nTim RSI Siti Hajar ?',1);

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
