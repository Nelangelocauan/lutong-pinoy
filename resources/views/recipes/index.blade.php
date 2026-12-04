<x-layout title="Recipes">
<section class="page-intro wrap"><div class="eyebrow">THE FILIPINO KITCHEN / COLLECTION</div><h1>{{ $heading }}</h1><p>Discover dishes that make every meal feel like home.</p></section>
<section class="wrap section listing">
@if($categories->isNotEmpty())
<form id="recipe-filter" class="filter live-filter" method="GET" action="{{ route('recipes.index') }}" role="search">
<label>Find a dish<input type="search" name="q" maxlength="100" placeholder="e.g. Adobo" value="{{ request('q') }}" autocomplete="off"></label>
<label>Category<select name="category"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected((string)request('category')===(string)$c->id)>{{ $c->name }}</option>@endforeach</select></label>
<label>Ingredient<input type="search" name="ingredient" maxlength="100" value="{{ request('ingredient') }}" placeholder="e.g. garlic" autocomplete="off"></label>
<a href="{{ route('recipes.index') }}" class="text-link" id="recipe-reset">Clear filters</a>
<noscript><button class="btn btn-gold" type="submit">Apply filters</button></noscript>
</form>
<p id="recipe-search-status" class="live-status" role="status" aria-live="polite">Results update automatically as you type.</p>
@if($errors->any())<div class="error-box">{{ $errors->first() }}</div>@endif
@endif
<div id="recipe-results" aria-busy="false">@include('recipes.results')</div>
</section>
@if($categories->isNotEmpty())<script src="{{ asset('js/recipe-search.js') }}" defer></script>@endif
</x-layout>
