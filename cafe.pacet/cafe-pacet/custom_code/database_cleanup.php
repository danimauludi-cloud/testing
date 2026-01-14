#!/usr/bin/env php
<?php
/**
 * CLI Script for Database Maintenance
 * Written by different developers over time
 * Mixed coding styles to show evolution
 */

// Some developers start with shebang for CLI scripts
declare(strict_types=1); // Strict typing - modern PHP

// Include required files
require_once __DIR__ . '/../vendor/autoload.php';

// Use statements with different formatting
use Illuminate\Foundation\Application;
use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\Category;

// Global variable - some developers still use these
$script_version = '2.1.0';

// Class definition with mixed brace styles
class DatabaseCleanupCommand extends Command {

    // Properties with different visibility declarations
    protected $signature = 'db:cleanup {--dry-run : Show what would be deleted}';

    protected $description = 'Clean up old database records';

    // Constructor with different parameter formatting
    public function __construct() {
        parent::__construct();
    }

    // Main handle method
    public function handle() {
        $this->info('Starting database cleanup...');

        // Some developers use very verbose variable names
        $is_dry_run_mode = $this->option('dry-run');

        // Others use short names
        $count = 0;

        // Mixed logic with different comment styles
        if ($is_dry_run_mode) {
            // Dry run mode - just show what would happen
            $this->warn('DRY RUN MODE - No changes will be made');
        }

        // Query with different formatting
        $old_products = Product::where('created_at', '<', now()->subMonths(12))
                              ->where('stock', 0)
                              ->get();

        // Loop with different styles
        foreach ($old_products as $product) {
            if ($is_dry_run_mode) {
                $this->line("Would delete product: {$product->name}");
            } else {
                // Actually delete
                $product->delete();
                $this->info("Deleted product: {$product->name}");
            }
            $count++;
        }

        // Different ways to output results
        if ($count > 0) {
            $this->info("Processed {$count} products");
        } else {
            $this->warn('No products to clean up');
        }

        // Some developers add ASCII art
        $this->line('+-------------------+');
        $this->line('| Cleanup Complete! |');
        $this->line('+-------------------+');

        return 0;
    }
}

// Function outside class - different style
function backup_database() {
    // Some developers write utility functions outside classes
    $timestamp = date('Y-m-d_H-i-s');
    $filename = "backup_{$timestamp}.sql";

    // Execute mysqldump or similar
    // This is just a placeholder
    echo "Creating backup: {$filename}\n";

    return $filename;
}

// Another function with different brace style
function log_activity($message)
{
    // Different brace placement
    $log_file = __DIR__ . '/../storage/logs/activity.log';
    $timestamp = date('Y-m-d H:i:s');

    // Append to log file
    file_put_contents($log_file, "[{$timestamp}] {$message}\n", FILE_APPEND);

    // Some developers add emojis or special characters
    echo "📝 Logged: {$message}\n";
}

// Script execution
if ($argc > 1 && $argv[1] === 'cleanup') {
    // Direct execution style
    echo "Running cleanup directly...\n";
    log_activity('Manual cleanup started');

    // Call the function
    backup_database();

    echo "Cleanup completed!\n";
} else {
    // Show usage
    echo "Usage: php database_cleanup.php cleanup\n";
    echo "Or use: php artisan db:cleanup\n";
}

// End of script - different comment styles
/*
 * This script demonstrates various coding styles
 * that different developers might use
 *
 * - Mixed brace styles
 * - Different comment formats
 * - Various naming conventions
 * - Inconsistent formatting
 */