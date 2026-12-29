<?php

it('pos sale design 1 has search dropdown cart and no product blocks or add item button', function () {
    $create = file_get_contents(__DIR__ . '/../../resources/views/orders/create.blade.php');

    expect($create)->toContain('POS Sale')
        ->and($create)->toContain('id="posProductSearch"')
        ->and($create)->toContain('Search product by name...')
        ->and($create)->toContain('id="posProductResults"')
        ->and($create)->toContain('renderMainResults')
        ->and($create)->toContain('addProductToCart')
        ->and($create)->toContain('grid-template-columns:7fr 3fr')
        ->and($create)->toContain('.pos1-main')
        ->and($create)->toContain('background:#0f172a')
        ->and($create)->toContain('pos1-grand')
        ->and($create)->not->toContain('Quick-Tap')
        ->and($create)->not->toContain('pos-visual-card')
        ->and($create)->not->toContain('id="add-item"')
        ->and($create)->not->toContain('>Add Item<');
});

it('pos cart delete uses trash icon and all order fields remain', function () {
    $create = file_get_contents(__DIR__ . '/../../resources/views/orders/create.blade.php');

    expect($create)->toContain('remove-item')
        ->and($create)->toContain('fa-trash')
        ->and($create)->toContain('name="customer_name"')
        ->and($create)->toContain('name="table_number"')
        ->and($create)->toContain('name="waiter_name"')
        ->and($create)->toContain('name="order_type"')
        ->and($create)->toContain('name="payment_method"')
        ->and($create)->toContain('name="cash_received"')
        ->and($create)->toContain('Change Return')
        ->and($create)->toContain('Grand Total')
        ->and($create)->toContain('Create Order')
        ->and($create)->toContain('Show Orders');
});

it('pos is full width picture match with searchable table waiter order type and enter flow', function () {
    $create = file_get_contents(__DIR__ . '/../../resources/views/orders/create.blade.php');
    $layout = file_get_contents(__DIR__ . '/../../resources/views/layouts/auth.blade.php');

    expect($create)->toContain("@section('pos_full_width', '1')")
        ->and($create)->toContain('id="table_search"')
        ->and($create)->toContain('id="waiter_search"')
        ->and($create)->toContain('id="order_type_search"')
        ->and($create)->toContain('data-searchable-select')
        ->and($create)->toContain('searchable-select-option')
        ->and($create)->toContain('Dine In')
        ->and($create)->toContain('focusNextField')
        ->and($create)->toContain("e.key !== 'Enter'")
        ->and($create)->toContain('qty-minus')
        ->and($create)->toContain('qty-plus')
        ->and($layout)->toContain('pos_full_width')
        ->and($layout)->toContain('$posFullWidth');
});


it('pos page is compact with no page scroll and cart internal scroll only', function () {
    $create = file_get_contents(__DIR__ . '/../../resources/views/orders/create.blade.php');

    expect($create)->toContain('height:100dvh;overflow:hidden')
        ->and($create)->toContain('height:calc(100dvh - 178px)')
        ->and($create)->toContain('#order-items-container{overflow-y:auto')
        ->and($create)->toContain('grid-template-columns:7fr 3fr')
        ->and($create)->not->toContain('min-height:560px')
        ->and($create)->not->toContain('margin-top:64px');
});
