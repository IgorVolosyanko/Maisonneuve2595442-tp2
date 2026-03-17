<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documents = Document::where('lang', app()->getLocale())->paginate(5);
        return view('documents.index', ['documents' => $documents]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('documents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all(), $request->file('file'));
       
        $request->validate([
            'title' => 'required|min:3',
            'file'=>'required|mimes:pdf,zip,doc,docx|max:2048'
        ]);
         
        if($request->hasFile('file')){
            $path = $request->file('file')->store('documents','public');
        }
        
             
        Document::create([
            'title'=>$request->title,
            'file'=>$path,
            'lang'=>$request->lang,
            'user_id'=>Auth::user()->id            
        ]);
        return redirect()->route('documents.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Document $document)
    {
        return view('documents.create', ['document' => $document, 'edit' => 'ok']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        $request->validate([
            'title' => 'required|min:3',
            'file' => 'required|min:5',
            'lang' => 'required',
        ]);
        $document->update([
            'title' => $request->title,
            'file' => $request->file('file')->store('documents','public'),
            'lang' => $request->lang,
        ]);
        return redirect()->route('documents.index', $document->id)->with('success', 'Le fichier était modifié avec le success!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        $document->delete();
        return redirect()->route('documents.index')->with('success', "Le fichier était supprimé avec le success!");
    }
}
