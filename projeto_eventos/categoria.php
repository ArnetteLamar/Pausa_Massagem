<?php
// categoria.php
require_once __DIR__ . '/includes/db.php';
include __DIR__ . '/includes/header.php';

$lang = $_SESSION['lang'] ?? 'pt';
$slug = $_GET['slug'] ?? '';

if ($slug === '') {
    header('Location: events.php');
    exit;
}

/**
 * Configuração base das categorias
 * category_db TEM de corresponder ao campo "category" na tabela events
 */
$cats = [
    'retiro-yoga' => [
        'category_db' => 'Retiro Yoga',
        'title' => 'Retiro de Yoga',
        'desc'  => 'Um retiro pensado para pausa, respiração e presença.',
        'bullets' => [
            'Prática guiada de yoga',
            'Ambiente calmo e acolhedor',
            'Conexão corpo e mente'
        ],
    ],
    'auto-massagem' => [
        'category_db' => 'Auto Massagem',
        'title' => 'Masterclass Auto Massagem',
        'desc'  => 'Técnicas simples e eficazes para aliviar tensão no dia a dia.',
        'bullets' => [
            'Técnicas práticas',
            'Rotinas fáceis',
            'Alívio de stress'
        ],
    ],
    'master-2' => [
        'category_db' => 'Master 2',
        'title' => 'Masterclass a 2',
        'desc'  => 'Uma experiência partilhada de toque, presença e aprendizagem.',
        'bullets' => [
            'Experiência a dois',
            'Aprendizagem guiada',
            'Momento especial'
        ],
    ],
    'formacao' => [
        'category_db' => 'Introdução Massagem',
        'title' => 'Formação: Introdução à Massagem',
        'desc'  => 'Fundamentos essenciais para começares com confiança.',
        'bullets' => [
            'Bases da massagem',
            'Prática orientada',
            'Segurança e consciência corporal'
        ],
    ],
];

// slug inválido
if (!isset($cats[$slug])) {
    header('Location: events.php');
    exit;
}

// categoria ativa
$cat = $cats[$slug];

// imagens automáticas (organiza as pastas assim)
$cat['hero_img'] = "assets/img/categorias/hero/{$slug}.png";
$cat['gallery'] = [
    "assets/img/categorias/galeria/{$slug}-1.png",
    "assets/img/categorias/galeria/{$slug}-2.png",
    "assets/img/categorias/galeria/{$slug}-3.png",
];

// buscar eventos da BD
$stmt = $pdo->prepare("
    SELECT id, title, description, event_date, event_time, location, ticket_price
    FROM events
    WHERE category = ?
    ORDER BY event_date ASC, event_time ASC
");
$stmt->execute([$cat['category_db']]);
$events = $stmt->fetchAll();

// escolher page por idioma
$file = __DIR__ . "/pages/categoria.$slug.$lang.php";
if (!file_exists($file)) {
    $file = __DIR__ . "/pages/categoria.$slug.pt.php";
}

// inclui conteúdo
include $file;

// footer
include __DIR__ . '/includes/footer.php';
