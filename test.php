<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $user = App\Models\User::create([
        'name' => 'Tinker Test 3', 
        'email' => 'tinker3@example.com', 
        'password' => Hash::make('password')
    ]);
    
    $role = App\Models\Role::where('name', 'participant')->first();
    if ($role) {
        $user->roles()->attach($role);
    }
    
    event(new Illuminate\Auth\Events\Registered($user));

    echo 'Success: ' . $user->id;
} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
