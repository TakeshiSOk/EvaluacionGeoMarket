<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\user1;
use App\Models\publication;

class OrmController extends Controller
{
    public function test() {
    $user = user1::whit("publications")->first();

    $publication = publication::whit(["seller", "comment.user"])->first();

    return response()->json([
        "usuario"=>$user,
        "publicacion"=>$publication,
    ]);

    }

    
    
}
