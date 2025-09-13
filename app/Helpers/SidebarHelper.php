<?php

namespace App\Helpers;

class SidebarHelper
{
    // Untuk satu route
    public static function isActive($routeName): string
    {
        return request()->routeIs($routeName) ? 'active' : '';
    }

    // Untuk grup route, hasilnya string 'active' → cocok untuk class CSS
    public static function isGroupActive(array $routes): string
    {
        foreach ($routes as $route) {
            if (request()->routeIs($route)) {
                return 'active';
            }
        }
        return '';
    }

    // Untuk grup route, hasilnya boolean → cocok untuk kondisi collapse
    public static function isActiveGroup(array $routes): bool
    {
        foreach ($routes as $route) {
            if (request()->routeIs($route)) {
                return true;
            }
        }
        return false;
    }
}