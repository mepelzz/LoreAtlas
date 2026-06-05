-- --------------------------------------------------------
-- Host:                         localhost
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table lore_atlas_db.locations
CREATE TABLE IF NOT EXISTS `locations` (
  `id_lokasi` varchar(20) NOT NULL,
  `nama_lokasi` varchar(100) DEFAULT NULL,
  `deskripsi` text,
  `is_locked` tinyint(1) DEFAULT '0',
  `unlock_cost` int DEFAULT '0',
  PRIMARY KEY (`id_lokasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table lore_atlas_db.locations: ~73 rows (approximately)
INSERT IGNORE INTO `locations` (`id_lokasi`, `nama_lokasi`, `deskripsi`, `is_locked`, `unlock_cost`) VALUES
	('anward', 'Kerajaan Anward', 'Ibukota Archenland, kerajaan sekutu abadi Narnia di selatan yang dipimpin oleh keturunan Raja Lune.', 1, 350),
	('aslans_camp', 'Markas Sang Singa', 'Tenda-tenda merah berjejer di padang rumput yang indah, tempat pasukan Aslan berkumpul sebelum pertempuran besar.', 0, 0),
	('azkaban', 'Penjara Azkaban', 'Akses Terlarang! Penjara mengerikan di tengah lautan badai. Udara di sini membekukan, dijaga oleh Dementor yang perlahan mengisap setiap kenangan indah dari ingatanmu.', 1, 500),
	('badlands', 'Badlands', 'Wilayah paling berbahaya di barat Ooo. Tanahnya retak dan berapi, dipenuhi makhluk-makhluk ganas yang tidak ditemukan di tempat lain. Hanya petualang dengan level tertinggi yang berani dan mampu melintas hidup-hidup.', 1, 350),
	('bill_cipher_zone', 'Zona Bill Cipher', 'Titik anomali tertinggi di Gravity Falls, terhubung langsung dengan dimensi Bill Cipher — iblis segitiga bermata satu yang mampu memasuki mimpi siapa saja. Lokasi ini aktif saat Weirdmageddon hampir menguasai dunia.', 1, 999),
	('black_lake', 'Danau Hitam', 'Danau dalam, gelap, dan dingin di kaki Kastil Hogwarts. Merupakan rumah bagi Manusia Duyung, Grindylow, dan seekor Cumi-Cumi Raksasa.', 0, 0),
	('bottomless_pit', 'Bottomless Pit (Lubang Tanpa Dasar)', 'Lubang misterius yang benar-benar tidak berujung — benda apapun yang dijatuhkan akan muncul kembali dari atas. Grunkle Stan, Dipper, Mabel, dan Soos pernah terjebak dan saling bertukar cerita di dalamnya.', 1, 300),
	('cair_paravel', 'Istana Cair Paravel', 'Istana legendaris di pesisir Samudra Timur. Tempat bertakhtanya Empat Penguasa Narnia pada Zaman Keemasan. "Sekali Raja/Ratu di Narnia, selamanya Raja/Ratu di Narnia."', 1, 1000),
	('calormen', 'Kekaisaran Calormen', 'Negeri gurun di selatan yang kejam, dipimpin oleh Tisroc. Waspadai pasukan elit Tarkaan mereka yang bersenjata pedang lengkung!', 1, 800),
	('candy_kingdom', 'Candy Kingdom', 'Kerajaan megah yang diperintah Princess Bubblegum (Bonnibel). Seluruh warganya terbuat dari permen. PB adalah ilmuwan jenius yang menciptakan penduduknya sendiri. Laboratorium rahasianya menyimpan eksperimen paling berbahaya di Ooo.', 1, 150),
	('cemetery', 'Pemakaman Gravity Falls', 'Pemakaman tua kota yang menyimpan makam para pendiri dengan rahasia gelap. Hantu-hantu di sini dikabarkan aktif pada malam Halloween dan ekuinoks misterius tertentu.', 1, 200),
	('charms_class', 'Kelas Mantra (Charms)', 'Ruang kelas Profesor Flitwick. Pelajaran pertama hari ini: Wingardium Leviosa! Ingat, swish and flick!', 0, 0),
	('convenience_store', 'Toko Kota (Convenience Store)', 'Toko kebutuhan sehari-hari di pusat kota tempat Dipper dan Mabel sering membeli permen dan perlengkapan petualangan. Berbagai warga aneh Gravity Falls rutin berbelanja di sini.', 0, 0),
	('dada_class', 'Pertahanan Terhadap Ilmu Hitam', 'Kelas yang posisinya selalu berganti guru setiap tahun. Berhati-hatilah dengan boggart di dalam lemari!', 1, 200),
	('dancing_lawn', 'Padang Tari Narnia', 'Area terbuka berumput di tengah hutan. Tempat para faun, satwa liar, dan makhluk Narnia mengadakan pesta rahasia.', 0, 0),
	('dark_forest', 'Hutan Misterius Gravity Falls', 'Hutan lebat berbahaya yang mengelilingi kota, dihuni oleh gnome, unicorn jahat, dan berbagai anomali supranatural. Dipper menemukan Journal #3 di kawasan ini. Dilarang masuk sendirian pada malam hari!', 1, 200),
	('desert_lands', 'Desert Lands', 'Wilayah gurun tandus di bagian timur Ooo yang dihuni berbagai makhluk gersang dan suku nomaden. Kaktus di sini bisa berbicara. Suhu siangnya bisa mencapai titik yang berbahaya bagi manusia biasa.', 0, 0),
	('diagon_alley', 'Diagon Alley', 'Pusat perbelanjaan sihir tersembunyi di London. Jika kamu mendengarkan dengan saksama, kamu bisa mendengar denting koin Gringotts dan desis ramuan yang sedang direbus.', 0, 0),
	('dippers_bunker', 'Bunker Rahasia Dipper', 'Bunker bawah tanah canggih milik Stanford Pines yang ditemukan Dipper. Tempat persembunyian Shape-shifter, makhluk yang mampu meniru wujud siapa saja. Salah satu lokasi paling berbahaya di seluruh Gravity Falls.', 1, 350),
	('eastern_ocean', 'Samudra Timur', 'Lautan luas dan misterius tempat kapal Dawn Treader berlayar mencari tujuh penguasa Narnia yang hilang.', 1, 500),
	('entrance_hall', 'Entrance Hall', 'Pintu masuk utama kastil Hogwarts yang megah. Terdapat tangga pualam besar yang mengarah ke lantai atas.', 0, 0),
	('ettinsmoor', 'Tanah Para Raksasa', 'Tanah bebatuan keras dan terjal di utara tempat para raksasa tak berakal dan tidak ramah tinggal.', 1, 600),
	('fire_kingdom', 'Fire Kingdom', 'Kerajaan yang diselimuti lahar dan api, diperintah oleh Flame King dan putrinya Flame Princess. Semua penghuninya terbuat dari api. Flame Princess pernah menjadi pacar Finn sebelum hubungan mereka kandas karena perbedaan sifat dasar.', 1, 250),
	('forbidden_forest', 'Hutan Terlarang', 'Kawasan hutan purba di tepi Hogwarts. Gelap dan penuh rahasia. Dihuni oleh kawanan Centaur, Acromantula raksasa, dan makhluk-makhluk yang tidak ingin diganggu manusia.', 1, 300),
	('gnome_forest', 'Hutan Gnome', 'Kawasan hutan tempat tinggal koloni gnome yang dipimpin Jeff. Mereka mencoba menculik Mabel untuk dijadikan ratu mereka. Dalam keadaan darurat, para gnome dapat menyatu menjadi monster raksasa yang mengerikan.', 0, 0),
	('godrics_hollow', 'Godric\'s Hollow', 'Desa bersejarah tempat kelahiran Godric Gryffindor dan tempat tinggal masa kecil Harry Potter. Menyimpan banyak sejarah sihir kuno.', 1, 400),
	('grass_lands', 'Grass Lands', 'Padang rumput hijau yang menjadi jantung Land of Ooo. Tempat tinggal utama Finn dan Jake. Wilayah paling aman di Ooo, penuh bunga ajaib dan monster level rendah yang cocok untuk petualang pemula.', 0, 0),
	('gravity_falls_lake', 'Danau Gravity Falls', 'Danau misterius ikon kota yang konon dihuni makhluk mirip Loch Ness di kedalamannya. Dipper dan Mabel kerap memancing di sini. Airnya dilaporkan berubah warna saat anomali supernatural terjadi.', 0, 0),
	('greasys_diner', 'Greasy\'s Diner', 'Restoran serba ada milik Lazy Susan yang terkenal dengan senyum anehnya. Menu andalannya penuh lemak, tapi digemari seluruh warga kota. Soos adalah pelanggan tetap setia di sini.', 0, 0),
	('great_forest', 'Hutan Narnia', 'Hutan lebat magis tempat pepohonan bisa mendengarkanmu dan para roh kayu (Dryad) menari di malam hari.', 0, 0),
	('great_hall', 'Aula Besar (Great Hall)', 'Ruang berkumpul utama Hogwarts. Langit-langit ruangan ini disihir sedemikian rupa agar memantulkan cuaca persis seperti langit di luar kastil.', 0, 0),
	('greenhouses', 'Rumah Kaca (Herbologi)', 'Tempat merawat tanaman magis berbahaya seperti Mandrake. Jangan pernah lupa memakai penutup telingamu!', 0, 0),
	('hagrids_hut', 'Pondok Hagrid', 'Pondok kayu kecil di pinggir Hutan Terlarang. Selalu ada teh panas dan kue batu keras di sini.', 0, 0),
	('history_of_magic', 'Sejarah Sihir', 'Kelas paling membosankan di Hogwarts yang diajar oleh hantu Profesor Binns. Banyak siswa yang tertidur di sini.', 0, 0),
	('hogsmeade', 'Desa Hogsmeade', 'Satu-satunya desa di Inggris yang seluruh penduduknya adalah penyihir. Tempat terbaik untuk menikmati segelas Butterbeer hangat di Kedai Three Broomsticks.', 1, 200),
	('hogwarts', 'Kastil Hogwarts', 'Sekolah Sihir dan Ilmu Gaib. Tempat berlindung paling aman di dunia sihir. Jangan heran jika tangga yang kamu naiki tiba-tiba berpindah arah dengan sendirinya.', 0, 0),
	('ice_kingdom', 'Ice Kingdom', 'Kerajaan bersalju abadi milik Ice King (Simon Petrikov). Dulunya seorang arkeolog baik, ia berubah karena kutukan Mahkota Es. Ice King sering menculik putri-putri karena kesepian. Ratusan putri tawanan tersimpan di kastil esnya.', 1, 200),
	('journal_cave', 'Goa Journal #3', 'Goa tersembunyi tempat Dipper menemukan Journal #3 karya Stanford Pines. Buku ini berisi catatan lengkap seluruh anomali di Gravity Falls. Tiga journal bila digabungkan dapat mengaktifkan portal antardimensi.', 1, 450),
	('lamp_post', 'Tiang Lampu (Lamp Post)', 'Sebuah tiang lampu jalanan khas London yang menyala abadi di tengah hutan bersalju. Titik nol pertemuan antara dunia manusia (lewat lemari pakaian) dan tanah Narnia.', 0, 0),
	('library', 'Perpustakaan', 'Kawasan kekuasaan ketat Madam Pince. Harap tenang! Terdapat Area Terlarang di bagian belakang yang digembok.', 0, 0),
	('lich_lair', 'Markas The Lich', 'Persembunyian utama The Lich, musuh terbesar dan paling berbahaya di Land of Ooo. Dipenuhi aura kematian dan kehancuran. Menemukan lokasi ini saja sudah merupakan pencapaian luar biasa — apalagi keluar hidup-hidup darinya.', 1, 999),
	('lich_well', 'Sumur Lich (Lich\'s Well)', 'Sumur gelap berisi cairan beracun dan sihir mematikan, sumber kekuatan The Lich — musuh abadi terbesar Finn dan Jake. The Lich ingin memusnahkan semua kehidupan di Ooo. Sumur ini adalah pintu gerbang menuju kekuatan kehancurannya.', 1, 500),
	('lone_islands', 'Pulau Terpencil (Lone Islands)', 'Wilayah kepulauan Narnia yang sempat dikuasai oleh komplotan pedagang budak sebelum dibebaskan oleh Raja Caspian.', 1, 400),
	('lumpy_space', 'Lumpy Space', 'Dimensi mengambang di langit yang dihuni Lumpy Space People yang super dramatis. Lumpy Space Princess (LSP) berasal dari sini. Jika digigit penduduknya, seseorang akan berubah menjadi lumpy dan tak bisa berhenti berbicara dramatis.', 1, 180),
	('malfoy_manor', 'Malfoy Manor', 'Akses Berbahaya! Kediaman megah nan suram milik keluarga penyihir berdarah murni, Malfoy. Atmosfer di dalam rumah ini terasa sangat mencekam.', 1, 800),
	('marcelines_cave', 'Marceline\'s Cave', 'Goa tempat tinggal Marceline Abadeer, Vampire Queen berusia 1000 tahun lebih dan pemain bass berbakat. Ia adalah putri Hunson Abadeer, penguasa Nightosphere. Marceline tidak membutuhkan darah — ia hanya memakan warna merahnya saja.', 1, 300),
	('ministry_of_magic', 'Kementerian Sihir', 'Pusat pemerintahan dan hukum dunia sihir yang terletak jauh di bawah tanah kota London. Penuh dengan departemen rahasia dan memo terbang.', 1, 600),
	('mountain_kingdom', 'Mountain Kingdom', 'Kerajaan di pegunungan terjal yang dipimpin oleh Mountain Man — makhluk raksasa dengan wajah terukir di muka gunung. Finn dan Jake sering melewati wilayah ini dalam perjalanan menuju utara Ooo.', 0, 0),
	('mystery_shack', 'Mystery Shack', 'Toko suvenir sekaligus tempat tinggal Grunkle Stan, Dipper, dan Mabel Pines. Di balik tampilannya yang lusuh, tersembunyi portal antardimensi rahasia yang dibangun Stanford Pines.', 0, 0),
	('nightosphere', 'Nightosphere', 'Dimensi kegelapan tempat tinggal Hunson Abadeer, ayah Marceline. Semacam dunia neraka penuh makhluk-makhluk jahat. Hunson menguasainya dengan jimat sakti berbentuk kalung. Siapapun yang masuk tanpa perlindungan akan berubah menjadi setan.', 1, 600),
	('nightosphere_core', 'Inti Nightosphere', 'Jantung dari dimensi Nightosphere — tempat paling gelap dan berbahaya di seluruh semesta Adventure Time. Di sinilah kekuatan Hunson Abadeer berasal. Hanya yang paling kuat yang bisa bertahan di sini.', 1, 999),
	('northwest_mansion', 'Northwest Mansion', 'Kediaman mewah keluarga Northwest, dinasti paling kaya dan berpengaruh di Gravity Falls. Menyimpan kutukan gelap turun-temurun: hantu kayu yang bangkit setiap 150 tahun. Rumah dari Pacifica Northwest.', 1, 400),
	('owlery', 'Menara Burung Hantu', 'Kirim suratmu dari sini. Tempat yang sangat berangin, dingin, dan tentu saja, dipenuhi kotoran burung hantu.', 0, 0),
	('platform_934', 'Platform 9¾', 'Stasiun rahasia di King\'s Cross. Tembuslah tembok bata tebal di antara peron 9 dan 10 untuk menaiki kereta Hogwarts Express.', 0, 0),
	('potions_class', 'Kelas Ramuan', 'Terletak di ruang bawah tanah (dungeon) yang dingin dan remang-remang. Wilayah kekuasaan Profesor Snape.', 1, 250),
	('quidditch_pitch', 'Lapangan Quidditch', 'Tempat pertandingan olahraga sapu terbang paling mematikan dan paling populer di dunia sihir.', 0, 0),
	('ravenclaw_tower', 'Menara Ravenclaw', 'Selesaikan teka-teki logika dari pengetuk pintu berwujud elang perunggu untuk bisa masuk ke ruang rekreasi ini.', 1, 300),
	('room_of_requirement', 'Kamar Kebutuhan', 'Sebuah anomali arsitektur. Ruangan rahasia di lantai tujuh yang hanya memunculkan pintunya jika ada seseorang yang benar-benar sangat membutuhkannya.', 1, 800),
	('sea_of_ooo', 'Sea of Ooo', 'Lautan luas yang mengelilingi Land of Ooo. Tempat Lady Rainicorn berenang dan bermain. Menyimpan berbagai makhluk laut ajaib dan reruntuhan peradaban yang tenggelam sebelum Mushroom War.', 0, 0),
	('slytherin_dungeon', 'Asrama Slytherin', 'Ruang rekreasi yang tersembunyi jauh di bawah Danau Hitam. Hanya yang tahu kata sandi rahasia yang bisa masuk.', 1, 400),
	('stone_table', 'Meja Batu (Stone Table)', 'Monumen kuno tempat Sihir Terdalam (Deep Magic) dari sebelum fajar waktu diukir. Hati-hati, ada sisa-sisa sihir kuno yang sangat kuat berdenyut di sekitar batu ini.', 0, 0),
	('tent_of_telepathy', 'Tenda Telepati Gideon', 'Panggung pertunjukan Lil\' Gideon Gleeful, bocah yang mengaku punya kekuatan psikis. Kekuatannya sebenarnya berasal dari jimat ajaib curian. Gideon terobsesi dengan Mabel dan mengincar kepemilikan Mystery Shack.', 1, 250),
	('town_hall', 'Balai Kota (Town Hall)', 'Pusat pemerintahan Gravity Falls di bawah kepemimpinan Walikota Befufftlefumpter. Tempat berbagai pengumuman resmi kota dan sesekali menjadi lokasi kejadian supernatural yang tidak terduga.', 0, 0),
	('transfiguration', 'Kelas Transformasi', 'Kelas Profesor McGonagall. Butuh konsentrasi tinggi untuk mengubah benda mati menjadi hewan yang hidup.', 0, 0),
	('tree_fort', 'Tree Fort (Rumah Finn & Jake)', 'Rumah utama Finn si manusia terakhir dan Jake si anjing ajaib yang bisa berubah bentuk sesuka hati. Di dalamnya terdapat ruang tidur, dapur, dan koleksi pedang Finn. Titik awal dari semua petualangan besar mereka.', 0, 0),
	('trophy_room', 'Ruang Piala', 'Tempat memamerkan penghargaan para siswa, piala Quidditch, dan medali Penghargaan Khusus Tom Riddle.', 1, 150),
	('underground_lab', 'Laboratorium Bawah Tanah', 'Lab rahasia milik Stanford "Ford" Pines yang tersembunyi jauh di bawah Mystery Shack. Penuh riset anomali dan mesin canggih — termasuk portal antardimensi yang hampir menghancurkan seluruh realitas.', 1, 500),
	('waterfall', 'Air Terjun Gravity Falls', 'Air terjun ikonik yang menjadi simbol kota dan latar judul serial. Dipercaya memiliki energi supranatural. Menurut legenda lokal, di balik air terjun ini tersembunyi hal-hal yang tidak seharusnya terlihat oleh mata biasa.', 0, 0),
	('western_wilds', 'Hutan Barat (Western Wilds)', 'Tanah tak bertuan di sebelah barat Narnia. Tempat liar berbukit es yang belum terjamah.', 1, 300),
	('white_witch_castle', 'Istana Penyihir Putih', 'Benteng es yang membekukan. Kediaman Jadis, Sang Penyihir Putih. Halaman depan kastil ini dipenuhi patung batu—yang dulunya adalah makhluk hidup yang menentangnya.', 1, 600),
	('whomping_willow', 'Dedalu Perkasa', 'Awas! Pohon magis raksasa ini akan memukul dan menghancurkan siapa saja yang berani mendekatinya.', 1, 350),
	('wizard_city', 'Wizard City', 'Kota yang dihuni para penyihir dari berbagai aliran, dipimpin oleh Bufo si penyihir katak licik. Finn pernah belajar sihir di sini secara diam-diam. Terdapat sekolah sihir dan arena pertarungan wizard di pusatnya.', 1, 200),
	('worlds_end', 'Ujung Dunia', 'Perairan jernih yang dipenuhi bunga lili air putih. Ini adalah perbatasan terakhir sebelum memasuki Aslan\'s Country.', 1, 1000);

-- Dumping structure for table lore_atlas_db.lores
CREATE TABLE IF NOT EXISTS `lores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_lokasi` varchar(20) DEFAULT NULL,
  `id_user` int DEFAULT NULL,
  `judul` varchar(150) DEFAULT NULL,
  `konten` text,
  `status` enum('PENDING','VERIFIED') DEFAULT 'PENDING',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_lokasi` (`id_lokasi`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table lore_atlas_db.lores: ~2 rows (approximately)
INSERT INTO `lores` (`id`, `id_lokasi`, `id_user`, `judul`, `konten`, `status`, `created_at`) VALUES
	(1, 'hogwarts', 3, 'Ayah harry pembuly', 'goblok', 'PENDING', '2026-06-05 05:25:07'),
	(2, 'hogwarts', 2, 'Test', 'lorem ipsum abcd efgh', 'PENDING', '2026-06-05 13:26:46');

-- Dumping structure for table lore_atlas_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `role` enum('admin','member') NOT NULL DEFAULT 'member',
  `password` varchar(255) NOT NULL,
  `xp` int DEFAULT '4200',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table lore_atlas_db.users: ~6 rows (approximately)
INSERT INTO `users` (`id`, `username`, `role`, `password`, `xp`, `created_at`) VALUES
	(1, 'TestUser', 'member', '123', 4200, '2026-05-31 17:20:00'),
	(2, 'lennn', 'member', '$2y$10$5TBJrnw.oo370lQPLgrqdeiqPc1yyCtLvvP0ZXl5IiluMzvlagpMK', 100010398, '2026-05-31 17:20:52'),
	(3, 'tinn', 'member', '$2y$10$K2L2gpFGiYHKbA7dYNPYFO.wKe4V1qjE/RJm2ku1VoJJyODCQGixO', 50, '2026-06-01 18:35:57'),
	(5, 'Justin', 'admin', '$2y$10$3oawSBry0t1I1wSv67X0Ze4atZErhpisT7K1CotciMMEX1tpQLXre', 0, '2026-06-05 05:12:16'),
	(6, 'Samuel', 'admin', '$2y$10$XB.A3XwRcPGhNHxQruhY0./0lZDOgCuanxGU483MWlfpC9etxz5c6', 0, '2026-06-05 16:42:32'),
	(7, 'Manuel', 'admin', '$2y$10$PfddNIYuGaEJpjAWocL.guL6UoqDvlNQVVZ9EQnWGF5Qdx0.7Qx4C', 0, '2026-06-05 16:42:42');

-- Dumping structure for table lore_atlas_db.user_unlocked_locations
CREATE TABLE IF NOT EXISTS `user_unlocked_locations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_lokasi` varchar(20) NOT NULL,
  `unlocked_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_unlock` (`id_user`,`id_lokasi`),
  KEY `fk_unlock_loc` (`id_lokasi`),
  CONSTRAINT `fk_unlock_loc` FOREIGN KEY (`id_lokasi`) REFERENCES `locations` (`id_lokasi`) ON DELETE CASCADE,
  CONSTRAINT `fk_unlock_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table lore_atlas_db.user_unlocked_locations: ~2 rows (approximately)
INSERT INTO `user_unlocked_locations` (`id`, `id_user`, `id_lokasi`, `unlocked_at`) VALUES
	(1, 2, 'azkaban', '2026-06-05 14:22:54'),
	(6, 2, 'hogsmeade', '2026-06-05 14:36:55');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
