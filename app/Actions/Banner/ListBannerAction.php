<?php

namespace App\Actions\Banner;

use App\DTO\BannerDTO;
use App\DTO\CategoryDTO;
use App\Models\Banner;
use App\Models\Category;
use Illuminate\Support\Collection;

final class ListBannerAction
{
    public function __construct()
    {

    }

    public function handle(): Collection
    {
        return Banner::query()
            ->get()
            ->map(fn (Banner $banner) => BannerDTO::from($banner));
    }
}
