<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Search extends Component
{
    public $data;
    public function render()
    {
        $data="%".$this->data."%";
        $search=DB::table('products')->where("name","like",$data)->get();
        return view('livewire.search',compact('search'));
    }
}
