<?php namespace ProcessWire;

/**
 * One-time seeder: creates the Physician Assistant user PA1234.
 * Visit this URL once in your browser while Laragon is running, then DELETE this file.
 *
 * URL: http://discharge-app.test/seed-pa.php
 */

define('PROCESSWIRE_BOOTSTRAP', true);
$rootPath = __DIR__;
if (DIRECTORY_SEPARATOR !== '/') {
    $rootPath = str_replace(DIRECTORY_SEPARATOR, '/', $rootPath);
}

require_once $rootPath . '/vendor/autoload.php';
require_once $rootPath . '/wire/core/ProcessWire.php';

$config = ProcessWire::buildConfig($rootPath);
$wire   = new ProcessWire($config);

header('Content-Type: text/plain; charset=utf-8');

// 1. Ensure the physician-assistant role exists
$role = $wire->roles->get('name=physician-assistant');
if (!$role || !$role->id) {
    $role = $wire->roles->add('physician-assistant');
    echo "Created role: physician-assistant (id={$role->id})\n";
} else {
    echo "Role already exists: physician-assistant (id={$role->id})\n";
}

// 2. Add required permissions to the role (login + page-view)
$requiredPermissions = ['page-view', 'login'];
foreach ($requiredPermissions as $permName) {
    $perm = $wire->permissions->get("name=$permName");
    if ($perm && $perm->id && !$role->hasPermission($permName)) {
        $role->addPermission($perm);
        echo "Added permission '$permName' to role\n";
    } elseif ($perm && $perm->id) {
        echo "Permission '$permName' already on role\n";
    } else {
        echo "Warning: permission '$permName' not found in system\n";
    }
}
$wire->roles->save($role);

// 3. Bail if user already exists
$existing = $wire->users->get('name=PA1234');
if ($existing && $existing->id) {
    // Make sure existing user has the role and can log in
    if (!$existing->hasRole($role)) {
        $existing->addRole($role);
        $wire->users->save($existing);
        echo "Added physician-assistant role to existing user PA1234\n";
    }
    echo "User PA1234 already exists (id={$existing->id}). Done.\n";
    echo "\n*** DELETE this file now: seed-pa.php ***\n";
    exit(0);
}

// 4. Create the user
$user = $wire->users->add('PA1234');
$user->pass = '1234';
$user->addRole($role);
$wire->users->save($user);

echo "User PA1234 created successfully (id={$user->id}).\n";
echo "Role: physician-assistant\n";
echo "Password: 1234\n";
echo "\n*** DELETE this file now: seed-pa.php ***\n";
