<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Services\BookService;

class BookController extends Controller
{
    // (Контролер) метод __invoke - керує всім процесом. Якщо запит POST, він зберігає книгу і перезаписує. Якщо GET, показує сторінку зі списком
    public function __invoke(StoreBookRequest $request, BookService $service)
    {
        if ($request->isMethod('post')) {
            $service->create($request->validated());

            return redirect()->route('books')->with('success', 'Книгу додано!');
        }

        return view('books', ['books' => $service->all()]);
    }
}
