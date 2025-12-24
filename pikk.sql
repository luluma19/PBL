-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql309.infinityfree.com
-- Generation Time: Dec 23, 2025 at 11:30 PM
-- Server version: 11.4.7-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_40318766_pikk`
--

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) DEFAULT NULL,
  `link_berita` text DEFAULT NULL,
  `tanggal` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `berita`
--

INSERT INTO `berita` (`id`, `judul`, `link_berita`, `tanggal`) VALUES
(21, 'Berbagi Inspirasi dan Inovasi Bersama PIKK Melalui Pelatihan Soft Skills', 'https://www.suarapemredkalbar.com/read/ponticity/16112024/berbagi-inspirasi-dan-inovasi-bersama-pikk-melalui-pelatihan-soft-skills?fbclid=PAb21jcANm71NleHRuA2FlbQIxMQABp2vCaxv-bRNOXeF_7PF-NcJLldxGxH6qwoAUGfnc3RM4bYMc3PDnvw0KxWOL_aem_FA4YzqeQD9aGviKQ_mVavw', '2025-10-24 06:43:44'),
(22, 'Perkumpulan Inovasi Kata Karsa Menggemakan Cinta Ibu Melalui Lomba Baca Puisi', 'https://www.suarapemredkalbar.com/read/ponticity/22122024/perkumpulan-inovasi-kata-karsa-menggemakan-cinta-ibu-melalui-lomba-baca-puisi?fbclid=PAb21jcANm739leHRuA2FlbQIxMQABp95H3mGMEjVD3iuXJzHIXeBb694vkzggmU53OMXBI6wXQ2iVXLkOSWE5pPUL_aem_ay_XUPm0dmOSAz1HI-yndQ', '2025-10-24 06:44:20'),
(24, 'Perkumpulan Inovasi Kata Karsa Sukses Bahas Percakapan Budaya Antar Generasi', 'https://www.kalbarnews.co.id/2025/01/perkumpulan-inovasi-kata-karsa-sukses.html?fbclid=PAb21jcANm79VleHRuA2FlbQIxMQABpxnjF-A7slDtDKeXJhrnfTqN7ZFuOOnoG6wcRsfY_MvsOSmxRY5uEGYA9fQZ_aem_tHQg2evht6zSm1ud_lRKBA', '2025-10-24 06:45:58'),
(28, 'Perkumpulan Inovasi Kata Karsa Sukses Bahas Percakapan Budaya Antar Generasi', 'https://pontianakinfo.disway.id/news/read/11120/perkumpulan-inovasi-kata-karsa-sukses-bahas-percakapan-budaya-antar-generasi', '2025-11-03 01:19:50'),
(29, ' Perkumpulan Inovasi Kata Karsa Gelar Percakapan Budaya Antar Generasi', 'https://dialektis.id/perkumpulan-inovasi-kata-karsa-sukses-bahas-percakapan-budaya-antar-generasi/?fbclid=PAb21jcANm7-1leHRuA2FlbQIxMQABpxDsk5TSoAWzHkgtvurQeCiLl96YrsXYWvjdrWrrnN3pQN7lxUtjBsZDQzc1_aem_pJTD5ln04y0zCrYz-WlATg', '2025-11-03 22:28:56'),
(30, 'Perkumpulan Inovasi Kata Karsa Gelar Webinar Nasional', 'https://www.tintarakyatnusantara.com/2025/01/perkumpulan-inovasi-kata-karsa-sukses.html?fbclid=PAb21jcANm7_5leHRuA2FlbQIxMQABpyObpHu96SOcD-dvJmVYQ7K8jfDUjxVkpjPrOSjOyppf4Ad90DzbFd2_Ll-6_aem_W8Aro1onfGdftXSojAKpaA&m=1', '2025-11-03 22:29:54'),
(31, 'Webinar Nasional Di Balik Dua Sisi Sukses Ajak Generasi Berbicara Budaya', 'https://www.kompasiana.com/jamaludin422385/678c68e5ed64154a2a3c0373/webinar-nasional-di-balik-dua-sisi-sukses-ajak-generasi-berbicara-budaya?fbclid=PAb21jcANm8DJleHRuA2FlbQIxMQABp6XKblc9IShTqgTvs16qoMLYUgfcV3By-OS7-417TDIfgu23CokR8eywL-HF_aem_T4wG_gpj9_9hFr0mLD7bXw', '2025-11-03 22:30:13');

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` int(11) NOT NULL,
  `kategori` enum('pikk','kolaborasi') NOT NULL,
  `judul` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `lokasi` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('aktif','nonaktif') DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `kategori`, `judul`, `tanggal`, `lokasi`, `deskripsi`, `gambar`, `slug`, `created_at`, `updated_at`, `status`) VALUES
(8, 'kolaborasi', 'Semarak Apik bersama PIKK dan Book Clan', '2024-11-30', 'Panti Asuhan Bhakti Luhur', 'Dalam rangka memperingati milad ke-1 Perkumpulan Inovasi Kata Karsa (PIKK), PIKK berkolaborasi dengan Book Clan Pontianak menggelar kegiatan Semarak Apik Bersama PIKK & Book Clan Pontianak di Panti Asuhan Bhakti Luhur.\r\n\r\nKegiatan ini mengusung semangat aksi literasi dan kepedulian sosial, yang bertujuan untuk menumbuhkan minat baca anak-anak serta mempererat rasa empati di kalangan masyarakat muda. Dalam acara ini, para relawan dan anggota komunitas berbagi cerita, buku, serta mengadakan berbagai kegiatan edukatif dan hiburan bagi anak-anak panti.\r\n\r\nMelalui kegiatan ini, PIKK dan Book Clan berharap semakin banyak generasi muda yang tergerak untuk berbagi ilmu dan kebahagiaan lewat buku dan kegiatan literasi.', 'gambar1.jpg', 'semarak-apik-bersama-pikk-dan-book-clan', '2025-10-28 06:22:57', '2025-11-03 04:24:51', 'aktif'),
(9, 'pikk', 'Kelas Ceria - Mencari Harta Karun untuk Anak-Anak', '2025-05-03', 'Sekretariat PIKK', 'Dalam upaya menghadirkan pembelajaran yang menyenangkan bagi anak-anak, Perkumpulan Inovasi Kata Karsa (PIKK) menggelar kegiatan \"Kelas Ceria: Mencari Harta Karun di Sekretariat PIKK\" pada Sabtu, 3 Mei 2025 mulai pukul 15.00 WIB hingga selesai.\r\n\r\nMelalui kegiatan ini, PIKK mengajak anak-anak untuk belajar sambil bermain, menumbuhkan rasa ingin tahu, serta melatih kemampuan bekerja sama dalam kelompok. Aktivitas mencari harta karun ini dirancang untuk menumbuhkan nilai-nilai seperti kejujuran, sportivitas, dan semangat belajar.\r\n\r\nKetua pelaksana kegiatan menyampaikan bahwa \"Kelas Ceria\" merupakan bagian dari program edukasi kreatif PIKK yang rutin diadakan untuk mendorong tumbuhnya karakter positif dan literasi anak sejak dini.\r\n\r\nKegiatan berlangsung dengan penuh keceriaan, diwarnai dengan tawa anak-anak yang antusias memecahkan teka-teki untuk menemukan harta karun mereka.', 'gambar2.jpg', 'kelas-ceria---mencari-harta-karun-untuk-anak-anak', '2025-10-28 06:25:47', '2025-11-08 02:18:06', 'aktif'),
(10, 'kolaborasi', 'Gaya Milenial, Prestasi Maksimal bersama KOPIKARSA', '2025-05-03', 'Instagram Live @inovasikatakarsa.id', 'Perkumpulan Inovasi Kata Karsa (PIKK) kembali menghadirkan program inspiratif bertajuk “Gaya Milenial, Prestasi Maksimal” melalui sesi KOPIKARSA, sebuah ruang diskusi santai yang ditujukan bagi para pelajar dan remaja berprestasi.\r\n\r\nAcara ini digelar pada Sabtu, 3 Mei 2025, pukul 18.30–19.30 WIB, dan disiarkan secara langsung melalui Instagram Live @inovasikatakarsa.id.\r\n\r\nDiskusi ini menghadirkan Andhika Saputra, Founder Generasi Inspiratif Muda sekaligus Pertukaran Pelajar Sabang Merauke 2024, sebagai inspirator. Sesi ini dimoderatori oleh Farhana Cahya, Volunteer Inovasi Kata Karsa sekaligus Awardee Bestari 2023.\r\n\r\nMelalui kegiatan ini, PIKK berupaya mendorong semangat generasi muda agar terus berprestasi dengan cara yang kreatif dan relevan dengan gaya hidup milenial masa kini. Para peserta diajak untuk berbagi pandangan mengenai pentingnya produktivitas, kolaborasi, dan konsistensi dalam menggapai cita-cita.\r\n\r\nKOPIKARSA menjadi wadah rutin bagi anak muda Pontianak untuk belajar, bertukar ide, dan menumbuhkan semangat inovasi.', 'gambar3.jpg', 'gaya-milenial-prestasi-maksimal-bersama-kopikarsa', '2025-10-28 06:27:13', '2025-10-28 06:27:13', 'aktif'),
(11, 'pikk', 'Kelas Ceria Eksperimen Sains', '2025-05-10', 'Sekretariat PIKK', 'Dalam rangka menumbuhkan minat anak-anak terhadap dunia sains, Perkumpulan Inovasi Kata Karsa (PIKK) kembali menggelar kegiatan “Kelas Ceria” dengan tema Eksperimen Sains: Membuat Es Puter, yang dilaksanakan pada Sabtu, 10 Mei 2025, pukul 10.00 WIB hingga selesai, bertempat di Sekretariat PIKK.\r\n\r\nKegiatan ini dirancang untuk memperkenalkan konsep dasar sains secara menyenangkan melalui eksperimen sederhana, yaitu membuat es puter. Anak-anak diajak memahami proses pembekuan dan perubahan wujud zat secara langsung sambil berkreasi dengan rasa dan warna es krim buatan mereka sendiri.\r\n\r\nSelain memberikan pengalaman belajar yang menarik, kegiatan ini juga bertujuan menumbuhkan rasa ingin tahu, kreativitas, serta kepercayaan diri anak-anak dalam melakukan percobaan ilmiah.\r\n\r\nMenurut panitia pelaksana, Kelas Ceria menjadi agenda rutin PIKK yang menggabungkan unsur edukasi dan rekreasi agar anak-anak belajar dengan cara yang lebih seru dan bermakna.', 'gambar4.jpg', 'kelas-ceria-eksperimen-sains', '2025-10-28 06:28:17', '2025-10-28 06:28:17', 'aktif'),
(12, 'kolaborasi', 'Pekan Ceria Kampung Dongeng Pontianak', '2025-05-18', 'Taman Digulis Pontianak', 'Kegiatan Pekan Ceria Kampung Dongeng Pontianak berlangsung meriah di Taman Digulis, Pontianak, pada Minggu, 18 Mei 2025. Acara ini diikuti oleh berbagai komunitas, termasuk Perkumpulan Inovasi Kata Karsa (PIKK), yang turut memeriahkan suasana penuh keceriaan dan tawa.\r\n\r\nSelama kegiatan, adik-adik peserta menikmati beragam aktivitas seru seperti mendengarkan dongeng inspiratif, bermain permainan edukatif, serta mengikuti berbagai kegiatan interaktif yang menumbuhkan semangat belajar dan rasa percaya diri. Suasana semakin hangat dengan tawa ceria, hadiah-hadiah menarik, dan semangat kebersamaan dari semua peserta.\r\n\r\nAcara ini menjadi momen yang berkesan bagi semua yang hadir, sekaligus mempererat tali persaudaraan antar komunitas yang peduli terhadap dunia anak dan literasi. Terima kasih penuh cinta untuk Kampung Dongeng Pontianak, Kampung Dongeng Kalbar, dan Pekan Ceria KADO atas kolaborasinya yang luar biasa. Sampai jumpa di kegiatan seru berikutnya!', 'gambar5.jpg', 'pekan-ceria-kampung-dongeng-pontianak', '2025-10-28 06:30:09', '2025-10-28 06:30:09', 'aktif'),
(13, 'pikk', 'Stimulasi Market Day', '2025-06-21', 'Masjid Hidayatullah', 'Kegiatan Stimulasi Market Day yang berlangsung pada 21-22 Juni 2025 merupakan acara edukatif dan menyenangkan hasil kolaborasi antara Mahasiswa Program Studi Psikologi IAIN Pontianak dan Perkumpulan Inovasi Kata Karsa (PIKK).\r\n\r\nAcara ini dirancang untuk memberikan pengalaman belajar yang interaktif bagi adik-adik melalui simulasi suasana pasar mini. Dalam kegiatan ini, peserta berperan sebagai penjual dan pembeli, belajar berinteraksi sosial, mengelola transaksi sederhana, serta mengasah kemampuan komunikasi dan kerja sama.\r\n\r\nDengan suasana yang meriah dan penuh antusiasme, kegiatan ini tidak hanya mengajarkan keterampilan hidup sehari-hari, tetapi juga membantu membangun kepercayaan diri, tanggung jawab, dan nilai-nilai kemandirian pada anak-anak.\r\n\r\nStimulasi Market Day menjadi salah satu contoh kegiatan edukatif yang seru dan bermakna, menggabungkan pembelajaran dan permainan dalam satu pengalaman menyenangkan.', 'gambar6.jpg', 'stimulasi-market-day', '2025-10-28 06:31:31', '2025-11-08 02:16:19', 'aktif'),
(14, 'kolaborasi', 'Kegiatan Edukasi Storytelling Komik Digital: Anti Bullying bersama Kak Nabila', '2025-06-26', 'Masjid Hidayatullah', 'Kegiatan Edukasi Storytelling Komik Digital tentang Anti Bullying bersama Kak Nabila, selaku Puteri Pendidikan Remaja Kalimantan Barat 2025, berlangsung dengan sangat seru dan menginspirasi!\r\n\r\nDalam sesi ini, adik-adik PIKK mendapatkan banyak wawasan baru tentang pentingnya mencegah perundungan (bullying) serta bagaimana pesan positif bisa disampaikan melalui media kreatif seperti komik digital. Melalui gaya penyampaian yang menarik dan interaktif, Kak Nabila berhasil menginspirasi peserta untuk lebih berani bersuara, menghargai sesama, dan mengekspresikan diri secara positif.\r\n\r\nAcara ini diakhiri dengan sesi tanya jawab dan foto bersama, meninggalkan kesan hangat dan semangat baru bagi seluruh peserta. Terima kasih kepada Kak Nabila atas ilmu dan motivasi yang telah dibagikan — semoga terus sukses dan menginspirasi generasi muda!', 'gambar7.jpg', 'kegiatan-edukasi-storytelling-komik-digital-anti-bullying-bersama-kak-nabila', '2025-10-28 06:32:33', '2025-10-28 06:32:33', 'aktif'),
(15, 'kolaborasi', 'Funstep (Fun English Step for Character Building)', '2025-06-28', 'Masjid Hidayatullah', 'Kegiatan Funstep (Fun English Step for Character Building) sukses diselenggarakan pada Sabtu dan Minggu, 28-29 Juni 2025, pukul 08.30-11.30 WIB, bertempat di Masjid Hidayatullah, Jalan Karya Sosial, Pontianak.\r\n\r\nAcara ini merupakan hasil kolaborasi antara Mahasiswa Program Studi Tadris Bahasa Inggris FTIK IAIN Pontianak dan Perkumpulan Inovasi Kata Karsa (PIKK). Tujuannya adalah untuk mengembangkan karakter dan kemampuan bahasa Inggris anak-anak melalui berbagai kegiatan kreatif dan menyenangkan.\r\n\r\nDalam kegiatan ini, peserta diajak mengikuti berbagai aktivitas menarik seperti membuat sandwich, merangkai bunga, dan bermain games edukatif. Semua kegiatan dirancang agar anak-anak dapat belajar bahasa Inggris secara alami sambil membangun kepercayaan diri, kerja sama, dan keceriaan dalam suasana yang penuh semangat.\r\n\r\nFunstep menjadi pengalaman berharga yang memadukan belajar, bermain, dan pembentukan karakter, serta meninggalkan kesan positif bagi seluruh peserta.', 'gambar8.jpg', 'funstep-fun-english-step-for-character-building', '2025-10-28 06:33:34', '2025-11-03 04:25:36', 'aktif'),
(16, 'kolaborasi', 'Baca Buku Bareng PIKK dan Novo Club Pontianak', '2025-07-17', 'Kampung Caping', 'Kegiatan Baca Buku Bareng PIKK dan Novo Club Pontianak sukses dilaksanakan pada 29 Juni 2025 dengan penuh antusiasme dan semangat dari para peserta. Acara ini menjadi wadah bagi para pecinta literasi untuk berbagi insight, memperluas wawasan, dan mempererat kebersamaan melalui kegiatan membaca bersama.\r\n\r\nSetiap peserta mempresentasikan ringkasan dan pandangan mereka terhadap buku pilihan masing-masing, yang kemudian dilanjutkan dengan sesi diskusi menarik dan interaktif. Kegiatan juga diisi dengan sesi saling menyapa, membaca buku bersama, bedah buku, serta diakhiri dengan foto bersama sebagai kenang-kenangan.\r\n\r\nAcara berjalan lancar dan penuh keceriaan, berkat partisipasi aktif seluruh peserta dan dukungan dari tim panitia. Terima kasih kepada semua yang telah berpartisipasi dan berbagi pengetahuan. Sampai jumpa di kegiatan literasi berikutnya!', 'gambar9.jpg', 'baca-buku-bareng-pikk-dan-novo-club-pontianak', '2025-10-28 06:41:47', '2025-10-28 06:41:47', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `teras_baca_settings`
--

CREATE TABLE `teras_baca_settings` (
  `id` int(11) NOT NULL,
  `jumlah_buku` int(11) NOT NULL DEFAULT 324,
  `alamat` text NOT NULL,
  `link_maps` text NOT NULL,
  `nomor_wa` varchar(20) NOT NULL,
  `pesan_wa` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teras_baca_settings`
--

INSERT INTO `teras_baca_settings` (`id`, `jumlah_buku`, `alamat`, `link_maps`, `nomor_wa`, `pesan_wa`, `updated_at`) VALUES
(1, 54, 'SEKRETARIAT PERKUMPULAN INOVASI KATA', 'https://www.google.com/maps/place/SEKRETARIAT+PERKUMPULAN+INOVASI+KATA+KARSA', '62895337712591', '', '2025-12-17 06:39:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `role` enum('pengurus','volunteer') DEFAULT 'volunteer',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `email`, `password`, `reset_token`, `reset_expires`, `role`, `created_at`) VALUES
(9, 'Anisa Maharani', 'perkumpulaninovasikatakarsa@gmail.com', '$2y$10$6xyy.NoLaIbxvFp75kL3duMQoguhaGgWYevjhyj81KXklaWo97xpG', 'e268727fd4acdb887a5d9a1070cdfdf98cb4338c0cdb9e8cd8bbbb63e5f7f1c1', '2025-11-01 08:51:43', 'pengurus', '2025-11-01 13:12:10'),
(10, 'Lulu', 'lulumudhiah1905@gmail.com', '$2y$10$GCIGWFMu8ofJ1nxo/H4TJOLv6Y9UzcqPbSg2IKkMvKa2P1r4VkmQy', NULL, NULL, 'volunteer', '2025-11-01 13:52:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_kategori` (`kategori`),
  ADD KEY `idx_slug` (`slug`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `teras_baca_settings`
--
ALTER TABLE `teras_baca_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_reset_token` (`reset_token`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `teras_baca_settings`
--
ALTER TABLE `teras_baca_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
