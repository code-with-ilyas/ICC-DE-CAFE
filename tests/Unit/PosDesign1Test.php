<?php

it('pos sale design 1 has search dropdown cart and no product blocks or add item button', function () {
    $create = file_get_contents(__DIR__ . '/../../resources/views/orders/create.blade.php');

    expect($create)->toContain('POS Sale')
        ->and($create)->toContain('id="posProductSearch"')
        ->and($create)->toContain('Search product by name...')
        ->and($create)->toContain('id="posProductResults"')
        ->and($create)->toContain('renderMainResults')
        ->and($create)->toContain('addProductToCart')
        ->and($create)->toContain('lg:col-span-7')
        ->and($create)->toContain('lg:col-span-3')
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
        ->and($create)->toContain('<select id="waiter_name" name="waiter_name"')
        ->and($create)->toContain('name="order_type"')
        ->and($create)->toContain('name="payment_method"')
        ->and($create)->toContain('name="cash_received"')
        ->and($create)->toContain('Change Return')
        ->and($create)->toContain('Grand Total')
        ->and($create)->toContain('Create Order')
        ->and($create)->toContain('Show Orders');
});
