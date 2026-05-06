<?php

namespace App\Console\Commands;

use App\Models\Scholarship;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class AddScholarshipImage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'scholarship:add-image {title} {image}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add image to a specific scholarship';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $title = $this->argument('title');
        $imageFile = $this->argument('image');

        // Find scholarship by title (partial match)
        $scholarship = Scholarship::where('title', 'like', '%' . $title . '%')->first();

        if (!$scholarship) {
            $this->error("Scholarship not found: {$title}");
            return 1;
        }

        // Update scholarship with image
        $scholarship->update([
            'image_url' => '/image/' . $imageFile
        ]);

        $this->info("✅ Added image to '{$scholarship->title}': {$imageFile}");
        
        return 0;
    }
}
