<?php
use App\Models\Idea;

// use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Route;



// Route::view('/','welcome',[    'greeting' => 'hello  ',    'person' => request('person'),]);






Route::get('/ideas', function () {

// $ideas = DB::table('ideas')->get(); //database ထဲက data ယူ
$ideas = Idea::all();


   return view('ideas.index', [
    'ideas' => $idea
   ]);
});
//show
Route::get('/ideas/{idea}', function (Idea $idea) {
   
    // $ideas = Idea::findOrFail($id);
    // if(is_null($ideas)){
    //     abort(404);
    // }

// $ideas = DB::table('ideas')->get(); //database ထဲက data ယူ

   return view('ideas.show', [
    'idea' => $idea
    
   ]);

});
//edit
Route::get('/ideas/{idea}/edit', function (Idea $idea) {
   


   return view('ideas.edit', [
    'idea' => $idea
   ]);

});








Route::post('/ideas', function () {
// dd(request());
// $idea = request('test'); //test->id or name of textarea

Idea::create([
    'description' => request('idea'),
    'state' => 'pending',
]);

// session()->push('ideas', $idea);

return redirect('/');
 
});
// temporary
Route::get('/delete-ideas', function () {
//    $ideas = session()->forget('ideas');
Idea::truncate();
    return redirect('/');
});


