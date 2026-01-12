<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CreateProductWithCategoryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public array $productData;
    public array $categoryIds;

    /**
     * Create a new job instance.
     */
    public function __construct(array $productData, array $categoryIds)
    {
        $this->productData = $productData;
        $this->categoryIds = $categoryIds;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $product = \App\Models\Product::create($this->productData);
        $product->categories()->attach($this->categoryIds);
    }
}
