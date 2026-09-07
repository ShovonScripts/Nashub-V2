<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CleanupOrphanFiles extends Command
{
    protected $signature = 'app:cleanup-orphan-files {--dry-run : Only list files that would be deleted, do not delete anything}';

    protected $description = 'Delete images/files on disk that are no longer referenced anywhere in the database';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');
        $referenced = $this->buildReferencedPaths();
        $storageDeletes = 0;
        $storageBytes = 0;
        $uploadDeletes = 0;
        $uploadBytes = 0;
        $allFiles = Storage::disk('public')->allFiles();
        $uploadsDirectory = $this->uploadsDirectory();
        $storageRoot = Storage::disk('public')->path('');

        // --------------------------------------------------------------
        // 1) storage/app/public sweep
        // --------------------------------------------------------------
        foreach ($allFiles as $file) {
            if (basename($file) === '.gitignore') {
                continue;
            }

            if (isset($referenced[$file])) {
                continue;
            }

            $storageDeletes++;
            $storageBytes += Storage::disk('public')->size($file);

            if ($dryRun) {
                $this->line('  [storage] would delete: ' . $file);
            } else {
                Storage::disk('public')->delete($file);
                $this->line('  [storage] deleted: ' . $file);
            }
        }

        // --------------------------------------------------------------
        // 2) public/uploads sweep
        // --------------------------------------------------------------
        foreach ($this->uploadFiles($uploadsDirectory) as $relative => $absolute) {
            $key = 'uploads/' . $relative;

            if (isset($referenced[$key])) {
                continue;
            }

            $uploadDeletes++;
            $uploadBytes += filesize($absolute);

            if ($dryRun) {
                $this->line('  [uploads] would delete: ' . $relative);
            } else {
                @unlink($absolute);
                $this->line('  [uploads] deleted: ' . $relative);
            }
        }

        // --------------------------------------------------------------
        // 3) remove empty directories (never run in dry-run)
        // --------------------------------------------------------------
        if (!$dryRun) {
            $this->removeEmptyDirectories($storageRoot);
            $this->removeEmptyDirectories($uploadsDirectory);
        }

        $totalMb = number_format(($storageBytes + $uploadBytes) / 1048576, 2);
        $verb = $dryRun ? 'Would delete' : 'Deleted';

        $this->newLine();
        $this->info("{$verb} {$storageDeletes} storage file(s) and {$uploadDeletes} upload file(s) (≈ {$totalMb} MB).");
        $this->info('Files that are still referenced from the database were kept.');

        return self::SUCCESS;
    }

    /**
     * Build the full set of normalized paths (e.g. "addons/xyz.jpg",
     * "uploads/logo_x.png") that are referenced from the database.
     */
    protected function buildReferencedPaths(): array
    {
        $referenced = [];

        $add = function ($path) use (&$referenced): void {
            if (!$path || !is_string($path)) {
                return;
            }

            $path = ltrim(str_replace('\\', '/', $path), '/');

            // Never treat "storage/..." prefixed values as raw disk paths
            if (str_starts_with($path, 'storage/')) {
                $path = substr($path, strlen('storage/'));
            }

            if ($path !== '' && $path !== 'storage') {
                $referenced[$path] = true;
            }
        };

        // User uploaded media (avatars, CVs, project images, gallery)
        foreach (DB::table('media')->pluck('file_path') as $path) {
            $add($path);
        }

        // Blog posts
        foreach (DB::table('blog_posts')->get(['featured_image', 'og_image', 'content']) as $post) {
            $add($post->featured_image);
            $add($post->og_image);

            // Inline images uploaded by the rich text editor (blog/images/...)
            if ($post->content) {
                if (preg_match_all('#(?:/storage/)?(blog/images/[A-Za-z0-9_./-]+)#', $post->content, $matches)) {
                    foreach ($matches[1] as $inline) {
                        $add($inline);
                    }
                }
            }
        }

        // Hero / page backgrounds
        foreach (DB::table('hero_settings')->pluck('background_image') as $path) {
            $add($path);
        }

        // Addon images
        foreach (DB::table('addons')->pluck('image') as $path) {
            $add($path);
        }

        // Profile showcase images
        foreach (DB::table('profiles')->pluck('showcase_image') as $path) {
            $add($path);
        }

        // Support ticket attachments
        foreach (DB::table('support_token_replies')->pluck('attachment_path') as $path) {
            $add($path);
        }

        // Contact form submissions
        foreach (DB::table('contact_submissions')->pluck('attachment_path') as $path) {
            $add($path);
        }

        // Global settings images (saved in public/uploads)
        foreach (DB::table('settings')->whereIn('key', ['site_logo', 'site_favicon', 'og_image'])->pluck('value') as $path) {
            $add($path);
        }

        // Content-managed images (home hero, branding, pricing banners)
        foreach (DB::table('contents')->get(['section', 'key', 'value']) as $content) {
            if (in_array($content->key, ['hero_background_light', 'hero_background_dark'])) {
                $add($content->value);

                continue;
            }

            if (in_array($content->key, ['branding_images', 'pricing_banners'])) {
                $decoded = json_decode((string) $content->value, true);

                if (is_array($decoded)) {
                    foreach ($decoded as $item) {
                        $add($item['path'] ?? null);
                    }
                }
            }
        }

        return $referenced;
    }

    /**
     * Root directory of the legacy public/uploads storage area.
     * Overridable via config for isolated testing.
     */
    protected function uploadsDirectory(): string
    {
        return config('nashub.uploads_directory') ?: public_path('uploads');
    }

    /**
     * Recursively list files inside public/uploads.
     * Returns [relativePath => absolutePath].
     */
    protected function uploadFiles(string $root): array
    {
        $root = rtrim($root, '/\\');
        $files = [];

        if (!is_dir($root)) {
            return $files;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $absolute = $file->getPathname();
                $relative = ltrim(substr(str_replace('\\', '/', $absolute), strlen(str_replace('\\', '/', $root))), '/');
                $files[$relative] = $absolute;
            }
        }

        return $files;
    }

    protected function removeEmptyDirectories(string $root): void
    {
        if (!is_dir($root)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $item) {
            if ($item->isDir() && @rmdir($item->getPathname())) {
                $this->line('  [dir] removed empty: ' . str_replace('\\', '/', $item->getPathname()));
            }
        }
    }
}