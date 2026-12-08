<?php

use Illuminate\Support\Facades\Route;

// Route::view('/','welcome',[    'greeting' => 'hello  ',    'person' => request('person'),]);

Route::get('/', function () {
   $ideas = session()->get('ideas',[]);

   return view('ideas', [
    'ideas' => $ideas,
   ]);
});

Route::post('/ideas', function () {
// dd(request());
$idea = request('test'); //test->id or name of textarea

session()->push('ideas', $idea);

return redirect('/');
 
});
// temporary
Route::get('/delete-ideas', function () {
    session()->forget('ideas');
    return redirect('/');
});


