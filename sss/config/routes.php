<?php
declare(strict_types=1);

return [
    '/'                     => 'views/resident/dashboard.php',
    '/login'                => 'auth/login.php',
    '/logout'               => 'auth/logout.php',
    '/admin'                => 'views/admin/dashboard.php',
    '/admin/buildings'      => 'views/admin/buildings.php',
    '/admin/flats'          => 'views/admin/flats.php',
    '/admin/residents'      => 'views/admin/residents.php',
    '/supervisor'           => 'views/supervisor/dashboard.php',
    '/supervisor/visitors'  => 'views/supervisor/visitors.php',
    '/supervisor/checkin'   => 'views/supervisor/checkin.php',
    '/supervisor/checkout'  => 'views/supervisor/checkout.php',
    '/resident'             => 'views/resident/dashboard.php',
    '/resident/requests'    => 'views/resident/visitor_requests.php',
    '/resident/approve'     => 'views/resident/approve_visitors.php',
    '/resident/maintenance' => 'views/resident/maintenance.php',
];
