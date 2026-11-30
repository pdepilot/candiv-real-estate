<?php
declare(strict_types=1);

const AUTH_LOGIN_SLIDE_COOKIE = 'candiv_login_slide';

function auth_login_slides(): array
{
    $catalog = [
        [
            'file' => 'estate-01.jpg',
            'kicker' => 'Private residences',
            'title' => 'Homes composed for quiet evenings.',
            'text' => 'A portfolio of estates selected for light, privacy, and lasting proportion.',
        ],
        [
            'file' => 'estate-02.jpg',
            'kicker' => 'Open elevations',
            'title' => 'Architecture that holds the daylight.',
            'text' => 'Glass, stone, and garden lines for residences meant to be lived in fully.',
        ],
        [
            'file' => 'estate-03.jpg',
            'kicker' => 'Waterside villas',
            'title' => 'Still water beside the house.',
            'text' => 'Pool courts and evening terraces from the CANDIV collection.',
        ],
        [
            'file' => 'estate-04.jpg',
            'kicker' => 'Hillside homes',
            'title' => 'A clear view, held close.',
            'text' => 'Contemporary houses set against sky, lawn, and long sightlines.',
        ],
        [
            'file' => 'estate-05.jpg',
            'kicker' => 'Interior living',
            'title' => 'Rooms arranged around the light.',
            'text' => 'Interiors finished for gathering, rest, and an unhurried pace.',
        ],
        [
            'file' => 'estate-06.jpg',
            'kicker' => 'Garden houses',
            'title' => 'A lawn that belongs to the house.',
            'text' => 'Family residences framed by planting, shade, and open ground.',
        ],
    ];

    $dir = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'img' . DIRECTORY_SEPARATOR . 'auth' . DIRECTORY_SEPARATOR;
    $ready = [];
    foreach ($catalog as $slide) {
        if (is_file($dir . $slide['file'])) {
            $ready[] = $slide;
        }
    }
    return $ready;
}

function auth_login_slide_index(): int
{
    $count = count(auth_login_slides());
    if ($count < 1) {
        return 0;
    }
    $raw = (int)($_COOKIE[AUTH_LOGIN_SLIDE_COOKIE] ?? 0);
    $index = $raw % $count;
    if ($index < 0) {
        $index += $count;
    }
    return $index;
}

function auth_login_advance_slide(): void
{
    $count = count(auth_login_slides());
    if ($count < 1) {
        return;
    }
    $next = (auth_login_slide_index() + 1) % $count;
    setcookie(AUTH_LOGIN_SLIDE_COOKIE, (string)$next, [
        'expires' => time() + 365 * 24 * 60 * 60,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE[AUTH_LOGIN_SLIDE_COOKIE] = (string)$next;
}
