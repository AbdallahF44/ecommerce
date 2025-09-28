<?php

namespace App\Livewire;

use App\Models\Brand;
use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\Title;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;

#[Title('Home Page')]
class HomePage extends Component
{
    public function render()
    {
        if (session('error')) {
            LivewireAlert::title('You have not this permission!')
                ->error()
                ->toast()
                ->position('top-end')
                ->show();
        }
        $brands = Brand::where('is_active', 1)->get();
        $categories = Category::where('is_active', 1)->get();
        return view('livewire.home-page', [
            'brands' => $brands,
            'categories' => $categories,
        ]);
    }
}
