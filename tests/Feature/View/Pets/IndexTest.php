<?php

namespace Tests\Feature\View\Pets;

use Tests\TestCase;

class IndexTest extends TestCase
{
    /**
     * A basic view test example.
     */
    public function test_it_can_render(): void
    {
        $contents = $this->view('pets.index', [
            //
        ]);

        $contents->assertSee(''); // scafold para implementar depois
    }
}
