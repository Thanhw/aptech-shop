@props(['product', 'iconClass' => 'w-10 h-10'])

@if($product->images->first())
    <img src="{{ $product->images->first()->path }}" class="w-full h-full object-cover">
@else
    <div class="relative w-full h-full">
        <img src="https://picsum.photos/seed/product-{{ $product->id }}/600/600"
             alt="{{ $product->title }}"
             loading="lazy"
             class="w-full h-full object-cover"
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
        <div class="hidden absolute inset-0 bg-gradient-to-br {{ $product->placeholder_gradient }} items-center justify-center text-white/90">
            <x-icon :name="$product->category->icon_key ?? 'box'" :class="$iconClass" />
        </div>
    </div>
@endif