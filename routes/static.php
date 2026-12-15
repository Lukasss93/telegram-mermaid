<?php

use App\Actions\DrawDiagram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use SergiX44\Nutgram\Nutgram;

Route::post('/hook', fn () => app(Nutgram::class)->run());

Route::get('/inline/{hash}.png', function (Request $request, string $hash) {
    return DrawDiagram::fromHash($hash)?->toImage() ?? response('Diagram not found.', 404);
})->name('render.inline');
