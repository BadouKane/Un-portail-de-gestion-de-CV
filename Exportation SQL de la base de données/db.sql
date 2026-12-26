-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Hôte : sql113.byethost11.com
-- Généré le :  Dim 22 fév. 2026 à 13:37
-- Version du serveur :  11.4.10-MariaDB
-- Version de PHP :  7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `b11_41190595_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `cvs`
--

CREATE TABLE `cvs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `titre` varchar(200) NOT NULL,
  `description` longtext NOT NULL,
  `statut` enum('brouillon','publie') DEFAULT 'brouillon',
  `visible` tinyint(1) DEFAULT 0,
  `date_creation` timestamp NULL DEFAULT current_timestamp(),
  `date_modification` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `cvs`
--

INSERT INTO `cvs` (`id`, `user_id`, `titre`, `description`, `statut`, `visible`, `date_creation`, `date_modification`) VALUES
(5, 7, 'PROFESSEUR EN SCIENCES INDUSTRIELLES DE L’INGÉNIEUR / Spécialité : Ingénierie informatique', 'Alioune Badara KANE\r\n\r\n              04 Rue de la Saulaie\r\n              91620  NOZAY\r\n\r\n             07 73 99 30 44\r\n\r\n            badu822003@yahoo.fr\r\n\r\nPROFESSEUR EN SCIENCES INDUSTRIELLES DE L’INGÉNIEUR\r\nSpécialité : Ingénierie informatique\r\n\r\n     EXPÉRIENCES PROFESSIONNELLES\r\n	\r\nDepuis septembre 2021: Professeur en Sciences Industrielles de l’Ingénieur au Rectorat de Versailles (France).\r\n	Dispenser des cours sur l\'innovation technologique, sur l\'ingénierie et le développement durable.\r\n	Animer, aider et guider à la réalisation des travaux dirigés.\r\n	Animer, aider et guider à la réalisation des travaux pratiques.\r\n	Évaluer les connaissances et les compétences acquises.\r\n	Accompagner la planification et la réalisation de projets technologiques.\r\n\r\n2015 – 2019: Responsable informatique au Centre Académique de l’Orientation Scolaire de Kaolack (Sénégal).\r\n	Définir les besoins en informatique et gérer les achats de matériel ainsi que des licences.\r\n	Mettre en place les sessions de formations.\r\n	Faire des propositions sur l\'évolution de la stratégie informatique.\r\n\r\n2013 – 2015: Assistant au responsable informatique à l’Inspection de l’éducation de Nioro du Rip (Sénégal).\r\n	Maintenir et mettre à jour le parc informatique.\r\n	Participer à la mise en place de stratégies d\'évolution informatique.\r\n	Support utilisateurs sur les logiciels métiers.\r\n\r\n2011 – 2013: Professeur d’informatique au Centre de Formation Professionnelle de Nioro du Rip (Sénégal).\r\n	Dispenser des cours sur la bureautique et sur les algorithmes.\r\n	Gérer le réseau informatique et le parc machines.\r\n\r\n2009 – 2010: Analyste programmeur au Ministère de l’Éducation Nationale (Sénégal).\r\n	Recueil et analyse des besoins d’un système de gestion des écoles privées.\r\n	Conception, développement du produit, déploiement.\r\n	Technologies : PHP, HTML, MySQL, Notepad++.\r\nFORMATIONS\r\n\r\n2020 – 2021: Master 1 – MEEF 2nd Degré en Sciences industrielles de l’ingénieur à l’Université de Montpellier.\r\n\r\n2013 – 2015: Certificat d’Aptitude à l’Enseignement Secondaire, Technique et Professionnel en Informatique de \r\n                              Gestion à l’École Normale Supérieur de l’enseignement Technique et Professionnel de l’Université Cheikh Anta \r\n                              Diop de Dakar (attestation de compatibilité délivrée par le département de reconnaissance des diplômes d’Enic-\r\n                       Naric de France).\r\n\r\n2004 – 2008: Baccalauréat ès Sciences Appliquées (B. Sc. A.) option informatique du Département Informatique et de       \r\n                      génie logiciel de la Faculté des sciences et de génie de l’Université Laval du Québec (attestation de compatibilité     \r\n                      délivrée par le département de reconnaissance des diplômes d’Enic-Naric de France).\r\n\r\nEn 2003:           Baccalauréat de l’enseignement du second degré en Sciences Expérimentales de la Faculté des Sciences       \r\n                       et Techniques de l’Université Cheikh Anta Diop de Dakar.\r\n\r\nLANGUES\r\n\r\nFrançais : Courant      |      Anglais : Opérationnel \r\n\r\nCENTRES D’INTÉRÊT\r\n	                          \r\n                   Lecture          |        Football        |      Athlétisme          |        Automobile     ', 'publie', 1, '2026-02-21 13:19:38', '2026-02-21 16:50:38'),
(7, 7, 'INGÉNIEUR PÉDAGOGIQUE', 'Alioune Badara KANE\r\n\r\n              Adresse : 04, Rue de la Saulaie, 91620 NOZAY\r\n\r\n             Téléphone : 07 73 99 30 44 – Courriel : badu822003@ahoo.fr \r\n\r\nINGÉNIEUR PÉDAGOGIQUE / DIGITAL LEARNING \r\n\r\nCOMPÉTENCES CLÉS\r\n	\r\n	Conception et digitalisation de contenus pédagogiques.\r\n	Ingénierie de formation et analyse des besoins.\r\n	Maîtrise des outils LMS (Moodle, Chamilo, 360Learning…).\r\n	Création de modules e-learning (Articulate Storyline, Adobe Captivate…).\r\n	Pédagogie active et adaptive learning.\r\n	Gestion de projet en formation digitale.\r\n	Veille technopédagogique et innovation.\r\n     EXPÉRIENCES PROFESSIONNELLES\r\n	\r\nDepuis décembre 2026: Ingénieur Pédagogique en stage à l’École Normale Supérieur de l’Enseignement Technique et Professionnel de l’Université Cheikh Anta Diop de Dakar (Sénégal).\r\n	Conception et digitalisation de contenus pédagogiques.\r\n	Création de modules e-learning.\r\n	Gestion de projet en formation digitale.\r\n\r\nDepuis septembre 2021: Professeur en Sciences Industrielles de l’Ingénieur au Rectorat \r\nde Versailles (France).\r\n	Enseignement en lycée technologique.\r\n	Intégration des outils numériques dans l’enseignement.\r\n	Conception de ressources pédagogiques interactives.\r\n	Accompagnement des élèves dans leur parcours scolaire et professionnel.\r\n	Participer à des projets pédagogiques innovants.\r\n\r\n2015 – 2019: Responsable informatique au Centre Académique de l’Orientation Scolaire et Professionnelle de Kaolack (Sénégal).\r\n	Définir les besoins en informatique et gérer les achats de matériel ainsi que des licences.\r\n	Formation et sensibilisation aux outils numériques.\r\n	Faire des propositions sur l\'évolution de la stratégie informatique.\r\n\r\n2013 – 2015: Assistant au responsable informatique à l’Inspection de l’Éducation et de la Formation de Nioro du Rip (Sénégal).\r\n	Maintenir et mettre à jour le parc informatique.\r\n	Participer à la mise en place de stratégies d\'évolution informatique.\r\n	Support utilisateurs sur les logiciels métiers.\r\n\r\n2011 – 2013: Professeur d’informatique au Centre de Formation Professionnelle de Nioro \r\ndu Rip (Sénégal).\r\n	Dispenser des cours sur la bureautique et sur les algorithmes.\r\n	Gérer le réseau informatique et le parc machines.\r\n\r\n2009 – 2010: Analyste programmeur au Ministère de l’Éducation Nationale (Sénégal).\r\n	Recueil et analyse des besoins d’un système de gestion des écoles privées.\r\n	Conception, développement du produit, déploiement.\r\nFORMATIONS\r\n\r\n	Doctorat en Sciences de l’Éducation et de la Formation (En projet, Université de Lille).\r\n\r\n	Master 2 en Sciences de l’Éducation et de Formation parcours Ingénierie Pédagogique Multimodale (En projet, Université de Lille).\r\n\r\n	Master 1 aux Métiers de l’Enseignement, de l’Éducation et de la Formation \r\nmention 2nd Degré en Sciences industrielles de l’ingénieur à l’Université de Montpellier.\r\n\r\n	Certificat d’Aptitude à l’Enseignement Secondaire, Technique et Professionnel en Informatique de Gestion à l’École Normale Supérieur de l’Enseignement Technique et Professionnel de l’Université Cheikh Anta Diop de Dakar (attestation de compatibilité délivrée par le département de reconnaissance des diplômes d’Enic-Naric de France).\r\n\r\n	Baccalauréat ès Sciences Appliquées (B. Sc. A.) option Informatique du Département Informatique et de génie logiciel de la Faculté des sciences et de génie de l’Université Laval \r\ndu Québec (attestation de compatibilité délivrée par le département de reconnaissance des diplômes d’Enic-Naric de France).\r\n\r\n	Baccalauréat de l’enseignement du second degré en Sciences Expérimentales de la Faculté des Sciences et Techniques de l’Université Cheikh Anta Diop de Dakar.\r\n\r\nLANGUES\r\n\r\n	 Français : Courant.\r\n\r\n	 Anglais : Opérationnel.\r\nCENTRES D’INTÉRÊT\r\n\r\n	  Veille technologique et innovation pédagogique.\r\n\r\n	  Intelligence artificielle appliquée à l\'éducation.\r\n\r\n	  Expérimentation de nouvelles méthodes d\'apprentissage.', 'brouillon', 0, '2026-02-21 14:14:53', '2026-02-21 16:50:13'),
(8, 8, 'INGÉNIEUR PÉDAGOGIQUE / DIGITAL LEARNING', 'Alioune Badara KANE\r\n\r\n              Adresse : 04, Rue de la Saulaie, 91620 NOZAY\r\n\r\n             Téléphone : 07 73 99 30 44 – Courriel : badu822003@gmail.com \r\n\r\nINGÉNIEUR PÉDAGOGIQUE / DIGITAL LEARNING \r\n\r\nCOMPÉTENCES CLÉS\r\n	\r\n	Conception et digitalisation de contenus pédagogiques.\r\n	Ingénierie de formation et analyse des besoins.\r\n	Maîtrise des outils LMS (Moodle, Chamilo, 360Learning…).\r\n	Création de modules e-learning (Articulate Storyline, Adobe Captivate…).\r\n	Pédagogie active et adaptive learning.\r\n	Gestion de projet en formation digitale.\r\n	Veille technopédagogique et innovation.\r\n     EXPÉRIENCES PROFESSIONNELLES\r\n	\r\nDepuis décembre 2026: Ingénieur Pédagogique en stage à l’École Normale Supérieur de l’Enseignement Technique et Professionnel de l’Université Cheikh Anta Diop de Dakar (Sénégal).\r\n	Conception et digitalisation de contenus pédagogiques.\r\n	Création de modules e-learning.\r\n	Gestion de projet en formation digitale.\r\n\r\nDepuis septembre 2021: Professeur en Sciences Industrielles de l’Ingénieur au Rectorat \r\nde Versailles (France).\r\n	Enseignement en lycée technologique.\r\n	Intégration des outils numériques dans l’enseignement.\r\n	Conception de ressources pédagogiques interactives.\r\n	Accompagnement des élèves dans leur parcours scolaire et professionnel.\r\n	Participer à des projets pédagogiques innovants.\r\n\r\n2015 – 2019: Responsable informatique au Centre Académique de l’Orientation Scolaire et Professionnelle de Kaolack (Sénégal).\r\n	Définir les besoins en informatique et gérer les achats de matériel ainsi que des licences.\r\n	Formation et sensibilisation aux outils numériques.\r\n	Faire des propositions sur l\'évolution de la stratégie informatique.\r\n\r\n2013 – 2015: Assistant au responsable informatique à l’Inspection de l’Éducation et de la Formation de Nioro du Rip (Sénégal).\r\n	Maintenir et mettre à jour le parc informatique.\r\n	Participer à la mise en place de stratégies d\'évolution informatique.\r\n	Support utilisateurs sur les logiciels métiers.\r\n\r\n2011 – 2013: Professeur d’informatique au Centre de Formation Professionnelle de Nioro \r\ndu Rip (Sénégal).\r\n	Dispenser des cours sur la bureautique et sur les algorithmes.\r\n	Gérer le réseau informatique et le parc machines.\r\n\r\n2009 – 2010: Analyste programmeur au Ministère de l’Éducation Nationale (Sénégal).\r\n	Recueil et analyse des besoins d’un système de gestion des écoles privées.\r\n	Conception, développement du produit, déploiement.\r\nFORMATIONS\r\n\r\n	Doctorat en Sciences de l’Éducation et de la Formation (En projet, Université de Lille).\r\n\r\n	Master 2 en Sciences de l’Éducation et de Formation parcours Ingénierie Pédagogique Multimodale (En projet, Université de Lille).\r\n\r\n	Master 1 aux Métiers de l’Enseignement, de l’Éducation et de la Formation \r\nmention 2nd Degré en Sciences industrielles de l’ingénieur à l’Université de Montpellier.\r\n\r\n	Certificat d’Aptitude à l’Enseignement Secondaire, Technique et Professionnel en Informatique de Gestion à l’École Normale Supérieur de l’Enseignement Technique et Professionnel de l’Université Cheikh Anta Diop de Dakar (attestation de compatibilité délivrée par le département de reconnaissance des diplômes d’Enic-Naric de France).\r\n\r\n	Baccalauréat ès Sciences Appliquées (B. Sc. A.) option Informatique du Département Informatique et de génie logiciel de la Faculté des sciences et de génie de l’Université Laval \r\ndu Québec (attestation de compatibilité délivrée par le département de reconnaissance des diplômes d’Enic-Naric de France).\r\n\r\n	Baccalauréat de l’enseignement du second degré en Sciences Expérimentales de la Faculté des Sciences et Techniques de l’Université Cheikh Anta Diop de Dakar.\r\n\r\nLANGUES\r\n\r\n	 Français : Courant.\r\n\r\n	 Anglais : Opérationnel.\r\nCENTRES D’INTÉRÊT\r\n\r\n	  Veille technologique et innovation pédagogique.\r\n\r\n	  Intelligence artificielle appliquée à l\'éducation.\r\n\r\n	  Expérimentation de nouvelles méthodes d\'apprentissage.', 'publie', 1, '2026-02-21 14:16:42', '2026-02-21 14:17:11'),
(9, 8, 'DEVELOPPEUR - FULL STACK', 'Alioune KANE\r\n\r\n              Adresse : 04, Rue de la Saulaie, 91620 NOZAY\r\n\r\n             Téléphone : 07 73 99 30 44 – Courriel : badu822003@gmail.com \r\n\r\nINGÉNIEUR PÉDAGOGIQUE / DIGITAL LEARNING \r\n\r\nCOMPÉTENCES CLÉS\r\n	\r\n	Conception et digitalisation de contenus pédagogiques.\r\n	Ingénierie de formation et analyse des besoins.\r\n	Maîtrise des outils LMS (Moodle, Chamilo, 360Learning…).\r\n	Création de modules e-learning (Articulate Storyline, Adobe Captivate…).\r\n	Pédagogie active et adaptive learning.\r\n	Gestion de projet en formation digitale.\r\n	Veille technopédagogique et innovation.\r\n     EXPÉRIENCES PROFESSIONNELLES\r\n	\r\nDepuis décembre 2026: Ingénieur Pédagogique en stage à l’École Normale Supérieur de l’Enseignement Technique et Professionnel de l’Université Cheikh Anta Diop de Dakar (Sénégal).\r\n	Conception et digitalisation de contenus pédagogiques.\r\n	Création de modules e-learning.\r\n	Gestion de projet en formation digitale.\r\n\r\nDepuis septembre 2021: Professeur en Sciences Industrielles de l’Ingénieur au Rectorat \r\nde Versailles (France).\r\n	Enseignement en lycée technologique.\r\n	Intégration des outils numériques dans l’enseignement.\r\n	Conception de ressources pédagogiques interactives.\r\n	Accompagnement des élèves dans leur parcours scolaire et professionnel.\r\n	Participer à des projets pédagogiques innovants.\r\n\r\n2015 – 2019: Responsable informatique au Centre Académique de l’Orientation Scolaire et Professionnelle de Kaolack (Sénégal).\r\n	Définir les besoins en informatique et gérer les achats de matériel ainsi que des licences.\r\n	Formation et sensibilisation aux outils numériques.\r\n	Faire des propositions sur l\'évolution de la stratégie informatique.\r\n\r\n2013 – 2015: Assistant au responsable informatique à l’Inspection de l’Éducation et de la Formation de Nioro du Rip (Sénégal).\r\n	Maintenir et mettre à jour le parc informatique.\r\n	Participer à la mise en place de stratégies d\'évolution informatique.\r\n	Support utilisateurs sur les logiciels métiers.\r\n\r\n2011 – 2013: Professeur d’informatique au Centre de Formation Professionnelle de Nioro \r\ndu Rip (Sénégal).\r\n	Dispenser des cours sur la bureautique et sur les algorithmes.\r\n	Gérer le réseau informatique et le parc machines.\r\n\r\n2009 – 2010: Analyste programmeur au Ministère de l’Éducation Nationale (Sénégal).\r\n	Recueil et analyse des besoins d’un système de gestion des écoles privées.\r\n	Conception, développement du produit, déploiement.\r\nFORMATIONS\r\n\r\n	Doctorat en Sciences de l’Éducation et de la Formation (En projet, Université de Lille).\r\n\r\n	Master 2 en Sciences de l’Éducation et de Formation parcours Ingénierie Pédagogique Multimodale (En projet, Université de Lille).\r\n\r\n	Master 1 aux Métiers de l’Enseignement, de l’Éducation et de la Formation \r\nmention 2nd Degré en Sciences industrielles de l’ingénieur à l’Université de Montpellier.\r\n\r\n	Certificat d’Aptitude à l’Enseignement Secondaire, Technique et Professionnel en Informatique de Gestion à l’École Normale Supérieur de l’Enseignement Technique et Professionnel de l’Université Cheikh Anta Diop de Dakar (attestation de compatibilité délivrée par le département de reconnaissance des diplômes d’Enic-Naric de France).\r\n\r\n	Baccalauréat ès Sciences Appliquées (B. Sc. A.) option Informatique du Département Informatique et de génie logiciel de la Faculté des sciences et de génie de l’Université Laval \r\ndu Québec (attestation de compatibilité délivrée par le département de reconnaissance des diplômes d’Enic-Naric de France).\r\n\r\n	Baccalauréat de l’enseignement du second degré en Sciences Expérimentales de la Faculté des Sciences et Techniques de l’Université Cheikh Anta Diop de Dakar.\r\n\r\nLANGUES\r\n\r\n	 Français : Courant.\r\n\r\n	 Anglais : Opérationnel.\r\nCENTRES D’INTÉRÊT\r\n\r\n	  Veille technologique et innovation pédagogique.\r\n\r\n	  Intelligence artificielle appliquée à l\'éducation.\r\n\r\n	  Expérimentation de nouvelles méthodes d\'apprentissage.', 'brouillon', 0, '2026-02-21 14:19:52', '2026-02-21 15:13:53'),
(10, 6, 'Professeur d\'éducation physique et sportive (EPS)', 'F 0 R M AT I ON S \r\nLicence professionnelle \r\nInstitut National de la Jeunesse et des Sports (INJS) \r\nYaoundé - Cameroun \r\n2016 \r\nLicence 1 Lettres Modernes Françaises \r\nUniversité de Ngoa-Ekele de Yaoundé - Cameroun \r\n2014 \r\nBaccalauréat littéraire (Espagnol) \r\nCollège Adventiste de Yaoundé - Cameroun \r\n2013 \r\n\r\nE X P É R I E N C E S P R 0 F E S S ION N E LL E S \r\nEmployée polyvalente - McDonald \r\nCDI/ Dyon / Janv. 2025 \r\nPréparation de commandes, encaissement, conseils et \r\nrenseignements clients, nettoyage \r\nJoueuse de Handball - FAP( Forces Armées et Police) & l\'équipe \r\nNationale du Cameroun \r\nCDD/Yaoundé/ Oct. 2012 - Oct. 2024 \r\nParticipation à plusieurs compétitions internationales d\'handball dans \r\nplusieurs pays d\'Afrique et d\'Europe \r\nEnseignante d\'Éducative Physique et Sportive (EPS) - Collège Vogt & \r\nCollège Adventiste de Yaoundé - Cameroun \r\nCDI | Yaoundé | Sept. 2013 - Juin 2016 \r\nConception et mise en œuvre de séances d’EPS (au Secondaire), \r\névaluation des performances des élèves, maîtrise des différentes \r\ndisciplines sportives enseignées (sports collectifs, gymnastique), \r\nplanification et organisation d\'événements sportifs scolaires \r\n\r\nCO M P ÉT E NC ES T EC HNIQ U ES \r\n• Pédagogiques et didactiques \r\n• Gestion des équipements \r\n• Prévention et gestion des risques liés à la pratique sportive \r\n• Animation et coordination d\'activités péri & parascolaires \r\n• Communication\r\n\r\nLA N G U E S \r\n• Français (langue maternelle) \r\n• Anglais (B1) \r\n• Espagnol (B1) \r\n\r\nSAVOIR- ÊTRE \r\n• Organisation \r\n• Capacité d\'adaptation \r\n• Ouverture d\'esprit \r\n• Curiosité \r\n• Esprit d’équipe \r\n• Autonomie \r\n• Jovialité \r\n• Maîtrise de soi \r\n\r\nCENTRES D’ INTÉRÊT \r\n• Musique \r\n• voyage \r\n• Lecture \r\n.Shopping', 'brouillon', 0, '2026-02-22 14:50:57', '2026-02-22 14:50:57');

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(255) DEFAULT 'Portail CV',
  `site_description` text DEFAULT NULL,
  `items_per_page` int(11) DEFAULT 10,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Déchargement des données de la table `settings`
--

INSERT INTO `settings` (`id`, `site_name`, `site_description`, `items_per_page`, `created_at`, `updated_at`) VALUES
(1, 'CV', 'Plateforme de gestion de CV en ligne', 5, '2026-02-20 08:19:27', '2026-02-20 19:19:51');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `prenom` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `date_creation` timestamp NULL DEFAULT current_timestamp(),
  `date_modification` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_super_admin` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `nom`, `prenom`, `email`, `password`, `role`, `date_creation`, `date_modification`, `is_super_admin`) VALUES
(6, 'NDONGO ADZOMO', 'Christelle Morgane', 'ndongomorgane@gmail.com', '$2y$10$oClukP2ArtyRhguRNVlDMOviPsUtHe3qIxvd3aSDxayJ.97NI0VZK', 'user', '2026-02-19 08:55:14', '2026-02-19 08:55:14', 0),
(7, 'KANE', 'Alioune Badara', 'badu822003@yahoo.fr', '$2y$10$aDbzlVbYiGYubNs0SYBRi.Ad0GVp6VYj5NMr/U2zSiFWv9FsLlQwm', 'admin', '2026-02-20 07:25:55', '2026-02-20 08:50:09', 0),
(8, 'KANE', 'Alioune Badara', 'badu822003@gmail.com', '$2y$10$..PlpkKBWfKPl0glbfythefU.FlzVGKOZnHkej8CdYZA9GfWcrYLW', 'user', '2026-02-20 19:05:53', '2026-02-20 19:05:53', 0);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cvs`
--
ALTER TABLE `cvs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_visible` (`visible`);

--
-- Index pour la table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cvs`
--
ALTER TABLE `cvs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `cvs`
--
ALTER TABLE `cvs`
  ADD CONSTRAINT `cvs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
