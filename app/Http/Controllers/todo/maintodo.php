<?php

namespace App\Http\Controllers\todo;

use App\Http\Controllers\Controller;
use App\Models\makeTodo;
use Illuminate\Http\Request;

class maintodo extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $max_data=5;
        if(request('search')){
            $data = makeTodo::where('task','like','%'. request('search').'%')->paginate($max_data);
        }
        else{
            $data = makeTodo::orderBy('task','asc')->paginate($max_data);
        }
        
         return view('todo.app',compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'task' => 'required|min:3|max:25'
        ],[
            'task.required'=>'halaman wajib di isi',
            'task.min'=>'minimal 3 karakter',
            'task.max'=>'maksimal 25 karakter'
        ]);
        
        $data = [
           "task" => $request->input('task')
        ];

        makeTodo::create($data);
        return redirect()->route('todo')->with('succes','data berhasil di simpan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          $request->validate([
            'task' => 'required|min:3|max:25'
        ],[
            'task.required'=>'halaman wajib di isi',
            'task.min'=>'minimal 3 karakter',
            'task.max'=>'maksimal 25 karakter'
        ]);

        $data =[
            'task'=>$request->input('task'),
            'is_done'=>$request->input('is_done')
        ];

        makeTodo::where('id',$id)->update($data);
        return redirect()->route('todo')->with('succes','data berhasil di update');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        makeTodo::where('id',$id)->delete();
             return redirect()->route('todo')->with('succes','data berhasil di hapus');
    }
}
