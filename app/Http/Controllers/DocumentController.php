<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function create(){
        return view('document.create');
    }

    public function index(){
        $data = Document::all();
        return view('document.list',compact('data'));
    }

    public function store(Request $request){
        $request->validate([
            'document'=>'required'
        ]);

       if( $request->hasFile('document') ){
           // method  1
           $fileName = $request->file('document')->getClientOriginalName();
           $newName = time() . "-" . $fileName;
           $request->file('document')->move('my-images',$newName);
           $document = new Document();
           $document->name= $fileName;
           $document->path = 'my-images/'.$newName;
           $document->save();
           return redirect()->route('list-document');
        }else{
            return "no file found";
        }
    }

    public  function store2(Request $request){
        $request->validate([
            'document'=>'required'
        ]);
        $fileName = $request->file('document')->getClientOriginalName();
        $newName = time() . "-" . $fileName;
        $request->file('document')->storeAs('my-images',$newName,'public');

        $document = new Document();
        $document->name= $fileName;
        $document->path = 'storage/my-images/'.$newName;
        $document->save();
        return redirect()->route('list-document');
    }

    public function store3(Request $request){
        $request->validate([
            'document'=>'required'
        ]);
        $fileName = $request->file('document')->getClientOriginalName();
        $path = $request->file('document')->store('my-images','public');
        $document = new Document();
        $document->name= $fileName;
        $document->path = $path;
        $document->save();
        return redirect()->route('list-document');
    }
}
