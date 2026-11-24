<?php

test('the application returns a successful response', function () {
    $this->get('/')
        ->assertOk()
        ->assertSeeText('İhtiyacınıza uygun')
        ->assertSee('name="q"', false)
        ->assertSeeText('Klinik veya tedavi')
        ->assertSee(route('package-offers').'#katalog')
        ->assertSee(route('package-offers').'#clinic-registration')
        ->assertSee(route('package-offers').'#gorusmeler');
});
