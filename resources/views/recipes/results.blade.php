<div class="section-head"><p>{{ $recipes->total() }} {{ Str::plural('recipe', $recipes->total()) }} found</p>@auth<a class="text-link" href="{{ route('recipes.create') }}">+ Share a recipe</a>@endauth</div>
<div class="recipe-grid">@forelse($recipes as $recipe)<x-recipe-card :recipe="$recipe"/>@empty<div class="empty">No recipes found. Try another search or share a recipe.</div>@endforelse</div>
<div class="pagination">@if($recipes->hasPages())<x-pagination :pages="$recipes"/>@endif</div>
