<?php

namespace App\View\Components\Actions;

use App\Actions\Product\ListProductAction;
use App\DTO\Filters\ProductFilterDTO;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class ListProductByOrder extends Component
{
    public Collection $products;

    public function __construct(ListProductAction $listProductAction)
    {
        $this->products = $listProductAction->handle(new ProductFilterDTO(
            take: 12,
            orderByOrder: true,
            isRandom: true,
            isLatest: true,
            formatCheckQuantity: true,
            withCategory: true
        ));
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('grocery.components.best-sale');
    }
}
