<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

class OptimizeImages extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'images:optimize
                            {folder=public/images : The folder containing images}
                            {--width=1200 : Maximum width of images}';

    /**
     * The console command description.
     */
    protected $description = 'Resize and optimize all images in a folder (including subfolders)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        ini_set('memory_limit', '512M');
        $folder = base_path($this->argument('folder'));
        $maxWidth = (int) $this->option('width');

        if (!File::exists($folder)) {
            $this->error("Folder not found: $folder");
            return 1;
        }

        $files = File::allFiles($folder);
        if (empty($files)) {
            $this->warn("No images found in folder: $folder");
            return 0;
        }

        $manager = new ImageManager(new Driver()); // GD driver
        $optimizedCount = 0;

        foreach ($files as $file) {
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                continue; // skip non-image files
            }

            $this->line("Processing: {$file->getRelativePathname()}");

            try {
                // 1. Read image
                $image = $manager->read($file->getRealPath());

                // Resize if larger than max width
                if ($image->width() > $maxWidth) {
                    $image->resize($maxWidth, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                }

                // Save with compression/quality
                if (in_array($ext, ['jpg', 'jpeg'])) {
                    $image->save($file->getRealPath(), 75); // 75% quality
                } elseif ($ext === 'png') {
                    $image->save($file->getRealPath(), 75); // PNG compression
                } elseif ($ext === 'webp') {
                    $image->save($file->getRealPath(), 75); // WebP quality
                }

                // 2. Optimize further with Spatie ImageOptimizer
                ImageOptimizer::optimize($file->getRealPath());

                $this->info("✔ Optimized: {$file->getRelativePathname()}");
                $optimizedCount++;
            } catch (\Exception $e) {
                $this->error("Failed: {$file->getRelativePathname()} ({$e->getMessage()})");
            }
        }

        $this->info("✅ Done! Optimized {$optimizedCount} images in folder [$folder]");
        return 0;
    }
}
