<?php
namespace App\Controllers;

use Flight;

abstract class BaseController
{
    /** Rend une vue dans le layout commun. */
    protected function page(string $view, string $title, array $data = []): void
    {
        Flight::render($view, $data, 'content');
        Flight::render('layout', ['title' => $title]);
    }

    protected function post(): array
    {
        return Flight::request()->data->getData();
    }

    protected function query(string $key, ?string $default = null): ?string
    {
        $v = Flight::request()->query[$key] ?? null;
        return ($v !== null && $v !== '') ? (string) $v : $default;
    }

    protected function dateValide(?string $d): ?string
    {
        return ($d && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) ? $d : null;
    }
}
