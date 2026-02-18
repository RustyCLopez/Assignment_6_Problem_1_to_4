<?php

use Illuminate\Support\Facades\Route;



Route::get('/student/{id}/{name}', function ($id, $name) {
    return view('problem1', [
        'id'   => $id,
        'name' => $name,
    ]);
});



Route::get('/course/{course}/{year?}', function ($course, $year = 'Not Specified') {
    return view('problem2', [
        'course' => $course,
        'year'   => $year,
    ]);
});



Route::get('/ojt/{company}/{city}/{allowance?}', function ($company, $city, $allowance = 'No') {
    return view('problem3', [
        'company'   => $company,
        'city'      => $city,
        'allowance' => $allowance,
    ]);
});


Route::get('/event/{event}/{participant}/{year}', function ($event, $participant, $year) {
    return view('problem4', [
        'event'       => $event,
        'participant' => $participant,
        'year'        => $year,
    ]);
});