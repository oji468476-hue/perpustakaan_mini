<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BorrowTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_borrow_book()
    {
        $user = User::factory()->create(); // role otomatis user

        $book = Book::factory()->create([
            'stock' => 5
        ]);

        $this->actingAs($user)
            ->post('/borrows/' . $book->id)
            ->assertRedirect();

        $this->assertDatabaseHas('borrows', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'BORROWED'
        ]);
    }
}
