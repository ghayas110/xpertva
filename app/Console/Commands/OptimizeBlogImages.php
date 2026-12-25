<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Support\ImageVariants;
use Illuminate\Console\Command;

class OptimizeBlogImages extends Command
{
    protected $signature = 'blogs:optimize-images {--force : Make the copies again even when they exist}';

    protected $description = 'Make smaller WebP copies of every blog cover image. Originals are kept.';

    public function handle(): int
    {
        if (! ImageVariants::supported()) {
            $this->error('This PHP has no WebP support (GD extension). Nothing was changed.');

            return self::FAILURE;
        }

        $made = 0;
        foreach (Blog::whereNotNull('image')->pluck('image')->unique() as $image) {
            if ($image === '' || filter_var($image, FILTER_VALIDATE_URL)) {
                continue;
            }

            $file = public_path('assets/images/' . $image);
            if (! is_file($file)) {
                $this->warn("Missing: $image");
                continue;
            }

            $written = ImageVariants::make($file, (bool) $this->option('force'));
            $made += count($written);
            foreach ($written as $path) {
                $this->line(sprintf('%s  %d KB  (original %d KB)', basename($path), filesize($path) / 1024, filesize($file) / 1024));
            }
        }

        $this->info("Done. $made copies made.");

        return self::SUCCESS;
    }
}
