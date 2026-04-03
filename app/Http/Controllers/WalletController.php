<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    // GET 
    public function index()
    {
        $user = auth()->user();

        return response()->json([
            'solde' => $user->solde
        ]);
    }

    // POST 
    public function spend(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'montant' => 'required|integer|min:10',
        ], [
            'montant.min' => 'Le montant minimum est de 10 points.',
            'montant.integer' => 'Le montant doit être un entier.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();

        if ($request->montant > $user->solde) {
            return response()->json([
                'message' => 'Solde insuffisant'
            ], 422);
        }

        $user->solde -= $request->montant;
        $user->save();

        return response()->json([
            'message'       => 'Dépense effectuée',
            'nouveau_solde' => $user->solde
        ]);
    }
}