Route::get('/shelters', function(){
    return App\Models\Shelter::all();
});