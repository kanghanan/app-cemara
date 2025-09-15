<?php

namespace App\Helpers;

class SidebarHelper
{
    // Menandai satu route sebagai aktif (untuk class CSS)
    public static function isActive(string $routeName): string
    {
        return request()->routeIs($routeName) ? 'active' : '';
    }

    // Menandai grup route sebagai aktif (untuk class CSS)
    public static function isGroupActive(array $routes): string
    {
        return self::isActiveGroup($routes) ? 'active' : '';
    }

    // Menandai grup route sebagai aktif (untuk kondisi collapse)
    public static function isActiveGroup(array $routes): bool
    {
        return collect($routes)->contains(fn($route) => request()->routeIs($route));
    }

    // Menandai prefix URL sebagai aktif (misalnya 'notulen/*')
    public static function isPrefix(string $prefix): bool
    {
        return request()->is($prefix . '*');
    }

    // Menandai route yang mengandung keyword (misalnya 'notulen')
    public static function contains(string $keyword): bool
    {
        return str_contains(request()->route()->getName(), $keyword);
    }
}
