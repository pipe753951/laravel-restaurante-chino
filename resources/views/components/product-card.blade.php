@props(['image' => ''])

<div {{ $attributes->merge(['class' => 'card mb-2']) }}>
  <div class="card-img-top">
    <img src="{{ $image }}" class="card-image" alt="image">
  </div>

  <div class="card-body">
    <h5 class="card-title m-0">{{ $slot ?? "Comida china" }}</h5>
    @if ($chinese_name ?? NULL)
      <div class="fst-italic">({{ $chinese_name }})</div>
    @endif

    <div class="fw-400 fs-4 text-success">${{ $price ?? '---' }}</div>
  </div>
</div>
