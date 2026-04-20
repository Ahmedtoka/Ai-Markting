<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Arena Brand Copilot — Web Routes (Frontend Prototype Only)
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('pages.brand-input'))->name('brand-input');
Route::get('/snapshot', fn() => view('pages.brand-snapshot'))->name('snapshot');
Route::get('/pipeline', fn() => view('pages.research-pipeline'))->name('pipeline');
Route::get('/discovery', fn() => view('pages.competitor-discovery'))->name('discovery');
Route::get('/deep-dive', fn() => view('pages.competitor-deep-dive'))->name('deep-dive');
Route::get('/analysis', fn() => view('pages.selected-analysis'))->name('analysis');
Route::get('/gaps', fn() => view('pages.gap-map'))->name('gaps');
Route::get('/summary', fn() => view('pages.strategic-summary'))->name('summary');
Route::get('/product-base', fn() => view('pages.product-base'))->name('product-base');
Route::get('/ideas', fn() => view('pages.ideas-engine'))->name('ideas');
Route::get('/ranking', fn() => view('pages.ideas-ranking'))->name('ranking');
Route::get('/execution-decision', fn() => view('pages.execution-decision'))->name('execution-decision');
Route::get('/production-planner', fn() => view('pages.production-planner'))->name('production-planner');
Route::get('/asset-upload', fn() => view('pages.asset-upload'))->name('asset-upload');
Route::get('/posting-plan', fn() => view('pages.posting-plan'))->name('posting-plan');
Route::get('/execution-board', fn() => view('pages.execution-board'))->name('execution-board');
