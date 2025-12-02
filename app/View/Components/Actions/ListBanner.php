<?php

namespace App\View\Components\Actions;

use App\Actions\Banner\ListBannerAction;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class ListBanner extends Component
{
    public Collection $banners;

    public function __construct(private readonly ListBannerAction $listBannerAction)
    {
        $this->banners = $this->listBannerAction->handle();
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('grocery.components.banner');
    }
}
