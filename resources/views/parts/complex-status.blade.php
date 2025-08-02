@switch($complex->developments)
    @case('finish')
        <div class="status">Sold out</div>
    @break

    @default
        <div class="status">Building</div>
@endswitch
