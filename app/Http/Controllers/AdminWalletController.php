<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminWalletController extends Controller
{
    // POST 
    public function credit(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'montant' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        $user->solde += $request->montant;
        $user->save();

        return response()->json([
            'message'       => 'Crédit effectué',
            'nouveau_solde' => $user->solde
        ]);
    }

    // POST 
    public function debit(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'montant' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }

        if ($request->montant > $user->solde) {
            return response()->json([
                'message' => 'Solde insuffisant pour ce débit'
            ], 422);
        }

        $user->solde -= $request->montant;
        $user->save();

        return response()->json([
            'message'       => 'Débit effectué',
            'nouveau_solde' => $user->solde
        ]);
    }
}