<?php

use Illuminate\Support\Facades\Route;

// Serve the Vue single-page app for every non-API route; Vue Router handles the rest.
Route::view('/{any?}', 'app')->where('any', '^(?!api).*$');
