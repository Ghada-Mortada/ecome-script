<div class="col-lg-5 col-md-7 d-xs-none">
<div class="main-menu-search">
<div class="navbar-search search-style-5">
<div class="search-select">
<div class="select-position">
<select id="select1">
<option selected>All</option>
<option value="1">option 01</option>
<option value="2">option 02</option>
<option value="3">option 03</option>
<option value="4">option 04</option>
<option value="5">option 05</option>
</select>
</div>
</div>

<div class="search-input">
<input type="text" wire:model.live="data" placeholder="Search">
</div>
<div class="search-btn">
<button><i class="lni lni-search-alt search_go"></i></button>

</div>
</div>
</div>
@if (!empty($data))
<ul>
    @foreach($search as $val)
    <li>{{ $val->name}}</li>
    @endforeach
</ul>
@endif
</div>
