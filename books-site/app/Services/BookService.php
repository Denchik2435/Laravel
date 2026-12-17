<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;

//Бізнес-логіка роботи з книгами: create() зберігає (свторює) книгу.
class BookService
{
    public function all(): Collection
    {
        return Book::latest()->get();
    }

    public function create(array $data): Book
    {
        return Book::create($data);
    }
}
