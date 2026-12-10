<?php

use App\Models\Idea;

use Illuminate\Support\Facades\Route;

Route::get('/ideas', function () {

    // $ideas = DB::table('ideas')->get(); //database ထဲက data ယူ
    $ideas = Idea::all();

    return view('ideas.index', [
        'ideas' => $ideas,
    ]);
    //ideas က  index.blade မှာရှိတဲ့ variable
});

// show
Route::get('/ideas/{idea}', function (Idea $idea) {
    return view('ideas.show', [
        'idea' => $idea,
    ]); //ideas က  show.blade မှာရှိတဲ့ variable
});

// create
Route::get('/ideas/{idea}/edit', function (Idea $idea) {
    return view('ideas.edit', [
        'idea' => $idea,
    ]);

});

// update
Route::patch('/ideas/{idea}', function (Idea $idea) {
    $idea->update([
        'description' => request('description'),
    ]);

    return redirect("/ideas/{$idea->id}");

});
// store
Route::post('/ideas', function () {
    // dd(request());
    // $idea = request('test'); //test->id or name of textarea
    Idea::create([
        'description' => request('description'),
        'state' => 'pending',
    ]);
    return redirect('/ideas');
});

// destroy
Route::delete('/ideas/{idea}', function (Idea $idea) {
    $idea -> delete();

    return redirect('/ideas');
});

