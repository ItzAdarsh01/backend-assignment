<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index(Request $request)
    {
        try {

            $search = $request->id;

            $books = Book::where('_deleted', 0)
                ->when($search, function ($query) use ($search) {

                    $query->where('id',$search);
                })
                ->paginate(5);

            return response()->json([
                'status' => true,
                'message' => 'Books fetched successfully',
                'data' => $books
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'author' => 'required',
                'price' => 'required|numeric',
                'published_date' => 'required|date',
                'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $imageName = null;

            if ($request->hasFile('cover_image')) {

                $image = $request->file('cover_image');

                $imageName = time() . '.' . $image->extension();

                $image->move(public_path('books'), $imageName);
            }

            $book = Book::create([
                'title' => $request->title,
                'author' => $request->author,
                'cover_image' => $imageName,
                'price' => $request->price,
                'published_date' => $request->published_date
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Book added successfully',
                'data' => $book
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {

            $book = Book::where('_deleted', 0)->find($id);

            if (!$book) {

                return response()->json([
                    'status' => false,
                    'message' => 'Book not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'Book fetched successfully',
                'data' => $book
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $book = Book::where('_deleted', 0)->find($id);

            if (!$book) {

                return response()->json([
                    'status' => false,
                    'message' => 'Book not found'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'author' => 'required',
                'price' => 'required|numeric',
                'published_date' => 'required|date',
                'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
            ]);

            if ($validator->fails()) {

                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            if ($request->hasFile('cover_image')) {

                if ($book->cover_image && file_exists(public_path('books/' . $book->cover_image))) {

                    unlink(public_path('books/' . $book->cover_image));
                }

                $image = $request->file('cover_image');

                $imageName = time() . '.' . $image->extension();

                $image->move(public_path('books'), $imageName);

                $book->cover_image = $imageName;
            }

            $book->title = $request->title;
            $book->author = $request->author;
            $book->price = $request->price;
            $book->published_date = $request->published_date;

            $book->save();

            return response()->json([
                'status' => true,
                'message' => 'Book updated successfully',
                'data' => $book
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {

            $book = Book::where('_deleted', 0)->find($id);

            if (!$book) {

                return response()->json([
                    'status' => false,
                    'message' => 'Book not found'
                ], 404);
            }

            $book->_deleted = 1;

            $book->save();

            return response()->json([
                'status' => true,
                'message' => 'Book deleted successfully'
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}