<?php

namespace App\View\Components\Actions;

use App\Actions\Category\ListCategoryAction;
use Illuminate\Support\Collection;
use Illuminate\View\Component;
use Illuminate\View\View;

class ListCategory extends Component
{
    public Collection $categories;

    public function __construct(private readonly ListCategoryAction $listCategoryAction)
    {
        $this->categories = $this->listCategoryAction->handle();
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('grocery.components.category');
    }
}
