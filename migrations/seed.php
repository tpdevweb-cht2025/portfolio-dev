<?php

/**
 * Script de seeding pour portfoliodev
 * Utilisation : php seed.php
 */

/**
 * ==================== CONSTANTES DE CONFIGURATION ====================
 * Nombre de lignes par entité pour le seeding
 */
define('NUM_EMPLOYEES', 189);        // Employés
define('NUM_IMAGES', 165);           // Images
define('NUM_PROJECTS', 89);         // Projets

// Configuration de la connexion PDO
$host = 'localhost:3306';
$dbname = 'portfoliodev';
$username = 'root';
$password = '';

try {
    // Connexion sans spécifier la base de données pour créer le schéma
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    echo "✓ Connexion à la base de données réussie\n\n";

    // ==================== CRÉATION DU SCHÉMA ====================
    console("🗃️  Création du schéma de base de données...");
    $schemaSql = file_get_contents(__DIR__ . '/schema.sql');

    if ($schemaSql === false) {
        die("Erreur : Impossible de lire le fichier schema.sql\n");
    }

    // Exécution du schéma SQL
    $queries = preg_split('/;\s*$(?!\s*$)/', $schemaSql);
    foreach ($queries as $query) {
        if (trim($query) !== '') {
            try {
                $pdo->exec($query);
            } catch (PDOException $e) {
                // Ignorer les erreurs de table déjà existante
                if (strpos($e->getMessage(), 'already exists') === false) {
                    console("   ⚠️  Avertissement : " . $e->getMessage());
                }
            }
        }
    }
    console("   ✓ Schéma de base de données créé\n");

    // Connexion à la base de données portfoliodev
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage() . "\n");
}

// ==================== DONNÉES DE RÉFÉRENCE ====================

// Communes du Grand Est, Lorraine et Bourgogne
$cities = [
    // Grand Est - Bas-Rhin (67)
    ['name' => 'Strasbourg', 'postal_code' => '67000', 'department' => '67'],
    ['name' => 'Schiltigheim', 'postal_code' => '67300', 'department' => '67'],
    ['name' => 'Haguenau', 'postal_code' => '67500', 'department' => '67'],
    ['name' => 'Illkirch-Graffenstaden', 'postal_code' => '67400', 'department' => '67'],

    // Grand Est - Haut-Rhin (68)
    ['name' => 'Mulhouse', 'postal_code' => '68100', 'department' => '68'],
    ['name' => 'Colmar', 'postal_code' => '68000', 'department' => '68'],
    ['name' => 'Saint-Louis', 'postal_code' => '68300', 'department' => '68'],

    // Grand Est - Meurthe-et-Moselle (54)
    ['name' => 'Nancy', 'postal_code' => '54000', 'department' => '54'],
    ['name' => 'Vandœuvre-lès-Nancy', 'postal_code' => '54500', 'department' => '54'],
    ['name' => 'Villers-lès-Nancy', 'postal_code' => '54600', 'department' => '54'],
    ['name' => 'Lunéville', 'postal_code' => '54300', 'department' => '54'],

    // Grand Est - Moselle (57)
    ['name' => 'Metz', 'postal_code' => '57000', 'department' => '57'],
    ['name' => 'Thionville', 'postal_code' => '57100', 'department' => '57'],
    ['name' => 'Montigny-lès-Metz', 'postal_code' => '57950', 'department' => '57'],
    ['name' => 'Forbach', 'postal_code' => '57600', 'department' => '57'],

    // Grand Est - Vosges (88)
    ['name' => 'Épinal', 'postal_code' => '88000', 'department' => '88'],
    ['name' => 'Saint-Dié-des-Vosges', 'postal_code' => '88100', 'department' => '88'],
    ['name' => 'Gérardmer', 'postal_code' => '88400', 'department' => '88'],

    // Grand Est - Meuse (55)
    ['name' => 'Bar-le-Duc', 'postal_code' => '55000', 'department' => '55'],
    ['name' => 'Verdun', 'postal_code' => '55100', 'department' => '55'],

    // Grand Est - Aube (10)
    ['name' => 'Troyes', 'postal_code' => '10000', 'department' => '10'],
    ['name' => 'Romilly-sur-Seine', 'postal_code' => '10100', 'department' => '10'],

    // Grand Est - Marne (51)
    ['name' => 'Reims', 'postal_code' => '51100', 'department' => '51'],
    ['name' => 'Châlons-en-Champagne', 'postal_code' => '51000', 'department' => '51'],
    ['name' => 'Épernay', 'postal_code' => '51200', 'department' => '51'],

    // Grand Est - Haute-Marne (52)
    ['name' => 'Chaumont', 'postal_code' => '52000', 'department' => '52'],
    ['name' => 'Saint-Dizier', 'postal_code' => '52100', 'department' => '52'],

    // Grand Est - Ardennes (08)
    ['name' => 'Charleville-Mézières', 'postal_code' => '08000', 'department' => '08'],
    ['name' => 'Sedan', 'postal_code' => '08200', 'department' => '08'],

    // Bourgogne - Côte-d'Or (21)
    ['name' => 'Dijon', 'postal_code' => '21000', 'department' => '21'],
    ['name' => 'Beaune', 'postal_code' => '21200', 'department' => '21'],
    ['name' => 'Chenôve', 'postal_code' => '21300', 'department' => '21'],

    // Bourgogne - Saône-et-Loire (71)
    ['name' => 'Chalon-sur-Saône', 'postal_code' => '71100', 'department' => '71'],
    ['name' => 'Mâcon', 'postal_code' => '71000', 'department' => '71'],
    ['name' => 'Le Creusot', 'postal_code' => '71200', 'department' => '71'],
];

// Métiers du développement web et numérique
$statuses = [
    'Développeur Full Stack',
    'Développeur Frontend',
    'Développeur Backend',
    'Développeur PHP/Laravel',
    'Développeur React',
    'Développeur Vue.js',
    'Développeur Node.js',
    'Ingénieur DevOps',
    'Administrateur Systèmes',
    'Chef de Projet Web',
    'Scrum Master',
    'Product Owner',
    'UX/UI Designer',
    'Web Designer',
    'Intégrateur Web',
    'Développeur Mobile',
    'Architecte Logiciel',
    'Tech Lead',
    'CTO',
    'Développeur WordPress',
    'Consultant SEO',
    'Traffic Manager',
    'Data Analyst',
    'Ingénieur QA',
    'Testeur',
];

// Stacks de développement web
$stacks = [
    // React - Différentes versions
    ['name' => 'React', 'version' => '19.2.1', 'release_date' => '2025-12-03', 'link' => 'https://react.dev'],
    ['name' => 'React', 'version' => '19.1.0', 'release_date' => '2025-03-28', 'link' => 'https://react.dev'],
    ['name' => 'React', 'version' => '19.0.0', 'release_date' => '2024-12-05', 'link' => 'https://react.dev'],
    ['name' => 'React', 'version' => '18.3.0', 'release_date' => '2024-04-25', 'link' => 'https://react.dev'],
    ['name' => 'React', 'version' => '18.2.0', 'release_date' => '2023-06-14', 'link' => 'https://react.dev'],

    // Vue.js - Différentes versions
    ['name' => 'Vue.js', 'version' => '3.5.18', 'release_date' => '2025-07-23', 'link' => 'https://vuejs.org'],
    ['name' => 'Vue.js', 'version' => '3.4.0', 'release_date' => '2023-12-28', 'link' => 'https://vuejs.org'],
    ['name' => 'Vue.js', 'version' => '3.3.0', 'release_date' => '2023-05-11', 'link' => 'https://vuejs.org'],

    // Angular
    ['name' => 'Angular', 'version' => '18.0.0', 'release_date' => '2024-05-22', 'link' => 'https://angular.io'],
    ['name' => 'Angular', 'version' => '17.0.0', 'release_date' => '2023-11-08', 'link' => 'https://angular.io'],

    // Svelte
    ['name' => 'Svelte', 'version' => '5.0.0', 'release_date' => '2024-10-22', 'link' => 'https://svelte.dev'],
    ['name' => 'Svelte', 'version' => '4.2.0', 'release_date' => '2023-09-01', 'link' => 'https://svelte.dev'],

    // Next.js - Différentes versions
    ['name' => 'Next.js', 'version' => '16.1.0', 'release_date' => '2025-10-22', 'link' => 'https://nextjs.org'],
    ['name' => 'Next.js', 'version' => '15.3.0', 'release_date' => '2024-12-11', 'link' => 'https://nextjs.org'],
    ['name' => 'Next.js', 'version' => '15.0.0', 'release_date' => '2024-10-21', 'link' => 'https://nextjs.org'],
    ['name' => 'Next.js', 'version' => '14.2.0', 'release_date' => '2024-04-11', 'link' => 'https://nextjs.org'],
    ['name' => 'Next.js', 'version' => '14.0.0', 'release_date' => '2023-10-26', 'link' => 'https://nextjs.org'],

    // Nuxt.js
    ['name' => 'Nuxt.js', 'version' => '3.14.0', 'release_date' => '2024-11-01', 'link' => 'https://nuxt.com'],
    ['name' => 'Nuxt.js', 'version' => '3.8.0', 'release_date' => '2023-11-01', 'link' => 'https://nuxt.com'],

    // Astro
    ['name' => 'Astro', 'version' => '5.0.0', 'release_date' => '2024-12-03', 'link' => 'https://astro.build'],
    ['name' => 'Astro', 'version' => '4.0.0', 'release_date' => '2023-12-05', 'link' => 'https://astro.build'],

    // PHP - Différentes versions
    ['name' => 'PHP', 'version' => '8.4', 'release_date' => '2024-11-21', 'link' => 'https://www.php.net'],
    ['name' => 'PHP', 'version' => '8.3', 'release_date' => '2023-11-23', 'link' => 'https://www.php.net'],
    ['name' => 'PHP', 'version' => '8.2', 'release_date' => '2022-12-08', 'link' => 'https://www.php.net'],
    ['name' => 'PHP', 'version' => '8.1', 'release_date' => '2021-11-25', 'link' => 'https://www.php.net'],

    // Laravel - Différentes versions
    ['name' => 'Laravel', 'version' => '12.0', 'release_date' => '2025-02-24', 'link' => 'https://laravel.com'],
    ['name' => 'Laravel', 'version' => '11.0', 'release_date' => '2024-03-12', 'link' => 'https://laravel.com'],
    ['name' => 'Laravel', 'version' => '10.0', 'release_date' => '2023-02-14', 'link' => 'https://laravel.com'],
    ['name' => 'Laravel', 'version' => '9.0', 'release_date' => '2022-02-08', 'link' => 'https://laravel.com'],

    // Symfony - Différentes versions
    ['name' => 'Symfony', 'version' => '7.2', 'release_date' => '2024-11-29', 'link' => 'https://symfony.com'],
    ['name' => 'Symfony', 'version' => '7.0', 'release_date' => '2023-11-30', 'link' => 'https://symfony.com'],
    ['name' => 'Symfony', 'version' => '6.4', 'release_date' => '2023-11-30', 'link' => 'https://symfony.com'],

    // Node.js - Différentes versions LTS
    ['name' => 'Node.js', 'version' => '22.0.0', 'release_date' => '2024-04-24', 'link' => 'https://nodejs.org'],
    ['name' => 'Node.js', 'version' => '20.10.0', 'release_date' => '2023-11-22', 'link' => 'https://nodejs.org'],
    ['name' => 'Node.js', 'version' => '18.19.0', 'release_date' => '2023-11-29', 'link' => 'https://nodejs.org'],

    // Express.js
    ['name' => 'Express.js', 'version' => '4.21.0', 'release_date' => '2024-09-10', 'link' => 'https://expressjs.com'],
    ['name' => 'Express.js', 'version' => '4.18.0', 'release_date' => '2022-04-25', 'link' => 'https://expressjs.com'],

    // NestJS
    ['name' => 'NestJS', 'version' => '10.4.0', 'release_date' => '2024-07-24', 'link' => 'https://nestjs.com'],
    ['name' => 'NestJS', 'version' => '10.0.0', 'release_date' => '2023-06-01', 'link' => 'https://nestjs.com'],

    // FastAPI
    ['name' => 'FastAPI', 'version' => '0.115.0', 'release_date' => '2024-09-01', 'link' => 'https://fastapi.tiangolo.com'],
    ['name' => 'FastAPI', 'version' => '0.104.0', 'release_date' => '2023-10-01', 'link' => 'https://fastapi.tiangolo.com'],

    // Django
    ['name' => 'Django', 'version' => '5.1', 'release_date' => '2024-08-07', 'link' => 'https://djangoproject.com'],
    ['name' => 'Django', 'version' => '5.0', 'release_date' => '2023-12-04', 'link' => 'https://djangoproject.com'],

    // Base de données - MySQL
    ['name' => 'MySQL', 'version' => '9.0', 'release_date' => '2024-07-01', 'link' => 'https://www.mysql.com'],
    ['name' => 'MySQL', 'version' => '8.0', 'release_date' => '2018-04-19', 'link' => 'https://www.mysql.com'],

    // PostgreSQL
    ['name' => 'PostgreSQL', 'version' => '17.0', 'release_date' => '2024-09-26', 'link' => 'https://www.postgresql.org'],
    ['name' => 'PostgreSQL', 'version' => '16.0', 'release_date' => '2023-09-14', 'link' => 'https://www.postgresql.org'],

    // MongoDB
    ['name' => 'MongoDB', 'version' => '8.0', 'release_date' => '2024-11-05', 'link' => 'https://www.mongodb.com'],
    ['name' => 'MongoDB', 'version' => '7.0', 'release_date' => '2023-08-01', 'link' => 'https://www.mongodb.com'],

    // Redis
    ['name' => 'Redis', 'version' => '7.4', 'release_date' => '2024-07-01', 'link' => 'https://redis.io'],
    ['name' => 'Redis', 'version' => '7.2', 'release_date' => '2023-08-15', 'link' => 'https://redis.io'],

    // TypeScript - Différentes versions
    ['name' => 'TypeScript', 'version' => '5.7', 'release_date' => '2024-11-20', 'link' => 'https://www.typescriptlang.org'],
    ['name' => 'TypeScript', 'version' => '5.3', 'release_date' => '2023-11-20', 'link' => 'https://www.typescriptlang.org'],

    // Docker
    ['name' => 'Docker', 'version' => '27.0', 'release_date' => '2024-06-01', 'link' => 'https://www.docker.com'],
    ['name' => 'Docker', 'version' => '24.0', 'release_date' => '2023-05-02', 'link' => 'https://www.docker.com'],

    // Tailwind CSS
    ['name' => 'Tailwind CSS', 'version' => '4.0', 'release_date' => '2024-12-01', 'link' => 'https://tailwindcss.com'],
    ['name' => 'Tailwind CSS', 'version' => '3.4', 'release_date' => '2024-01-01', 'link' => 'https://tailwindcss.com'],

    // Vite
    ['name' => 'Vite', 'version' => '6.0', 'release_date' => '2024-11-26', 'link' => 'https://vitejs.dev'],
    ['name' => 'Vite', 'version' => '5.0', 'release_date' => '2023-11-16', 'link' => 'https://vitejs.dev'],
];

$firstNames = [
    'Antoine',
    'Marie',
    'Pierre',
    'Sophie',
    'Lucas',
    'Emma',
    'Thomas',
    'Julie',
    'Alexandre',
    'Léa',
    'Maxime',
    'Camille',
    'Nicolas',
    'Sarah',
    'Julien',
    'Clara',
    'Benjamin',
    'Laura',
    'Romain',
    'Manon',
    'Hugo',
    'Chloé',
    'Gabriel',
    'Anaïs',
    'Mathieu',
    'Inès',
    'Adrien',
    'Marine',
    'Clément',
    'Lucie',
    'Valentin',
    'Pauline',
    'Florian',
    'Alice',
    'Kevin',
    'Céline',
    'Dylan',
    'Morgane',
    'Quentin',
    'Justine',
    'Louis',
    'Océane',
    'Simon',
    'Mathilde',
    'Paul',
    'Elise',
    'Arthur',
    'Lisa',
];

$lastNames = [
    'Martin',
    'Bernard',
    'Dubois',
    'Thomas',
    'Robert',
    'Richard',
    'Petit',
    'Durand',
    'Leroy',
    'Moreau',
    'Simon',
    'Laurent',
    'Lefebvre',
    'Michel',
    'Garcia',
    'David',
    'Bertrand',
    'Roux',
    'Vincent',
    'Fournier',
    'Morel',
    'Girard',
    'André',
    'Lefevre',
    'Mercier',
    'Dupont',
    'Lambert',
    'Bonnet',
    'François',
    'Martinez',
    'Legrand',
    'Garnier',
    'Rousseau',
    'Blanc',
    'Guerin',
    'Muller',
    'Henry',
    'Roussel',
    'Nicolas',
    'Perrin',
];

$companyNames = [
    'TechVision',
    'Digital Solutions',
    'WebForce',
    'CodeFactory',
    'NetInnovation',
    'DataFlow',
    'CloudSystem',
    'SmartWeb',
    'CyberLink',
    'InfoTech',
    'WebAgency',
    'DigiConcept',
    'TechHub',
    'InnovLab',
    'WebCrafters',
    'E-Solutions',
    'NetworKing',
    'CodeMasters',
    'PixelPerfect',
    'ByteForce',
    'FusionWeb',
    'NovaDigital',
    'BluePixel',
    'UrbanCode',
    'HyperNet',
    'QuantumWeb',
    'SoftEdge',
    'NextGen Studio',
    'CloudWorks',
    'Skyline Tech',
    'PixelWorks',
    'CodeSmith',
    'DigitalCraft',
    'WebMakers',
    'ConnectLab',
    'BrightCode',
    'SmartFactory',
    'EdgeSoft',
    'WebPulse',
    'AlphaWeb',
    'DigitalWave',
    'NeonSoft',
    'CloudBridge',
    'PixelStorm',
    'RocketWeb',
    'TechBridge',
    'CoreDigital',
    'OrbitWeb',
    'SolidCode',
    'PrimeWeb',
    'HexaDigital',
    'DigitalForge',
    'WebConnect',
    'CyberStudio',
    'SoftLine',
    'NovaWeb',
    'PixelLink',
    'WebSphere',
    'CodeLab',
    'DevStudio',
    'SkyNet Digital',
    'BinaryWorks',
    'SilverWeb',
    'CodeEngine',
    'DigitalHive',
    'CreativeWeb',
    'CloudForge',
    'NetStudio',
    'SoftBridge',
    'BrightLabs',
    'WebPulse Studio',
    'RocketLabs',
    'NextLevel Web',
    'DigitalRoots',
    'UrbanDigital',
    'PixelStudio',
    'WebPilot',
    'CodeBase',
    'DeepWeb Studio',
    'CloudCraft',
    'HyperPixel',
    'FrameWeb',
    'NeonWeb',
    'ShiftDigital',
    'PrimePixel',
    'TechSquare',
    'ModulWeb',
    'FlowDigital',
    'SparkWeb',
    'CoreWeb',
    'OpenWave',
    'VertiWeb',
    'LoopDigital',
    'BrightPixel',
    'EdgeWeb',
    'AtlasDigital',
    'SkyCode',
];

$customerTypes = [
    'TPE/PME',
    'Artisans',
    'Associations',
    'Administration',
    'Collectivités',
    'Startups',
    'ETI',
    'Grand compte',
    'Commerçants',
    'Professions libérales',
    'ONG',
    'Établissements publics',
    'Fédérations',
    'Coopératives',
    'Franchises',
];


$projectTitles = [
    'Site E-commerce Mode',
    'Application Gestion RH',
    'Plateforme E-learning',
    'Site Vitrine Corporate',
    'Application Mobile Tourisme',
    'Portail Intranet',
    'Site Réservation Hôtelière',
    'Application Gestion Stock',
    'Marketplace Artisans',
    'Blog d\'entreprise',
    'Application Suivi Projet',
    'Site Association',
    'Plateforme Événementiel',
    'Application Mobile Banking',
    'Site E-commerce Alimentaire',
    'CRM Sur Mesure',
    'Application Livraison',
    'Portail Client',
    'Application Fitness',
    'Site Restaurant',
    'Application Comptabilité',
    'Plateforme Formation',
];

// ==================== FONCTIONS UTILES ====================

/**
 * Génère une adresse email aléatoire
 *
 * @param string $firstName Prénom
 * @param string $lastName Nom
 * @param string|null $domain Domaine personnalisé ou null pour un domaine aléatoire
 * @return string Adresse email générée
 */
function generateEmail($firstName, $lastName, $domain = null)
{
    $domains = $domain ? [$domain] : ['gmail.com', 'outlook.fr', 'yahoo.fr', 'hotmail.fr'];
    $selectedDomain = $domains[array_rand($domains)];
    return strtolower($firstName . '.' . $lastName . rand(1, 999) . '@' . $selectedDomain);
}

/**
 * Génère un numéro de téléphone français aléatoire
 *
 * @return string Numéro de téléphone au format 0X XX XX XX XX
 */
function generatePhone()
{
    return '0' . rand(1, 7) . sprintf('%08d', rand(0, 99999999));
}

/**
 * Génère une URL unique à partir d'un nom
 *
 * @param string $name Nom à convertir en URL
 * @param int $minSuffix Minimum pour le suffixe aléatoire (par défaut: 100)
 * @param int $maxSuffix Maximum pour le suffixe aléatoire (par défaut: 9999)
 * @param string $tld Domaine de premier niveau (par défaut: 'fr')
 * @return string URL générée
 * @throws InvalidArgumentException Si le nom est vide
 */
function generateUrl($name, $minSuffix = 100, $maxSuffix = 9999, $tld = 'fr')
{
    if (empty($name)) {
        throw new InvalidArgumentException('Le nom ne peut pas être vide');
    }

    if ($minSuffix >= $maxSuffix) {
        throw new InvalidArgumentException('Le suffixe minimum doit être inférieur au maximum');
    }

    // Nettoyage du nom : suppression des espaces et conversion en minuscule
    $slug = strtolower(trim($name));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    // Génération d'un suffixe unique
    $suffix = mt_rand($minSuffix, $maxSuffix);

    return "https://www.{$slug}-{$suffix}.{$tld}";
}

/**
 * Génère une date aléatoire entre deux années
 *
 * @param int $startYear Année de début (par défaut: 2020)
 * @param int $endYear Année de fin (par défaut: 2025)
 * @return string Date au format Y-m-d
 * @throws InvalidArgumentException Si les années sont invalides
 */
function generateDate($startYear = 2020, $endYear = 2025)
{
    // Validation des années
    if (!is_int($startYear) || !is_int($endYear)) {
        throw new InvalidArgumentException('Les années doivent être des entiers');
    }

    if ($startYear < 1970 || $endYear > 2100) {
        throw new InvalidArgumentException('Les années doivent être comprises entre 1970 et 2100');
    }

    if ($startYear > $endYear) {
        throw new InvalidArgumentException('L\'année de début doit être inférieure ou égale à l\'année de fin');
    }

    // Génération des timestamps
    $startTimestamp = mktime(0, 0, 0, 1, 1, $startYear);
    $endTimestamp = mktime(23, 59, 59, 12, 31, $endYear);

    // Sécurité : vérifier que les timestamps sont valides
    if ($startTimestamp === false || $endTimestamp === false) {
        throw new RuntimeException('Impossible de générer les timestamps pour les années spécifiées');
    }

    // Génération d'une date aléatoire
    $randomTimestamp = mt_rand($startTimestamp, $endTimestamp);

    return date('Y-m-d', $randomTimestamp);
}

function console($message)
{
    echo $message . "\n";
}

function generateDateFromToday($minDays = -300, $maxDays = 300)
{
    $today = time();
    $randomDays = rand($minDays, $maxDays);
    return date('Y-m-d', strtotime("$randomDays days", $today));
}

// ==================== INSERTION DES DONNÉES ====================

console("🚀 Début du seeding...\n");

// 1. Insertion des villes
console("📍 Insertion des villes...");
$stmt = $pdo->prepare("INSERT INTO cities (name, postal_code, department) VALUES (?, ?, ?)");
$cityIds = [];
foreach ($cities as $city) {
    try {
        $stmt->execute([$city['name'], $city['postal_code'], $city['department']]);
        $cityIds[] = $pdo->lastInsertId();
    } catch (PDOException $e) {
        console("   Erreur ville {$city['name']}: " . $e->getMessage());
    }
}
console("   ✓ " . count($cityIds) . " villes insérées\n");

// 2. Insertion des statuts (métiers)
console("💼 Insertion des métiers...");
$stmt = $pdo->prepare("INSERT INTO statuses (job_title) VALUES (?)");
$statusIds = [];
foreach ($statuses as $status) {
    try {
        $stmt->execute([$status]);
        $statusIds[] = $pdo->lastInsertId();
    } catch (PDOException $e) {
        console("   Erreur statut $status: " . $e->getMessage());
    }
}
console("   ✓ " . count($statusIds) . " métiers insérés\n");

// 3. Insertion des stacks
console("⚡ Insertion des stacks...");
$stmt = $pdo->prepare("INSERT INTO stacks (name, version, release_date, link) VALUES (?, ?, ?, ?)");
$stackIds = [];
foreach ($stacks as $stack) {
    try {
        $stmt->execute([$stack['name'], $stack['version'], $stack['release_date'], $stack['link']]);
        $stackIds[] = $pdo->lastInsertId();
    } catch (PDOException $e) {
        console("   Erreur stack {$stack['name']}: " . $e->getMessage());
    }
}
console("   ✓ " . count($stackIds) . " stacks insérées\n");

// 4. Insertion des clients
console("🏢 Insertion des clients...");
$stmt = $pdo->prepare("INSERT INTO customers (name, description, email, phone_number, url, type, city_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
$customerIds = [];

// Parcourir chaque nom de compagnie du tableau
foreach ($companyNames as $companyName) {
    $name = $companyName;
    $description = "Entreprise spécialisée dans les solutions numériques et le développement web.";
    $email = generateEmail('contact', strtolower(str_replace(' ', '', $companyName)), '.fr');
    $phone = generatePhone();
    $url = generateUrl($companyName);
    $type = $customerTypes[array_rand($customerTypes)];
    $cityId = $cityIds[array_rand($cityIds)];

    try {
        $stmt->execute([$name, $description, $email, $phone, $url, $type, $cityId]);
        $customerIds[] = $pdo->lastInsertId();
    } catch (PDOException $e) {
        // Afficher les erreurs pour le débogage
        console("   ⚠️  Erreur client $name: " . $e->getMessage());
        // Si erreur unique constraint, on génère des valeurs uniques
        if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
            // Réessayer avec des valeurs uniques
            $email = generateEmail('contact', strtolower(str_replace(' ', '', $companyName)), '.fr');
            $phone = generatePhone();
            $url = generateUrl($companyName);
            try {
                $stmt->execute([$name, $description, $email, $phone, $url, $type, $cityId]);
                $customerIds[] = $pdo->lastInsertId();
            } catch (PDOException $e2) {
                console("   ⚠️  Échec après réessai: " . $e2->getMessage());
                continue;
            }
        } else {
            continue;
        }
    }
}
console("   ✓ " . count($customerIds) . " clients insérés\n");

// 5. Insertion des employés
console("👥 Insertion des employés...");
$stmt = $pdo->prepare("INSERT INTO employees (first_name, last_name, bio, email, city_id) VALUES (?, ?, ?, ?, ?)");
$employeeIds = [];
$numEmployees = NUM_EMPLOYEES;

for ($i = 0; $i < $numEmployees; $i++) {
    $firstName = $firstNames[array_rand($firstNames)];
    $lastName = $lastNames[array_rand($lastNames)];
    $bio = "Passionné par le développement web et les nouvelles technologies. Expérience de " . rand(2, 10) . " ans dans le domaine.";
    $email = generateEmail($firstName, $lastName);
    $cityId = $cityIds[array_rand($cityIds)];

    try {
        $stmt->execute([$firstName, $lastName, $bio, $email, $cityId]);
        $employeeIds[] = $pdo->lastInsertId();
    } catch (PDOException $e) {
        continue;
    }
}
console("   ✓ " . count($employeeIds) . " employés insérés\n");

// 6. Insertion des images
console("🖼️  Insertion des images...");
$stmt = $pdo->prepare("INSERT INTO images (path, name, alt) VALUES (?, ?, ?)");
$imageIds = [];
$numImages = NUM_IMAGES;

for ($i = 1; $i <= $numImages; $i++) {
    $path = "/uploads/projects/project_" . $i . "_" . uniqid() . ".jpg";
    $name = "Image projet " . $i;
    $alt = "Capture d'écran du projet " . $i;

    try {
        $stmt->execute([$path, $name, $alt]);
        $imageIds[] = $pdo->lastInsertId();
    } catch (PDOException $e) {
        continue;
    }
}
console("   ✓ " . count($imageIds) . " images insérées\n");

// 7. Insertion des projets
console("📁 Insertion des projets...");
$stmt = $pdo->prepare("INSERT INTO projects (title, description, start_date, end_date, url, customer_id) VALUES (?, ?, ?, ?, ?, ?)");
$projectIds = [];
$numProjects = NUM_PROJECTS;

$projectDescriptions = [
    "Développement d'une solution web moderne avec une architecture scalable et performante.",
    "Création d'une plateforme intuitive offrant une expérience utilisateur optimale et responsive.",
    "Conception d'une application web full-stack avec API RESTful et interface React moderne.",
    "Mise en place d'un système de gestion complet avec dashboard administrateur et reporting avancé.",
    "Développement d'un site e-commerce avec paiement sécurisé et gestion de stock en temps réel.",
    "Application web SaaS multi-tenant avec authentification JWT et base de données PostgreSQL.",
    "Plateforme collaborative permettant la gestion de projets et le suivi en temps réel des tâches.",
    "Solution digitale sur-mesure avec intégration d'API tierces et système de notifications.",
    "Application mobile-first développée avec les dernières technologies web et Progressive Web App.",
    "Système de réservation en ligne avec calendrier interactif et confirmation automatique par email.",
    "Portail client personnalisé avec espace membre sécurisé et gestion documentaire.",
    "Plateforme de formation en ligne avec système de quiz, progression et certification automatique.",
    "Application de gestion RH complète incluant planning, congés et évaluation des performances.",
    "Site vitrine élégant avec CMS headless, optimisation SEO et performances maximales.",
    "Marketplace connectant vendeurs et acheteurs avec système de notation et messagerie intégrée.",
    "Application de livraison avec tracking GPS en temps réel et notifications push.",
    "Plateforme événementielle avec billetterie en ligne et scan de QR codes à l'entrée.",
    "Solution CRM sur-mesure avec pipeline de ventes, relances automatiques et reporting.",
    "Application de gestion de stock avec codes-barres, inventaire et alertes de réapprovisionnement.",
    "Réseau social d'entreprise favorisant la collaboration et le partage de connaissances.",
    "Plateforme de réservation multi-services avec agenda synchronisé et rappels automatiques.",
    "Application de suivi de commandes avec interface client et back-office pour les livreurs.",
    "Site institutionnel avec multilingue, accessibilité RGAA et conformité RGPD.",
    "Outil de planification intelligent avec suggestions basées sur l'IA et optimisation des ressources.",
    "Plateforme de mise en relation professionnelle avec système de matching automatique.",
];

for ($i = 0; $i < $numProjects; $i++) {
    $title = $projectTitles[array_rand($projectTitles)] . " " . rand(1, 100);
    $description = $projectDescriptions[array_rand($projectDescriptions)];
    $startDate = generateDateFromToday(-300, 2);
    $endDate = date('Y-m-d', strtotime($startDate . ' +' . rand(30, 365) . ' days'));
    $url = generateUrl($title);
    $customerId = $customerIds[array_rand($customerIds)];

    try {
        $stmt->execute([$title, $description, $startDate, $endDate, $url, $customerId]);
        $projectIds[] = $pdo->lastInsertId();
    } catch (PDOException $e) {
        continue;
    }
}
console("   ✓ " . count($projectIds) . " projets insérés\n");


// 8. Liaison projets-stacks
console("🔗 Liaison projets-stacks...");
$stmt = $pdo->prepare("INSERT INTO projects_stacks (project_id, stack_id) VALUES (?, ?)");
$projectStackCount = 0;

foreach ($projectIds as $projectId) {
    // Chaque projet utilise entre 3 et 8 stacks
    $numStacks = rand(3, 8);
    $selectedStacks = array_rand(array_flip($stackIds), $numStacks);

    foreach ($selectedStacks as $stackId) {
        try {
            $stmt->execute([$projectId, $stackId]);
            $projectStackCount++;
        } catch (PDOException $e) {
            continue;
        }
    }
}
console("   ✓ $projectStackCount liaisons projets-stacks créées\n");

// 9. Liaison images-projets
console("🔗 Liaison images-projets...");
$stmt = $pdo->prepare("INSERT INTO images_projects (project_id, image_id) VALUES (?, ?)");
$imageProjectCount = 0;

foreach ($projectIds as $projectId) {
    // Chaque projet a entre 1 et 4 images
    $numImages = rand(1, 4);
    $selectedImages = array_rand(array_flip($imageIds), min($numImages, count($imageIds)));
    $selectedImages = is_array($selectedImages) ? $selectedImages : [$selectedImages];

    foreach ($selectedImages as $imageId) {
        try {
            $stmt->execute([$projectId, $imageId]);
            $imageProjectCount++;
        } catch (PDOException $e) {
            continue;
        }
    }
}
console("   ✓ $imageProjectCount liaisons images-projets créées\n");

// 10. Liaison employés-projets-statuts avec gestion des responsables
console("🔗 Liaison employés-projets-statuts (avec responsables)...");
$stmt = $pdo->prepare("INSERT INTO employees_projects_statuses (project_id, employee_id, status_id, is_resp) VALUES (?, ?, ?, ?)");
$epsCount = 0;

foreach ($projectIds as $projectId) {
    // Chaque projet a entre 2 et 11 développeurs
    $numDevs = rand(2, 11);
    $selectedEmployees = array_rand(array_flip($employeeIds), min($numDevs, count($employeeIds)));
    $selectedEmployees = is_array($selectedEmployees) ? $selectedEmployees : [$selectedEmployees];

    // Déterminer le nombre de responsables selon la règle
    $numResp = ($numDevs >= 1 && $numDevs <= 6) ? 1 : 2;

    // Mélanger pour sélectionner aléatoirement les responsables
    shuffle($selectedEmployees);

    foreach ($selectedEmployees as $index => $employeeId) {
        $statusId = $statusIds[array_rand($statusIds)];
        $isResp = ($index < $numResp) ? 1 : 0;

        try {
            $stmt->execute([$projectId, $employeeId, $statusId, $isResp]);
            $epsCount++;
        } catch (PDOException $e) {
            continue;
        }
    }
}
console("   ✓ $epsCount liaisons employés-projets-statuts créées\n");

// ==================== RÉSUMÉ ====================

console("\n" . str_repeat("=", 50));
console("✅ SEEDING TERMINÉ AVEC SUCCÈS");
console(str_repeat("=", 50));
console("📊 Récapitulatif des insertions :");
console("   • Villes : " . count($cityIds));
console("   • Métiers : " . count($statusIds));
console("   • Stacks : " . count($stackIds));
console("   • Clients : " . count($customerIds));
console("   • Employés : " . count($employeeIds));
console("   • Images : " . count($imageIds));
console("   • Projets : " . count($projectIds));
console("   • Projets-Stacks : $projectStackCount");
console("   • Images-Projets : $imageProjectCount");
console("   • Employés-Projets-Statuts : $epsCount");
console(str_repeat("=", 50) . "\n");
