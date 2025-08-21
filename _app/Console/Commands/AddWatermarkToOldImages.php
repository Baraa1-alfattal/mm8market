<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product; // Make sure to import your Product model
use Intervention\Image\Facades\Image; // Import the Image facade
use Illuminate\Support\Facades\File; // For file operations

class AddWatermarkToOldImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:add-watermark-to-old-images {productId=1885}'; // You can pass product ID as an argument

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add watermark to a specific product image';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Path to the watermark
        $watermarkPath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/Watermark.png';

        // Check if the watermark file exists
        if (!File::exists($watermarkPath)) {
            $this->error('Watermark file does not exist.');
            return;
        }

        // Get the product ID from the argument (default to 1886)
        $productId = $this->argument('productId');

        // Retrieve the specific product by ID
        $product = Product::find($productId);

        if (!$product) {
            $this->error("Product with ID: {$productId} not found.");
            return;
        }

        // Get the original image path
        $originalImagePath = '/home/mm8market/htdocs/www.mm8market.com/public/assets/images/products/' . $product->photo;

        // Check if the original image exists
        if (!File::exists($originalImagePath)) {
            $this->warn("Image does not exist for product ID: {$product->id}");
            return;
        }

        // Create an image instance from the original image
        $image = Image::make($originalImagePath);
        $image->encode('webp', 75); // Adjust the format and quality as needed

        // Create an instance of the watermark image
        $watermark = Image::make($watermarkPath);
        // Resize watermark to match the original image size
        $watermark->resize($image->width(), $image->height(), function ($constraint) {
            $constraint->aspectRatio(); // Maintain aspect ratio
            $constraint->upsize(); // Prevent upsizing
        });

        // Insert the watermark over the original image
        $image->insert($watermark, 'center'); // Change to desired position

        // Save the final image with the watermark back to the original path
        $image->save($originalImagePath);

        $this->info("Watermark added to product ID: {$product->id}");
        $this->info('Watermark process completed for the specified product.');
    }
}
