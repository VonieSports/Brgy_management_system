<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class Navbar
{
    public static function build(string $context = 'admin'): array
    {
        $menu = match ($context) {
            'employee' => self::employeeMenu(),
            default    => self::adminMenu(),
        };

        $user = Auth::user();

        return collect($menu)
            ->map(function ($items, $groupLabel) use ($user) {
                $visible = collect($items)
                    ->filter(fn ($item) => self::canSee($item, $user))
                    ->map(fn ($item) => self::resolveItem($item, $user))
                    ->values()
                    ->all();

                return [
                    'label' => $groupLabel,
                    'items' => $visible,
                ];
            })
            ->filter(fn ($group) => ! empty($group['items']))
            ->values()
            ->all();
    }

    protected static function canSee(array $item, $user): bool
    {
        if (! $user) {
            return false;
        }
        if (! empty($item['role']) && ! $user->hasRole($item['role'])) {
            return false;
        }
        if (! empty($item['permission']) && ! $user->can($item['permission'])) {
            return false;
        }
        return true;
    }

    protected static function resolveItem(array $item, $user): array
    {
        $children = collect($item['children'] ?? [])
            ->filter(fn ($child) => self::canSee($child, $user))
            ->map(fn ($child) => self::resolveChild($child))
            ->values()
            ->all();

        $routeName = $item['route'] ?? null;

        $item['children'] = $children;
        $item['url']      = $routeName && Route::has($routeName)
            ? route($routeName, $item['params'] ?? [])
            : '#';

        $activeRoutes = $item['active_routes'] ?? ($routeName ? [$routeName] : []);

        $item['active'] = false;
        foreach ($activeRoutes as $pattern) {
            if (request()->routeIs($pattern, $pattern . '.*')) {
                $item['active'] = true;
                break;
            }
        }
        if (! $item['active']) {
            foreach ($children as $child) {
                if (! empty($child['active'])) {
                    $item['active'] = true;
                    break;
                }
            }
        }

        return $item;
    }

    protected static function resolveChild(array $child): array
    {
        $routeName = $child['route'] ?? null;

        $child['url'] = $routeName && Route::has($routeName)
            ? route($routeName, $child['params'] ?? [])
            : '#';

        $activeRoutes = $child['active_routes'] ?? ($routeName ? [$routeName] : []);

        $child['active'] = false;
        foreach ($activeRoutes as $pattern) {
            if (request()->routeIs($pattern, $pattern . '.*')) {
                $child['active'] = true;
                break;
            }
        }

        return $child;
    }

    /* =========================================================
     |  ADMIN MENU
     ========================================================= */

  protected static function adminMenu(): array
{
    return [
        'Main' => [
            [
                'label'         => 'Dashboard',
                'route'         => 'admin.dashboard',
                'active_routes' => ['admin.dashboard'],
                'icon'          => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
            ],

               [
                'label'         => 'Create Resident',
                'route'         => 'admin.create_residents',
                'active_routes' => ['admin.create_residents'],
                'icon'          => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
            ],

            [
                'label'         => 'Clearances & Docs',
                'route'         => 'admin.clearances.index',
                'active_routes' => ['admin.clearances.*'],
                'icon'          => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            ],
            [
                'label'         => 'Residents',
                'route'         => 'admin.residents.index',
                'active_routes' => ['admin.residents.*'],
                'icon'          => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            ],
            [
                'label'         => 'Peace and Order',
                'route'         => 'admin.peace_order.index',
                'active_routes' => ['admin.peace_order.*'],
                'icon'          => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            ],
            [
                'label'         => 'Health & Social Services',
                'route'         => 'admin.health.index',
                'active_routes' => ['admin.health.*'],
                'icon'          => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
            ],
            [
                'label'         => 'Inventory',
                'route'         => 'admin.inventory.index',
                'active_routes' => ['admin.inventory.*'],
                'icon'          => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
            ],
            [
                'label'         => 'Treasury & Fees',
                'route'         => 'admin.treasury.index',
                'active_routes' => ['admin.treasury.*'],
                'icon'          => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
            [
                'label'         => 'Assets & Logistics',
                'route'         => 'admin.assets.index',
                'active_routes' => ['admin.assets.*'],
                'icon'          => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10',
            ],
        ],
    ];
}

    /* =========================================================
     |  EMPLOYEE MENU
     ========================================================= */

    protected static function employeeMenu(): array
    {
        return [
            'Main' => [
                [
                    'label'         => 'Dashboard',
                    'route'         => 'employee.dashboard',
                    'active_routes' => ['employee.dashboard'],
                    'icon'          => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                ],
                [
                    'label'         => 'My Schedule',
                    'route'         => 'employee.schedule',
                    'active_routes' => ['employee.schedule'],
                    'icon'          => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                ],
                [
                    'label'         => 'My Bookings',
                    'route'         => 'employee.bookings',
                    'active_routes' => ['employee.bookings'],
                    'icon'          => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                ],
            ],

            'Residents' => [
                [
                    'label'         => 'Resident Records',
                    'route'         => 'employee.residents.index',
                    'active_routes' => ['employee.residents.*'],
                    'icon'          => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                ],
                [
                    'label'         => 'Certificates',
                    'route'         => 'employee.certificates.index',
                    'active_routes' => ['employee.certificates.*'],
                    'icon'          => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                ],
                [
                    'label'         => 'Blotters',
                    'route'         => 'employee.blotters.index',
                    'active_routes' => ['employee.blotters.*'],
                    'icon'          => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                ],
            ],

            'Account' => [
                [
                    'label'         => 'My Profile',
                    'route'         => 'employee.profile',
                    'active_routes' => ['employee.profile'],
                    'icon'          => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                ],
                [
                    'label'         => 'Notifications',
                    'route'         => 'employee.notifications',
                    'active_routes' => ['employee.notifications'],
                    'icon'          => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
                ],
            ],
        ];
    }
}