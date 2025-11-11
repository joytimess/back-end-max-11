<?php

namespace App\Http\Controllers;

use App\Http\Resources\WorkResource;
use App\Models\Work;
use Exception;
use Illuminate\Http\Request;

class WorkController extends Controller
{
    public function index(Request $request)
    {
        try{
            $query = Work::query();

            $query->inRandomOrder();

            if($request->search)
            {
                $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('artist','like', '%' . $request->search . '%')
                ->orWhere('nim','like', '%' . $request->search . '%');
            }

            if($request->date === 'latest')
            {
                $query->orderBy('created_at', 'desc');
            }else if($request->date === 'oldest')
            {
                $query->orderBy('created_at', 'asc');
            }

            if($request->category)
            {
                $query->where('category', $request->category);
            }

            $works = $query->paginate(20);

            return WorkResource::collection($works);
        }catch(Exception $e){
            return response()->json([
                'message' => 'Something wrong when added works',
                'data' => 'There is error' . $e,
            ], 500);
        }
    }

    public function detail($slug)
    {
        $work = Work::where('slug', $slug)->first();

        return new WorkResource($work);
    }
}
