<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Vehicle;
use App\Support\ImageService;

class GenerateThumbnails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'thumbnails:generate {--force : Regenerate even if thumbnail exists}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate thumbnails for vehicle images (stored in public/)';

    public function handle()
    {
        $this->info('Scanning vehicles...');

        $vehicles = Vehicle::all();
        $bar = $this->output->createProgressBar($vehicles->count());
        $bar->start();

        foreach ($vehicles as $v) {
            $img = $v->image;
            if (!$img) { $bar->advance(); continue; }

            $info = pathinfo(public_path($img));
            $thumbRel = dirname($img) . '/' . ($info['filename'] ?? '') . '_thumb.' . ($info['extension'] ?? '');
            $thumbPath = public_path($thumbRel);

            if (file_exists($thumbPath) && !$this->option('force')) {
                $bar->advance();
                continue;
            }

            $res = ImageService::generateThumbnail($img);
            if ($res) {
                // success
            }

            $bar->advance();
        }

        $bar->finish();
        $this->info("\nDone.");
        return 0;
    }
}
