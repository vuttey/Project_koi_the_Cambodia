@extends('layouts.app')

@section('title', $product->product_name)

@section('content')
<link href="{{ asset('css/product-detail.css') }}" rel="stylesheet">

<div class="container py-5" style="margin-top: 0px;">
    <!-- Product Title & Category -->
    <div class="text-center mb-5">
        <h2 class="fw-bold display-5">{{ $product->product_name }}</h2>
        <p class="text-secondary fst-italic">{{ $product->category->category_name }}</p>
    </div>

    <div class="row justify-content-center align-items-center">
        <!-- Product Image -->
        <div class="col-md-5 text-center mb-4 mb-md-0">
            <img src="{{ asset($product->image ?? 'images/default-drink.jpg') }}" 
                 alt="{{ $product->product_name }}" 
                 class="rounded-4 border shadow-lg" 
                 style="width: 300px; height: 435px; object-fit: cover;">
        </div>

        <!-- Product Details -->
        <div class="col-md-6">
            <p class="fs-3 fw-bold mb-1">{{ $product->product_name }}</p>
            <p class="text-secondary fst-italic mb-4">{{ $product->description }}</p>
            
            {{-- ✅ Fixed: Always ADD new item, no PATCH here --}}
            <form action="{{ route('cart.add', $product->product_id) }}" method="POST">
                @csrf
                {{-- Hidden inputs to store selected options --}}
                <input type="hidden" name="size" id="selected-size">
                <input type="hidden" name="ice" id="selected-ice">
                <input type="hidden" name="sugar" id="selected-sugar">
                <input type="hidden" name="addons" id="selected-addons">
                <input type="hidden" name="quantity" id="input-quantity" value="1">

                <!-- Size Options -->
                <span class="text-secondary">Choose Size</span>
                <div class="d-flex flex-wrap gap-3 mt-2 mb-3">
                    @foreach($product->prices as $price)
                        <button type="button" class="btn btn-secondary rounded-3 shadow option-btn option-btn-size px-3" style="height: 35px;">
                            {{ $price->cupSize->size ?? 'N/A' }} - ${{ number_format($price->product_price, 2) }}
                        </button>
                    @endforeach
                </div>

                <!-- Ice Level -->
                <span class="text-secondary">Ice Level</span>
                <div class="d-flex flex-wrap gap-3 mt-2 mb-3">
                    <button type="button" class="btn btn-secondary rounded-3 shadow option-btn option-btn-ice px-3" style="height: 35px;">No Ice</button>
                    <button type="button" class="btn btn-secondary rounded-3 shadow option-btn option-btn-ice px-3" style="height: 35px;">Less Ice</button>
                    <button type="button" class="btn btn-secondary rounded-3 shadow option-btn option-btn-ice px-3" style="height: 35px;">Regular</button>
                </div>

                <!-- Sugar Level -->
                <span class="text-secondary">Sugar Level</span>
                <div class="d-flex flex-wrap gap-3 mt-2 mb-3">
                    <button type="button" class="btn btn-secondary rounded-3 shadow option-btn option-btn-sugar px-3" style="height: 35px;">No Sugar</button>
                    <button type="button" class="btn btn-secondary rounded-3 shadow option-btn option-btn-sugar px-3" style="height: 35px;">Less Sugar</button>
                    <button type="button" class="btn btn-secondary rounded-3 shadow option-btn option-btn-sugar px-3" style="height: 35px;">Regular</button>
                </div>

                <!-- Add-ons -->
                <span class="text-secondary">Add-ons</span>
                <div class="d-flex align-items-center mt-2 mb-3 flex-wrap">
                    <button id="addons-btn" type="button" class="btn btn-secondary rounded-3 shadow me-3" style="width: 150px;">
                        Add-ons <i class="bi bi-caret-right-fill ms-2"></i>
                    </button>
                    <div id="addons-options" class="d-flex gap-2 overflow-hidden" style="max-width: 0; transition: max-width 0.3s ease;">
                        @foreach(\App\Models\Addon::with('detail')->get() as $addon)
                            <button type="button" class="btn btn-outline-secondary rounded-3 option-btn addon-btn">
                                {{ $addon->detail->name ?? 'N/A' }} - ${{ number_format($addon->detail->price ?? 0, 2) }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Quantity + Order -->
                <div class="d-flex align-items-center justify-content-between gap-3 mt-3">
                    <div class="d-flex align-items-center gap-3">
                        <i id="btn-minus" class="bx bx-minus-circle fs-4" style="cursor: pointer;"></i>
                        <div id="quantity" class="fs-5 fw-bold">1</div>
                        <i id="btn-plus" class="bx bx-plus-circle fs-4" style="cursor: pointer;"></i>
                    </div>

                    <button type="submit" class="btn btn-dark rounded-4 py-2 px-4 fs-6">Order Now</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Quantity controls
    const btnMinus = document.getElementById('btn-minus');
    const btnPlus = document.getElementById('btn-plus');
    const quantityDiv = document.getElementById('quantity');
    const inputQuantity = document.getElementById('input-quantity');
    let quantity = 1;

    btnMinus.addEventListener('click', () => {
        if(quantity > 1) quantity--;
        quantityDiv.innerText = quantity;
        inputQuantity.value = quantity;
    });
    btnPlus.addEventListener('click', () => {
        quantity++;
        quantityDiv.innerText = quantity;
        inputQuantity.value = quantity;
    });

    // Active toggle for option buttons
    function activateOption(btnGroupClass, hiddenInputId) {
        document.querySelectorAll(`.${btnGroupClass}`).forEach(btn => {
            btn.addEventListener('click', () => {
                btn.parentElement.querySelectorAll(`.${btnGroupClass}`).forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById(hiddenInputId).value = btn.innerText.split(' - ')[0];
            });
        });
    }
    activateOption('option-btn-size', 'selected-size');
    activateOption('option-btn-ice', 'selected-ice');
    activateOption('option-btn-sugar', 'selected-sugar');

    // Addons (multiple)
    const addonInput = document.getElementById('selected-addons');
    document.querySelectorAll('.addon-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            let selected = addonInput.value ? addonInput.value.split(',') : [];
            const addonName = btn.innerText.split(' - ')[0];
            if (!selected.includes(addonName)) {
                selected.push(addonName);
                btn.classList.add('active');
            } else {
                selected = selected.filter(a => a !== addonName);
                btn.classList.remove('active');
            }
            addonInput.value = selected.join(',');
        });
    });

    // Toggle add-ons panel
    const addonsBtn = document.getElementById('addons-btn');
    const addonsOptions = document.getElementById('addons-options');
    addonsBtn.addEventListener('click', () => {
        const isOpen = addonsOptions.style.maxWidth === '400px';
        addonsOptions.style.maxWidth = isOpen ? '0' : '400px';
        addonsBtn.querySelector('i').classList.toggle('bi-caret-right-fill', isOpen);
        addonsBtn.querySelector('i').classList.toggle('bi-caret-down-fill', !isOpen);
    });
</script>
@endsection
