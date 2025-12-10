<?php
// Datos dinámicos del portafolio
$name = "Rocío Carolina Chávez Servín";
$title = "Software Engineer";
$description = "Profesional con experiencia en desarrollo de software.";

$skills = [
    "PHP", "Laravel", "JavaScript", "React", ".NET", "C#", 
    "Postman", "SQL", "Git", "HTML", "CSS"
];

$socials = [
    [
        "label" => "GitHub",
        "url" => "https://github.com/programmeuse5885"
    ],
    [
        "label" => "TikTok",
        "url" => "https://www.tiktok.com/@aprendiendoenbytes"
    ],
    // Puedes agregar más:
    // ["label" => "Twitter", "url" => "https://twitter.com/..."]
];

$projects = [
    [
        "name" => "API de Productos Artesanales (Laravel)",
        "desc" => "API REST en Laravel para gestionar productos y categorías (CRUD) de velas y jabones, ideal para integrarse con frontends e inventarios.",
        "url" => "https://github.com/programmeuse5885/api"
    ],
    [
        "name" => "Proyecto Cliente — Gestión de Materiales, Categorías y Proveedores",
        "desc" => "Frontend en Laravel Blade que consume la API para CRUD de materiales, categorías y proveedores, facilitando la gestión de inventario.",
        "url" => "https://github.com/programmeuse5885/client"
    ],
    [
        "name" => "Proyecto Laravel — Consulta de Datos",
        "desc" => "Aplicación en Laravel para consultar y gestionar datos de deportes y equipos, con vistas y relaciones básicas.",
        "url" => "https://github.com/programmeuse5885/Ejercicio4"
    ]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $name ?> - Portafolio</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>

<header>
    <h1><?= $name ?></h1>
    <h2><?= $title ?></h2>
    <p><?= $description ?></p>

    <div class="socials">
        <?php foreach ($socials as $social): ?>
            <a class="social-link" href="<?= $social['url'] ?>" target="_blank">
                <?= $social['label'] ?>
            </a>
        <?php endforeach; ?>
    </div>
    
</header>

<section>
    <h2>Habilidades</h2>
    <div class="skills-container">
        <?php foreach($skills as $skill): ?>
            <span class="skill"><?= $skill ?></span>
        <?php endforeach; ?>
    </div>
</section>

<section>
    <h2>Proyectos</h2>
    <div class="project-list">
        <?php foreach($projects as $p): ?>
            <div class="project-card">
                <h3><?= $p['name'] ?></h3>
                <p><?= $p['desc'] ?></p>
                <a class="btn" href="<?= $p['url'] ?>" target="_blank">Ver Proyecto</a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<footer>
    © <?= date('Y') ?> <?= $name ?> — Portafolio Profesional
</footer>

</body>
</html>
