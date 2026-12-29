<?php

it('has waiters table migration with old waiter_name backfill', function () {
    $migration = file_get_contents(__DIR__ . '/../../database/migrations/2026_12_29_181500_create_waiters_table.php');
    expect($migration)->toContain("Schema::create('waiters'")
        ->toContain('waiter_name')
        ->toContain('updateOrInsert');
});

it('has simple waiters crud routes controller and page', function () {
    $routes = file_get_contents(__DIR__ . '/../../routes/web.php');
    $controller = file_get_contents(__DIR__ . '/../../app/Http/Controllers/WaiterController.php');
    $page = file_get_contents(__DIR__ . '/../../resources/views/waiters/index.blade.php');
    $layout = file_get_contents(__DIR__ . '/../../resources/views/layouts/auth.blade.php');

    expect($routes)->toContain("prefix('waiters')")
        ->and($controller)->toContain('function store')
        ->and($controller)->toContain('function update')
        ->and($controller)->toContain('function destroy')
        ->and($page)->toContain('Add Waiter')
        ->and($layout)->toContain("route('waiters.index')");
});

it('order create and edit select waiter instead of free text', function () {
    $create = file_get_contents(__DIR__ . '/../../resources/views/orders/create.blade.php');
    $edit = file_get_contents(__DIR__ . '/../../resources/views/orders/edit.blade.php');
    $orders = file_get_contents(__DIR__ . '/../../app/Http/Controllers/OrderController.php');

    expect($create)->toContain('<select id="waiter_name" name="waiter_name"')
        ->and($create)->toContain('Select Waiter')
        ->and($edit)->toContain('<select id="waiter_name" name="waiter_name"')
        ->and($edit)->toContain('(old)')
        ->and($orders)->toContain('resolveWaiterName')
        ->and($orders)->toContain('Waiter::activeForSelect()');
});

it('sidebar has no footer user card and links have space', function () {
    $layout = file_get_contents(__DIR__ . '/../../resources/views/layouts/auth.blade.php');
    expect($layout)->not->toContain('Sticky User Profile Card')
        ->and($layout)->not->toContain('sidebar-user-card')
        ->and($layout)->toContain('space-y-1.5')
        ->and($layout)->toContain("route('logout')");
});
