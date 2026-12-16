<?php

it('show the home page correctly', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertViewIs('welcome');
});
it('show categories information correctly', function () {
    $response = $this->get('/');
    $response->assertViewIs('welcome');
    $response->assertSee('Electro')
        ->assertSee('Composant PC')
        ->assertSee('chips')
        ->assertSee('Pièces TV')
        ->assertSee('Pièces TV')
        ->assertSee('Alimentations')
        ->assertSee('Ecrans & Moniteurs')
        ->assertSee('Péripheriques & Accessoires');

   $blade  = $this->blade(
        "<x-elements.cards.category.category_card
                    category=\"Pièces TV\"
                    :items=\"['Cartes mères Tv', 'Barres LED', 'Alimentations','Ecrans']\"
                    :image=\"asset('assets/illustrations/categories/images_categories/tv_chip.jpeg')\"
                />"
    );

 $blade->assertSee('Pièces TV');

});

it('may show hero information', function () {
    $response = $this->get('/');
    $response->assertViewIs('welcome');
    $response->assertSee('Découvrir nos produits')
        ->assertSee('Nos catégories');

});
