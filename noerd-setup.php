<?php

/**
 * Noerd Starter Kit - Post Install Setup
 *
 * This script runs automatically after `composer create-project` or `laravel new --using`.
 * It installs npm dependencies, builds frontend assets, and prints next steps.
 */

echo "\n";
echo "  _   _                     _\n";
echo " | \\ | |  ___    ___  _ __ | |   Starter Kit\n";
echo " |  \\| | / _ \\  / _ \\| '__|| |   Laravel + Livewire 4\n";
echo " | |\\  || (_) ||  __/| |   | |___\n";
echo " |_| \\_| \\___/  \\___||_|   |_____|\n";
echo "\n";

// Install npm dependencies
echo "Installing npm dependencies...\n";
passthru('npm install 2>&1', $npmResult);
if ($npmResult !== 0) {
    echo "\n[WARNING] npm install failed. Run 'npm install' manually.\n";
}

// Build frontend assets
echo "\nBuilding frontend assets...\n";
passthru('npm run build 2>&1', $buildResult);
if ($buildResult !== 0) {
    echo "\n[WARNING] npm run build failed. Run 'npm run build' manually.\n";
}

// Remove this script from composer.json and delete the file
$composerPath = __DIR__ . '/composer.json';
if (file_exists($composerPath)) {
    $composerContent = file_get_contents($composerPath);
    $composerData = json_decode($composerContent, true);

    if (isset($composerData['scripts']['post-create-project-cmd'])) {
        $composerData['scripts']['post-create-project-cmd'] = array_values(
            array_filter(
                $composerData['scripts']['post-create-project-cmd'],
                fn($cmd) => ! str_contains($cmd, 'noerd-setup.php'),
            ),
        );

        file_put_contents(
            $composerPath,
            json_encode($composerData, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n",
        );
    }
}

// Delete this setup script
@unlink(__FILE__);

// Print next steps
echo "\n";
echo "==============================================\n";
echo "  Noerd Starter Kit installed successfully!\n";
echo "==============================================\n\n";
echo "Next steps:\n\n";
echo "  1. Configure your MySQL database in .env:\n";
echo "     DB_DATABASE=your_database\n";
echo "     DB_USERNAME=root\n";
echo "     DB_PASSWORD=\n\n";
echo "  2. Run the setup commands:\n";
echo "     php artisan migrate\n";
echo "     php artisan noerd:create-tenant --default\n";
echo "     php artisan noerd:create-admin\n";
echo "     php artisan db:seed\n\n";
echo "  3. Start the development server:\n";
echo "     composer dev\n\n";
echo "  Or in separate terminals:\n";
echo "     php artisan serve\n";
echo "     npm run dev\n\n";
