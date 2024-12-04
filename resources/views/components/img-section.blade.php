@props(['img' => '', 'imgalt' => 'Imagen'])
<section {{ $attributes->merge(['class' => 'img-section']) }}>
    <div class="img-section-text">
        {{ $slot }}
    </div>
    <div class="img-section-image">
        <img class="img-section-img" src="{{ asset($img) }}" alt="{{ $imgalt }}">
    </div>
</section>
