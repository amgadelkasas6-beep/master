<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookController extends Controller
{
    // دالة لجلب بيانات الكتاب
    public function fetchData(Request $request)
    {
        $year = $request->query('year');
        $sem = $request->query('sem');


        // جلب البيانات من قاعدة البيانات
        $bookData = DB::table('dex-main')
            ->where('year', $year)
            ->where('sem', $sem)
            ->first();

        if ($bookData) {
            return response()->json([
                'success' => true,
                'total_quantity' => $bookData->totel_quantity,
                'current_quantity' => $bookData->current_quantity
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم العثور على الكتاب'
            ]);
        }
    }

    // دالة لإضافة الكتاب
    public function addBook(Request $request)
    {
        $book = DB::table('dex-main')
            ->where('name', $request->name)
            ->first();
        DB::table("dex-sell")->insert([
            "name" => $request->name,
            "quantity" => $request->quantity,
            "price" => $request->price,
            "active" => '1',
        ]);
        if ($book) {
            // تحديث الكتاب إذا كان موجوداً
            DB::table('dex-main')
                ->where('id', $book->id)
                ->update([
                    'totel_quantity' => $book->totel_quantity + $request->quantity,
                    'current_quantity' => $book->current_quantity + $request->quantity,

                ]);
        } else {
            // إضافة كتاب جديد إذا لم يكن موجوداً
            DB::table('dex-main')->insert([
                'name' => $request->name,
                'totel_quantity' => $request->quantity,
                'current_quantity' => $request->quantity,
                'price' => $request->price,

            ]);
        }


        return redirect()->back()->with('message', 'تم إضافة الكتاب بنجاح');
    }


    public function sellBook(Request $request)
    {
        DB::table("dex-sell")->insert([
            "sem" => $request->sem,
            "quantity" => $request->quantity,
            "price" => $request->price,
            "active" => '0',
        ]);
        $quantities = DB::table('dex-main')
            ->where('name', $request->name)
            ->first();
        $currentQuantity = $quantities->current_quantity - $request->quantity;

        // dd($currentQuantity);
        DB::table("dex-main")
            ->where('name', $request->name)
            ->where('year', $request->year)
            ->where('sem', $request->sem)
            ->update([
                "current_quantity" => $currentQuantity,
            ]);
        // dd($request);


        return redirect()->back()->with('message', 'تم بنجاح');
    }

    public function fetchBooks(Request $request)
    {
        $year = $request->year;
        $sem = $request->sem;
        // جلب الكتب من قاعدة البيانات بناءً على السنة والترم
        $books = DB::table('books')
            ->where('year_id', $year)
            ->where('type', 1)
            // ->where('sem_id ', $sem)
            ->get();

        return response()->json([
            'success' => true,
            'books' => $books
        ]);
    }
}
