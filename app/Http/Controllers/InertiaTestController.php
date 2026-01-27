<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInertiaTestRequest;
use App\Models\InertiaTest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InertiaTestController extends Controller
{
    public function index()
    {
        return Inertia::render('Inertia/index', [
            'blogs' => InertiaTest::all()
        ]);
    }
    public function create()
    {
        return Inertia::render('Inertia/create');
    }
    public function show($id)
    {
        // dd($id);
        return Inertia::render('Inertia/show', [
            'id' => $id,
            'blog' => InertiaTest::findOrFail($id),
        ]);
    }
    // validateはrequestを使って指定
    public function store(StoreInertiaTestRequest $request)
    {
        // $request->validate([
        //     'title' => ['required','max:20'],
        //     'content' => ['required'],
        // ]);
        // $inertiaTest = new InertiaTest;
        $inertiaTest = new InertiaTest($request->validated());
        $inertiaTest->title = $request->title;
        $inertiaTest->content = $request->content;
        $inertiaTest->save();

        return to_route('inertia.index')
            ->with([
                'message' => '登録しました。'
            ]);
    }
    public function destroy($id)
    {
        $book = InertiaTest::findOrFail($id);
        $book->delete();

        return to_route('inertia.index')
            ->with([
                'message' => '削除しました。'
            ]);
    }
}
