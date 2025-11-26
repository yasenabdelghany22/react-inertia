<?php

namespace App\Console\Commands;

use App\Models\Puppy;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DeleteUnusedPuppiesImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete-unused-puppies-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $storedImage = Storage::disk('public')->files('puppies');
        $usedImages = Puppy::query()->pluck('image_url')
                    ->map(fn ($url) => str_replace('/storage/', '', $url))
                    ->toArray();

        $unusedImages = array_diff($storedImage, $usedImages);
        $totalCount = count($unusedImages);
        if ($totalCount == 0) {
            $this->info("No unused images to delete");
            return;
        }
        $this->info("Found {$totalCount} unused images to delete");

        $firstThreeImage = array_slice($unusedImages, 0, 3);
        foreach ($firstThreeImage as $image) {
            $this->line('-' . $image);
        }

        if ($totalCount > 3) {
            $remainingImages = $totalCount - 3;
            $this->info("+ {$remainingImages} more....");
        }

        if ($this->confirm("Are you sure you want to delete all images that have been used?")) {
            foreach ($unusedImages as $image) {
                Storage::disk('public')->delete($image);
                $this->info("{$image} deleted");
            }
        } else {
            $this->info('process was canceled!');
        }
    }
}
