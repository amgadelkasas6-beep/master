<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class connectController extends Controller
{
    // public function connect(Request $request)
    // {
    //     // dd($request);
       
    //     $book = DB::table('connects')
    //         ->where('name', $request->name)
    //         ->first();
    //         // dd($book);
    //     if (isset($book)) {
    //         // تحديث الكتاب إذا كان موجوداً
    //         DB::table('connects')
    //             ->where('id', $book->id)
    //             ->update([
    //                 'quantity' => $book->quantity + $request->quantity,
    //                 "price" => $request->price,

    //             ]);
    //     } else {
    //         // إضافة كتاب جديد إذا لم يكن موجوداً
    //         DB::table('connects')->insert([
    //         "name" => $request->name,
    //         "quantity" => $request->quantity,
    //         "price" => $request->price,

    //         ]);
    //     }


    //     return redirect()->back()->with('message', 'تم إضافة الكتاب بنجاح');
    
    // }

    public function data()
{
      $data = DB::table("connects")
        ->select(
            "connects.*", 
            "books.name as name", 
            "books.year_id as year", 
            "books.sem_id as sem",
            "books.id as book_id"
        )
        ->join("books", "connects.name", "=", "books.id")
        ->where("books.type", 0)
        ->get();
    // dd($data);
    return view("data", compact('data'));
}
    public function dextarSet(Request $request)
    {
        $data = DB::table("dex-main")
        ->select(
            "dex-main.*", 
            "books.name as name", 
            "books.year_id as year", 
            "books.sem_id as sem",
            "books.id as book_id"
        )
        ->join("books", "dex-main.name", "=", "books.id")
        ->where("books.type", 1)
        ->get();
    // dd($data);
    return view("dextarSet", compact('data'));
    }
     public function fetchBooks(Request $request)
    {
        $year = $request->year;
        $sem = $request->sem;
        // جلب الكتب من قاعدة البيانات بناءً على السنة والترم
        $books = DB::table('books')
            ->where('year_id', $year)
            ->where('type', 0)
            // ->where('sem_id ', $sem)
            ->get();

        return response()->json([
            'success' => true,
            'books' => $books
        ]);
    }

        public function connect(Request $request)
    {
        $book = DB::table('connects')
            ->where('name', $request->name)
            ->first();
        DB::table("con-sell")->insert([
            "name" => $request->name,
            "quantity" => $request->quantity,
            "price" => $request->price,
            "active" => '1',
        ]);
        if ($book) {
            // تحديث الكتاب إذا كان موجوداً
            DB::table('connects')
                ->where('id', $book->id)
                ->update([
                    'totel_quantity' => $book->totel_quantity + $request->quantity,
                    'current_quantity' => $book->current_quantity + $request->quantity,

                ]);
        } else {
            // إضافة كتاب جديد إذا لم يكن موجوداً
            DB::table('connects')->insert([
                'name' => $request->name,
                'totel_quantity' => $request->quantity,
                'current_quantity' => $request->quantity,
                'price' => $request->price,

            ]);
        }


        return redirect()->back()->with('message', 'تم إضافة الكتاب بنجاح');
    }


    public function sellConnect(Request $request)
    {
        DB::table("con-sell")->insert([
            'name' => $request->name,
            "quantity" => $request->quantity,
            "price" => $request->price,
            "active" => '0',
        ]);
        $quantities = DB::table('connects')
            ->where('name', $request->name)
            ->first();
        $currentQuantity = $quantities->current_quantity - $request->quantity;

        // dd($currentQuantity);
        DB::table("connects")
            ->where('name', $request->name)
            ->update([
                "current_quantity" => $currentQuantity,
            ]);
        // dd($request);


        return redirect()->back()->with('message', 'تم بنجاح');
    }
}
