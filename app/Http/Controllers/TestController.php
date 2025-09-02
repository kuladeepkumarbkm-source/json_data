<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    //  $test= Test::find(1);
        // $test= Test::orderBy('meta_data->name')->get();

        // $test= Test::find(4);

        // $test=Test::where('meta_data->name','prachi')->get();

        // $test=Test::where('meta_data->name', 'like', 'pri%')->get();

        //   $test=Test::whereJsonContains('meta_data->name', 'priya')->get();

          $test=Test::whereJsonLength('meta_data->name',1)->get();

        return $test;
        //return $test->meta_data['address']['country'];
    //  return $test->meta_data;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $test=new Test();
        // $test->meta_data=[
        //    'name'=>'prachi',
        //    'email'=>'pra123@gmail.com',
        //    'mobile_no'=>'1223222'

        // ];

        // $test->save();

        // $test=Test::create([
        //     'meta_data'=>[
        //    'name'=>'priya',
        //    'email'=>'pri123@gmail.com',
        //    'mobile_no'=>'1223222',
        //    'address'=>
        //    [
        //     'street'=>'kamosh',
        //     'city'=>'prachi',
        //     'country'=>'India'
        //    ]

        //     ]
        // ]);

        $test=Test::where('id',2)->update([
            'meta_data->email'=>'prachipaduko@gmail.com'
        ]);

        // $test=Test::find(2);
        // $test->meta_data=collect($test->meta_data)->forget('email');
        // $test->save();

        // $test=Test::find(2);

        // $test->meta_data['name']='karishma';

        // $test->save();


    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
    }
}
